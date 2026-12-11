<?php

namespace App\Http\Controllers\Kesiswaan;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\DigitalDocument;
use App\Models\MasterGuru;
use App\Models\MasterSiswa;
use App\Models\Rombel;
use App\Models\TahunPelajaran;
use App\Models\TranscriptConfig;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KartuAksesController extends Controller
{
    /**
     * Display the Stella Access Card generator page
     */
    public function index(Request $request)
    {
        $tahunAktif = TahunPelajaran::where('is_active', true)->first();
        
        $rombels = Rombel::with('kelas')
            ->where('tahun_pelajaran_id', $tahunAktif?->id)
            ->get()
            ->sortBy(fn($r) => $r->kelas->nama_kelas ?? '');

        $siswaQuery = MasterSiswa::query()
            ->whereHas('rombels', function ($q) use ($tahunAktif) {
                $q->where('tahun_pelajaran_id', $tahunAktif?->id);
            })
            ->with(['rombels' => function ($q) use ($tahunAktif) {
                $q->where('tahun_pelajaran_id', $tahunAktif?->id)->with('kelas');
            }]);

        // Filter by rombel if provided
        if ($request->filled('rombel_id')) {
            $siswaQuery->whereHas('rombels', function ($q) use ($request) {
                $q->where('rombels.id', $request->rombel_id);
            });
        }

        // Search by name or NIS
        if ($request->filled('search')) {
            $siswaQuery->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        $siswa = $siswaQuery->orderBy('nama_lengkap')->paginate(20)->withQueryString();

        $kepsekData = $this->getKepalaSekolahData();
        $appSetting = AppSetting::first();
        $selectedPrincipalId = $appSetting?->principal_user_id;
        $principalTitle = $appSetting?->principal_title;
        $kartuKota = $appSetting?->kartu_akses_kota ?: 'Pringsewu';
        $kartuTanggal = $appSetting?->kartu_akses_tanggal?->format('Y-m-d');

        // Daftar guru & pegawai aktif yang memiliki akun user (untuk dipilih sebagai Kepala Sekolah)
        $guruUsers = MasterGuru::with(['user.digitalSignature', 'dapodikGuru'])
            ->where('is_active', true)
            ->whereNotNull('user_id')
            ->orderBy('nama_lengkap')
            ->get()
            ->filter(fn ($g) => $g->user !== null)
            ->map(function ($g) {
                $sig = $g->user->digitalSignature;
                $hasSig = (bool) ($sig && $sig->isReady());
                return [
                    'user_id' => $g->user_id,
                    'nama' => $g->nama_lengkap ?: $g->user->name,
                    'nip' => $g->dapodikGuru?->nip ?? $g->nuptk ?? $g->kode_guru ?? '-',
                    'kategori' => $g->employee_category === MasterGuru::CATEGORY_TPA ? 'Pegawai' : 'Guru',
                    'has_signature' => $hasSig,
                ];
            })
            ->unique('user_id')
            ->values();

        return view('pages.kesiswaan.kartu-akses.index', compact(
            'rombels',
            'siswa',
            'kepsekData',
            'selectedPrincipalId',
            'principalTitle',
            'kartuKota',
            'kartuTanggal',
            'guruUsers'
        ));
    }

    /**
     * Simpan penetapan Kepala Sekolah, gelar, kota, dan tanggal cetak kartu
     */
    public function setKepalaSekolah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'principal_user_id'   => 'nullable|exists:users,id',
            'principal_title'     => 'nullable|string|max:100',
            'kartu_akses_kota'    => 'nullable|string|max:80',
            'kartu_akses_tanggal' => 'nullable|date',
        ]);

        $setting = AppSetting::first();
        if (!$setting) {
            $setting = AppSetting::create(['school_name' => 'SMK Telkom Lampung']);
        }

        $principalId = !empty($validated['principal_user_id']) ? (int) $validated['principal_user_id'] : null;
        $principalTitle = trim((string) ($validated['principal_title'] ?? ''));
        $principalTitle = $principalTitle !== '' ? $principalTitle : null;
        $kota = trim((string) ($validated['kartu_akses_kota'] ?? ''));
        $kota = $kota !== '' ? $kota : null;
        $tanggal = !empty($validated['kartu_akses_tanggal']) ? $validated['kartu_akses_tanggal'] : null;

        $setting->update([
            'principal_user_id'   => $principalId,
            'principal_title'     => $principalTitle,
            'kartu_akses_kota'    => $kota,
            'kartu_akses_tanggal' => $tanggal,
        ]);

        if ($principalId === null) {
            return back()->with('success', 'Pengaturan penandatangan kartu disimpan (mode deteksi otomatis Kepala Sekolah).');
        }

        $user = User::with(['digitalSignature', 'masterGuru'])->find($principalId);
        $rawNama = $user?->masterGuru?->nama_lengkap ?: $user?->name ?? 'Pegawai terpilih';
        $nama = AppSetting::formatKepalaSekolahName($rawNama, $principalTitle);
        $hasSig = (bool) ($user?->digitalSignature && $user->digitalSignature->isReady());

        $sigNote = $hasSig
            ? 'Tanda tangan digital sudah aktif dan akan otomatis dimuat pada kartu.'
            : 'Catatan: Akun ini belum mengaktifkan Tanda Tangan Digital, silakan aktifkan di menu Tanda Tangan Digital agar QR/TTD tampil di kartu.';

        return back()->with('success', "Kepala Sekolah berhasil ditetapkan ke {$nama}. {$sigNote}");
    }

    /**
     * Show single card preview
     */
    public function show(MasterSiswa $siswa)
    {
        $siswa->load([
            'dapodik',
            'studentRegistration',
            'rombels' => function ($q) {
                $tahunAktif = TahunPelajaran::where('is_active', true)->first();
                $q->where('tahun_pelajaran_id', $tahunAktif?->id)->with('kelas');
            }
        ]);

        // Generate barcode - wider (3) and taller (80) for better scanner readability
        $generator = new BarcodeGeneratorPNG();
        $barcode = base64_encode($generator->getBarcode($siswa->nis, $generator::TYPE_CODE_128, 3, 80));

        $design = request('design', 'standard');
        $kepsekData = $this->getKepalaSekolahData();
        $sigResult = $this->resolveKartuDigitalSignatureQr($siswa, $kepsekData);
        $qrCodeKepsek = $sigResult['qr'];
        $kepsekData['has_signature'] = $sigResult['has_signature'];

        return view('pages.kesiswaan.kartu-akses.show', compact('siswa', 'barcode', 'design', 'kepsekData', 'qrCodeKepsek'));
    }

    /**
     * Print single card
     */
    public function cetak(MasterSiswa $siswa)
    {
        $siswa->load([
            'dapodik',
            'studentRegistration',
            'rombels' => function ($q) {
                $tahunAktif = TahunPelajaran::where('is_active', true)->first();
                $q->where('tahun_pelajaran_id', $tahunAktif?->id)->with('kelas');
            }
        ]);

        // Generate barcode - wider (3) and taller (80) for better scanner readability
        $generator = new BarcodeGeneratorPNG();
        $barcode = base64_encode($generator->getBarcode($siswa->nis, $generator::TYPE_CODE_128, 3, 80));

        $design = request('design', 'standard');
        $kepsekData = $this->getKepalaSekolahData();
        $sigResult = $this->resolveKartuDigitalSignatureQr($siswa, $kepsekData);
        $qrCodeKepsek = $sigResult['qr'];
        $kepsekData['has_signature'] = $sigResult['has_signature'];

        return view('pages.kesiswaan.kartu-akses.cetak', compact('siswa', 'barcode', 'design', 'kepsekData', 'qrCodeKepsek'));
    }

    /**
     * Mass print cards filtered by class or selected students
     */
    public function cetakMasal(Request $request)
    {
        $request->validate([
            'rombel_id' => 'nullable|exists:rombels,id',
            'siswa_ids' => 'nullable',
        ]);

        $selectedIds = [];
        if ($request->filled('siswa_ids')) {
            $rawIds = is_array($request->siswa_ids)
                ? $request->siswa_ids
                : explode(',', (string) $request->siswa_ids);
            $selectedIds = array_values(array_unique(array_filter(array_map('intval', $rawIds))));
        }

        $rombel = null;
        if (!empty($selectedIds)) {
            $tahunAktif = TahunPelajaran::where('is_active', true)->first();
            $siswaList = MasterSiswa::whereIn('id', $selectedIds)
                ->with([
                    'dapodik',
                    'studentRegistration',
                    'rombels' => function ($q) use ($tahunAktif) {
                        if ($tahunAktif) {
                            $q->where('tahun_pelajaran_id', $tahunAktif->id);
                        }
                        $q->with('kelas');
                    },
                ])
                ->orderBy('nama_lengkap')
                ->get();
        } elseif ($request->filled('rombel_id')) {
            $rombel = Rombel::with('kelas')->findOrFail($request->rombel_id);

            $siswaList = MasterSiswa::whereHas('rombels', function ($q) use ($request) {
                $q->where('rombels.id', $request->rombel_id);
            })
            ->with([
                'dapodik',
                'studentRegistration',
                'rombels' => function ($q) use ($request) {
                    $q->where('rombels.id', $request->rombel_id)->with('kelas');
                }
            ])
            ->orderBy('nama_lengkap')
            ->get();
        } else {
            return back()->with('error', 'Pilih kelas atau centang minimal satu siswa untuk dicetak.');
        }

        // Generate barcodes and Digital Signature QR Codes for all students
        $generator = new BarcodeGeneratorPNG();
        $barcodes = [];
        $qrCodesKepsek = [];
        $design = $request->design ?? 'standard';
        $kepsekData = $this->getKepalaSekolahData();

        $anySigned = false;
        foreach ($siswaList as $siswa) {
            $barcodes[$siswa->id] = base64_encode($generator->getBarcode($siswa->nis, $generator::TYPE_CODE_128, 3, 80));
            $sigResult = $this->resolveKartuDigitalSignatureQr($siswa, $kepsekData);
            $qrCodesKepsek[$siswa->id] = $sigResult['qr'];
            if ($sigResult['has_signature']) {
                $anySigned = true;
            }
        }
        $kepsekData['has_signature'] = $anySigned;

        return view('pages.kesiswaan.kartu-akses.cetak-masal', compact('siswaList', 'barcodes', 'rombel', 'design', 'kepsekData', 'qrCodesKepsek'));
    }

    /**
     * Get data Kepala Sekolah and digital signature readiness
     */
    private function getKepalaSekolahData(): array
    {
        $resolved = AppSetting::resolveKepalaSekolahWithMeta();
        $kepsek = $resolved['user'];
        $source = $resolved['source'];

        $transcriptConfig = TranscriptConfig::first();
        $appSetting = AppSetting::first();

        $rawNama = $kepsek?->masterGuru?->nama_lengkap ?? $kepsek?->name ?? $transcriptConfig?->principal_name ?? 'Kepala SMK Telkom Lampung';
        $nama = AppSetting::formatKepalaSekolahName($rawNama, $appSetting?->principal_title);
        $nip = $kepsek?->nip ?? $kepsek?->masterGuru?->dapodikGuru?->nip ?? $kepsek?->masterGuru?->nuptk ?? $transcriptConfig?->principal_nip ?? '-';
        $digitalSig = $kepsek?->digitalSignature;
        $hasDigitalSignature = (bool) ($digitalSig && $digitalSig->isReady());
        $autoSignKartu = (bool) ($hasDigitalSignature && $digitalSig->auto_sign_kartu_pelajar);

        $signatureImageUrl = null;
        if ($digitalSig && $digitalSig->ttd_image_path && Storage::disk('public')->exists($digitalSig->ttd_image_path)) {
            $signatureImageUrl = Storage::disk('public')->url($digitalSig->ttd_image_path);
        }

        $kota = trim((string) ($appSetting?->kartu_akses_kota ?? '')) ?: 'Pringsewu';
        $tanggalText = null;
        if ($appSetting?->kartu_akses_tanggal) {
            $tanggalText = \Carbon\Carbon::parse($appSetting->kartu_akses_tanggal)
                ->locale('id')
                ->translatedFormat('j F Y');
        }

        return [
            'user'            => $kepsek,
            'nama'            => $nama,
            'nip'             => $nip,
            'has_signature'   => $hasDigitalSignature,
            'auto_sign_kartu' => $autoSignKartu,
            'signature_url'   => $signatureImageUrl,
            'source'          => $source,
            'kota'            => $kota,
            'tanggal_text'    => $tanggalText,
        ];
    }

    /**
     * Dapatkan / buat tanda tangan digital resmi (DigitalDocument) untuk Kartu Pelajar siswa
     * dan kembalikan QR code yang mengarah ke halaman verifikasi tanda tangan digital.
     *
     * @return array{qr: ?string, has_signature: bool, document: ?\App\Models\DigitalDocument}
     */
    private function resolveKartuDigitalSignatureQr(MasterSiswa $siswa, array $kepsekData): array
    {
        /** @var ?User $kepsek */
        $kepsek = $kepsekData['user'] ?? null;
        $autoSignEnabled = (bool) ($kepsekData['auto_sign_kartu'] ?? false);

        $doc = DigitalDocument::where('document_type', 'KARTU_PELAJAR')
            ->where('reference_id', $siswa->id)
            ->where('is_valid', true)
            ->first();

        if ($kepsek && $autoSignEnabled) {
            $needsSign = !$doc
                || (int) $doc->signed_by !== (int) $kepsek->id
                || $doc->signer_name !== $kepsekData['nama']
                || ($doc->signer_nip ?? '-') !== ($kepsekData['nip'] ?? '-');

            if ($needsSign) {
                $doc = DigitalDocument::autoSign(
                    $kepsek,
                    'KARTU_PELAJAR',
                    "Kartu Pelajar - {$siswa->nama_lengkap} ({$siswa->nis})",
                    (int) $siswa->id,
                    ['KARTU_PELAJAR', (string) $siswa->id, (string) $siswa->nis, (string) $siswa->nama_lengkap]
                );

                if ($doc) {
                    $doc->update([
                        'signer_name' => $kepsekData['nama'],
                        'signer_nip'  => $kepsekData['nip'] !== '-' ? $kepsekData['nip'] : null,
                        'signer_role' => 'Kepala Sekolah',
                    ]);
                }
            }
        }

        if ($doc && $doc->is_valid) {
            return [
                'qr'            => $this->generateQrCodeBase64(route('verifikasi.dokumen', $doc->token)),
                'has_signature' => true,
                'document'      => $doc,
            ];
        }

        return [
            'qr'            => null,
            'has_signature' => false,
            'document'      => null,
        ];
    }

    /**
     * Generate vector SVG QR Code encoded as Base64 data URL
     */
    private function generateQrCodeBase64(string $url): string
    {
        $svg = QrCode::format('svg')
            ->size(120)
            ->margin(0)
            ->errorCorrection('M')
            ->generate($url);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
