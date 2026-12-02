<?php

namespace App\Http\Controllers\Kaprodi;

use App\Exports\RekapNilaiUkkExport;
use App\Http\Controllers\Controller;
use App\Models\MasterSiswa;
use App\Models\UkkInstrumenIndikator;
use App\Models\UkkInstrumenSoal;
use App\Models\UkkNilaiBilingual;
use App\Models\UkkNilaiKeterampilan;
use App\Models\UkkNilaiPengetahuan;
use App\Models\UkkUjian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class RekapNilaiUkkController extends Controller
{
    public function index(Request $request)
    {
        $ujians = UkkUjian::with('tahunPelajaran')->latest()->get();

        $selectedUjianId  = $request->input('ujian_id', $ujians->first()?->id);
        $selectedRombelId = $request->input('rombel_id');

        $ujian  = $ujians->firstWhere('id', $selectedUjianId);
        $rombels = collect();
        $rekap   = collect();

        if ($ujian) {
            $ujian->load([
                'rombels.kelas',
                'rombels.siswa',
                'instrumens.soalPengetahuan',
                'instrumens.kategoriKeterampilan.indikator',
            ]);

            $rombels = $ujian->rombels->sortBy(fn ($r) => $r->kelas->nama_kelas ?? '');

            // Build siswa list with rombel label
            $siswaMap = collect();
            foreach ($rombels as $rombel) {
                if ($selectedRombelId && $rombel->id != $selectedRombelId) continue;
                $label = $rombel->kelas->nama_kelas ?? ('Rombel ' . $rombel->id);
                foreach ($rombel->siswa as $s) {
                    if (!$siswaMap->has($s->id)) {
                        $s->rombel_label = $label;
                        $siswaMap->put($s->id, $s);
                    }
                }
            }
            $siswas  = $siswaMap->values();
            $siswaIds = $siswas->pluck('id');

            // All soal & indikator IDs for this ujian
            $allSoalIds = $ujian->instrumens
                ->flatMap(fn ($i) => $i->soalPengetahuan->pluck('id'));
            $allIndIds  = $ujian->instrumens
                ->flatMap(fn ($i) => $i->kategoriKeterampilan->flatMap(fn ($k) => $k->indikator->pluck('id')));

            // Bulk load nilai
            $allNilaiP = UkkNilaiPengetahuan::whereIn('master_siswa_id', $siswaIds)
                ->whereIn('soal_id', $allSoalIds)
                ->get()
                ->groupBy('master_siswa_id');

            $allNilaiK = UkkNilaiKeterampilan::whereIn('master_siswa_id', $siswaIds)
                ->whereIn('indikator_id', $allIndIds)
                ->get()
                ->groupBy('master_siswa_id');

            $allNilaiBilingual = UkkNilaiBilingual::whereIn('master_siswa_id', $siswaIds)
                ->where('ukk_ujian_id', $ujian->id)
                ->get()
                ->keyBy('master_siswa_id');

            $rekap = $siswas->map(function ($siswa) use ($ujian, $allNilaiP, $allNilaiK, $allNilaiBilingual) {
                return $this->computeSiswaRekap($siswa, $ujian, $allNilaiP, $allNilaiK, $allNilaiBilingual);
            })->sortBy('siswa.nama_lengkap')->values();
        }

        return view('pages.kaprodi.rekap-ukk.index', compact(
            'ujians', 'ujian', 'rombels',
            'selectedUjianId', 'selectedRombelId',
            'rekap'
        ));
    }

    public function export(Request $request)
    {
        $ujianId  = $request->input('ujian_id');
        $rombelId = $request->input('rombel_id');

        $ujian = UkkUjian::with([
            'tahunPelajaran',
            'rombels.kelas',
            'rombels.siswa',
            'instrumens.soalPengetahuan',
            'instrumens.kategoriKeterampilan.indikator',
        ])->findOrFail($ujianId);

        $rombels = $ujian->rombels->sortBy(fn ($r) => $r->kelas->nama_kelas ?? '');

        $siswaMap = collect();
        foreach ($rombels as $rombel) {
            if ($rombelId && $rombel->id != $rombelId) continue;
            $label = $rombel->kelas->nama_kelas ?? ('Rombel ' . $rombel->id);
            foreach ($rombel->siswa as $s) {
                if (!$siswaMap->has($s->id)) {
                    $s->rombel_label = $label;
                    $siswaMap->put($s->id, $s);
                }
            }
        }
        $siswas   = $siswaMap->values()->sortBy('nama_lengkap')->values();
        $siswaIds = $siswas->pluck('id');

        $allSoalIds = $ujian->instrumens->flatMap(fn ($i) => $i->soalPengetahuan->pluck('id'));
        $allIndIds  = $ujian->instrumens->flatMap(fn ($i) => $i->kategoriKeterampilan->flatMap(fn ($k) => $k->indikator->pluck('id')));

        $allNilaiP = UkkNilaiPengetahuan::whereIn('master_siswa_id', $siswaIds)
            ->whereIn('soal_id', $allSoalIds)
            ->get()->groupBy('master_siswa_id');

        $allNilaiK = UkkNilaiKeterampilan::whereIn('master_siswa_id', $siswaIds)
            ->whereIn('indikator_id', $allIndIds)
            ->get()->groupBy('master_siswa_id');

        $allNilaiBilingual = UkkNilaiBilingual::whereIn('master_siswa_id', $siswaIds)
            ->where('ukk_ujian_id', $ujian->id)
            ->get()
            ->keyBy('master_siswa_id');

        $rekap = $siswas->map(fn ($s) => $this->computeSiswaRekap($s, $ujian, $allNilaiP, $allNilaiK, $allNilaiBilingual))
            ->sortBy('siswa.nama_lengkap')
            ->values();

        $rombelLabel = $rombelId ? ($rombels->firstWhere('id', $rombelId)?->kelas->nama_kelas ?? ('Rombel ' . $rombelId)) : 'Semua Kelas';
        $suffix      = $rombelId ? ('_' . str_replace(' ', '_', $rombelLabel)) : '_Semua';
        $filename    = 'Rekap_UKK_' . str_replace(' ', '_', $ujian->nama_ujian) . $suffix . '.xlsx';

        return Excel::download(new RekapNilaiUkkExport(
            $ujian,
            $siswas,
            $rekap,
            $allNilaiP,
            $allNilaiK,
            $rombelLabel,
            $allNilaiBilingual
        ), $filename);
    }

    private function computeSiswaRekap($siswa, $ujian, $allNilaiP, $allNilaiK, $allNilaiBilingual = null): array
    {
        $nilaiP = $allNilaiP->get($siswa->id, collect())->pluck('nilai', 'soal_id');
        $nilaiK = $allNilaiK->get($siswa->id, collect())->pluck('nilai', 'indikator_id');

        $instrumenScores = [];
        $totalSoalAll    = 0;
        $totalGradedP    = 0;
        $totalIndAll     = 0;
        $totalGradedK    = 0;

        foreach ($ujian->instrumens as $ins) {
            $soalIds   = $ins->soalPengetahuan->pluck('id');
            $totalSoal = $soalIds->count();
            $benar     = $soalIds->filter(fn ($id) => ($nilaiP[$id] ?? null) == 1)->count();
            $gradedP   = $soalIds->filter(fn ($id) => $nilaiP->has($id))->count();
            $skorPKonten = $totalSoal > 0 ? round($benar / $totalSoal * 100, 1) : null;
            $skorP       = $skorPKonten;

            // Opsi B: Pada ujian bilingual, Skor Pengetahuan = 50% Konten Soal + 50% Kecakapan Bicara
            if ($ujian->is_bilingual && $skorPKonten !== null) {
                $bilRecord = $allNilaiBilingual?->get($siswa->id);
                if ($bilRecord && $bilRecord->getRataRataScore() !== null) {
                    $skorPKecakapan = round(($bilRecord->getRataRataScore() / 4) * 100, 1);
                    $skorP = round(($skorPKonten * 0.5) + ($skorPKecakapan * 0.5), 1);
                }
            }

            $indIds   = $ins->kategoriKeterampilan->flatMap(fn ($k) => $k->indikator->pluck('id'));
            $totalInd = $indIds->count();
            $gradedK  = $indIds->filter(fn ($id) => $nilaiK->has($id))->count();

            $skorK = null;
            if ($totalInd > 0) {
                $kScore = 0;
                foreach ($ins->kategoriKeterampilan as $kat) {
                    $katIds = $kat->indikator->pluck('id');
                    if ($katIds->isEmpty()) continue;
                    $avg     = $katIds->sum(fn ($id) => ($nilaiK[$id] ?? 0)) / $katIds->count();
                    $kScore += ($avg / 3) * 100 * ($kat->bobot / 100);
                }
                $skorK = round($kScore, 1);
            }

            $bp      = $ins->bobot_pengetahuan / 100;
            $nilaiIns = null;
            if ($totalSoal > 0 && $totalInd > 0) {
                $nilaiIns = round(($skorP ?? 0) * $bp + ($skorK ?? 0) * (1 - $bp), 1);
            } elseif ($totalSoal > 0) {
                $nilaiIns = $skorP;
            } elseif ($totalInd > 0) {
                $nilaiIns = $skorK;
            }

            $totalSoalAll += $totalSoal;
            $totalGradedP += $gradedP;
            $totalIndAll  += $totalInd;
            $totalGradedK += $gradedK;

            $instrumenScores[] = [
                'nama'   => $ins->nama_instrumen,
                'skor_p' => $skorP,
                'skor_k' => $skorK,
                'nilai'  => $nilaiIns,
            ];
        }

        $bilRecord = $allNilaiBilingual?->get($siswa->id);
        $bilComplete = !$ujian->is_bilingual || ($bilRecord && !empty($bilRecord->fluency) && !empty($bilRecord->pronunciation) && !empty($bilRecord->vocabulary) && !empty($bilRecord->comprehension));

        $isComplete = ($totalSoalAll === 0 || $totalGradedP >= $totalSoalAll)
                   && ($totalIndAll === 0  || $totalGradedK >= $totalIndAll)
                   && $bilComplete;

        $validNilais = collect($instrumenScores)->pluck('nilai')->filter(fn ($v) => $v !== null);
        $nilaiAkhir  = $validNilais->isNotEmpty() ? round($validNilais->avg(), 1) : null;

        return [
            'siswa'            => $siswa,
            'rombel_label'     => $siswa->rombel_label ?? '-',
            'instrumen_scores' => $instrumenScores,
            'nilai_akhir'      => $nilaiAkhir,
            'is_complete'      => $isComplete,
            'nilai_bilingual'  => $allNilaiBilingual?->get($siswa->id),
        ];
    }

    public function showEdit(UkkUjian $ujian, MasterSiswa $siswa)
    {
        abort_unless(Auth::user()?->hasRole('Kaprodi'), 403, 'Hanya Kaprodi yang dapat mengedit nilai UKK.');

        $ujianRombelIds = $ujian->rombels()->pluck('rombels.id')->all();
        $siswaRombel    = $siswa->rombels()->whereIn('rombels.id', $ujianRombelIds)->with('kelas')->first();
        abort_unless($siswaRombel !== null, 404, 'Siswa tidak terdaftar pada ujian ini.');

        $ujian->load([
            'instrumens.soalPengetahuan',
            'instrumens.kategoriKeterampilan.indikator',
        ]);

        $allSoalIds = $ujian->instrumens->flatMap(fn ($i) => $i->soalPengetahuan->pluck('id'));
        $allIndIds  = $ujian->instrumens->flatMap(fn ($i) => $i->kategoriKeterampilan->flatMap(fn ($k) => $k->indikator->pluck('id')));

        $recordsP = UkkNilaiPengetahuan::with('penguji.masterGuru')
            ->where('master_siswa_id', $siswa->id)
            ->whereIn('soal_id', $allSoalIds)
            ->get()
            ->keyBy('soal_id');

        $recordsK = UkkNilaiKeterampilan::with('penguji.masterGuru')
            ->where('master_siswa_id', $siswa->id)
            ->whereIn('indikator_id', $allIndIds)
            ->get()
            ->keyBy('indikator_id');

        $bilRecord = $ujian->is_bilingual
            ? UkkNilaiBilingual::where('ukk_ujian_id', $ujian->id)
                ->where('master_siswa_id', $siswa->id)
                ->first()
            : null;

        $instrumens = $ujian->instrumens->map(function ($ins) use ($recordsP, $recordsK) {
            return [
                'id'                => $ins->id,
                'nama_instrumen'    => $ins->nama_instrumen,
                'bobot_pengetahuan' => (int) $ins->bobot_pengetahuan,
                'soals'             => $ins->soalPengetahuan->map(function ($soal) use ($recordsP) {
                    $rec = $recordsP->get($soal->id);
                    return [
                        'id'              => $soal->id,
                        'urutan'          => $soal->urutan,
                        'jenis_soal'      => $soal->jenis_soal ?: 'observasi',
                        'pertanyaan'      => $soal->pertanyaan,
                        'kunci_jawaban'   => $soal->kunci_jawaban,
                        'nilai'           => $rec?->nilai,
                        'jawaban_siswa'   => $rec?->jawaban_siswa,
                        'catatan_penguji' => $rec?->catatan_penguji ?? '',
                        'penguji_name'    => $rec?->penguji ? ($rec->penguji->masterGuru?->nama_lengkap ?? $rec->penguji->name) : null,
                    ];
                })->values(),
                'kategoris'         => $ins->kategoriKeterampilan->map(function ($kat) use ($recordsK) {
                    return [
                        'id'            => $kat->id,
                        'nama_kategori' => $kat->nama_kategori,
                        'bobot'         => (float) $kat->bobot,
                        'indikators'    => $kat->indikator->map(function ($ind) use ($recordsK) {
                            $rec = $recordsK->get($ind->id);
                            return [
                                'id'             => $ind->id,
                                'urutan'         => $ind->urutan,
                                'nama_indikator' => $ind->nama_indikator,
                                'nilai'          => $rec?->nilai !== null ? (int) $rec->nilai : null,
                                'penguji_name'   => $rec?->penguji ? ($rec->penguji->masterGuru?->nama_lengkap ?? $rec->penguji->name) : null,
                            ];
                        })->values(),
                    ];
                })->values(),
            ];
        })->values();

        return response()->json([
            'ujian' => [
                'id'           => $ujian->id,
                'nama_ujian'   => $ujian->nama_ujian,
                'jurusan'      => $ujian->jurusan,
                'is_bilingual' => (bool) $ujian->is_bilingual,
            ],
            'siswa' => [
                'id'           => $siswa->id,
                'nis'          => $siswa->nis,
                'nama_lengkap' => $siswa->nama_lengkap,
                'rombel_label' => $siswaRombel->kelas?->nama_kelas ?? ('Rombel ' . $siswaRombel->id),
            ],
            'instrumens' => $instrumens,
            'bilingual'  => $ujian->is_bilingual ? [
                'fluency'       => $bilRecord?->fluency ?? '',
                'pronunciation' => $bilRecord?->pronunciation ?? '',
                'vocabulary'    => $bilRecord?->vocabulary ?? '',
                'comprehension' => $bilRecord?->comprehension ?? '',
                'kesimpulan'    => $bilRecord?->kesimpulan ?? '',
                'catatan'       => $bilRecord?->catatan ?? '',
            ] : null,
        ]);
    }

    public function updateNilai(Request $request, UkkUjian $ujian, MasterSiswa $siswa)
    {
        abort_unless(Auth::user()?->hasRole('Kaprodi'), 403, 'Hanya Kaprodi yang dapat mengubah nilai UKK.');

        $ujianRombelIds = $ujian->rombels()->pluck('rombels.id')->all();
        $isEnrolled     = $siswa->rombels()->whereIn('rombels.id', $ujianRombelIds)->exists();
        abort_unless($isEnrolled, 404, 'Siswa tidak terdaftar pada ujian ini.');

        $validated = $request->validate([
            'pengetahuan'             => 'nullable|array',
            'pengetahuan.*'           => 'nullable|integer|in:0,1',
            'catatan_pengetahuan'     => 'nullable|array',
            'catatan_pengetahuan.*'   => 'nullable|string',
            'keterampilan'            => 'nullable|array',
            'keterampilan.*'          => 'nullable|integer|in:0,1,2,3',
            'bilingual'               => 'nullable|array',
            'bilingual.fluency'       => 'nullable|string|in:kurang,cukup,baik,sangat_baik',
            'bilingual.pronunciation' => 'nullable|string|in:kurang,cukup,baik,sangat_baik',
            'bilingual.vocabulary'    => 'nullable|string|in:kurang,cukup,baik,sangat_baik',
            'bilingual.comprehension' => 'nullable|string|in:kurang,cukup,baik,sangat_baik',
            'bilingual.kesimpulan'    => 'nullable|string|max:50',
            'bilingual.catatan'       => 'nullable|string',
        ]);

        $instrumenIds = $ujian->instrumens()->pluck('id');
        $validSoalIds = UkkInstrumenSoal::whereIn('instrumen_id', $instrumenIds)->pluck('id');
        $validIndIds  = UkkInstrumenIndikator::whereIn(
            'kategori_id',
            DB::table('ukk_instrumen_kategoris')->whereIn('instrumen_id', $instrumenIds)->pluck('id')
        )->pluck('id');

        DB::transaction(function () use ($request, $ujian, $siswa, $validSoalIds, $validIndIds) {
            foreach ($request->input('pengetahuan', []) as $soalId => $nilai) {
                $soalIdInt = (int) $soalId;
                if (!$validSoalIds->contains($soalIdInt)) {
                    continue;
                }

                $catatan = $request->input("catatan_pengetahuan.{$soalId}");
                $record  = UkkNilaiPengetahuan::firstOrNew([
                    'master_siswa_id' => $siswa->id,
                    'soal_id'         => $soalIdInt,
                ]);

                if ($nilai === null || $nilai === '') {
                    if ($record->exists) {
                        $record->nilai = null;
                        if ($catatan !== null) {
                            $record->catatan_penguji = $catatan;
                        }
                        $record->save();
                    }
                    continue;
                }

                $record->penguji_id = $record->penguji_id ?? Auth::id();
                $record->nilai      = (int) $nilai;
                if ($catatan !== null) {
                    $record->catatan_penguji = $catatan;
                }
                $record->save();
            }

            foreach ($request->input('keterampilan', []) as $indId => $nilai) {
                $indIdInt = (int) $indId;
                if (!$validIndIds->contains($indIdInt)) {
                    continue;
                }

                if ($nilai === null || $nilai === '') {
                    UkkNilaiKeterampilan::where('master_siswa_id', $siswa->id)
                        ->where('indikator_id', $indIdInt)
                        ->delete();
                    continue;
                }

                $record = UkkNilaiKeterampilan::firstOrNew([
                    'master_siswa_id' => $siswa->id,
                    'indikator_id'    => $indIdInt,
                ]);
                $record->penguji_id = $record->penguji_id ?? Auth::id();
                $record->nilai      = (int) $nilai;
                $record->save();
            }

            if ($ujian->is_bilingual && $request->has('bilingual')) {
                $bilInput = $request->input('bilingual', []);
                if (is_array($bilInput)) {
                    $hasAnyBil = collect($bilInput)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
                    $recordBil = UkkNilaiBilingual::firstOrNew([
                        'ukk_ujian_id'    => $ujian->id,
                        'master_siswa_id' => $siswa->id,
                    ]);
                    if ($hasAnyBil || $recordBil->exists) {
                        $recordBil->penguji_id    = $recordBil->penguji_id ?? Auth::id();
                        $recordBil->fluency       = $bilInput['fluency'] ?: null;
                        $recordBil->pronunciation = $bilInput['pronunciation'] ?: null;
                        $recordBil->vocabulary    = $bilInput['vocabulary'] ?: null;
                        $recordBil->comprehension = $bilInput['comprehension'] ?: null;
                        $recordBil->kesimpulan    = $bilInput['kesimpulan'] ?: null;
                        $recordBil->catatan       = $bilInput['catatan'] ?: null;
                        $recordBil->save();
                    }
                }
            }
        });

        return response()->json([
            'message' => 'Nilai UKK untuk ' . $siswa->nama_lengkap . ' berhasil diperbarui.',
        ]);
    }
}
