<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\PilketosDpt;
use App\Models\PilketosPeriode;
use App\Models\Rombel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PilketosMonitoringController extends Controller
{
    /**
     * Ambil daftar rombel aktif milik Wali Kelas yang sedang login.
     */
    private function getWaliRombels(): Collection
    {
        return Rombel::with('kelas')
            ->where('wali_kelas_id', Auth::id())
            ->whereHas('tahunPelajaran', fn ($q) => $q->where('is_active', true))
            ->get();
    }

    /**
     * Ambil data DPT siswa milik satu rombel/kelas binaan wali kelas.
     */
    private function getVotersForRombel(PilketosPeriode $periode, Rombel $rombel): Collection
    {
        $kelasNama = $rombel->kelas?->nama_kelas;
        $siswaIds = DB::table('rombel_siswa')
            ->where('rombel_id', $rombel->id)
            ->pluck('master_siswa_id');

        return PilketosDpt::where('pilketos_periode_id', $periode->id)
            ->where('tipe_pemilih', 'siswa')
            ->where(function ($q) use ($kelasNama, $siswaIds) {
                if ($siswaIds->isNotEmpty()) {
                    $q->whereIn('master_siswa_id', $siswaIds);
                }
                if ($kelasNama) {
                    if ($siswaIds->isNotEmpty()) {
                        $q->orWhere('kelas', $kelasNama);
                    } else {
                        $q->where('kelas', $kelasNama);
                    }
                }
            })
            ->orderByRaw("CASE WHEN status_memilih = 'sudah_memilih' THEN 1 ELSE 0 END ASC")
            ->orderBy('nama_pemilih')
            ->get();
    }

    public function index(Request $request): View
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        $rombels = $this->getWaliRombels();

        $selectedRombel = null;
        if ($rombels->isNotEmpty()) {
            $requestedId = (int) $request->query('rombel_id', 0);
            $selectedRombel = $rombels->firstWhere('id', $requestedId) ?? $rombels->first();
        }

        $voters = collect();
        $unvotedStudents = collect();
        $totalSiswa = 0;
        $sudahCount = 0;
        $belumCount = 0;
        $onlineCount = 0;
        $turnout = 0.0;
        $kelasNama = $selectedRombel?->kelas?->nama_kelas ?? null;

        if ($periode && $selectedRombel) {
            $voters = $this->getVotersForRombel($periode, $selectedRombel);
            $totalSiswa = $voters->count();
            $sudahCount = $voters->where('status_memilih', 'sudah_memilih')->count();
            $unvotedStudents = $voters->where('status_memilih', '!=', 'sudah_memilih')->values();
            $belumCount = $unvotedStudents->count();
            $onlineCount = $voters->where('status_memilih', 'sudah_memilih')->where('bilik_id', 'Bilik Online')->count();
            $turnout = $totalSiswa > 0 ? round(($sudahCount / $totalSiswa) * 100, 1) : 0.0;
        }

        $onlineUrl = route('pilketos.online');
        $onlineCode = $periode?->online_access_code ?: '-';
        $onlineOpen = (bool) ($periode?->online_voting_enabled ?? false);

        $waMessage = '';
        if ($kelasNama && $unvotedStudents->isNotEmpty()) {
            $lines = $unvotedStudents->values()->map(function ($s, $idx) {
                return ($idx + 1) . ". Nama : {$s->nama_pemilih} | NIS : {$s->nis}";
            })->implode("\n");

            $waMessage = "Assalamu'alaikum Wr. Wb.\n"
                . "Yth. Siswa/i *Kelas {$kelasNama}*,\n\n"
                . "Bagi siswa/i *Kelas {$kelasNama}* di bawah ini yang belum melakukan pemilihan Ketua & Wakil Ketua OSIS di sekolah, silakan segera melakukan *Voting Online Mandiri* melalui link berikut:\n\n"
                . "🔗 Link: {$onlineUrl}\n"
                . "🔑 Kode Akses: *{$onlineCode}*\n\n"
                . "Data yang perlu disiapkan:\n"
                . "1. Kode Akses di atas\n"
                . "2. NIS masing-masing (tertera pada daftar di bawah)\n\n"
                . "*Daftar Siswa Belum Memilih (Kelas {$kelasNama}):*\n"
                . "{$lines}\n\n"
                . "_Catatan: Hanya berlaku 1x pilih bagi yang belum memilih di bilik sekolah._";
        }

        return view('pages.wali-kelas.pilketos.index', compact(
            'periode',
            'rombels',
            'selectedRombel',
            'kelasNama',
            'voters',
            'unvotedStudents',
            'totalSiswa',
            'sudahCount',
            'belumCount',
            'onlineCount',
            'turnout',
            'onlineUrl',
            'onlineCode',
            'onlineOpen',
            'waMessage'
        ));
    }

    public function downloadUnvotedPdf(Request $request): Response|RedirectResponse
    {
        $periode = PilketosPeriode::active() ?? PilketosPeriode::latest()->first();
        if (!$periode) {
            return back()->with('error', 'Periode Pilketos aktif belum ditemukan.');
        }

        $rombels = $this->getWaliRombels();
        if ($rombels->isEmpty()) {
            abort(403, 'Anda tidak terdaftar sebagai wali kelas pada Tahun Pelajaran aktif.');
        }

        $requestedId = (int) $request->query('rombel_id', 0);
        $selectedRombel = $requestedId > 0
            ? $rombels->firstWhere('id', $requestedId)
            : $rombels->first();

        if (!$selectedRombel) {
            abort(403, 'Anda tidak memiliki akses ke kelas tersebut.');
        }

        $kelasNama = $selectedRombel->kelas?->nama_kelas ?? 'Kelas Binaan';
        $voters = $this->getVotersForRombel($periode, $selectedRombel);
        $unvotedStudents = $voters->where('status_memilih', '!=', 'sudah_memilih')->values();

        $appSetting = AppSetting::first();

        $pdf = Pdf::loadView('pages.osis.pilketos.bilik-online-unvoted-pdf', [
            'appSetting' => $appSetting,
            'periode' => $periode,
            'kelas' => $kelasNama,
            'unvotedStudents' => $unvotedStudents,
            'totalSiswa' => $voters->count(),
            'sudahCount' => $voters->where('status_memilih', 'sudah_memilih')->count(),
            'belumCount' => $unvotedStudents->count(),
            'onlineUrl' => route('pilketos.online'),
            'onlineCode' => $periode->online_access_code ?: '-',
        ])->setPaper('a4', 'portrait');

        $slugKelas = Str::slug($kelasNama, '_');
        $fileName = "Daftar_Belum_Memilih_{$slugKelas}_" . now()->format('Ymd_Hi') . '.pdf';

        return $pdf->download($fileName);
    }
}
