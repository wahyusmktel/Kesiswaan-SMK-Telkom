<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TahunPelajaran;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SsoUserInfoController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user('api');

        abort_unless($user?->tokenCan('profile:read'), 403, 'Token tidak memiliki scope profile:read.');
        $sisfoUser = User::with(['masterSiswa', 'masterGuru'])->findOrFail($user->getAuthIdentifier());

        $roles = $sisfoUser->getRoleNames()->values();
        $activeYear = TahunPelajaran::where('is_active', true)->first();

        $nis = null;
        $kelas = null;
        $jurusan = null;
        $rombelId = null;

        if ($sisfoUser->masterSiswa) {
            $nis = $sisfoUser->masterSiswa->nis;
            $rombelQuery = $sisfoUser->masterSiswa->rombels()->with('kelas');
            if ($activeYear) {
                $activeRombel = (clone $rombelQuery)->where('tahun_pelajaran_id', $activeYear->id)->first();
            } else {
                $activeRombel = null;
            }
            $rombel = $activeRombel ?? $rombelQuery->latest('rombels.id')->first();
            if ($rombel) {
                $rombelId = $rombel->id;
                $kelas = $rombel->kelas?->nama_kelas;
                $jurusan = $rombel->kelas?->jurusan;
            }
        }

        $roleListLower = $roles->map(fn ($r) => strtolower((string) $r));
        $isTeacher = (bool) $sisfoUser->masterGuru || $roleListLower->contains(fn ($r) =>
            str_contains($r, 'admin') || str_contains($r, 'guru') || str_contains($r, 'wali') || str_contains($r, 'kurikulum') || str_contains($r, 'kesiswaan')
        );

        return response()->json([
            'sub' => (string) $sisfoUser->getAuthIdentifier(),
            'name' => $sisfoUser->name,
            'email' => $sisfoUser->email,
            'email_verified' => ! is_null($sisfoUser->email_verified_at),
            'picture' => $sisfoUser->avatar,
            'roles' => $roles,
            'is_teacher' => $isTeacher,
            'nis' => $nis,
            'kelas' => $kelas,
            'rombel_id' => $rombelId,
            'jurusan' => $jurusan,
            'tahun_pelajaran' => $activeYear ? trim($activeYear->tahun . ' ' . ($activeYear->semester ?? '')) : null,
            'kode_guru' => $sisfoUser->masterGuru?->kode_guru,
            'nuptk' => $sisfoUser->masterGuru?->nuptk,
        ]);
    }
}
