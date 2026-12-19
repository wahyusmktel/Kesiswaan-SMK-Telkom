<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\User;
use App\Services\GoogleWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class GoogleWorkspaceController extends Controller
{
    public function index(Request $request, GoogleWorkspaceService $workspace): View
    {
        $setting = AppSetting::first();
        $summary = $workspace->getServiceAccountSummary($setting);
        $search = trim((string) $request->query('search', ''));
        $roleFilter = trim((string) $request->query('role', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));
        $tab = trim((string) $request->query('tab', 'audit'));

        $workspaceUsersByEmail = [];
        $orgUnits = [];
        $apiError = null;

        if ($summary['is_configured']) {
            try {
                $workspaceUsersByEmail = $workspace->listAllUsersIndexedByEmail();
                $orgUnits = $workspace->listOrgUnits();
            } catch (\Throwable $e) {
                $apiError = $e->getMessage();
            }
        }

        $roles = Role::orderBy('name')->pluck('name');

        $usersQuery = User::with('roles')->orderBy('name');

        if ($search !== '') {
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleFilter !== '') {
            $usersQuery->whereHas('roles', function ($q) use ($roleFilter) {
                $q->where('name', $roleFilter);
            });
        }

        $allMatchingUsers = $usersQuery->get();

        $stats = [
            'total_sisfo_users' => $allMatchingUsers->count(),
            'workspace_connected' => 0,
            'sso_linked' => 0,
            'missing_workspace' => 0,
            'workspace_directory_total' => count($workspaceUsersByEmail),
        ];

        $enrichedUsers = $allMatchingUsers->map(function (User $user) use ($workspaceUsersByEmail, &$stats) {
            $emailLower = Str::lower((string) $user->email);
            $gUser = $workspaceUsersByEmail[$emailLower] ?? null;
            $hasWorkspace = $gUser !== null;
            $hasSso = ! empty($user->google_id);

            if ($hasWorkspace) {
                $stats['workspace_connected']++;
            } else {
                $stats['missing_workspace']++;
            }

            if ($hasSso) {
                $stats['sso_linked']++;
            }

            $user->setAttribute('gws_account', $gUser);
            $user->setAttribute('gws_exists', $hasWorkspace);
            $user->setAttribute('gws_suspended', (bool) ($gUser['suspended'] ?? false));
            $user->setAttribute('gws_org_unit', $gUser['orgUnitPath'] ?? null);
            $user->setAttribute('gws_last_login', $gUser['lastLoginTime'] ?? null);
            $user->setAttribute('gws_sso_linked', $hasSso);

            return $user;
        });

        if ($statusFilter === 'connected') {
            $enrichedUsers = $enrichedUsers->filter(fn (User $u) => (bool) $u->getAttribute('gws_exists'));
        } elseif ($statusFilter === 'missing_workspace') {
            $enrichedUsers = $enrichedUsers->filter(fn (User $u) => ! $u->getAttribute('gws_exists'));
        } elseif ($statusFilter === 'sso_linked') {
            $enrichedUsers = $enrichedUsers->filter(fn (User $u) => (bool) $u->getAttribute('gws_sso_linked'));
        } elseif ($statusFilter === 'unlinked_sso') {
            $enrichedUsers = $enrichedUsers->filter(fn (User $u) => $u->getAttribute('gws_exists') && ! $u->getAttribute('gws_sso_linked'));
        }

        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $sliced = $enrichedUsers->values()->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $users = new LengthAwarePaginator(
            $sliced,
            $enrichedUsers->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $directoryUsers = collect($workspaceUsersByEmail)->values();
        if ($search !== '') {
            $qLower = Str::lower($search);
            $directoryUsers = $directoryUsers->filter(function (array $gUser) use ($qLower) {
                $email = Str::lower((string) ($gUser['primaryEmail'] ?? ''));
                $fullName = Str::lower((string) ($gUser['name']['fullName'] ?? ''));

                return str_contains($email, $qLower) || str_contains($fullName, $qLower);
            })->values();
        }

        return view('pages.admin.google-workspace.index', [
            'setting' => $setting,
            'summary' => $summary,
            'stats' => $stats,
            'users' => $users,
            'directoryUsers' => $directoryUsers->take(100),
            'orgUnits' => $orgUnits,
            'roles' => $roles,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'statusFilter' => $statusFilter,
            'tab' => $tab,
            'apiError' => $apiError,
            'requiredScopes' => GoogleWorkspaceService::DIRECTORY_SCOPES,
        ]);
    }

    public function saveSettings(Request $request, GoogleWorkspaceService $workspace): RedirectResponse
    {
        $validated = $request->validate([
            'google_workspace_enabled' => ['nullable', 'boolean'],
            'google_workspace_domain' => ['nullable', 'string', 'max:255'],
            'google_workspace_admin_email' => ['nullable', 'email', 'max:255'],
            'service_account_file' => ['nullable', 'file', 'mimes:json,txt', 'max:2048'],
            'service_account_json' => ['nullable', 'string'],
        ]);

        $setting = AppSetting::firstOrCreate([]);
        $enabled = $request->boolean('google_workspace_enabled');

        $jsonContent = null;
        if ($request->hasFile('service_account_file')) {
            $jsonContent = file_get_contents($request->file('service_account_file')->getRealPath());
        } elseif (! empty(trim((string) ($validated['service_account_json'] ?? '')))) {
            $jsonContent = trim((string) $validated['service_account_json']);
        }

        if ($jsonContent !== null && $workspace->parseCredentials($jsonContent) === null) {
            toast('File atau teks JSON Service Account tidak valid. Pastikan format type = service_account memiliki client_email dan private_key.', 'error');

            return back()->withInput();
        }

        if ($enabled) {
            $hasExistingJson = $workspace->parseCredentials($setting->google_workspace_service_account_json) !== null;
            if (blank($validated['google_workspace_domain'] ?? null) || blank($validated['google_workspace_admin_email'] ?? null)) {
                toast('Domain Google Workspace dan Email Super Admin wajib diisi jika integrasi diaktifkan.', 'error');

                return back()->withInput();
            }
            if ($jsonContent === null && ! $hasExistingJson) {
                toast('Silakan unggah atau tempel JSON Service Account terlebih dahulu.', 'error');

                return back()->withInput();
            }
        }

        $updateData = [
            'google_workspace_enabled' => $enabled,
            'google_workspace_domain' => trim((string) ($validated['google_workspace_domain'] ?? '')),
            'google_workspace_admin_email' => trim((string) ($validated['google_workspace_admin_email'] ?? '')),
        ];

        if ($jsonContent !== null) {
            $updateData['google_workspace_service_account_json'] = $jsonContent;
        }

        $setting->update($updateData);
        $workspace->forgetCachedToken();

        toast('Konfigurasi Google Workspace Service Account berhasil disimpan.', 'success');

        return redirect()->route('super-admin.google-workspace.index');
    }

    public function testConnection(GoogleWorkspaceService $workspace): RedirectResponse
    {
        try {
            $workspace->forgetCachedToken();
            $result = $workspace->testConnection();
            toast("Koneksi Google Workspace berhasil! Domain {$result['domain']} aktif (terbaca {$result['sample_count']} sampel akun).", 'success');
        } catch (\Throwable $e) {
            toast('Koneksi gagal: ' . $e->getMessage(), 'error');
        }

        return redirect()->route('super-admin.google-workspace.index');
    }

    public function refreshDirectory(GoogleWorkspaceService $workspace): RedirectResponse
    {
        try {
            $users = $workspace->listAllUsersIndexedByEmail(true);
            toast('Direktori Google Workspace disinkronkan (' . count($users) . ' akun terbaca).', 'success');
        } catch (\Throwable $e) {
            toast('Gagal menyinkronkan direktori: ' . $e->getMessage(), 'error');
        }

        return redirect()->route('super-admin.google-workspace.index');
    }

    public function createAccount(Request $request, GoogleWorkspaceService $workspace): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'primary_email' => ['required', 'email', 'max:255'],
            'given_name' => ['required', 'string', 'max:100'],
            'family_name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
            'org_unit_path' => ['nullable', 'string', 'max:255'],
            'recovery_email' => ['nullable', 'email', 'max:255'],
            'change_password_at_next_login' => ['nullable', 'boolean'],
            'sync_local_user' => ['nullable', 'boolean'],
        ]);

        try {
            $created = $workspace->createUser([
                'primary_email' => $validated['primary_email'],
                'given_name' => $validated['given_name'],
                'family_name' => $validated['family_name'],
                'password' => $validated['password'],
                'org_unit_path' => $validated['org_unit_path'] ?? null,
                'recovery_email' => $validated['recovery_email'] ?? null,
                'change_password_at_next_login' => $request->boolean('change_password_at_next_login', true),
            ]);

            if (! empty($validated['user_id']) && $request->boolean('sync_local_user', true)) {
                $localUser = User::find($validated['user_id']);
                if ($localUser) {
                    $localUser->update([
                        'email' => Str::lower(trim($validated['primary_email'])),
                        'google_id' => $localUser->google_id ?: ($created['id'] ?? null),
                    ]);
                }
            }

            toast('Akun Google Workspace ' . $validated['primary_email'] . ' berhasil dibuat.', 'success');

            return redirect()
                ->route('super-admin.google-workspace.index')
                ->with('gws_last_credentials', [
                    'action' => 'Akun Baru Dibuat',
                    'email' => $validated['primary_email'],
                    'password' => $validated['password'],
                ]);
        } catch (\Throwable $e) {
            toast('Gagal membuat akun Google Workspace: ' . $e->getMessage(), 'error');

            return back()->withInput();
        }
    }

    public function resetPassword(Request $request, GoogleWorkspaceService $workspace): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'new_password' => ['required', 'string', 'min:8', 'max:100'],
            'change_password_at_next_login' => ['nullable', 'boolean'],
        ]);

        try {
            $workspace->resetPassword(
                $validated['email'],
                $validated['new_password'],
                $request->boolean('change_password_at_next_login', true)
            );

            toast('Password Google Workspace untuk ' . $validated['email'] . ' berhasil direset.', 'success');

            return redirect()
                ->route('super-admin.google-workspace.index')
                ->with('gws_last_credentials', [
                    'action' => 'Password Direset',
                    'email' => $validated['email'],
                    'password' => $validated['new_password'],
                ]);
        } catch (\Throwable $e) {
            toast('Gagal mereset password: ' . $e->getMessage(), 'error');

            return back();
        }
    }

    public function toggleSuspend(Request $request, GoogleWorkspaceService $workspace): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'suspended' => ['required', 'boolean'],
        ]);

        try {
            $suspend = $request->boolean('suspended');
            $workspace->setSuspended($validated['email'], $suspend);

            toast(
                'Akun ' . $validated['email'] . ($suspend ? ' berhasil disuspend.' : ' berhasil diaktifkan kembali.'),
                'success'
            );
        } catch (\Throwable $e) {
            toast('Gagal mengubah status akun: ' . $e->getMessage(), 'error');
        }

        return redirect()->route('super-admin.google-workspace.index');
    }
}
