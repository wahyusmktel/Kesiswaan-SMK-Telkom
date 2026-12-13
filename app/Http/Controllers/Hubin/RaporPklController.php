<?php

namespace App\Http\Controllers\Hubin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\MasterSiswa;
use App\Models\PrakerinAbsensi;
use App\Models\PrakerinRapor;
use App\Models\PrakerinRombel;
use App\Models\PrakerinSetting;
use App\Models\TahunPelajaran;
use App\Models\TranscriptConfig;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RaporPklController extends Controller
{
    /**
     * Base query peserta didik PKL (Kelas XII pada tahun aktif atau yang sudah punya penempatan PKL).
     */
    private function basePklStudentsQuery(?TahunPelajaran $tahunAktif): Builder
    {
        return MasterSiswa::query()
            ->where(function (Builder $q) use ($tahunAktif) {
                $q->whereHas('penempatan')
                    ->orWhereHas('prakerinRapor')
                    ->orWhereHas('rombels', function (Builder $rq) use ($tahunAktif) {
                        if ($tahunAktif) {
                            $rq->where('tahun_pelajaran_id', $tahunAktif->id);
                        }
                        $rq->whereHas('kelas', function (Builder $kq) {
                            $kq->where('nama_kelas', 'like', 'XII%')
                                ->orWhere('nama_kelas', 'like', '12%');
                        });
                    });
            });
    }

    public function index(Request $request)
    {
        $tahunAktif = TahunPelajaran::where('is_active', true)->first()
            ?? TahunPelajaran::orderByDesc('tahun')->first();

        $baseQuery = $this->basePklStudentsQuery($tahunAktif);

        // KPI Metrik
        $totalSiswaPkl = (clone $baseQuery)->count();
        $allRapors = PrakerinRapor::all(['id', 'master_siswa_id', 'items']);
        $scoredRapors = $allRapors->filter(fn (PrakerinRapor $r) => $r->is_scored);
        $totalSudahDinilai = $scoredRapors->count();
        $totalBelumDinilai = max(0, $totalSiswaPkl - $totalSudahDinilai);
        $rataRataSkor = $scoredRapors->isNotEmpty()
            ? round((float) $scoredRapors->avg(fn (PrakerinRapor $r) => $r->average_score), 1)
            : 0;

        // Daftar Kelas XII untuk filter
        $kelasOptions = MasterSiswa::query()
            ->whereIn('id', (clone $baseQuery)->select('master_siswa.id'))
            ->with(['rombels' => function ($q) use ($tahunAktif) {
                if ($tahunAktif) {
                    $q->where('tahun_pelajaran_id', $tahunAktif->id);
                }
                $q->with('kelas');
            }])
            ->get()
            ->map(fn ($s) => $s->rombels->first()?->kelas?->nama_kelas)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $rombelPklOptions = PrakerinRombel::with('industri')
            ->orderBy('nama_rombel')
            ->get();

        // Filter daftar siswa
        $listQuery = (clone $baseQuery)->with([
            'dapodik',
            'prakerinRapor',
            'penempatan.industri',
            'penempatan.rombelPkl.pembimbingInternal',
            'penempatan.rombelPkl.pembimbingExternal',
            'penempatan.guruPembimbing',
            'rombels' => function ($q) use ($tahunAktif) {
                if ($tahunAktif) {
                    $q->where('tahun_pelajaran_id', $tahunAktif->id);
                }
                $q->with(['kelas', 'waliKelas']);
            },
        ]);

        if ($request->filled('kelas')) {
            $kelasFilter = trim((string) $request->kelas);
            $listQuery->whereHas('rombels.kelas', fn ($q) => $q->where('nama_kelas', $kelasFilter));
        }

        if ($request->filled('prakerin_rombel_id')) {
            $listQuery->whereHas('penempatan', fn ($q) => $q->where('prakerin_rombel_id', $request->prakerin_rombel_id));
        }

        if ($request->filled('status_nilai') && $request->status_nilai !== 'all') {
            $scoredStudentIds = $scoredRapors->pluck('master_siswa_id');
            if ($request->status_nilai === 'sudah') {
                $listQuery->whereIn('id', $scoredStudentIds);
            } elseif ($request->status_nilai === 'belum') {
                $listQuery->whereNotIn('id', $scoredStudentIds);
            }
        }

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $listQuery->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                    ->orWhere('nis', 'like', "%{$s}%")
                    ->orWhereHas('dapodik', fn ($dq) => $dq->where('nisn', 'like', "%{$s}%"))
                    ->orWhereHas('penempatan.industri', fn ($iq) => $iq->where('nama_industri', 'like', "%{$s}%"));
            });
        }

        $students = $listQuery->orderBy('nama_lengkap')->paginate(20)->withQueryString();
        $defaultMeta = $this->resolveDefaultSchoolMeta($tahunAktif);

        return view('pages.hubin.rapor-pkl.index', compact(
            'students',
            'tahunAktif',
            'totalSiswaPkl',
            'totalSudahDinilai',
            'totalBelumDinilai',
            'rataRataSkor',
            'kelasOptions',
            'rombelPklOptions',
            'defaultMeta'
        ));
    }

    public function edit(MasterSiswa $siswa)
    {
        $tahunAktif = TahunPelajaran::where('is_active', true)->first()
            ?? TahunPelajaran::orderByDesc('tahun')->first();

        $rapor = $this->getOrBuildRapor($siswa, $tahunAktif);

        // Cari siswa sebelum & berikutnya pada kelas yang sama untuk navigasi cepat
        $prevSiswa = null;
        $nextSiswa = null;
        if ($rapor->kelas) {
            $siblings = $this->basePklStudentsQuery($tahunAktif)
                ->whereHas('rombels.kelas', fn ($q) => $q->where('nama_kelas', $rapor->kelas))
                ->orderBy('nama_lengkap')
                ->get(['id', 'nama_lengkap', 'nis']);

            $idx = $siblings->search(fn ($item) => (int) $item->id === (int) $siswa->id);
            if ($idx !== false) {
                $prevSiswa = $idx > 0 ? $siblings->get($idx - 1) : null;
                $nextSiswa = $idx < ($siblings->count() - 1) ? $siblings->get($idx + 1) : null;
            }
        }

        return view('pages.hubin.rapor-pkl.edit', compact('siswa', 'rapor', 'prevSiswa', 'nextSiswa'));
    }

    public function update(Request $request, MasterSiswa $siswa)
    {
        $cleanItems = collect($request->input('items', []))
            ->filter(fn ($row) => filled($row['tujuan_pembelajaran'] ?? null))
            ->map(fn ($row) => [
                'tujuan_pembelajaran' => trim((string) ($row['tujuan_pembelajaran'] ?? '')),
                'skor' => ($row['skor'] ?? '') !== '' && $row['skor'] !== null ? (int) round((float) $row['skor']) : null,
                'deskripsi' => trim((string) ($row['deskripsi'] ?? '')),
            ])
            ->values()
            ->all();

        $request->merge(['items' => $cleanItems]);

        $validated = $request->validate([
            'tahun_ajaran' => ['required', 'string', 'max:30'],
            'nisn' => ['nullable', 'string', 'max:30'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'program_keahlian' => ['nullable', 'string', 'max:255'],
            'konsentrasi_keahlian' => ['nullable', 'string', 'max:255'],
            'tempat_pkl' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'nama_instruktur' => ['nullable', 'string', 'max:255'],
            'nama_pembimbing' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1', 'max:15'],
            'items.*.tujuan_pembelajaran' => ['required', 'string', 'max:1000'],
            'items.*.skor' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.deskripsi' => ['nullable', 'string', 'max:2000'],
            'catatan' => ['nullable', 'string', 'max:3000'],
            'sakit' => ['required', 'integer', 'min:0', 'max:366'],
            'izin' => ['required', 'integer', 'min:0', 'max:366'],
            'tanpa_keterangan' => ['required', 'integer', 'min:0', 'max:366'],
            'wali_kelas_nama' => ['nullable', 'string', 'max:255'],
            'wali_kelas_nip' => ['nullable', 'string', 'max:60'],
            'kota_rapor' => ['nullable', 'string', 'max:80'],
            'tanggal_rapor' => ['nullable', 'date'],
            'kepala_sekolah_nama' => ['nullable', 'string', 'max:255'],
            'kepala_sekolah_nip' => ['nullable', 'string', 'max:60'],
            'footer_right_text' => ['nullable', 'string', 'max:150'],
        ]);

        $siswa->loadMissing('penempatan');
        $validated['prakerin_penempatan_id'] = $siswa->penempatan?->id;
        $validated['updated_by'] = Auth::id();

        PrakerinRapor::updateOrCreate(
            ['master_siswa_id' => $siswa->id],
            $validated
        );

        if ($request->input('submit_action') === 'save_and_next' && $request->filled('next_siswa_id')) {
            return redirect()
                ->route('hubin.rapor-pkl.edit', (int) $request->input('next_siswa_id'))
                ->with('success', "Rapor PKL {$siswa->nama_lengkap} berhasil disimpan. Lanjut ke siswa berikutnya.");
        }

        return back()->with('success', "Rapor PKL {$siswa->nama_lengkap} berhasil disimpan.");
    }

    /**
     * Sinkron ulang metadata penempatan PKL, pembimbing, wali kelas, kepsek, dan absensi dari SISFO.
     */
    public function syncMetadata(MasterSiswa $siswa)
    {
        $tahunAktif = TahunPelajaran::where('is_active', true)->first()
            ?? TahunPelajaran::orderByDesc('tahun')->first();

        $freshDefaults = $this->buildDefaultPayload($siswa, $tahunAktif);
        $rapor = PrakerinRapor::where('master_siswa_id', $siswa->id)->first();

        if ($rapor) {
            // Pertahankan nilai items & catatan yang sudah diinput, perbarui metadata & absensi
            unset($freshDefaults['items'], $freshDefaults['catatan']);
            $rapor->update($freshDefaults + ['updated_by' => Auth::id()]);
        } else {
            PrakerinRapor::create($freshDefaults + ['master_siswa_id' => $siswa->id]);
        }

        return back()->with('success', 'Data penempatan PKL, pembimbing, wali kelas, kepala sekolah, dan rekap ketidakhadiran berhasil disinkronkan dari SISFO.');
    }

    /**
     * Terapkan pengaturan seragam (Tahun Ajaran, Kota, Tanggal Rapor, Kepala Sekolah, Footer) ke rapor yang ada.
     */
    public function applyBulkMeta(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran' => ['required', 'string', 'max:30'],
            'kota_rapor' => ['required', 'string', 'max:80'],
            'tanggal_rapor' => ['required', 'date'],
            'kepala_sekolah_nama' => ['required', 'string', 'max:255'],
            'kepala_sekolah_nip' => ['nullable', 'string', 'max:60'],
            'footer_right_text' => ['nullable', 'string', 'max:150'],
            'target_kelas' => ['nullable', 'string', 'max:50'],
        ]);

        $query = PrakerinRapor::query();
        if (!empty($validated['target_kelas'])) {
            $query->where('kelas', $validated['target_kelas']);
        }

        $updated = $query->update([
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'kota_rapor' => $validated['kota_rapor'],
            'tanggal_rapor' => $validated['tanggal_rapor'],
            'kepala_sekolah_nama' => $validated['kepala_sekolah_nama'],
            'kepala_sekolah_nip' => $validated['kepala_sekolah_nip'],
            'footer_right_text' => $validated['footer_right_text'] ?: PrakerinRapor::DEFAULT_FOOTER_RIGHT,
            'updated_by' => Auth::id(),
        ]);

        $scopeText = !empty($validated['target_kelas'])
            ? "kelas {$validated['target_kelas']} ({$updated} rapor)"
            : "seluruh rapor PKL tersimpan ({$updated} rapor)";

        return back()->with('success', "Pengaturan tanggal, tahun ajaran, dan penandatangan berhasil diseragamkan ke {$scopeText}.");
    }

    /**
     * Cetak / unduh PDF A4 Rapor PKL satuan siswa.
     */
    public function pdf(Request $request, MasterSiswa $siswa)
    {
        $tahunAktif = TahunPelajaran::where('is_active', true)->first()
            ?? TahunPelajaran::orderByDesc('tahun')->first();

        $rapor = $this->getOrBuildRapor($siswa, $tahunAktif);
        $schoolName = $this->resolveSchoolName();

        $pdf = Pdf::loadView('pdf.rapor-pkl', [
            'pages' => [
                ['siswa' => $siswa, 'rapor' => $rapor],
            ],
            'schoolName' => $schoolName,
        ])->setPaper('a4', 'portrait');

        $cleanName = 'Rapor_PKL_' . ($rapor->kelas ? str($rapor->kelas)->slug('_') . '_' : '') . str($siswa->nama_lengkap)->slug('_') . '.pdf';

        return $request->boolean('download')
            ? $pdf->download($cleanName)
            : $pdf->stream($cleanName);
    }

    /**
     * Cetak / unduh PDF A4 Rapor PKL gabungan (berdasarkan siswa terpilih, kelas, atau rombel PKL).
     */
    public function bulkPdf(Request $request)
    {
        $tahunAktif = TahunPelajaran::where('is_active', true)->first()
            ?? TahunPelajaran::orderByDesc('tahun')->first();

        $query = $this->basePklStudentsQuery($tahunAktif);

        if ($request->filled('siswa_ids')) {
            $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) $request->siswa_ids)))));
            $query->whereIn('id', $ids);
        } elseif ($request->filled('kelas')) {
            $kelas = trim((string) $request->kelas);
            $query->whereHas('rombels.kelas', fn ($q) => $q->where('nama_kelas', $kelas));
        } elseif ($request->filled('prakerin_rombel_id')) {
            $query->whereHas('penempatan', fn ($q) => $q->where('prakerin_rombel_id', $request->prakerin_rombel_id));
        } else {
            return back()->withErrors(['Pilih kelas, rombel PKL, atau centang siswa yang ingin dicetak rapornya.']);
        }

        $students = $query->orderBy('nama_lengkap')->get();
        if ($students->isEmpty()) {
            return back()->withErrors(['Tidak ada data siswa PKL yang ditemukan untuk dicetak.']);
        }

        $pages = $students->map(function (MasterSiswa $s) use ($tahunAktif) {
            return [
                'siswa' => $s,
                'rapor' => $this->getOrBuildRapor($s, $tahunAktif),
            ];
        })->all();

        $pdf = Pdf::loadView('pdf.rapor-pkl', [
            'pages' => $pages,
            'schoolName' => $this->resolveSchoolName(),
        ])->setPaper('a4', 'portrait');

        $label = $request->filled('kelas')
            ? str($request->kelas)->slug('_')
            : 'Gabungan_' . count($pages) . '_Siswa';

        $fileName = "Rapor_PKL_{$label}_" . now()->format('Ymd_Hi') . '.pdf';

        return $request->boolean('download')
            ? $pdf->download($fileName)
            : $pdf->stream($fileName);
    }

    private function getOrBuildRapor(MasterSiswa $siswa, ?TahunPelajaran $tahunAktif): PrakerinRapor
    {
        $existing = PrakerinRapor::where('master_siswa_id', $siswa->id)->first();
        if ($existing) {
            if (empty($existing->items)) {
                $existing->items = PrakerinRapor::defaultItems();
            }
            return $existing;
        }

        return PrakerinRapor::create(
            ['master_siswa_id' => $siswa->id] + $this->buildDefaultPayload($siswa, $tahunAktif)
        );
    }

    private function buildDefaultPayload(MasterSiswa $siswa, ?TahunPelajaran $tahunAktif): array
    {
        $siswa->loadMissing([
            'dapodik',
            'penempatan.industri',
            'penempatan.rombelPkl.pembimbingInternal.guru',
            'penempatan.rombelPkl.pembimbingExternal',
            'penempatan.guruPembimbing',
            'rombels' => function ($q) use ($tahunAktif) {
                if ($tahunAktif) {
                    $q->where('tahun_pelajaran_id', $tahunAktif->id);
                }
                $q->with(['kelas', 'waliKelas.masterGuru.dapodikGuru']);
            },
        ]);

        $rombelAkademik = $siswa->rombels->sortByDesc('id')->first()
            ?? $siswa->rombels()->with(['kelas', 'waliKelas.masterGuru.dapodikGuru'])->orderByDesc('id')->first();

        $kelasNama = $rombelAkademik?->kelas?->nama_kelas ?? $siswa->dapodik?->rombel_saat_ini ?? 'XII';
        $keahlian = PrakerinRapor::inferKeahlian($kelasNama);

        $penempatan = $siswa->penempatan;
        $rombelPkl = $penempatan?->rombelPkl;
        $globalPkl = PrakerinSetting::first();

        $tglMulai = $penempatan?->tanggal_mulai
            ?? ($rombelPkl?->gunakan_periode_kustom ? $rombelPkl->tanggal_mulai : null)
            ?? $globalPkl?->tanggal_mulai;

        $tglSelesai = $penempatan?->tanggal_selesai
            ?? ($rombelPkl?->gunakan_periode_kustom ? $rombelPkl->tanggal_selesai : null)
            ?? $globalPkl?->tanggal_selesai;

        $instruktur = $rombelPkl?->pembimbingExternal?->nama
            ?? ($penempatan?->nama_pembimbing_industri && $penempatan->nama_pembimbing_industri !== '-' ? $penempatan->nama_pembimbing_industri : null)
            ?? $penempatan?->industri?->nama_pic;

        $pembimbing = $rombelPkl?->pembimbingInternal?->nama
            ?? $penempatan?->guruPembimbing?->nama_lengkap;

        $waliUser = $rombelAkademik?->waliKelas;
        $waliNama = $waliUser?->masterGuru?->nama_lengkap ?? $waliUser?->name;
        $waliNip = $waliUser?->nip
            ?? $waliUser?->masterGuru?->dapodikGuru?->nip
            ?? $waliUser?->masterGuru?->nuptk;

        // Rekap ketidakhadiran dari PrakerinAbsensi jika ada
        $sakit = 0;
        $izin = 0;
        $alfa = 0;
        if ($penempatan) {
            $absensiCounts = PrakerinAbsensi::where('prakerin_penempatan_id', $penempatan->id)
                ->selectRaw('LOWER(status) as st, COUNT(*) as total')
                ->groupBy('st')
                ->pluck('total', 'st');

            $sakit = (int) ($absensiCounts['sakit'] ?? 0);
            $izin = (int) (($absensiCounts['izin'] ?? 0) + ($absensiCounts['ijin'] ?? 0));
            $alfa = (int) (($absensiCounts['alfa'] ?? 0) + ($absensiCounts['alpha'] ?? 0) + ($absensiCounts['tanpa_keterangan'] ?? 0));
        }

        $schoolMeta = $this->resolveDefaultSchoolMeta($tahunAktif, $tglSelesai);

        return [
            'prakerin_penempatan_id' => $penempatan?->id,
            'tahun_ajaran' => $schoolMeta['tahun_ajaran'],
            'nisn' => $siswa->dapodik?->nisn,
            'kelas' => $kelasNama,
            'program_keahlian' => $keahlian['program'],
            'konsentrasi_keahlian' => $keahlian['konsentrasi'],
            'tempat_pkl' => $penempatan?->industri?->nama_industri,
            'tanggal_mulai' => $tglMulai?->format('Y-m-d'),
            'tanggal_selesai' => $tglSelesai?->format('Y-m-d'),
            'nama_instruktur' => $instruktur,
            'nama_pembimbing' => $pembimbing,
            'items' => PrakerinRapor::defaultItems(),
            'catatan' => PrakerinRapor::DEFAULT_CATATAN,
            'sakit' => $sakit,
            'izin' => $izin,
            'tanpa_keterangan' => $alfa,
            'wali_kelas_nama' => $waliNama,
            'wali_kelas_nip' => $waliNip,
            'kota_rapor' => $schoolMeta['kota_rapor'],
            'tanggal_rapor' => $schoolMeta['tanggal_rapor'],
            'kepala_sekolah_nama' => $schoolMeta['kepala_sekolah_nama'],
            'kepala_sekolah_nip' => $schoolMeta['kepala_sekolah_nip'],
            'footer_right_text' => $schoolMeta['footer_right_text'],
            'updated_by' => Auth::id(),
        ];
    }

    private function resolveDefaultSchoolMeta(?TahunPelajaran $tahunAktif, $defaultDate = null): array
    {
        $appSetting = AppSetting::first();
        $config = TranscriptConfig::first();
        $kepsek = AppSetting::resolveKepalaSekolah();

        $rawKepsekNama = $kepsek?->masterGuru?->nama_lengkap
            ?? $kepsek?->name
            ?? $config?->principal_name
            ?? 'Kepala Sekolah';

        $kepsekNama = AppSetting::formatKepalaSekolahName($rawKepsekNama, $appSetting?->principal_title);
        $kepsekNip = $kepsek?->nip
            ?? $kepsek?->masterGuru?->dapodikGuru?->nip
            ?? $kepsek?->masterGuru?->nuptk
            ?? $config?->principal_nip
            ?? '';

        $kota = trim((string) ($appSetting?->kartu_akses_kota ?? '')) ?: 'Pringsewu';

        $latestRapor = PrakerinRapor::latest('updated_at')->first();

        return [
            'tahun_ajaran' => $latestRapor?->tahun_ajaran ?: ($tahunAktif?->tahun ?: now()->format('Y') . '/' . (now()->year + 1)),
            'kota_rapor' => $latestRapor?->kota_rapor ?: $kota,
            'tanggal_rapor' => $latestRapor?->tanggal_rapor?->format('Y-m-d')
                ?: ($defaultDate ? \Carbon\Carbon::parse($defaultDate)->format('Y-m-d') : now()->format('Y-m-d')),
            'kepala_sekolah_nama' => $latestRapor?->kepala_sekolah_nama ?: $kepsekNama,
            'kepala_sekolah_nip' => $latestRapor?->kepala_sekolah_nip ?: $kepsekNip,
            'footer_right_text' => $latestRapor?->footer_right_text ?: PrakerinRapor::DEFAULT_FOOTER_RIGHT,
        ];
    }

    private function resolveSchoolName(): string
    {
        $config = TranscriptConfig::first();
        $appSetting = AppSetting::first();

        return $config?->school_name ?: ($appSetting?->school_name ?: 'SMK TELKOM LAMPUNG');
    }
}
