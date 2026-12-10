<?php

namespace App\Http\Controllers\Osis;

use App\Http\Controllers\Controller;
use App\Models\PilketosBilik;
use App\Models\PilketosPeriode;
use App\Models\PilketosVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        return view('pages.osis.pilketos.bilik', compact(
            'biliks',
            'activePeriode',
            'votesByBilik',
            'nextNumber',
            'onlineVoteCount'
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
}
