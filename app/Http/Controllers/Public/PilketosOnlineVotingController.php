<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\PilketosDpt;
use App\Models\PilketosKandidat;
use App\Models\PilketosPeriode;
use App\Models\PilketosVote;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PilketosOnlineVotingController extends Controller
{
    private const BILIK_NAME = 'Bilik Online';

    public function index(): View
    {
        $appSetting = AppSetting::first();
        $pilketos = PilketosPeriode::with(['kandidats' => fn ($q) => $q->orderBy('nomor_urut')])
            ->active() ?? PilketosPeriode::with(['kandidats' => fn ($q) => $q->orderBy('nomor_urut')])->latest()->first();

        $onlineAvailable = $pilketos
            && $pilketos->status === 'voting_berlangsung'
            && (bool) $pilketos->online_voting_enabled;

        $kandidats = $pilketos ? $pilketos->kandidats->map(function ($k) {
            return [
                'id' => $k->id,
                'nomor_urut' => $k->nomor_urut,
                'nama_ketua' => $k->nama_ketua,
                'kelas_ketua' => $k->kelas_ketua,
                'nama_wakil' => $k->nama_wakil,
                'kelas_wakil' => $k->kelas_wakil,
                'tagline' => $k->tagline,
                'visi' => $k->visi,
                'misi' => $k->misi,
                'program_unggulan' => $k->program_unggulan,
                'foto_paslon' => $k->foto_paslon_url,
                'foto_ketua' => $k->foto_ketua_url,
                'foto_wakil' => $k->foto_wakil_url,
            ];
        })->values() : collect();

        return view('public.osis.online-voting', compact(
            'appSetting',
            'pilketos',
            'onlineAvailable',
            'kandidats'
        ));
    }

    public function verify(Request $request): JsonResponse
    {
        $pilketos = PilketosPeriode::with(['kandidats' => fn ($q) => $q->orderBy('nomor_urut')])
            ->active() ?? PilketosPeriode::with(['kandidats' => fn ($q) => $q->orderBy('nomor_urut')])->latest()->first();

        if (!$pilketos || $pilketos->status !== 'voting_berlangsung' || !$pilketos->online_voting_enabled) {
            return response()->json([
                'status' => 'closed',
                'message' => 'Bilik Online saat ini sedang ditutup oleh panitia Pilketos.',
            ], 422);
        }

        $validated = $request->validate([
            'kode_akses' => 'required|string|max:20',
            'nis' => 'required|string|max:50',
            'tanggal_lahir' => 'required|string|max:30',
        ]);

        $nisInput = trim($validated['nis']);
        $kodeInput = strtoupper(trim($validated['kode_akses']));
        $birthOrNisnInput = trim($validated['tanggal_lahir']);

        $rateKey = 'pilketos-online-verify:' . $request->ip() . ':' . strtolower($nisInput);
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $minutes = max(1, (int) ceil($seconds / 60));

            return response()->json([
                'status' => 'rate_limited',
                'message' => "Terlalu banyak percobaan gagal. Silakan tunggu sekitar {$minutes} menit sebelum mencoba kembali.",
            ], 429);
        }

        $expectedCode = strtoupper((string) $pilketos->online_access_code);
        if ($expectedCode === '' || !hash_equals($expectedCode, $kodeInput)) {
            RateLimiter::hit($rateKey, 300);

            return response()->json([
                'status' => 'error',
                'message' => 'Kode Akses Bilik Online tidak sesuai. Periksa kembali kode yang dibagikan wali kelas.',
            ], 422);
        }

        $dpt = PilketosDpt::with('masterSiswa')
            ->where('pilketos_periode_id', $pilketos->id)
            ->where('tipe_pemilih', 'siswa')
            ->where('nis', $nisInput)
            ->first();

        if (!$dpt) {
            RateLimiter::hit($rateKey, 300);

            return response()->json([
                'status' => 'error',
                'message' => 'NIS tidak ditemukan dalam Daftar Pemilih Tetap (DPT) siswa.',
            ], 404);
        }

        if ($dpt->status_memilih === 'sudah_memilih') {
            $via = $dpt->bilik_id ? " melalui {$dpt->bilik_id}" : '';

            return response()->json([
                'status' => 'already_voted',
                'message' => "Hak suara Anda sudah tercatat sebelumnya{$via}. Setiap pemilih hanya dapat memilih 1 kali.",
            ], 403);
        }

        $dbBirth = null;
        if ($dpt->masterSiswa?->tanggal_lahir) {
            try {
                $dbBirth = Carbon::parse($dpt->masterSiswa->tanggal_lahir)->format('Y-m-d');
            } catch (\Throwable $e) {
                $dbBirth = null;
            }
        }

        $dbNisn = trim((string) ($dpt->nisn ?: $dpt->masterSiswa?->nisn));
        $birthMatched = false;

        if ($dbBirth !== null) {
            try {
                $inputDate = Carbon::parse($birthOrNisnInput)->format('Y-m-d');
                $birthMatched = hash_equals($dbBirth, $inputDate);
            } catch (\Throwable $e) {
                $birthMatched = false;
            }
        } elseif ($dbNisn !== '') {
            $birthMatched = hash_equals($dbNisn, $birthOrNisnInput);
        }

        if (!$birthMatched) {
            RateLimiter::hit($rateKey, 300);

            return response()->json([
                'status' => 'error',
                'message' => 'Kombinasi NIS dan Tanggal Lahir tidak cocok. Pastikan format tanggal lahir benar.',
            ], 422);
        }

        RateLimiter::clear($rateKey);

        $sessionToken = Str::random(40);
        session([
            'pilketos_online_voter_id' => $dpt->id,
            'pilketos_online_session_token' => $sessionToken,
            'pilketos_online_expires_at' => now()->addMinutes(15)->timestamp,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Identitas terverifikasi. Silakan pilih pasangan calon Anda.',
            'session_token' => $sessionToken,
            'voter' => [
                'id' => $dpt->id,
                'nama' => $dpt->nama_pemilih,
                'nis' => $dpt->nis,
                'kelas' => $dpt->kelas,
                'foto' => $dpt->masterSiswa?->foto_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($dpt->nama_pemilih) . '&background=0284c7&color=ffffff',
            ],
        ]);
    }

    public function submit(Request $request): JsonResponse
    {
        $request->validate([
            'session_token' => 'required|string',
            'voter_id' => 'required|integer',
            'kandidat_id' => 'required|integer',
        ]);

        $sessionToken = session('pilketos_online_session_token');
        $sessionVoterId = session('pilketos_online_voter_id');
        $expiresAt = (int) session('pilketos_online_expires_at', 0);

        if (
            !$sessionToken
            || !hash_equals((string) $sessionToken, (string) $request->session_token)
            || (int) $sessionVoterId !== (int) $request->voter_id
            || now()->timestamp > $expiresAt
        ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sesi voting online telah kedaluwarsa. Silakan verifikasi ulang identitas Anda.',
            ], 403);
        }

        $pilketos = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$pilketos || $pilketos->status !== 'voting_berlangsung' || !$pilketos->online_voting_enabled) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bilik Online sudah ditutup oleh panitia.',
            ], 422);
        }

        $kandidat = PilketosKandidat::where('pilketos_periode_id', $pilketos->id)
            ->where('id', $request->kandidat_id)
            ->first();

        if (!$kandidat) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kandidat yang dipilih tidak valid.',
            ], 404);
        }

        return DB::transaction(function () use ($request, $pilketos, $kandidat) {
            $dpt = PilketosDpt::where('id', $request->voter_id)
                ->lockForUpdate()
                ->first();

            if (!$dpt || $dpt->status_memilih === 'sudah_memilih') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Suara untuk pemilih ini sudah tercatat sebelumnya.',
                ], 403);
            }

            PilketosVote::create([
                'pilketos_periode_id' => $pilketos->id,
                'pilketos_kandidat_id' => $kandidat->id,
                'bilik_id' => self::BILIK_NAME,
                'voted_at' => now(),
            ]);

            $dpt->update([
                'status_memilih' => 'sudah_memilih',
                'waktu_memilih' => now(),
                'bilik_id' => self::BILIK_NAME,
            ]);

            session()->forget([
                'pilketos_online_voter_id',
                'pilketos_online_session_token',
                'pilketos_online_expires_at',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Suara Anda berhasil dikirim melalui Bilik Online secara sah dan rahasia!',
            ]);
        });
    }
}
