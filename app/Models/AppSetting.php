<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = [
        'school_name',
        'principal_user_id',
        'asset_report_kaur_sarpra_user_id',
        'asset_report_principal_user_id',
        'principal_title',
        'kartu_akses_kota',
        'kartu_akses_tanggal',
        'logo',
        'kop_surat_ukk',
        'favicon',
        'phone',
        'email',
        'address',
        'allow_registration',
        'spmb_academic_year',
        'theme',
        'login_theme',
        'login_background',
        'login_logo',
        'login_heading',
        'login_description',
        'transformasi_slider_images',
        'landing_popup_enabled',
        'landing_popup_type',
        'landing_popup_title',
        'landing_popup_description',
        'landing_popup_cta_text',
        'landing_popup_cta_url',
        'landing_popup_frequency',
        'system_announcement_enabled',
        'system_announcement_version',
        'system_announcement_title',
        'system_announcement_subtitle',
        'stella_ai_base_url',
        'stella_ai_api_key',
        'stella_ai_chat_model',
        'stella_ai_models',
        'stella_ai_image_model',
        'stella_ai_image_endpoint',
        'stella_ai_image_api_key',
        'stella_ai_enabled',
        'google_workspace_enabled',
        'google_workspace_domain',
        'google_workspace_admin_email',
        'google_workspace_service_account_json',
    ];

    protected $casts = [
        'allow_registration' => 'boolean',
        'kartu_akses_tanggal' => 'date',
        'transformasi_slider_images' => 'array',
        'landing_popup_enabled' => 'boolean',
        'system_announcement_enabled' => 'boolean',
        'stella_ai_enabled' => 'boolean',
        'stella_ai_api_key' => 'encrypted',
        'stella_ai_models' => 'array',
        'stella_ai_image_api_key' => 'encrypted',
        'google_workspace_enabled' => 'boolean',
        'google_workspace_service_account_json' => 'encrypted',
    ];

    protected $hidden = [
        'stella_ai_api_key',
        'stella_ai_image_api_key',
        'google_workspace_service_account_json',
    ];

    /**
     * Ambil data kop surat UKK (yang diupload super admin) dalam bentuk Base64 Data URI.
     */
    public function getKopSuratUkkBase64(): ?string
    {
        if (! $this->kop_surat_ukk) {
            return null;
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->kop_surat_ukk)) {
            $kopData = \Illuminate\Support\Facades\Storage::disk('public')->get($this->kop_surat_ukk);
            $kopMime = \Illuminate\Support\Facades\Storage::disk('public')->mimeType($this->kop_surat_ukk) ?: 'image/png';
            return 'data:' . $kopMime . ';base64,' . base64_encode($kopData);
        }

        if (file_exists(storage_path('app/public/' . $this->kop_surat_ukk))) {
            $fullPath = storage_path('app/public/' . $this->kop_surat_ukk);
            $kopData = file_get_contents($fullPath);
            $kopMime = mime_content_type($fullPath) ?: 'image/png';
            return 'data:' . $kopMime . ';base64,' . base64_encode($kopData);
        }

        if (file_exists(public_path('storage/' . $this->kop_surat_ukk))) {
            $fullPath = public_path('storage/' . $this->kop_surat_ukk);
            $kopData = file_get_contents($fullPath);
            $kopMime = mime_content_type($fullPath) ?: 'image/png';
            return 'data:' . $kopMime . ';base64,' . base64_encode($kopData);
        }

        return null;
    }

    public function principalUser()
    {
        return $this->belongsTo(User::class, 'principal_user_id');
    }

    public function assetReportKaurSarpraUser()
    {
        return $this->belongsTo(User::class, 'asset_report_kaur_sarpra_user_id');
    }

    public function assetReportPrincipalUser()
    {
        return $this->belongsTo(User::class, 'asset_report_principal_user_id');
    }

    /**
     * Resolve penandatangan Berita Acara Laporan Aset (ISO):
     * 1. KAUR SARPRA (dari konfigurasi manual app_settings.asset_report_kaur_sarpra_user_id -> fallback user ber-role KAUR SARPRA)
     * 2. Kepala Sekolah (dari konfigurasi manual app_settings.asset_report_principal_user_id -> fallback resolveKepalaSekolah())
     *
     * @return array{kaur_sarpra: ?\App\Models\User, principal: ?\App\Models\User, setting: ?self}
     */
    public static function resolveAssetReportSigners(): array
    {
        $relations = ['digitalSignature', 'masterGuru.dapodikGuru'];
        $setting = null;

        try {
            $setting = static::first();
        } catch (\Throwable) {
            $setting = null;
        }

        // 1. Resolve KAUR SARPRA
        $kaurSarpra = null;
        if ($setting?->asset_report_kaur_sarpra_user_id) {
            $kaurSarpra = User::with($relations)->find($setting->asset_report_kaur_sarpra_user_id);
        }

        if (! $kaurSarpra) {
            try {
                if (\Spatie\Permission\Models\Role::where('name', 'KAUR SARPRA')->exists()) {
                    $candidates = User::role('KAUR SARPRA')->with($relations)->orderBy('id')->get();
                    $kaurSarpra = $candidates->first(fn (User $u) => ! $u->hasRole('Super Admin')) ?? $candidates->first();
                }
            } catch (\Throwable) {
                $kaurSarpra = null;
            }
        }

        // 2. Resolve Kepala Sekolah
        $principal = null;
        if ($setting?->asset_report_principal_user_id) {
            $principal = User::with($relations)->find($setting->asset_report_principal_user_id);
        }

        if (! $principal) {
            $principal = static::resolveKepalaSekolah();
        }

        return [
            'kaur_sarpra' => $kaurSarpra,
            'principal' => $principal,
            'setting' => $setting,
        ];
    }

    /**
     * Resolve user Kepala Sekolah yang sebenarnya dengan prioritas:
     * 1. Penetapan manual (app_settings.principal_user_id)
     * 2. Data Dapodik (jenis_ptk / tugas_tambahan mengandung "Kepala Sekolah")
     * 3. Role "Kepala Sekolah" murni (mengabaikan akun Super Admin / IT)
     * 4. Fallback: user pertama dengan role "Kepala Sekolah"
     *
     * @return array{user: ?\App\Models\User, source: string}
     */
    public static function resolveKepalaSekolahWithMeta(): array
    {
        $relations = ['digitalSignature', 'masterGuru.dapodikGuru'];

        // 1. Penetapan manual di app_settings.principal_user_id
        try {
            $setting = static::first();
            if ($setting && $setting->principal_user_id) {
                $manualUser = User::with($relations)->find($setting->principal_user_id);
                if ($manualUser) {
                    return ['user' => $manualUser, 'source' => 'manual'];
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika kolom belum dimigrasi
        }

        // 2. Deteksi otomatis dari Dapodik (jenis_ptk / tugas_tambahan = Kepala Sekolah)
        try {
            $dapodikUser = User::with($relations)
                ->whereHas('masterGuru.dapodikGuru', function ($q) {
                    $q->where('jenis_ptk', 'like', '%Kepala Sekolah%')
                        ->orWhere('tugas_tambahan', 'like', '%Kepala Sekolah%');
                })
                ->first();

            if ($dapodikUser) {
                return ['user' => $dapodikUser, 'source' => 'dapodik'];
            }
        } catch (\Throwable $e) {
            // Lanjut ke fallback berikutnya
        }

        // 3. Deteksi role "Kepala Sekolah" murni (kecualikan Super Admin & IT)
        try {
            $pureRoleUser = User::with($relations)
                ->whereHas('roles', fn ($q) => $q->where('name', 'Kepala Sekolah'))
                ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['Super Admin', 'IT']))
                ->first();

            if ($pureRoleUser) {
                return ['user' => $pureRoleUser, 'source' => 'role'];
            }
        } catch (\Throwable $e) {
            // Lanjut ke fallback terakhir
        }

        // 4. Fallback terakhir: user pertama dengan role Kepala Sekolah
        try {
            $fallbackUser = User::with($relations)
                ->whereHas('roles', fn ($q) => $q->where('name', 'Kepala Sekolah'))
                ->first();

            if ($fallbackUser) {
                return ['user' => $fallbackUser, 'source' => 'fallback'];
            }
        } catch (\Throwable $e) {
            // Tidak ditemukan
        }

        return ['user' => null, 'source' => 'none'];
    }

    public static function resolveKepalaSekolah(): ?User
    {
        return static::resolveKepalaSekolahWithMeta()['user'];
    }

    /**
     * Format nama Kepala Sekolah menjadi Title Case yang rapi
     * (mis. "DEDI EKO CAHYONO" + "S.Kom., Gr." => "Dedi Eko Cahyono, S.Kom., Gr.").
     */
    public static function formatKepalaSekolahName(string $rawName, ?string $gelar = null): string
    {
        $rawName = trim($rawName);
        if ($rawName === '') {
            return 'Kepala Sekolah';
        }

        $parts = explode(',', $rawName, 2);
        $baseName = trim($parts[0]);
        $existingSuffix = isset($parts[1]) ? trim($parts[1]) : '';

        // Ubah nama utama menjadi Kapital Awal Setiap Kata (Title Case)
        $formattedBase = \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower($baseName));

        $cleanGelar = trim(ltrim(trim((string) ($gelar ?? '')), ','));
        if ($cleanGelar !== '') {
            return "{$formattedBase}, {$cleanGelar}";
        }

        if ($existingSuffix !== '') {
            return "{$formattedBase}, {$existingSuffix}";
        }

        return $formattedBase;
    }
}
