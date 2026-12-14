<?php

namespace App\Http\Controllers\WaliKelas;

use App\Http\Controllers\Controller;
use App\Models\DapodikSiswa;
use App\Models\MasterSiswa;
use App\Models\NilaiUjianSemester;
use App\Models\Rombel;
use App\Models\StudentMasterBook;
use App\Models\StudentMasterBookAttachment;
use App\Models\StudentMasterBookPeriod;
use App\Models\TahunPelajaran;
use App\Services\StudentMasterBookPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentMasterBookController extends Controller
{
    /**
     * Apakah user aktif memiliki akses lintas seluruh kelas (Waka Kesiswaan, Guru BK, Super Admin).
     * Saat diakses dari route /wali-kelas/buku-induk atau active_role == 'Wali Kelas',
     * akses selalu dikunci ketat hanya pada kelas binaan Wali Kelas tersebut.
     */
    private function hasGlobalAccess(): bool
    {
        $user = Auth::user();
        if (! $user) {
            return false;
        }

        if (request()->routeIs('wali-kelas.buku-induk.*')) {
            return false;
        }

        $activeRole = session('active_role');
        if ($activeRole === 'Wali Kelas') {
            return false;
        }

        if (in_array($activeRole, ['Super Admin', 'Waka Kesiswaan', 'Guru BK'], true)) {
            return true;
        }

        if ($activeRole) {
            return false;
        }

        return $user->hasAnyRole(['Super Admin', 'Waka Kesiswaan', 'Guru BK']);
    }

    private function resolveRoutePrefix(bool $isGlobal): string
    {
        if (! $isGlobal || request()->routeIs('wali-kelas.buku-induk.*')) {
            return 'wali-kelas.buku-induk';
        }

        return 'buku-induk';
    }

    public function index(Request $request)
    {
        $isGlobal = $this->hasGlobalAccess();
        $tahunPelajarans = TahunPelajaran::orderByDesc('is_active')->orderByDesc('tahun')->get();
        $activeTahun = $tahunPelajarans->firstWhere('is_active', true) ?? $tahunPelajarans->first();

        $selectedTahunId = $request->filled('tahun_pelajaran_id')
            ? ($request->input('tahun_pelajaran_id') === 'all' ? null : (int) $request->integer('tahun_pelajaran_id'))
            : $activeTahun?->id;

        $rombels = $this->availableRombels($isGlobal, $selectedTahunId);

        $selectedRombel = null;
        if ($isGlobal) {
            if ($request->filled('rombel_id') && $request->input('rombel_id') !== 'all') {
                $selectedRombel = $rombels->firstWhere('id', (int) $request->integer('rombel_id'));
            }
        } else {
            $selectedRombel = $rombels->firstWhere('id', (int) $request->integer('rombel_id')) ?? $rombels->first();
        }

        $baseQuery = MasterSiswa::query();

        if (! $isGlobal) {
            if ($selectedRombel) {
                $baseQuery->whereHas('rombels', fn ($q) => $q->where('rombels.id', $selectedRombel->id));
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        } else {
            if ($selectedRombel) {
                $baseQuery->whereHas('rombels', fn ($q) => $q->where('rombels.id', $selectedRombel->id));
            } elseif ($selectedTahunId && $request->input('student_status') !== 'alumni') {
                $baseQuery->whereHas('rombels', fn ($q) => $q->where('rombels.tahun_pelajaran_id', $selectedTahunId));
            }

            if ($request->filled('student_status') && $request->input('student_status') !== 'all') {
                $st = $request->input('student_status');
                if ($st === 'alumni') {
                    $baseQuery->where(function ($q) {
                        $q->where('status', 'alumni')
                            ->orWhereHas('masterBook', fn ($mb) => $mb->where('student_status', 'lulus'));
                    });
                } elseif ($st === 'mutasi') {
                    $baseQuery->whereHas('masterBook', fn ($mb) => $mb->whereIn('student_status', ['pindah', 'keluar']));
                } else {
                    $baseQuery->where('status', $st);
                }
            }
        }

        // Statistik ringkasan pada cakupan filter kelas/tahun saat ini
        $statsBase = clone $baseQuery;
        $totalScoped = (clone $statsBase)->count();
        $completedScoped = (clone $statsBase)->whereHas('masterBook', fn ($q) => $q->whereNotNull('completed_at'))->count();
        $inProgressScoped = (clone $statsBase)->whereHas('masterBook', fn ($q) => $q->whereNull('completed_at'))->count();
        $notStartedScoped = max(0, $totalScoped - $completedScoped - $inProgressScoped);

        $stats = [
            'total' => $totalScoped,
            'completed' => $completedScoped,
            'in_progress' => $inProgressScoped,
            'not_started' => $notStartedScoped,
        ];

        // Filter status kelengkapan buku induk
        if ($request->filled('book_status')) {
            $bs = $request->input('book_status');
            if ($bs === 'lengkap') {
                $baseQuery->whereHas('masterBook', fn ($q) => $q->whereNotNull('completed_at'));
            } elseif ($bs === 'proses') {
                $baseQuery->whereHas('masterBook', fn ($q) => $q->whereNull('completed_at'));
            } elseif ($bs === 'belum') {
                $baseQuery->whereDoesntHave('masterBook');
            }
        }

        // Pencarian
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $baseQuery->where(function ($studentQuery) use ($search) {
                $studentQuery->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhereHas('dapodik', fn ($dapodik) => $dapodik->where('nisn', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"));
            });
        }

        $students = $baseQuery
            ->with([
                'dapodik',
                'masterBook:id,master_siswa_id,student_status,completed_at,updated_at',
                'rombels' => fn ($q) => $q->with(['kelas', 'tahunPelajaran'])->orderByDesc('id'),
            ])
            ->orderBy('nama_lengkap')
            ->paginate(20)
            ->withQueryString();

        $routePrefix = $this->resolveRoutePrefix($isGlobal);

        return view('pages.wali-kelas.buku-induk.index', compact(
            'isGlobal',
            'routePrefix',
            'tahunPelajarans',
            'selectedTahunId',
            'rombels',
            'selectedRombel',
            'students',
            'stats'
        ));
    }

    public function edit(MasterSiswa $student)
    {
        $rombel = $this->authorizeStudent($student);
        $student->load([
            'dapodik',
            'penempatan.industri',
            'penempatan.guruPembimbing',
            'prakerinRapor',
            'prestasis',
            'pelanggarans.peraturan',
            'pembinaanRutins',
            'transcriptDiplomaNumber',
            'eraporLegerEntries.batch.uploader',
            'rombels.kelas',
            'rombels.tahunPelajaran',
        ]);

        $inferredProgram = $this->inferProgramKeahlian($rombel?->kelas?->nama_kelas ?? $student->dapodik?->rombel_saat_ini);

        $book = StudentMasterBook::firstOrCreate(
            ['master_siswa_id' => $student->id],
            [
                'previous_school' => $student->dapodik?->sekolah_asal,
                'student_status' => $student->status === 'alumni' ? 'lulus' : ($student->status ?? 'aktif'),
                'additional_data' => array_filter([
                    'citizenship' => 'Indonesia (WNI)',
                    'accepted_grade' => 'X (Sepuluh)',
                    'accepted_program' => $inferredProgram,
                ]),
                'updated_by' => Auth::id(),
            ]
        );

        $book->load(['periods.rombel.kelas', 'attachments', 'updater']);
        $academicYears = TahunPelajaran::orderByDesc('tahun')->orderBy('semester')->get();
        $isGlobal = $this->hasGlobalAccess();
        $routePrefix = $this->resolveRoutePrefix($isGlobal);

        $legerEntries = ($student->eraporLegerEntries ?? collect())
            ->filter(fn ($entry) => $entry->batch !== null)
            ->sortBy(fn ($entry) => sprintf(
                '%s-%d',
                $entry->batch->school_year,
                strtolower((string) $entry->batch->semester) === 'genap' ? 2 : 1
            ))
            ->values();

        return view('pages.wali-kelas.buku-induk.edit', compact(
            'student',
            'book',
            'rombel',
            'academicYears',
            'isGlobal',
            'routePrefix',
            'legerEntries'
        ));
    }

    /**
     * Simpan kelengkapan Identitas Diri, Alamat, Fisik, Bantuan & Orang Tua/Wali (Tab 1)
     * langsung ke MasterSiswa & DapodikSiswa (1 sumber data terpadu).
     */
    public function updateIdentity(Request $request, MasterSiswa $student)
    {
        $this->authorizeStudent($student);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nipd' => ['nullable', 'string', 'max:50'],
            'nisn' => ['nullable', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'max:30'],
            'no_kk' => ['nullable', 'string', 'max:30'],
            'no_registrasi_akta_lahir' => ['nullable', 'string', 'max:100'],
            'tempat_lahir' => ['nullable', 'string', 'max:120'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'agama' => ['nullable', 'string', 'max:50'],
            'anak_ke_berapa' => ['nullable', 'integer', 'min:1', 'max:30'],
            'jumlah_saudara_kandung' => ['nullable', 'integer', 'min:0', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'dusun' => ['nullable', 'string', 'max:120'],
            'kelurahan' => ['nullable', 'string', 'max:120'],
            'kecamatan' => ['nullable', 'string', 'max:120'],
            'kode_pos' => ['nullable', 'string', 'max:15'],
            'jenis_tinggal' => ['nullable', 'string', 'max:100'],
            'alat_transportasi' => ['nullable', 'string', 'max:100'],
            'jarak_rumah_ke_sekolah' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'hp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'tinggi_badan' => ['nullable', 'integer', 'min:0', 'max:300'],
            'berat_badan' => ['nullable', 'integer', 'min:0', 'max:300'],
            'lingkar_kepala' => ['nullable', 'integer', 'min:0', 'max:150'],
            'penerima_kip' => ['nullable', 'string', 'max:20'],
            'nomor_kip' => ['nullable', 'string', 'max:50'],
            'penerima_kps' => ['nullable', 'string', 'max:20'],
            'layak_pip' => ['nullable', 'string', 'max:20'],
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'nik_ayah' => ['nullable', 'string', 'max:30'],
            'tahun_lahir_ayah' => ['nullable', 'string', 'max:10'],
            'jenjang_pendidikan_ayah' => ['nullable', 'string', 'max:80'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:100'],
            'penghasilan_ayah' => ['nullable', 'string', 'max:120'],
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'nik_ibu' => ['nullable', 'string', 'max:30'],
            'tahun_lahir_ibu' => ['nullable', 'string', 'max:10'],
            'jenjang_pendidikan_ibu' => ['nullable', 'string', 'max:80'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:100'],
            'penghasilan_ibu' => ['nullable', 'string', 'max:120'],
            'nama_wali' => ['nullable', 'string', 'max:150'],
            'nik_wali' => ['nullable', 'string', 'max:30'],
            'tahun_lahir_wali' => ['nullable', 'string', 'max:10'],
            'jenjang_pendidikan_wali' => ['nullable', 'string', 'max:80'],
            'pekerjaan_wali' => ['nullable', 'string', 'max:100'],
            'penghasilan_wali' => ['nullable', 'string', 'max:120'],
        ]);

        DB::transaction(function () use ($student, $validated) {
            $student->update([
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? $student->tempat_lahir,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? $student->tanggal_lahir,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'] ?? $student->alamat,
            ]);

            $dapodikPayload = Arr::except($validated, ['nama_lengkap']) + [
                'nama' => $validated['nama_lengkap'],
                'nipd' => $validated['nipd'] ?: $student->nis,
            ];

            DapodikSiswa::updateOrCreate(
                ['master_siswa_id' => $student->id],
                $dapodikPayload
            );

            StudentMasterBook::updateOrCreate(
                ['master_siswa_id' => $student->id],
                ['updated_by' => Auth::id()]
            );
        });

        return back()->with('success', 'Data Identitas & Keluarga (Dapodik) peserta didik berhasil diperbarui.');
    }

    public function update(Request $request, MasterSiswa $student)
    {
        $this->authorizeStudent($student);

        $validated = $request->validate([
            'admission_date' => ['nullable', 'date'],
            'admission_status' => ['nullable', 'string', 'max:100'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'previous_diploma_number' => ['nullable', 'string', 'max:100'],
            'previous_diploma_date' => ['nullable', 'date'],
            'blood_type' => ['nullable', Rule::in(['A', 'B', 'AB', 'O', '-'])],
            'medical_history' => ['nullable', 'string', 'max:3000'],
            'special_needs_notes' => ['nullable', 'string', 'max:3000'],
            'student_status' => ['required', Rule::in(['aktif', 'pindah', 'lulus', 'keluar'])],
            'transfer_date' => ['nullable', 'date'],
            'transfer_destination' => ['nullable', 'string', 'max:255'],
            'transfer_reason' => ['nullable', 'string', 'max:2000'],
            'graduation_date' => ['nullable', 'date'],
            'graduation_certificate_number' => ['nullable', 'string', 'max:100'],
            'homeroom_notes' => ['nullable', 'string', 'max:5000'],
            'additional_data' => ['nullable', 'array'],
            'additional_data.no_induk_dokumen' => ['nullable', 'string', 'max:100'],
            'additional_data.citizenship' => ['nullable', 'string', 'max:100'],
            'additional_data.child_status' => ['nullable', 'string', 'max:100'],
            'additional_data.daily_language' => ['nullable', 'string', 'max:100'],
            'additional_data.hobby' => ['nullable', 'string', 'max:255'],
            'additional_data.aspiration' => ['nullable', 'string', 'max:255'],
            'additional_data.accepted_grade' => ['nullable', 'string', 'max:50'],
            'additional_data.accepted_program' => ['nullable', 'string', 'max:255'],
            'additional_data.bidang_keahlian' => ['nullable', 'string', 'max:255'],
            'additional_data.guardian_phone' => ['nullable', 'string', 'max:30'],
            'additional_data.parent_address' => ['nullable', 'string', 'max:500'],
            'additional_data.health_notes' => ['nullable', 'string', 'max:3000'],
            'additional_data.education_notes' => ['nullable', 'string', 'max:3000'],
            'additional_data.bk_notes' => ['nullable', 'string', 'max:4000'],
            'additional_data.pkl_company' => ['nullable', 'string', 'max:255'],
            'additional_data.pkl_address' => ['nullable', 'string', 'max:500'],
            'additional_data.pkl_period' => ['nullable', 'string', 'max:150'],
            'additional_data.pkl_score' => ['nullable', 'string', 'max:100'],
            'additional_data.pkl_certificate_number' => ['nullable', 'string', 'max:150'],
            'additional_data.scholarships' => ['nullable', 'array', 'max:15'],
            'additional_data.scholarships.*.year' => ['nullable', 'string', 'max:30'],
            'additional_data.scholarships.*.source' => ['nullable', 'string', 'max:255'],
            'additional_data.scholarships.*.notes' => ['nullable', 'string', 'max:255'],
            'additional_data.post_graduation_activity' => ['nullable', 'string', 'max:100'],
            'additional_data.post_graduation_institution' => ['nullable', 'string', 'max:255'],
            'additional_data.post_graduation_start_date' => ['nullable', 'string', 'max:100'],
            'additional_data.post_graduation_income' => ['nullable', 'string', 'max:150'],
            'mark_complete' => ['nullable', 'boolean'],
        ]);

        // Bersihkan baris beasiswa kosong
        if (isset($validated['additional_data']['scholarships']) && is_array($validated['additional_data']['scholarships'])) {
            $validated['additional_data']['scholarships'] = array_values(array_filter(
                $validated['additional_data']['scholarships'],
                fn ($row) => filled($row['year'] ?? null) || filled($row['source'] ?? null)
            ));
        }

        $existingBook = StudentMasterBook::where('master_siswa_id', $student->id)->first();
        $mergedAdditional = array_merge($existingBook?->additional_data ?? [], $validated['additional_data'] ?? []);
        $validated['additional_data'] = $mergedAdditional;

        $validated['updated_by'] = Auth::id();
        $validated['completed_at'] = $request->boolean('mark_complete') ? ($existingBook?->completed_at ?? now()) : null;
        unset($validated['mark_complete']);

        StudentMasterBook::updateOrCreate(['master_siswa_id' => $student->id], $validated);

        return back()->with('success', 'Data Buku Induk peserta didik berhasil disimpan.');
    }

    /**
     * Sinkronisasi otomatis nilai ujian semester & data dasar dari modul SISFO ke Buku Induk siswa.
     */
    public function syncFromSisfo(MasterSiswa $student)
    {
        $rombel = $this->authorizeStudent($student);
        $syncedPeriods = $this->syncSingleStudentFromSisfo($student, $rombel);

        $msg = $syncedPeriods > 0
            ? "Sinkronisasi berhasil! Data dasar diperbarui & {$syncedPeriods} periode nilai semester ditarik dari data ujian SISFO."
            : 'Data dasar Buku Induk telah disinkronkan dengan Dapodik & PKL (belum ada nilai ujian semester baru untuk ditarik).';

        return back()->with('success', $msg);
    }

    /**
     * Sinkronisasi masal 1 kelas binaan sekaligus dari data Dapodik, Ujian Semester & PKL SISFO.
     */
    public function syncClassFromSisfo(Rombel $rombel)
    {
        if (! $this->hasGlobalAccess()) {
            abort_unless(
                $this->homeroomRombels()->contains('id', $rombel->id),
                403,
                'Anda hanya dapat menyinkronkan kelas binaan Anda sendiri.'
            );
        }

        $rombel->load([
            'kelas',
            'siswa.dapodik',
            'siswa.penempatan.industri',
            'siswa.prakerinRapor',
            'siswa.rombels.kelas',
            'siswa.rombels.tahunPelajaran',
        ]);

        $studentCount = 0;
        $totalPeriods = 0;

        foreach ($rombel->siswa as $student) {
            $totalPeriods += $this->syncSingleStudentFromSisfo($student, $rombel);
            $studentCount++;
        }

        $kelasLabel = $rombel->kelas?->nama_kelas ?? 'Kelas';

        return back()->with(
            'success',
            "Sinkronisasi 1 kelas ({$kelasLabel}) selesai: {$studentCount} peserta didik diperbarui"
            . ($totalPeriods > 0 ? " dan {$totalPeriods} riwayat semester ditarik dari SISFO." : ' dengan data Dapodik & PKL terbaru.')
        );
    }

    private function syncSingleStudentFromSisfo(MasterSiswa $student, ?Rombel $rombel): int
    {
        $student->loadMissing(['dapodik', 'penempatan.industri', 'prakerinRapor', 'rombels.kelas', 'rombels.tahunPelajaran']);

        $book = StudentMasterBook::firstOrCreate(
            ['master_siswa_id' => $student->id],
            [
                'previous_school' => $student->dapodik?->sekolah_asal,
                'student_status' => $student->status === 'alumni' ? 'lulus' : ($student->status ?? 'aktif'),
                'updated_by' => Auth::id(),
            ]
        );

        // Lengkapi data dasar yang masih kosong dari Dapodik & PKL / Rapor PKL
        $additional = $book->additional_data ?? [];
        if (empty($book->previous_school) && $student->dapodik?->sekolah_asal) {
            $book->previous_school = $student->dapodik->sekolah_asal;
        }
        if (empty($additional['citizenship'])) {
            $additional['citizenship'] = 'Indonesia (WNI)';
        }
        if (empty($additional['accepted_program'])) {
            $inferred = $this->inferProgramKeahlian($rombel?->kelas?->nama_kelas ?? $student->dapodik?->rombel_saat_ini);
            if ($inferred) {
                $additional['accepted_program'] = $inferred;
            }
        }
        if ($student->penempatan) {
            if (empty($additional['pkl_company']) && $student->penempatan->industri?->nama_industri) {
                $additional['pkl_company'] = $student->penempatan->industri->nama_industri;
            }
            if (empty($additional['pkl_address']) && $student->penempatan->industri?->alamat) {
                $additional['pkl_address'] = $student->penempatan->industri->alamat;
            }
            if (empty($additional['pkl_period']) && $student->penempatan->tanggal_mulai) {
                $additional['pkl_period'] = $student->penempatan->tanggal_mulai_formatted . ' s.d. ' . $student->penempatan->tanggal_selesai_formatted;
            }
        }
        if ($student->prakerinRapor) {
            if (empty($additional['pkl_company']) && $student->prakerinRapor->tempat_pkl) {
                $additional['pkl_company'] = $student->prakerinRapor->tempat_pkl;
            }
            if (empty($additional['pkl_score']) && is_array($student->prakerinRapor->items)) {
                $scores = collect($student->prakerinRapor->items)
                    ->pluck('skor')
                    ->filter(fn ($v) => is_numeric($v))
                    ->map(fn ($v) => (float) $v);
                if ($scores->isNotEmpty()) {
                    $avgScore = round((float) $scores->avg(), 2);
                    $predikat = $avgScore >= 90 ? 'Sangat Baik' : ($avgScore >= 80 ? 'Baik' : ($avgScore >= 70 ? 'Cukup' : 'Kurang'));
                    $additional['pkl_score'] = "{$avgScore} ({$predikat})";
                }
            }
        }
        $book->additional_data = $additional;
        $book->updated_by = Auth::id();
        $book->save();

        // Tarik nilai dari NilaiUjianSemester
        $nilaiRows = NilaiUjianSemester::with(['ujianSemester.tahunPelajaran', 'mataPelajaran'])
            ->where('master_siswa_id', $student->id)
            ->get();

        $syncedPeriods = 0;
        if ($nilaiRows->isNotEmpty()) {
            $grouped = $nilaiRows->groupBy(function (NilaiUjianSemester $row) {
                $tahun = $row->ujianSemester?->tahunPelajaran?->tahun ?? 'Tahun Aktif';
                $semRaw = strtolower((string) ($row->ujianSemester?->semester ?? $row->ujianSemester?->tahunPelajaran?->semester ?? 'ganjil'));
                $semester = str_contains($semRaw, 'genap') || $semRaw === '2' ? 'Genap' : 'Ganjil';
                return $tahun . '|' . $semester;
            });

            foreach ($grouped as $key => $items) {
                [$schoolYear, $semester] = explode('|', $key, 2);
                $first = $items->first();

                $grades = $items->groupBy(fn ($r) => $r->mataPelajaran?->nama_mapel ?? $r->nama_mapel ?? 'Mata Pelajaran')
                    ->map(function ($subjectRows, $subjectName) {
                        $avg = round((float) $subjectRows->avg(fn ($r) => $r->nilai_akhir ?? $r->nilai ?? 0), 2);
                        return [
                            'subject' => (string) $subjectName,
                            'score' => $avg,
                        ];
                    })
                    ->values()
                    ->all();

                $existingPeriod = $book->periods()
                    ->where('school_year', $schoolYear)
                    ->where('semester', $semester)
                    ->first();

                if ($existingPeriod) {
                    if (empty($existingPeriod->grades)) {
                        $existingPeriod->update([
                            'grades' => $grades,
                            'updated_by' => Auth::id(),
                        ]);
                        $syncedPeriods++;
                    }
                } else {
                    $book->periods()->create([
                        'tahun_pelajaran_id' => $first->ujianSemester?->tahun_pelajaran_id,
                        'rombel_id' => $first->rombel_id ?? $rombel?->id,
                        'school_year' => $schoolYear,
                        'semester' => $semester,
                        'grades' => $grades,
                        'extracurriculars' => [],
                        'sick_days' => 0,
                        'permitted_days' => 0,
                        'absent_days' => 0,
                        'conduct' => 'Baik',
                        'updated_by' => Auth::id(),
                    ]);
                    $syncedPeriods++;
                }
            }
        }

        return $syncedPeriods;
    }

    public function storePeriod(Request $request, MasterSiswa $student)
    {
        $rombel = $this->authorizeStudent($student);
        $book = StudentMasterBook::firstOrCreate(
            ['master_siswa_id' => $student->id],
            ['student_status' => 'aktif', 'updated_by' => Auth::id()]
        );

        // Bersihkan baris kosong pada grades & extracurriculars sebelum validasi
        $cleanGrades = collect($request->input('grades', []))
            ->filter(fn ($row) => filled($row['subject'] ?? null) || filled($row['score'] ?? null))
            ->values()
            ->all();

        $cleanEkskul = collect($request->input('extracurriculars', []))
            ->filter(fn ($row) => filled($row['name'] ?? null))
            ->values()
            ->all();

        $request->merge([
            'grades' => $cleanGrades,
            'extracurriculars' => $cleanEkskul,
        ]);

        $validated = $request->validate([
            'period_id' => ['nullable', 'integer'],
            'tahun_pelajaran_id' => ['nullable', 'exists:tahun_pelajaran,id'],
            'school_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'grades' => ['nullable', 'array', 'max:60'],
            'grades.*.subject' => ['required', 'string', 'max:255'],
            'grades.*.score' => ['required', 'numeric', 'min:0', 'max:100'],
            'extracurriculars' => ['nullable', 'array', 'max:20'],
            'extracurriculars.*.name' => ['required', 'string', 'max:255'],
            'extracurriculars.*.predicate' => ['nullable', 'string', 'max:100'],
            'extracurriculars.*.description' => ['nullable', 'string', 'max:500'],
            'sick_days' => ['required', 'integer', 'min:0', 'max:366'],
            'permitted_days' => ['required', 'integer', 'min:0', 'max:366'],
            'absent_days' => ['required', 'integer', 'min:0', 'max:366'],
            'conduct' => ['nullable', 'string', 'max:100'],
            'development_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $period = null;
        if (! empty($validated['period_id'])) {
            $period = $book->periods()->findOrFail($validated['period_id']);
        }

        $payload = Arr::except($validated, 'period_id') + [
            'rombel_id' => $period?->rombel_id ?? $rombel?->id,
            'updated_by' => Auth::id(),
        ];

        if ($period) {
            $period->update($payload);
        } else {
            $book->periods()->updateOrCreate(
                ['school_year' => $payload['school_year'], 'semester' => $payload['semester']],
                $payload
            );
        }

        return back()->with('success', 'Riwayat akademik semester berhasil disimpan.');
    }

    public function destroyPeriod(MasterSiswa $student, StudentMasterBookPeriod $period)
    {
        $this->authorizeStudent($student);
        abort_unless($period->masterBook?->master_siswa_id === $student->id, 404);
        $period->delete();

        return back()->with('success', 'Riwayat semester berhasil dihapus.');
    }

    public function storeAttachment(Request $request, MasterSiswa $student)
    {
        $this->authorizeStudent($student);
        $book = StudentMasterBook::firstOrCreate(
            ['master_siswa_id' => $student->id],
            ['student_status' => 'aktif', 'updated_by' => Auth::id()]
        );

        $validated = $request->validate([
            'category' => ['required', Rule::in(['foto', 'akta', 'kartu_keluarga', 'ijazah', 'kesehatan', 'prestasi', 'mutasi', 'lainnya'])],
            'title' => ['required', 'string', 'max:255'],
            'files' => ['required', 'array', 'max:10'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ]);

        foreach ($request->file('files') as $file) {
            $path = $file->store("buku-induk/{$student->id}");
            $book->attachments()->create([
                'category' => $validated['category'],
                'title' => $validated['title'],
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);
        }

        return back()->with('success', 'Lampiran dokumen Buku Induk berhasil diunggah.');
    }

    public function downloadAttachment(MasterSiswa $student, StudentMasterBookAttachment $attachment)
    {
        $this->authorizeStudent($student);
        abort_unless($attachment->masterBook?->master_siswa_id === $student->id, 404);
        abort_unless(Storage::exists($attachment->file_path), 404);

        return Storage::download($attachment->file_path, $attachment->original_name);
    }

    public function destroyAttachment(MasterSiswa $student, StudentMasterBookAttachment $attachment)
    {
        $this->authorizeStudent($student);
        abort_unless($attachment->masterBook?->master_siswa_id === $student->id, 404);
        Storage::delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }

    public function printStudent(Request $request, MasterSiswa $student, StudentMasterBookPdfService $pdfService)
    {
        $rombel = $this->authorizeStudent($student);
        $student->load([
            'dapodik',
            'penempatan.industri',
            'penempatan.guruPembimbing',
            'prestasis',
            'transcriptDiplomaNumber',
            'masterBook.periods.rombel.kelas',
            'masterBook.attachments',
            'rombels.kelas',
            'rombels.tahunPelajaran',
            'rombels.waliKelas',
        ]);

        $disposition = $request->boolean('download') ? 'attachment' : 'inline';
        $filename = 'Buku_Induk_' . $student->nis . '_' . str($student->nama_lengkap)->slug('_') . '.pdf';

        return response($pdfService->studentPacket($student, $rombel), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
        ]);
    }

    public function printClass(Rombel $rombel, StudentMasterBookPdfService $pdfService)
    {
        if (! $this->hasGlobalAccess()) {
            abort_unless($this->homeroomRombels()->contains('id', $rombel->id), 403);
        }

        $rombel->load([
            'kelas',
            'tahunPelajaran',
            'waliKelas',
            'siswa' => fn ($query) => $query
                ->with([
                    'dapodik',
                    'penempatan.industri',
                    'penempatan.guruPembimbing',
                    'prestasis',
                    'transcriptDiplomaNumber',
                    'masterBook.periods.rombel.kelas',
                    'masterBook.attachments',
                ])
                ->orderBy('nama_lengkap'),
        ]);

        abort_if($rombel->siswa->isEmpty(), 422, 'Rombel belum memiliki siswa.');

        $filename = 'Buku_Induk_Kelas_' . str($rombel->kelas?->nama_kelas ?? 'kelas')->slug('_') . '.pdf';

        return response($pdfService->classPacket($rombel), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$filename}\"",
        ]);
    }

    private function authorizeStudent(MasterSiswa $student): ?Rombel
    {
        if ($this->hasGlobalAccess()) {
            return $student->rombels()
                ->with(['kelas', 'tahunPelajaran', 'waliKelas'])
                ->orderByDesc('rombels.id')
                ->first();
        }

        $rombel = $this->homeroomRombels()
            ->first(fn (Rombel $item) => $item->siswa()->where('master_siswa.id', $student->id)->exists());

        abort_unless($rombel, 403, 'Siswa bukan anggota kelas binaan aktif Anda.');

        return $rombel;
    }

    private function availableRombels(bool $isGlobal, ?int $tahunPelajaranId): Collection
    {
        if (! $isGlobal) {
            return $this->homeroomRombels();
        }

        return Rombel::query()
            ->with(['kelas', 'tahunPelajaran', 'waliKelas'])
            ->withCount('siswa')
            ->when($tahunPelajaranId, fn ($q) => $q->where('tahun_pelajaran_id', $tahunPelajaranId))
            ->get()
            ->sortBy(fn (Rombel $r) => $r->kelas?->nama_kelas ?? '')
            ->values();
    }

    private function homeroomRombels(): Collection
    {
        return Rombel::query()
            ->with(['kelas', 'tahunPelajaran', 'waliKelas'])
            ->withCount('siswa')
            ->where('wali_kelas_id', Auth::id())
            ->whereHas('tahunPelajaran', fn ($query) => $query->where('is_active', true))
            ->get()
            ->sortBy(fn (Rombel $r) => $r->kelas?->nama_kelas ?? '')
            ->values();
    }

    private function inferProgramKeahlian(?string $namaKelas): ?string
    {
        if (! $namaKelas) {
            return null;
        }

        $upper = strtoupper($namaKelas);
        return match (true) {
            str_contains($upper, 'RPL') || str_contains($upper, 'PPLG') => 'Pengembangan Perangkat Lunak dan Gim (RPL)',
            str_contains($upper, 'TKJ') || str_contains($upper, 'TJKT') => 'Teknik Jaringan Komputer dan Telekomunikasi (TKJ)',
            str_contains($upper, 'TEL') || str_contains($upper, 'TJA') => 'Teknik Jaringan Akses Telekomunikasi',
            str_contains($upper, 'ANI') => 'Animasi',
            str_contains($upper, 'DKV') || str_contains($upper, 'MM') => 'Desain Komunikasi Visual (DKV)',
            default => null,
        };
    }
}
