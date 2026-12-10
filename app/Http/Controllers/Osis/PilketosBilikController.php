<?php

namespace App\Http\Controllers\Osis;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\PilketosBilik;
use App\Models\PilketosDpt;
use App\Models\PilketosPeriode;
use App\Models\PilketosVote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
                        'kelas' => (string) $kelas,
                        'total' => $items->count(),
                        'sudah' => $items->where('status_memilih', 'sudah_memilih')->count(),
                        'belum_count' => $belum->count(),
                        'belum_list' => $belum->all(),
                    ];
                })
                ->values();
        }

        return view('pages.osis.pilketos.bilik', compact(
            'biliks',
            'activePeriode',
            'votesByBilik',
            'nextNumber',
            'onlineVoteCount',
            'kelasBroadcastData'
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
            'kelas' => 'required|string|max:100',
        ]);

        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return redirect()->route('osis.pilketos.bilik.index')
                ->withErrors(['Periode Pilketos aktif belum ditemukan.']);
        }

        $kelas = trim($validated['kelas']);
        $appSetting = AppSetting::first();

        $allInClass = PilketosDpt::where('pilketos_periode_id', $periode->id)
            ->where('tipe_pemilih', 'siswa')
            ->where('kelas', $kelas)
            ->orderBy('nama_pemilih')
            ->get();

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
}
