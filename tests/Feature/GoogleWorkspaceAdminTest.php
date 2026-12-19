<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GoogleWorkspaceAdminTest extends TestCase
{
    use RefreshDatabase;

    private function createServiceAccountJson(): string
    {
        $config = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $opensslConf = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf';
        if (file_exists($opensslConf)) {
            $config['config'] = $opensslConf;
        }

        $resource = openssl_pkey_new($config);
        openssl_pkey_export($resource, $privateKey, null, $config);

        return json_encode([
            'type' => 'service_account',
            'project_id' => 'sisfo-school-project',
            'private_key_id' => 'key-123',
            'private_key' => $privateKey,
            'client_email' => 'sisfo-admin@sisfo-school-project.iam.gserviceaccount.com',
            'client_id' => '11223344556677889900',
            'token_uri' => 'https://oauth2.googleapis.com/token',
        ], JSON_THROW_ON_ERROR);
    }

    private function makeSuperAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_non_super_admin_cannot_access_google_workspace_panel(): void
    {
        $role = Role::firstOrCreate(['name' => 'Siswa', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('super-admin.google-workspace.index'))
            ->assertStatus(403);
    }

    public function test_super_admin_can_save_service_account_settings(): void
    {
        $admin = $this->makeSuperAdmin();
        $json = $this->createServiceAccountJson();

        $response = $this->actingAs($admin)->post(route('super-admin.google-workspace.settings.save'), [
            'google_workspace_enabled' => '1',
            'google_workspace_domain' => 'smktelkom-lpg.sch.id',
            'google_workspace_admin_email' => 'admin@smktelkom-lpg.sch.id',
            'service_account_json' => $json,
        ]);

        $response->assertRedirect(route('super-admin.google-workspace.index'));

        $setting = AppSetting::first();
        $this->assertNotNull($setting);
        $this->assertTrue($setting->google_workspace_enabled);
        $this->assertSame('smktelkom-lpg.sch.id', $setting->google_workspace_domain);
        $this->assertSame('admin@smktelkom-lpg.sch.id', $setting->google_workspace_admin_email);
        $this->assertNotEmpty($setting->google_workspace_service_account_json);
    }

    public function test_super_admin_can_audit_create_reset_password_and_suspend_workspace_users(): void
    {
        Cache::flush();
        $admin = $this->makeSuperAdmin();
        $siswaRole = Role::firstOrCreate(['name' => 'Siswa', 'guard_name' => 'web']);

        $connectedUser = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@smktelkom-lpg.sch.id',
            'google_id' => '99887766',
        ]);
        $connectedUser->assignRole($siswaRole);

        $missingUser = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'google_id' => null,
        ]);
        $missingUser->assignRole($siswaRole);

        AppSetting::create([
            'google_workspace_enabled' => true,
            'google_workspace_domain' => 'smktelkom-lpg.sch.id',
            'google_workspace_admin_email' => 'admin@smktelkom-lpg.sch.id',
            'google_workspace_service_account_json' => $this->createServiceAccountJson(),
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-gws-access-token',
                'expires_in' => 3600,
                'token_type' => 'Bearer',
            ], 200),
            'https://admin.googleapis.com/admin/directory/v1/users*' => function ($request) {
                if ($request->method() === 'GET') {
                    return Http::response([
                        'users' => [
                            [
                                'id' => '99887766',
                                'primaryEmail' => 'budi@smktelkom-lpg.sch.id',
                                'name' => ['fullName' => 'Budi Santoso'],
                                'suspended' => false,
                                'orgUnitPath' => '/Siswa',
                                'lastLoginTime' => now()->subDay()->toIso8601String(),
                            ],
                        ],
                    ], 200);
                }

                if ($request->method() === 'POST') {
                    return Http::response([
                        'id' => '5544332211',
                        'primaryEmail' => 'siti@smktelkom-lpg.sch.id',
                        'name' => ['givenName' => 'Siti', 'familyName' => 'Aminah', 'fullName' => 'Siti Aminah'],
                        'suspended' => false,
                        'orgUnitPath' => '/Siswa',
                    ], 200);
                }

                return Http::response([
                    'id' => '99887766',
                    'primaryEmail' => 'budi@smktelkom-lpg.sch.id',
                    'suspended' => true,
                ], 200);
            },
            'https://admin.googleapis.com/admin/directory/v1/customer/my_customer/orgunits*' => Http::response([
                'organizationUnits' => [
                    ['orgUnitPath' => '/Siswa', 'name' => 'Siswa'],
                ],
            ], 200),
        ]);

        // 1. Audit index page
        $this->actingAs($admin)
            ->get(route('super-admin.google-workspace.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertSee('Aktif di Workspace')
            ->assertSee('Belum Terdaftar');

        // 2. Create Workspace account for missing user & sync local user
        $this->actingAs($admin)
            ->post(route('super-admin.google-workspace.users.store'), [
                'user_id' => $missingUser->id,
                'given_name' => 'Siti',
                'family_name' => 'Aminah',
                'primary_email' => 'siti@smktelkom-lpg.sch.id',
                'password' => 'PassBaru123!',
                'org_unit_path' => '/Siswa',
                'change_password_at_next_login' => '1',
                'sync_local_user' => '1',
            ])
            ->assertRedirect(route('super-admin.google-workspace.index'))
            ->assertSessionHas('gws_last_credentials.email', 'siti@smktelkom-lpg.sch.id');

        $missingUser->refresh();
        $this->assertSame('siti@smktelkom-lpg.sch.id', $missingUser->email);
        $this->assertSame('5544332211', $missingUser->google_id);

        // 3. Reset password
        $this->actingAs($admin)
            ->post(route('super-admin.google-workspace.users.reset-password'), [
                'email' => 'budi@smktelkom-lpg.sch.id',
                'new_password' => 'ResetPass123!',
                'change_password_at_next_login' => '1',
            ])
            ->assertRedirect(route('super-admin.google-workspace.index'))
            ->assertSessionHas('gws_last_credentials.email', 'budi@smktelkom-lpg.sch.id');

        // 4. Suspend user
        $this->actingAs($admin)
            ->post(route('super-admin.google-workspace.users.toggle-suspend'), [
                'email' => 'budi@smktelkom-lpg.sch.id',
                'suspended' => '1',
            ])
            ->assertRedirect(route('super-admin.google-workspace.index'));
    }
}
