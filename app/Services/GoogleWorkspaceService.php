<?php

namespace App\Services;

use App\Models\AppSetting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleWorkspaceService
{
    public const DIRECTORY_SCOPES = [
        'https://www.googleapis.com/auth/admin.directory.user',
        'https://www.googleapis.com/auth/admin.directory.orgunit.readonly',
    ];

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const DIRECTORY_BASE_URL = 'https://admin.googleapis.com/admin/directory/v1';

    public function getSettings(): ?AppSetting
    {
        return AppSetting::first();
    }

    public function isConfigured(?AppSetting $setting = null): bool
    {
        $setting ??= $this->getSettings();

        if (! $setting || ! $setting->google_workspace_enabled) {
            return false;
        }

        if (blank($setting->google_workspace_domain) || blank($setting->google_workspace_admin_email)) {
            return false;
        }

        $credentials = $this->parseCredentials($setting->google_workspace_service_account_json);

        return $credentials !== null;
    }

    public function getServiceAccountSummary(?AppSetting $setting = null): array
    {
        $setting ??= $this->getSettings();
        $credentials = $this->parseCredentials($setting?->google_workspace_service_account_json);

        return [
            'has_credentials' => $credentials !== null,
            'is_configured' => $this->isConfigured($setting),
            'project_id' => $credentials['project_id'] ?? null,
            'client_email' => $credentials['client_email'] ?? null,
            'client_id' => $credentials['client_id'] ?? null,
            'domain' => $setting?->google_workspace_domain,
            'admin_email' => $setting?->google_workspace_admin_email,
            'enabled' => (bool) ($setting?->google_workspace_enabled ?? false),
        ];
    }

    public function parseCredentials(?string $json): ?array
    {
        if (blank($json)) {
            return null;
        }

        $decoded = json_decode($json, true);
        if (! is_array($decoded)) {
            return null;
        }

        if (blank($decoded['client_email'] ?? null) || blank($decoded['private_key'] ?? null)) {
            return null;
        }

        if (($decoded['type'] ?? 'service_account') !== 'service_account') {
            return null;
        }

        return $decoded;
    }

    public function forgetCachedToken(): void
    {
        $setting = $this->getSettings();
        $credentials = $this->parseCredentials($setting?->google_workspace_service_account_json);

        if ($credentials && $setting?->google_workspace_admin_email) {
            Cache::forget($this->tokenCacheKey($credentials['client_email'], $setting->google_workspace_admin_email));
        }

        Cache::forget($this->directoryCacheKey($setting?->google_workspace_domain ?? 'default'));
    }

    public function testConnection(): array
    {
        $setting = $this->getSettings();
        $domain = trim((string) ($setting?->google_workspace_domain ?? ''));

        $response = $this->authorizedRequest()->get(self::DIRECTORY_BASE_URL . '/users', [
            'domain' => $domain,
            'maxResults' => 5,
            'projection' => 'basic',
        ]);

        if ($response->failed()) {
            throw new RuntimeException($this->extractGoogleError($response->json(), $response->status()));
        }

        $users = $response->json('users', []);

        return [
            'ok' => true,
            'domain' => $domain,
            'sample_count' => is_array($users) ? count($users) : 0,
            'admin_email' => $setting?->google_workspace_admin_email,
        ];
    }

    public function listUsers(array $options = []): array
    {
        $setting = $this->getSettings();
        $domain = trim((string) ($options['domain'] ?? $setting?->google_workspace_domain ?? ''));

        $params = array_filter([
            'domain' => $domain,
            'maxResults' => min(max((int) ($options['maxResults'] ?? 100), 1), 500),
            'pageToken' => $options['pageToken'] ?? null,
            'query' => $options['query'] ?? null,
            'orderBy' => $options['orderBy'] ?? 'email',
            'projection' => $options['projection'] ?? 'full',
        ], fn ($value) => $value !== null && $value !== '');

        $response = $this->authorizedRequest()->get(self::DIRECTORY_BASE_URL . '/users', $params);

        if ($response->failed()) {
            throw new RuntimeException($this->extractGoogleError($response->json(), $response->status()));
        }

        return [
            'users' => $response->json('users', []),
            'nextPageToken' => $response->json('nextPageToken'),
        ];
    }

    public function listAllUsersIndexedByEmail(bool $forceRefresh = false, int $maxPages = 15): array
    {
        $setting = $this->getSettings();
        $domain = trim((string) ($setting?->google_workspace_domain ?? ''));
        $cacheKey = $this->directoryCacheKey($domain);

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, now()->addMinutes(2), function () use ($domain, $maxPages) {
            $indexed = [];
            $pageToken = null;
            $page = 0;

            do {
                $result = $this->listUsers([
                    'domain' => $domain,
                    'maxResults' => 500,
                    'pageToken' => $pageToken,
                    'projection' => 'basic',
                ]);

                foreach ($result['users'] as $gUser) {
                    $primaryEmail = Str::lower((string) ($gUser['primaryEmail'] ?? ''));
                    if ($primaryEmail !== '') {
                        $indexed[$primaryEmail] = $gUser;
                    }

                    foreach ((array) ($gUser['aliases'] ?? []) as $alias) {
                        $aliasLower = Str::lower((string) $alias);
                        if ($aliasLower !== '' && ! isset($indexed[$aliasLower])) {
                            $indexed[$aliasLower] = $gUser;
                        }
                    }
                }

                $pageToken = $result['nextPageToken'] ?? null;
                $page++;
            } while ($pageToken && $page < $maxPages);

            return $indexed;
        });
    }

    public function getUser(string $emailOrId): ?array
    {
        $response = $this->authorizedRequest()->get(self::DIRECTORY_BASE_URL . '/users/' . urlencode($emailOrId));

        if ($response->status() === 404) {
            return null;
        }

        if ($response->failed()) {
            throw new RuntimeException($this->extractGoogleError($response->json(), $response->status()));
        }

        return $response->json();
    }

    public function createUser(array $payload): array
    {
        $fullName = trim((string) ($payload['full_name'] ?? ''));
        $givenName = trim((string) ($payload['given_name'] ?? ''));
        $familyName = trim((string) ($payload['family_name'] ?? ''));

        if ($givenName === '' && $fullName !== '') {
            $parts = preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY) ?: ['Pengguna'];
            $givenName = array_shift($parts);
            $familyName = ! empty($parts) ? implode(' ', $parts) : $givenName;
        }

        if ($familyName === '') {
            $familyName = $givenName !== '' ? $givenName : 'User';
        }

        $body = [
            'primaryEmail' => Str::lower(trim((string) $payload['primary_email'])),
            'name' => [
                'givenName' => $givenName ?: 'Pengguna',
                'familyName' => $familyName,
            ],
            'password' => (string) $payload['password'],
            'changePasswordAtNextLogin' => (bool) ($payload['change_password_at_next_login'] ?? true),
        ];

        if (! empty($payload['org_unit_path'])) {
            $body['orgUnitPath'] = '/' . ltrim(trim((string) $payload['org_unit_path']), '/');
        }

        if (! empty($payload['recovery_email'])) {
            $body['recoveryEmail'] = trim((string) $payload['recovery_email']);
        }

        $response = $this->authorizedRequest()->post(self::DIRECTORY_BASE_URL . '/users', $body);

        if ($response->failed()) {
            throw new RuntimeException($this->extractGoogleError($response->json(), $response->status()));
        }

        $this->forgetDirectoryCache();

        return $response->json();
    }

    public function resetPassword(string $emailOrId, string $newPassword, bool $changeAtNextLogin = true): array
    {
        $response = $this->authorizedRequest()->put(self::DIRECTORY_BASE_URL . '/users/' . urlencode($emailOrId), [
            'password' => $newPassword,
            'changePasswordAtNextLogin' => $changeAtNextLogin,
        ]);

        if ($response->failed()) {
            throw new RuntimeException($this->extractGoogleError($response->json(), $response->status()));
        }

        $this->forgetDirectoryCache();

        return $response->json();
    }

    public function setSuspended(string $emailOrId, bool $suspended): array
    {
        $response = $this->authorizedRequest()->put(self::DIRECTORY_BASE_URL . '/users/' . urlencode($emailOrId), [
            'suspended' => $suspended,
        ]);

        if ($response->failed()) {
            throw new RuntimeException($this->extractGoogleError($response->json(), $response->status()));
        }

        $this->forgetDirectoryCache();

        return $response->json();
    }

    public function listOrgUnits(): array
    {
        try {
            $response = $this->authorizedRequest()->get(self::DIRECTORY_BASE_URL . '/customer/my_customer/orgunits', [
                'type' => 'all',
            ]);

            if ($response->failed()) {
                return [];
            }

            return $response->json('organizationUnits', []);
        } catch (\Throwable) {
            return [];
        }
    }

    public function forgetDirectoryCache(): void
    {
        $setting = $this->getSettings();
        Cache::forget($this->directoryCacheKey($setting?->google_workspace_domain ?? 'default'));
    }

    private function authorizedRequest(): PendingRequest
    {
        return Http::withToken($this->getAccessToken())
            ->acceptJson()
            ->timeout(25);
    }

    private function getAccessToken(): string
    {
        $setting = $this->getSettings();

        if (! $this->isConfigured($setting)) {
            throw new RuntimeException('Konfigurasi Google Workspace Service Account belum lengkap atau belum diaktifkan.');
        }

        $credentials = $this->parseCredentials($setting->google_workspace_service_account_json);
        $adminEmail = trim((string) $setting->google_workspace_admin_email);
        $cacheKey = $this->tokenCacheKey($credentials['client_email'], $adminEmail);

        return Cache::remember($cacheKey, now()->addMinutes(50), function () use ($credentials, $adminEmail) {
            $jwt = $this->createSignedJwt($credentials, $adminEmail);

            $response = Http::asForm()
                ->timeout(20)
                ->post($credentials['token_uri'] ?? self::TOKEN_URL, [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $jwt,
                ]);

            if ($response->failed() || blank($response->json('access_token'))) {
                throw new RuntimeException($this->extractGoogleError($response->json(), $response->status(), 'Gagal mendapatkan access token Google Workspace.'));
            }

            return (string) $response->json('access_token');
        });
    }

    private function createSignedJwt(array $credentials, string $adminEmail): string
    {
        $now = time();
        $header = $this->base64UrlEncode(json_encode([
            'alg' => 'RS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR));

        $claims = $this->base64UrlEncode(json_encode([
            'iss' => $credentials['client_email'],
            'sub' => $adminEmail,
            'scope' => implode(' ', self::DIRECTORY_SCOPES),
            'aud' => $credentials['token_uri'] ?? self::TOKEN_URL,
            'iat' => $now,
            'exp' => $now + 3600,
        ], JSON_THROW_ON_ERROR));

        $signingInput = $header . '.' . $claims;
        $privateKey = openssl_pkey_get_private((string) $credentials['private_key']);

        if ($privateKey === false) {
            throw new RuntimeException('Private key pada Service Account JSON tidak valid atau gagal dibaca OpenSSL.');
        }

        $signature = '';
        $signed = openssl_sign($signingInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        if (! $signed) {
            throw new RuntimeException('Gagal menandatangani JWT assertion untuk Google Workspace.');
        }

        return $signingInput . '.' . $this->base64UrlEncode($signature);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function extractGoogleError(mixed $json, int $status, string $fallback = 'Permintaan ke Google Workspace API gagal.'): string
    {
        if (is_array($json)) {
            if (! empty($json['error_description'])) {
                return (string) $json['error_description'] . " (HTTP {$status})";
            }

            if (! empty($json['error']['message'])) {
                return (string) $json['error']['message'] . " (HTTP {$status})";
            }

            if (! empty($json['error']) && is_string($json['error'])) {
                return (string) $json['error'] . " (HTTP {$status})";
            }
        }

        return "{$fallback} (HTTP {$status})";
    }

    private function tokenCacheKey(string $clientEmail, string $adminEmail): string
    {
        return 'google_workspace_dwd_token:' . md5($clientEmail . '|' . Str::lower($adminEmail));
    }

    private function directoryCacheKey(string $domain): string
    {
        return 'google_workspace_directory_users:' . md5(Str::lower($domain));
    }
}
