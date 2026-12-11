<?php

namespace App\Http\Controllers\Osis;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\PilketosBilik;
use App\Models\PilketosDpt;
use App\Models\PilketosPeriode;
use App\Models\PilketosVote;
use App\Models\TranscriptConfig;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PilketosBilikController extends Controller
{
    public function index(): View
    {
        $biliks = PilketosBilik::orderBy('urutan')->orderBy('id')->get();
        $activePeriode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();

        $votesByBilik = collect();
        if ($activePeriode) {
            $votesByBilik = PilketosVote::where('pilketos_periode_id', $activePeriode->id)
                ->selectRaw('bilik_id, COUNT(*) as total')
                ->groupBy('bilik_id')
                ->pluck('total', 'bilik_id');
        }

        $nextNumber = PilketosBilik::nextUrutan();
        $onlineVoteCount = (int) ($votesByBilik->get('Bilik Online', 0));

        if ($activePeriode && empty($activePeriode->online_access_code)) {
            $activePeriode->update([
                'online_access_code' => PilketosPeriode::generateOnlineAccessCode(),
            ]);
        }

        $kelasBroadcastData = collect();
        $staffBroadcastData = collect();
        if ($activePeriode) {
            $allSiswaDpt = PilketosDpt::where('pilketos_periode_id', $activePeriode->id)
                ->where('tipe_pemilih', 'siswa')
                ->orderBy('kelas')
                ->orderBy('nama_pemilih')
                ->get(['id', 'kelas', 'nama_pemilih', 'nis', 'status_memilih']);

            $kelasBroadcastData = $allSiswaDpt
                ->groupBy(fn ($d) => $d->kelas ?: 'Umum')
                ->map(function ($items, $kelas) {
                    $belum = $items
                        ->where('status_memilih', '!=', 'sudah_memilih')
                        ->values()
                        ->map(fn ($s) => [
                            'nama' => $s->nama_pemilih,
                            'nis' => (string) $s->nis,
                        ]);

                    return [
                        'type' => 'siswa',
                        'group' => null,
                        'kelas' => (string) $kelas,
                        'label' => (string) $kelas,
                        'total' => $items->count(),
                        'sudah' => $items->where('status_memilih', 'sudah_memilih')->count(),
                        'belum_count' => $belum->count(),
                        'belum_list' => $belum->all(),
                    ];
                })
                ->values();

            $allStaffDpt = $this->excludeKepalaSekolah(
                PilketosDpt::with(['masterGuru.user.roles', 'masterGuru.dapodikGuru'])
                    ->where('pilketos_periode_id', $activePeriode->id)
                    ->whereIn('tipe_pemilih', ['guru', 'pegawai'])
                    ->orderBy('tipe_pemilih')
                    ->orderBy('nama_pemilih')
                    ->get(['id', 'master_guru_id', 'tipe_pemilih', 'kelas', 'nama_pemilih', 'nis', 'status_memilih'])
            );

            $buildStaffEntry = function (string $group, string $label, $items) {
                $belum = $items
                    ->where('status_memilih', '!=', 'sudah_memilih')
                    ->values()
                    ->map(fn ($s) => [
                        'nama' => $s->nama_pemilih,
                        'nis' => (string) $s->nis,
                    ]);

                return [
                    'type' => 'staff',
                    'group' => $group,
                    'kelas' => $label,
                    'label' => $label,
                    'total' => $items->count(),
                    'sudah' => $items->where('status_memilih', 'sudah_memilih')->count(),
                    'belum_count' => $belum->count(),
                    'belum_list' => $belum->all(),
                ];
            };

            if ($allStaffDpt->isNotEmpty()) {
                $staffBroadcastData->push($buildStaffEntry('guru_pegawai', 'Guru & Pegawai (Semua)', $allStaffDpt));

                $onlyGuru = $allStaffDpt->where('tipe_pemilih', 'guru');
                if ($onlyGuru->isNotEmpty()) {
                    $staffBroadcastData->push($buildStaffEntry('guru', 'Guru', $onlyGuru));
                }

                $onlyPegawai = $allStaffDpt->where('tipe_pemilih', 'pegawai');
                if ($onlyPegawai->isNotEmpty()) {
                    $staffBroadcastData->push($buildStaffEntry('pegawai', 'Pegawai', $onlyPegawai));
                }
            }
        }

        return view('pages.osis.pilketos.bilik', compact(
            'biliks',
            'activePeriode',
            'votesByBilik',
            'nextNumber',
            'onlineVoteCount',
            'kelasBroadcastData',
            'staffBroadcastData'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $nextUrutan = PilketosBilik::nextUrutan();

        $validated = $request->validate([
            'nama_bilik' => 'nullable|string|max:60',
            'kode_registrasi' => 'nullable|string|max:32|unique:pilketos_biliks,kode_registrasi',
        ], [
            'kode_registrasi.unique' => 'Kode registrasi sudah digunakan oleh bilik lain.',
        ]);

        $namaBilik = trim((string) ($validated['nama_bilik'] ?? ''));
        if ($namaBilik === '') {
            $namaBilik = 'Bilik ' . $nextUrutan;
        }

        $kode = strtoupper(trim((string) ($validated['kode_registrasi'] ?? '')));
        if ($kode === '') {
            $kode = PilketosBilik::generateUniqueCode();
        }

        PilketosBilik::create([
            'nama_bilik' => $namaBilik,
            'urutan' => $nextUrutan,
            'kode_registrasi' => $kode,
            'is_registered' => false,
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "Bilik \"{$namaBilik}\" berhasil ditambahkan dengan kode registrasi {$kode}.");
    }

    public function generateBatch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1|max:20',
        ]);

        $start = PilketosBilik::nextUrutan();
        $jumlah = (int) $validated['jumlah'];

        for ($i = 0; $i < $jumlah; $i++) {
            $no = $start + $i;
            PilketosBilik::create([
                'nama_bilik' => 'Bilik ' . $no,
                'urutan' => $no,
                'kode_registrasi' => PilketosBilik::generateUniqueCode(),
                'is_registered' => false,
                'is_active' => true,
                'created_by' => Auth::id(),
            ]);
        }

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "{$jumlah} bilik suara baru berhasil dibuat secara otomatis.");
    }

    public function revoke(PilketosBilik $bilik): RedirectResponse
    {
        $bilik->update([
            'is_active' => false,
            'is_registered' => false,
            'device_token' => null,
            'registered_at' => null,
            'last_seen_at' => null,
            'registered_ip' => null,
            'user_agent' => null,
        ]);

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "Akses {$bilik->nama_bilik} berhasil dicabut. Perangkat terkait tidak lagi dapat mengakses bilik suara.");
    }

    public function activate(PilketosBilik $bilik): RedirectResponse
    {
        $bilik->update([
            'is_active' => true,
        ]);

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "Kode registrasi {$bilik->nama_bilik} ({$bilik->kode_registrasi}) diaktifkan kembali.");
    }

    public function resetDevice(PilketosBilik $bilik): RedirectResponse
    {
        $newCode = PilketosBilik::generateUniqueCode();
        $bilik->update([
            'kode_registrasi' => $newCode,
            'device_token' => null,
            'is_registered' => false,
            'is_active' => true,
            'registered_at' => null,
            'last_seen_at' => null,
            'registered_ip' => null,
            'user_agent' => null,
        ]);

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "Perangkat {$bilik->nama_bilik} berhasil di-reset. Kode registrasi baru: {$newCode}");
    }

    public function destroy(PilketosBilik $bilik): RedirectResponse
    {
        $nama = $bilik->nama_bilik;
        $bilik->delete();

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "{$nama} berhasil dihapus.");
    }

    public function toggleOnlineVoting(): RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return redirect()->route('osis.pilketos.bilik.index')
                ->withErrors(['Periode Pilketos aktif belum ditemukan.']);
        }

        $nextState = !$periode->online_voting_enabled;
        $code = $periode->online_access_code ?: PilketosPeriode::generateOnlineAccessCode();

        $periode->update([
            'online_voting_enabled' => $nextState,
            'online_access_code' => $code,
        ]);

        $statusLabel = $nextState ? 'DIBUKA' : 'DITUTUP';

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "Bilik Online berhasil {$statusLabel}. Kode Akses: {$code}");
    }

    public function regenerateOnlineCode(): RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return redirect()->route('osis.pilketos.bilik.index')
                ->withErrors(['Periode Pilketos aktif belum ditemukan.']);
        }

        $newCode = PilketosPeriode::generateOnlineAccessCode();
        $periode->update(['online_access_code' => $newCode]);

        return redirect()->route('osis.pilketos.bilik.index')
            ->with('success', "Kode Akses Bilik Online berhasil diperbarui menjadi: {$newCode}");
    }

    public function downloadUnvotedPdf(Request $request): Response|RedirectResponse
    {
        $validated = $request->validate([
            'kelas' => 'nullable|string|max:100',
            'group' => 'nullable|in:guru_pegawai,guru,pegawai',
        ]);

        if (empty($validated['kelas']) && empty($validated['group'])) {
            return redirect()->route('osis.pilketos.bilik.index')
                ->withErrors(['Pilih kelas atau kelompok Guru/Pegawai terlebih dahulu.']);
        }

        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return redirect()->route('osis.pilketos.bilik.index')
                ->withErrors(['Periode Pilketos aktif belum ditemukan.']);
        }

        $appSetting = AppSetting::first();
        $group = $validated['group'] ?? null;
        $isStaff = $group !== null;

        if ($isStaff) {
            $types = match ($group) {
                'guru' => ['guru'],
                'pegawai' => ['pegawai'],
                default => ['guru', 'pegawai'],
            };

            $kelas = match ($group) {
                'guru' => 'Guru',
                'pegawai' => 'Pegawai',
                default => 'Guru & Pegawai',
            };

            $allInClass = $this->excludeKepalaSekolah(
                PilketosDpt::with(['masterGuru.user.roles', 'masterGuru.dapodikGuru'])
                    ->where('pilketos_periode_id', $periode->id)
                    ->whereIn('tipe_pemilih', $types)
                    ->orderBy('tipe_pemilih')
                    ->orderBy('nama_pemilih')
                    ->get()
            );
        } else {
            $kelas = trim((string) $validated['kelas']);
            $allInClass = PilketosDpt::where('pilketos_periode_id', $periode->id)
                ->where('tipe_pemilih', 'siswa')
                ->where('kelas', $kelas)
                ->orderBy('nama_pemilih')
                ->get();
        }

        $unvotedStudents = $allInClass
            ->where('status_memilih', '!=', 'sudah_memilih')
            ->values();

        $totalSiswa = $allInClass->count();
        $sudahCount = $allInClass->where('status_memilih', 'sudah_memilih')->count();
        $belumCount = $unvotedStudents->count();

        $pdf = Pdf::loadView('pages.osis.pilketos.bilik-online-unvoted-pdf', [
            'appSetting' => $appSetting,
            'periode' => $periode,
            'kelas' => $kelas,
            'isStaff' => $isStaff,
            'unvotedStudents' => $unvotedStudents,
            'totalSiswa' => $totalSiswa,
            'sudahCount' => $sudahCount,
            'belumCount' => $belumCount,
            'onlineUrl' => route('pilketos.online'),
            'onlineCode' => $periode->online_access_code ?: '-',
        ])->setPaper('a4', 'portrait');

        $slugKelas = Str::slug($kelas, '_');
        $fileName = "Daftar_Belum_Memilih_{$slugKelas}_" . now()->format('Ymd_Hi') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Kecualikan Kepala Sekolah dari daftar broadcast/PDF belum memilih Guru & Pegawai.
     */
    private function excludeKepalaSekolah(Collection $items): Collection
    {
        $resolvedPrincipalId = AppSetting::resolveKepalaSekolah()?->id;
        $transcriptConfig = TranscriptConfig::first();
        $principalName = Str::lower(trim((string) ($transcriptConfig?->principal_name ?? '')));
        $principalNip = trim((string) ($transcriptConfig?->principal_nip ?? ''));

        return $items->reject(function (PilketosDpt $dpt) use ($resolvedPrincipalId, $principalName, $principalNip) {
            $user = $dpt->masterGuru?->user;
            if ($resolvedPrincipalId && $user && (int) $user->id === (int) $resolvedPrincipalId) {
                return true;
            }

            if ($user) {
                $roleNames = $user->roles->pluck('name');
                if ($roleNames->contains('Kepala Sekolah') && !$roleNames->contains('Super Admin') && !$roleNames->contains('IT')) {
                    return true;
                }
            }

            $dapodik = $dpt->masterGuru?->dapodikGuru;
            if ($dapodik) {
                $jenisPtk = Str::lower((string) ($dapodik->jenis_ptk ?? ''));
                $tugasTambahan = Str::lower((string) ($dapodik->tugas_tambahan ?? ''));
                if (str_contains($jenisPtk, 'kepala sekolah') || str_contains($tugasTambahan, 'kepala sekolah')) {
                    return true;
                }
            }

            if ($principalName !== '' && Str::lower(trim((string) $dpt->nama_pemilih)) === $principalName) {
                return true;
            }

            if ($principalNip !== '' && trim((string) $dpt->nis) === $principalNip) {
                return true;
            }

            return false;
        })->values();
    }
}
