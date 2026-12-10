<?php

namespace App\Http\Controllers\Osis;

use App\Exports\PilketosDptRekapExport;
use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\MasterGuru;
use App\Models\MasterSiswa;
use App\Models\PilketosDpt;
use App\Models\PilketosPeriode;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PilketosDptController extends Controller
{
    public function index(Request $request): View
    {
        $appSetting = AppSetting::first();
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();

        $query = PilketosDpt::query();

        if ($periode) {
            $query->where('pilketos_periode_id', $periode->id);
        }

        if ($request->filled('status')) {
            $query->where('status_memilih', $request->status);
        }

        if ($request->filled('ids')) {
            $ids = is_array($request->ids)
                ? $request->ids
                : explode(',', (string) $request->ids);
            $ids = array_values(array_filter(array_map('intval', $ids)));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_pemilih', 'like', "%{$s}%")
                  ->orWhere('nis', 'like', "%{$s}%")
                  ->orWhere('barcode_token', 'like', "%{$s}%");
            });
        }

        $dpts = $query->orderBy('kelas')->orderBy('nama_pemilih')->paginate(20)->withQueryString();

        $kelasList = PilketosDpt::where('pilketos_periode_id', $periode?->id)->distinct()->pluck('kelas');

        $totalDpt = $periode ? $periode->dpts()->count() : 0;
        $totalSudah = $periode ? $periode->dpts()->where('status_memilih', 'sudah_memilih')->count() : 0;
        $totalBelum = $totalDpt - $totalSudah;

        $rombels = Rombel::with('kelas')
            ->whereHas('tahunPelajaran', fn ($q) => $q->where('is_active', true))
            ->get();

        return view('pages.osis.pilketos.dpt.index', compact(
            'appSetting',
            'periode',
            'dpts',
            'kelasList',
            'totalDpt',
            'totalSudah',
            'totalBelum',
            'rombels'
        ));
    }

    /**
     * Generate DPT otomatis dari Master Siswa / Rombel
     */
    public function generateFromSiswa(Request $request): RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return back()->with('error', 'Tidak ada periode pemilihan yang aktif.');
        }

        $request->validate([
            'source' => 'required|in:all,rombel,guru_pegawai,all_voters',
            'rombel_id' => 'nullable|exists:rombels,id',
        ]);

        $selectedRombel = null;
        if ($request->source === 'rombel') {
            $selectedRombel = Rombel::with('kelas')
                ->whereHas('tahunPelajaran', fn ($q) => $q->where('is_active', true))
                ->find($request->rombel_id);

            if (!$selectedRombel) {
                return back()->with('error', 'Pilih rombel yang termasuk dalam Tahun Pelajaran aktif saat ini.');
            }
        }

        $generatedSiswaCount = 0;
        $updatedSiswaKelasCount = 0;
        $generatedGuruCount = 0;

        if (in_array($request->source, ['all', 'rombel', 'all_voters'], true)) {
            $query = MasterSiswa::with(['rombels' => function ($q) {
                $q->whereHas('tahunPelajaran', fn ($tp) => $tp->where('is_active', true))
                  ->with('kelas')
                  ->orderByDesc('rombels.id');
            }])
                ->where('status', 'aktif')
                ->whereHas('rombels.tahunPelajaran', fn ($tp) => $tp->where('is_active', true));

            if ($request->source === 'rombel' && $selectedRombel) {
                $query->whereHas('rombels', function ($q) use ($selectedRombel) {
                    $q->where('rombels.id', $selectedRombel->id);
                });
            }

            $students = $query->get();

            foreach ($students as $siswa) {
                $kelasNama = ($request->source === 'rombel' && $selectedRombel)
                    ? ($selectedRombel->kelas?->nama_kelas ?? 'Umum')
                    : ($siswa->rombels->first()?->kelas?->nama_kelas ?? 'Umum');

                // Cek apakah sudah terdaftar di DPT periode ini
                $existing = PilketosDpt::where('pilketos_periode_id', $periode->id)
                    ->where(function ($q) use ($siswa) {
                        $q->where('master_siswa_id', $siswa->id)
                          ->orWhere(function ($sub) use ($siswa) {
                              $sub->where('tipe_pemilih', 'siswa')
                                  ->where('nis', $siswa->nis);
                          });
                    })
                    ->first();

                if (!$existing) {
                    $token = PilketosDpt::generateUniqueBarcodeToken();

                    PilketosDpt::create([
                        'pilketos_periode_id' => $periode->id,
                        'master_siswa_id' => $siswa->id,
                        'tipe_pemilih' => 'siswa',
                        'nama_pemilih' => $siswa->nama_lengkap,
                        'nis' => $siswa->nis,
                        'nisn' => $siswa->nisn ?? null,
                        'kelas' => $kelasNama,
                        'jenis_kelamin' => $siswa->jenis_kelamin,
                        'barcode_token' => $token,
                        'status_memilih' => 'belum_memilih',
                    ]);

                    $generatedSiswaCount++;
                } elseif ($existing->kelas !== $kelasNama) {
                    $existing->update(['kelas' => $kelasNama]);
                    $updatedSiswaKelasCount++;
                }
            }
        }

        if (in_array($request->source, ['guru_pegawai', 'all_voters'], true)) {
            $gurus = MasterGuru::with('dapodikGuru')
                ->where('is_active', true)
                ->orderBy('nama_lengkap')
                ->get();

            foreach ($gurus as $guru) {
                $exists = PilketosDpt::where('pilketos_periode_id', $periode->id)
                    ->where('master_guru_id', $guru->id)
                    ->exists();

                if (!$exists) {
                    $isPegawai = $guru->employee_category === MasterGuru::CATEGORY_TPA;
                    $identifier = $guru->dapodikGuru?->nip
                        ?? $guru->nuptk
                        ?? $guru->kode_guru
                        ?? ('PEG-' . $guru->id);

                    PilketosDpt::create([
                        'pilketos_periode_id' => $periode->id,
                        'master_guru_id' => $guru->id,
                        'tipe_pemilih' => $isPegawai ? 'pegawai' : 'guru',
                        'nama_pemilih' => $guru->nama_lengkap,
                        'nis' => $identifier,
                        'nisn' => null,
                        'kelas' => $isPegawai ? 'Pegawai' : 'Guru',
                        'jenis_kelamin' => $guru->jenis_kelamin,
                        'barcode_token' => PilketosDpt::generateUniqueBarcodeToken(),
                        'status_memilih' => 'belum_memilih',
                    ]);

                    $generatedGuruCount++;
                }
            }
        }

        $totalGenerated = $generatedSiswaCount + $generatedGuruCount;
        $messageParts = [];
        if ($generatedSiswaCount > 0) {
            $messageParts[] = "{$generatedSiswaCount} siswa aktif";
        }
        if ($generatedGuruCount > 0) {
            $messageParts[] = "{$generatedGuruCount} guru & pegawai";
        }

        if ($totalGenerated > 0 && $updatedSiswaKelasCount > 0) {
            $message = 'Berhasil menambahkan ' . implode(' dan ', $messageParts) . " serta memperbarui kelas untuk {$updatedSiswaKelasCount} siswa di DPT!";
        } elseif ($totalGenerated > 0) {
            $message = 'Berhasil menambahkan ' . implode(' dan ', $messageParts) . ' ke dalam DPT Pemilihan Ketua OSIS!';
        } elseif ($updatedSiswaKelasCount > 0) {
            $message = "Berhasil memperbarui kelas untuk {$updatedSiswaKelasCount} siswa di DPT sesuai rombel Tahun Pelajaran aktif!";
        } else {
            $message = 'Tidak ada pemilih baru yang ditambahkan (semua pemilih yang dipilih sudah terdaftar di DPT).';
        }

        return redirect()->route('osis.pilketos.dpt.index')
            ->with('success', $message);
    }

    /**
     * Export Rekapitulasi & Daftar DPT per Kelas ke Excel (.xlsx)
     */
    public function exportExcel(Request $request): BinaryFileResponse|RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return back()->with('error', 'Periode pemilihan tidak ditemukan.');
        }

        $kelasFilter = $request->filled('kelas') ? trim((string) $request->kelas) : null;
        $periodeSlug = Str::slug($periode->nama_periode ?? 'pilketos', '_');
        $kelasSlug = $kelasFilter ? '_' . Str::slug($kelasFilter, '_') : '';
        $fileName = "Rekap_DPT_Pilketos_{$periodeSlug}{$kelasSlug}_" . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new PilketosDptRekapExport($periode, $kelasFilter), $fileName);
    }

    /**
     * Tampilan Cetak Kartu Pemilih Berbarcode (Code 128)
     */
    public function printCards(Request $request): View
    {
        $appSetting = AppSetting::first();
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();

        $kelasList = PilketosDpt::query()
            ->when($periode, fn ($q) => $q->where('pilketos_periode_id', $periode->id))
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $query = PilketosDpt::query();
        if ($periode) {
            $query->where('pilketos_periode_id', $periode->id);
        }

        if ($request->filled('ids')) {
            $ids = is_array($request->ids)
                ? $request->ids
                : explode(',', (string) $request->ids);
            $ids = array_values(array_filter(array_map('intval', $ids)));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('status')) {
            $query->where('status_memilih', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_pemilih', 'like', "%{$s}%")
                  ->orWhere('nis', 'like', "%{$s}%")
                  ->orWhere('barcode_token', 'like', "%{$s}%");
            });
        }

        $query->orderBy('kelas')->orderBy('nama_pemilih');

        if ($request->filled('limit') && is_numeric($request->limit) && (int) $request->limit > 0) {
            $query->limit((int) $request->limit);
        }

        $voters = $query->get();

        return view('pages.osis.pilketos.dpt.print-cards', compact('appSetting', 'periode', 'voters', 'kelasList'));
    }

    /**
     * Reset Status Pemilih (jika ada kendala di bilik)
     */
    public function resetStatus(PilketosDpt $dpt): RedirectResponse
    {
        $dpt->update([
            'status_memilih' => 'belum_memilih',
            'waktu_memilih' => null,
            'bilik_id' => null,
        ]);

        return back()->with('success', "Status pemilih {$dpt->nama_pemilih} berhasil di-reset ke 'Belum Memilih'.");
    }

    /**
     * Tambah Pemilih Manual (Warga Kantin, Tenaga Kebersihan, Satpam, dll.)
     */
    public function storeManual(Request $request): RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return back()->with('error', 'Periode pemilihan tidak ditemukan. Aktifkan periode terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama_pemilih' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'nis' => 'nullable|string|max:50',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        $identifier = trim((string) ($validated['nis'] ?? ''));
        if ($identifier !== '') {
            $exists = PilketosDpt::where('pilketos_periode_id', $periode->id)
                ->where('nis', $identifier)
                ->exists();

            if ($exists) {
                return back()->with('error', "Nomor identitas {$identifier} sudah terdaftar di DPT periode ini.");
            }
        } else {
            do {
                $identifier = 'UMUM-' . strtoupper(Str::random(6));
            } while (
                PilketosDpt::where('pilketos_periode_id', $periode->id)
                    ->where('nis', $identifier)
                    ->exists()
            );
        }

        $dpt = PilketosDpt::create([
            'pilketos_periode_id' => $periode->id,
            'master_siswa_id' => null,
            'master_guru_id' => null,
            'tipe_pemilih' => 'umum',
            'nama_pemilih' => trim($validated['nama_pemilih']),
            'nis' => $identifier,
            'nisn' => null,
            'kelas' => trim($validated['kelas']),
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'barcode_token' => PilketosDpt::generateUniqueBarcodeToken(),
            'status_memilih' => 'belum_memilih',
        ]);

        return redirect()->route('osis.pilketos.dpt.index')
            ->with('success', "Berhasil menambahkan {$dpt->nama_pemilih} ({$dpt->kelas}) ke DPT dengan token {$dpt->barcode_token}!");
    }

    /**
     * Optimalkan token barcode lama menjadi format 10-digit angka (Code 128C)
     * agar garis barcode lebih tebal & mudah discan pada printer thermal 58mm.
     */
    public function optimizeTokens(): RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return back()->with('error', 'Periode pemilihan tidak ditemukan.');
        }

        $voters = PilketosDpt::where('pilketos_periode_id', $periode->id)
            ->where('status_memilih', 'belum_memilih')
            ->get();

        $updatedCount = 0;
        foreach ($voters as $voter) {
            if (!preg_match('/^\d{10}$/', (string) $voter->barcode_token)) {
                $voter->update([
                    'barcode_token' => PilketosDpt::generateUniqueBarcodeToken(),
                ]);
                $updatedCount++;
            }
        }

        return back()->with('success', $updatedCount > 0
            ? "Berhasil mengoptimalkan {$updatedCount} token barcode ke format pendek 10-digit (Code 128C) untuk printer 58mm!"
            : 'Semua token pemilih yang belum memilih sudah menggunakan format 10-digit optimal.');
    }

    public function destroy(PilketosDpt $dpt): RedirectResponse
    {
        $dpt->delete();

        return back()->with('success', 'Data pemilih berhasil dihapus dari DPT.');
    }
}
