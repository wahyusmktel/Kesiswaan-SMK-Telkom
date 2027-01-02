<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterGuru;
use App\Models\MasterSiswa;
use App\Models\Rombel;
use App\Models\TahunPelajaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalMasterApiController extends Controller
{
    private function authorizeApiKey(Request $request): void
    {
        $expected = (string) config('sso.external_api_key', '');
        $provided = (string) ($request->header('X-API-Key') ?: $request->query('api_key', ''));
        abort_if($expected === '' || ! hash_equals($expected, $provided), 401, 'Unauthorized external API key.');
    }

    public function academicYears(Request $request): JsonResponse
    {
        $this->authorizeApiKey($request);
        $years = TahunPelajaran::orderByDesc('is_active')->orderByDesc('id')->get()->map(fn ($y) => [
            'id' => $y->id,
            'tahun' => $y->tahun,
            'semester' => $y->semester,
            'is_active' => (bool) $y->is_active,
        ]);

        return response()->json([
            'success' => true,
            'active' => $years->firstWhere('is_active', true),
            'data' => $years->values(),
        ]);
    }

    public function rombels(Request $request): JsonResponse
    {
        $this->authorizeApiKey($request);
        $yearId = $request->query('tahun_pelajaran_id');
        if (! $yearId) {
            $activeYear = TahunPelajaran::where('is_active', true)->first();
            $yearId = $activeYear?->id;
        }

        $query = Rombel::with(['kelas', 'waliKelas', 'tahunPelajaran'])->withCount('siswa');
        if ($yearId) {
            $query->where('tahun_pelajaran_id', $yearId);
        }

        $rombels = $query->get()->sortBy(fn ($r) => $r->kelas?->nama_kelas ?? '')->values()->map(fn ($r) => [
            'id' => $r->id,
            'nama_kelas' => $r->kelas?->nama_kelas ?? ('Rombel #' . $r->id),
            'jurusan' => $r->kelas?->jurusan ?? '',
            'tahun_pelajaran_id' => $r->tahun_pelajaran_id,
            'tahun_pelajaran' => $r->tahunPelajaran ? trim($r->tahunPelajaran->tahun . ' ' . ($r->tahunPelajaran->semester ?? '')) : ($r->tahun_ajaran ?? ''),
            'wali_kelas' => $r->waliKelas?->name ?? '-',
            'jumlah_siswa' => $r->siswa_count,
        ]);

        return response()->json([
            'success' => true,
            'tahun_pelajaran_id' => $yearId ? (int) $yearId : null,
            'data' => $rombels,
        ]);
    }

    public function students(Request $request): JsonResponse
    {
        $this->authorizeApiKey($request);
        $yearId = $request->query('tahun_pelajaran_id');
        if (! $yearId) {
            $activeYear = TahunPelajaran::where('is_active', true)->first();
            $yearId = $activeYear?->id;
        }
        $rombelId = $request->query('rombel_id');
        $kelasFilter = trim((string) $request->query('kelas', ''));
        $search = trim((string) $request->query('search', ''));

        $query = MasterSiswa::with(['user', 'rombels' => function ($q) use ($yearId) {
            if ($yearId) {
                $q->where('tahun_pelajaran_id', $yearId);
            }
            $q->with('kelas');
        }])->where(function ($q) {
            $q->whereNull('status')->orWhere('status', 'aktif');
        });

        if ($rombelId) {
            $query->whereHas('rombels', fn ($q) => $q->where('rombels.id', $rombelId));
        } elseif ($kelasFilter !== '' && strtoupper($kelasFilter) !== 'ALL') {
            $query->whereHas('rombels.kelas', fn ($q) => $q->where('nama_kelas', $kelasFilter));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('nama_lengkap')->get()->map(function ($s) {
            $rombel = $s->rombels->first();
            return [
                'id' => $s->id,
                'user_id' => $s->user_id,
                'nis' => (string) $s->nis,
                'name' => $s->nama_lengkap,
                'email' => $s->user?->email ?? '',
                'jenis_kelamin' => $s->jenis_kelamin,
                'rombel_id' => $rombel?->id,
                'kelas' => $rombel?->kelas?->nama_kelas ?? '-',
                'jurusan' => $rombel?->kelas?->jurusan ?? '',
            ];
        });

        return response()->json([
            'success' => true,
            'total' => $students->count(),
            'data' => $students->values(),
        ]);
    }

    public function teachers(Request $request): JsonResponse
    {
        $this->authorizeApiKey($request);
        $teachers = MasterGuru::with('user')->orderBy('nama_lengkap')->get()->map(fn ($g) => [
            'id' => $g->id,
            'user_id' => $g->user_id,
            'kode_guru' => $g->kode_guru,
            'nuptk' => $g->nuptk,
            'name' => $g->nama_lengkap,
            'email' => $g->user?->email ?? '',
            'category' => $g->employee_category ?? 'guru',
            'roles' => $g->user ? $g->user->getRoleNames()->values() : [],
        ]);

        return response()->json([
            'success' => true,
            'total' => $teachers->count(),
            'data' => $teachers->values(),
        ]);
    }
}
