<?php

namespace App\Services;

use App\Models\EraporLegerBatch;
use App\Models\MasterSiswa;
use App\Models\Rombel;
use App\Models\StudentMasterBook;
use App\Models\TahunPelajaran;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;

class EraporLegerImportService
{
    private ?Collection $cachedStudents = null;

    private ?Collection $cachedRombels = null;

    private ?Collection $cachedTahunPelajarans = null;

    /**
     * Import satu file Excel Leger e-Rapor (.xlsx / .xls) ke database per kelas & semester.
     */
    public function importFile(
        string $filePath,
        string $originalFilename,
        ?int $uploadedBy = null,
        ?string $overrideSchoolYear = null,
        ?string $overrideSemester = null,
        bool $syncToMasterBookPeriod = true
    ): EraporLegerBatch {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestDataRow();
        $highestCol = $sheet->getHighestDataColumn();
        $highestColIdx = Coordinate::columnIndexFromString($highestCol);

        if ($highestRow < 6 || $highestColIdx < 5) {
            throw new RuntimeException("Format berkas '{$originalFilename}' terlalu pendek atau bukan format Leger Nilai e-Rapor.");
        }

        // Baca seluruh sheet sebagai array 1-based row & 1-based column index
        $grid = [];
        for ($r = 1; $r <= $highestRow; $r++) {
            $grid[$r] = [];
            for ($c = 1; $c <= $highestColIdx; $c++) {
                $colLetter = Coordinate::stringFromColumnIndex($c);
                $val = $sheet->getCell($colLetter . $r)->getCalculatedValue();
                $grid[$r][$c] = is_string($val) ? trim($val) : $val;
            }
        }

        // Sebarkan nilai merged cells ke seluruh sel dalam rentang merge untuk baris header (baris 1..12)
        $expandedHeader = $grid;
        foreach ($sheet->getMergeCells() as $mergeRange) {
            [$startCell, $endCell] = Coordinate::splitRange($mergeRange)[0];
            [$startColStr, $startRow] = Coordinate::coordinateFromString($startCell);
            [$endColStr, $endRow] = Coordinate::coordinateFromString($endCell);
            $startRow = (int) $startRow;
            $endRow = (int) $endRow;

            if ($startRow > 12) {
                continue;
            }

            $startCol = Coordinate::columnIndexFromString($startColStr);
            $endCol = Coordinate::columnIndexFromString($endColStr);
            $anchorVal = $grid[$startRow][$startCol] ?? null;

            for ($r = $startRow; $r <= min($endRow, 12); $r++) {
                for ($c = $startCol; $c <= $endCol; $c++) {
                    if ($expandedHeader[$r][$c] === null || $expandedHeader[$r][$c] === '') {
                        $expandedHeader[$r][$c] = $anchorVal;
                    }
                }
            }
        }

        // 1. Deteksi Metadata (Tahun Pelajaran, Semester, Sekolah, Kelas)
        $titleText = $this->collectRowText($grid[1] ?? []);
        $detectedYear = null;
        if (preg_match('/(\d{4})\s*\/\s*(\d{4})/u', $titleText, $ym)) {
            $detectedYear = $ym[1] . '/' . $ym[2];
        }

        $detectedSemester = null;
        if (preg_match('/\b(GANJIL|GENAP)\b/iu', $titleText, $sm)) {
            $detectedSemester = ucfirst(strtolower($sm[1]));
        } elseif (preg_match('/SEMESTER\s*(1|I\b|2|II\b)/iu', $titleText, $sm2)) {
            $detectedSemester = in_array(strtoupper($sm2[1]), ['2', 'II'], true) ? 'Genap' : 'Ganjil';
        }

        $schoolName = null;
        $className = null;
        for ($r = 1; $r <= 6; $r++) {
            $firstCol = mb_strtolower((string) ($grid[$r][1] ?? ''));
            if (str_contains($firstCol, 'sekolah')) {
                $schoolName = $this->extractColonValue($grid[$r]);
            } elseif ($firstCol === 'kelas' || str_starts_with($firstCol, 'kelas ') || str_starts_with($firstCol, 'rombel')) {
                $className = $this->extractColonValue($grid[$r]);
            }
        }

        if (! $className) {
            // Fallback dari nama file misal f_leger_X ANIMASI.xlsx
            $base = pathinfo($originalFilename, PATHINFO_FILENAME);
            $base = preg_replace('/^(f_leger_|leger_nilai_|leger_)/iu', '', $base) ?? $base;
            $className = trim(str_replace('_', ' ', $base)) ?: 'KELAS';
        }

        $schoolYear = trim((string) ($overrideSchoolYear ?: $detectedYear ?: $this->activeTahunString()));
        $semester = $this->normalizeSemester($overrideSemester ?: $detectedSemester ?: 'Ganjil');
        $className = preg_replace('/\s+/u', ' ', trim($className)) ?: 'KELAS';

        // 2. Cari baris header utama (baris yang memuat NAMA SISWA)
        $headerRow = null;
        for ($r = 1; $r <= min(12, $highestRow); $r++) {
            for ($c = 1; $c <= min(6, $highestColIdx); $c++) {
                $cellUpper = mb_strtoupper((string) ($grid[$r][$c] ?? ''));
                if (str_contains($cellUpper, 'NAMA SISWA') || $cellUpper === 'NAMA PESERTA DIDIK') {
                    $headerRow = $r;
                    break 2;
                }
            }
        }

        if (! $headerRow) {
            throw new RuntimeException("Header tabel 'NAMA SISWA' tidak ditemukan pada berkas '{$originalFilename}'.");
        }

        // Cari baris pertama data siswa (kolom NO berupa angka >= 1 dan NAMA SISWA terisi)
        $firstStudentRow = null;
        for ($r = $headerRow + 1; $r <= $highestRow; $r++) {
            $noCell = $grid[$r][1] ?? null;
            $nameCell = trim((string) ($grid[$r][2] ?? ''));
            if (is_numeric($noCell) && (int) $noCell >= 1 && $nameCell !== '' && ! in_array(mb_strtoupper($nameCell), ['NAMA SISWA', 'REG'], true)) {
                $firstStudentRow = $r;
                break;
            }
        }

        if (! $firstStudentRow) {
            throw new RuntimeException("Tidak ditemukan baris nilai siswa pada berkas '{$originalFilename}'.");
        }

        // 3. Parse blok KETERANGAN MAPEL di bagian bawah sheet terlebih dahulu (urutan FIFO per kode)
        $legendQueues = [];
        $inLegend = false;
        for ($r = $firstStudentRow; $r <= $highestRow; $r++) {
            $rowJoined = $this->collectRowText($grid[$r]);
            if (str_contains(mb_strtoupper($rowJoined), 'KETERANGAN MAPEL')) {
                $inLegend = true;
                continue;
            }

            if ($inLegend) {
                for ($c = 1; $c <= min(6, $highestColIdx); $c++) {
                    $text = trim((string) ($grid[$r][$c] ?? ''));
                    if ($text !== '' && preg_match('/^([A-Z0-9\-_\/\.]+)\s*:\s*(.+)$/iu', $text, $lm)) {
                        $codeKey = mb_strtoupper(trim($lm[1]));
                        $fullName = preg_replace('/\s+/u', ' ', trim($lm[2])) ?: trim($lm[2]);
                        $legendQueues[$codeKey][] = $fullName;
                    }
                }
            }
        }

        // 4. Petakan kolom identitas, Mata Pelajaran, Ketidakhadiran (S/I/A), dan Ekstrakurikuler
        $colNo = 1;
        $colName = 2;
        $colNisn = 3;
        $colNis = 4;

        for ($c = 1; $c <= min(6, $highestColIdx); $c++) {
            $label = mb_strtoupper(trim((string) ($expandedHeader[$headerRow][$c] ?? '')));
            if ($label === 'NO' || $label === 'NO.') {
                $colNo = $c;
            } elseif (str_contains($label, 'NAMA')) {
                $colName = $c;
            } elseif ($label === 'NISN') {
                $colNisn = $c;
            } elseif ($label === 'NIS' || $label === 'NIPD') {
                $colNis = $c;
            }
        }

        $subjectColumns = [];
        $attendanceCols = ['sick' => null, 'permitted' => null, 'absent' => null];
        $ekskulColumns = [];

        $subHeaderEnd = max($headerRow, $firstStudentRow - 1);

        for ($c = max($colNis, $colNisn) + 1; $c <= $highestColIdx; $c++) {
            $topGroup = mb_strtoupper(trim((string) ($expandedHeader[$headerRow][$c] ?? '')));
            $subLabels = [];
            for ($sr = $headerRow + 1; $sr <= $subHeaderEnd; $sr++) {
                $val = trim((string) ($grid[$sr][$c] ?? $expandedHeader[$sr][$c] ?? ''));
                if ($val !== '' && mb_strtoupper($val) !== $topGroup) {
                    $subLabels[] = $val;
                }
            }

            $bottomLabel = ! empty($subLabels) ? end($subLabels) : '';
            $firstSubLabel = $subLabels[0] ?? '';
            $bottomUpper = mb_strtoupper($bottomLabel);

            // Cek Ketidakhadiran
            if (str_contains($topGroup, 'KETIDAKHADIRAN') || in_array($bottomUpper, ['SAKIT', 'IZIN', 'ALPA', 'ALPHA', 'TANPA KETERANGAN'], true)) {
                if (str_contains($bottomUpper, 'SAKIT')) {
                    $attendanceCols['sick'] = $c;
                } elseif (str_contains($bottomUpper, 'IZIN') || str_contains($bottomUpper, 'IJIN')) {
                    $attendanceCols['permitted'] = $c;
                } elseif (str_contains($bottomUpper, 'ALPA') || str_contains($bottomUpper, 'ALPHA') || str_contains($bottomUpper, 'TANPA')) {
                    $attendanceCols['absent'] = $c;
                }
                continue;
            }

            // Cek Ekstrakurikuler
            if (str_contains($topGroup, 'EKSTRA') || str_contains($topGroup, 'EKSKUL')) {
                $ekskulName = $firstSubLabel ?: $bottomLabel;
                if ($ekskulName !== '') {
                    $ekskulColumns[] = [
                        'col_idx' => $c,
                        'col' => Coordinate::stringFromColumnIndex($c),
                        'name' => $ekskulName,
                    ];
                }
                continue;
            }

            // Cek Mata Pelajaran
            if (str_contains($topGroup, 'MATA PELAJARAN') || $firstSubLabel !== '') {
                $code = $firstSubLabel ?: $topGroup;
                if ($code === '' || in_array(mb_strtoupper($code), ['JUMLAH', 'RATA-RATA', 'RATA RATA', 'RANK', 'PERINGKAT'], true)) {
                    continue;
                }

                $codeUpper = mb_strtoupper($code);
                $fullName = ! empty($legendQueues[$codeUpper])
                    ? array_shift($legendQueues[$codeUpper])
                    : $code;

                $type = ($bottomLabel !== '' && $bottomLabel !== $code) ? $bottomLabel : 'Reg';

                $subjectColumns[] = [
                    'col_idx' => $c,
                    'col' => Coordinate::stringFromColumnIndex($c),
                    'code' => $code,
                    'name' => $fullName,
                    'type' => $type,
                ];
            }
        }

        // Jika ada dua mapel dengan nama lengkap sama persis tapi kode berbeda (misal KKA & DDA), bedakan dengan kode
        $nameFreq = [];
        foreach ($subjectColumns as $sc) {
            $normName = mb_strtolower($sc['name']);
            $nameFreq[$normName] = ($nameFreq[$normName] ?? 0) + 1;
        }
        foreach ($subjectColumns as &$sc) {
            $normName = mb_strtolower($sc['name']);
            if (($nameFreq[$normName] ?? 0) > 1 && mb_strtolower($sc['name']) !== mb_strtolower($sc['code'])) {
                $sc['display_name'] = $sc['name'] . ' (' . $sc['code'] . ')';
            } else {
                $sc['display_name'] = $sc['name'];
            }
        }
        unset($sc);

        // 5. Cocokkan TahunPelajaran & Rombel
        $matchedTahun = $this->matchTahunPelajaran($schoolYear, $semester);
        $matchedRombel = $this->matchRombel($className, $schoolYear);

        // 6. Baca seluruh baris siswa
        $parsedStudents = [];
        for ($r = $firstStudentRow; $r <= $highestRow; $r++) {
            $noVal = $grid[$r][$colNo] ?? null;
            $studentName = trim((string) ($grid[$r][$colName] ?? ''));

            if ($studentName === '') {
                if (! is_numeric($noVal)) {
                    // Berhenti jika sudah keluar dari tabel siswa (misal masuk KETERANGAN MAPEL)
                    $rowTextUpper = mb_strtoupper($this->collectRowText($grid[$r]));
                    if (str_contains($rowTextUpper, 'KETERANGAN MAPEL')) {
                        break;
                    }
                    continue;
                }
            }

            if (! is_numeric($noVal) || (int) $noVal <= 0) {
                $rowTextUpper = mb_strtoupper($this->collectRowText($grid[$r]));
                if (str_contains($rowTextUpper, 'KETERANGAN MAPEL')) {
                    break;
                }
                continue;
            }

            $rawNisn = $this->normalizeIdentifier($grid[$r][$colNisn] ?? null, true);
            $rawNis = $this->normalizeIdentifier($grid[$r][$colNis] ?? null, false);

            $grades = [];
            $numericScores = [];
            foreach ($subjectColumns as $idx => $sc) {
                $cellVal = $grid[$r][$sc['col_idx']] ?? null;
                $score = is_numeric($cellVal) ? round((float) $cellVal, 2) : null;
                if ($score !== null) {
                    $numericScores[] = $score;
                }

                $grades[] = [
                    'no' => $idx + 1,
                    'code' => $sc['code'],
                    'subject' => $sc['name'],
                    'display_subject' => $sc['display_name'],
                    'type' => $sc['type'],
                    'score' => $score,
                ];
            }

            $totalScore = count($numericScores) > 0 ? round(array_sum($numericScores), 2) : null;
            $avgScore = count($numericScores) > 0 ? round(array_sum($numericScores) / count($numericScores), 2) : null;

            $sickDays = $attendanceCols['sick'] ? max(0, (int) ($grid[$r][$attendanceCols['sick']] ?? 0)) : 0;
            $permittedDays = $attendanceCols['permitted'] ? max(0, (int) ($grid[$r][$attendanceCols['permitted']] ?? 0)) : 0;
            $absentDays = $attendanceCols['absent'] ? max(0, (int) ($grid[$r][$attendanceCols['absent']] ?? 0)) : 0;

            $extracurriculars = [];
            foreach ($ekskulColumns as $ec) {
                $rawPred = trim((string) ($grid[$r][$ec['col_idx']] ?? ''));
                if ($rawPred === '' || $rawPred === '-') {
                    continue;
                }

                $extracurriculars[] = [
                    'name' => $ec['name'],
                    'code' => $rawPred,
                    'predicate' => $this->expandEkskulPredicate($rawPred),
                ];
            }

            $matchedStudent = $this->matchStudent($studentName, $rawNisn, $rawNis, $matchedRombel, $className);

            $parsedStudents[] = [
                'master_siswa_id' => $matchedStudent?->id,
                'matched_student' => $matchedStudent,
                'row_number' => (int) $noVal,
                'student_name' => $studentName,
                'nisn' => $rawNisn,
                'nis' => $rawNis ?: $matchedStudent?->nis,
                'grades' => $grades,
                'total_score' => $totalScore,
                'average_score' => $avgScore,
                'sick_days' => $sickDays,
                'permitted_days' => $permittedDays,
                'absent_days' => $absentDays,
                'extracurriculars' => $extracurriculars,
            ];
        }

        if (empty($parsedStudents)) {
            throw new RuntimeException("Tidak ada data nilai siswa yang valid pada berkas '{$originalFilename}'.");
        }

        // Hitung peringkat kelas (class_rank) berdasarkan rata-rata & jumlah nilai
        $sortedIndices = array_keys($parsedStudents);
        usort($sortedIndices, function (int $a, int $b) use ($parsedStudents) {
            return [
                $parsedStudents[$b]['average_score'] ?? -1,
                $parsedStudents[$b]['total_score'] ?? -1,
            ] <=> [
                $parsedStudents[$a]['average_score'] ?? -1,
                $parsedStudents[$a]['total_score'] ?? -1,
            ];
        });

        $currentRank = 0;
        $prevAvg = null;
        $prevTotal = null;
        foreach ($sortedIndices as $pos => $sIdx) {
            $avg = $parsedStudents[$sIdx]['average_score'];
            $tot = $parsedStudents[$sIdx]['total_score'];
            if ($avg === null) {
                $parsedStudents[$sIdx]['class_rank'] = null;
                continue;
            }
            if ($avg !== $prevAvg || $tot !== $prevTotal) {
                $currentRank = $pos + 1;
                $prevAvg = $avg;
                $prevTotal = $tot;
            }
            $parsedStudents[$sIdx]['class_rank'] = $currentRank;
        }

        // Bersihkan metadata kolom untuk disimpan JSON
        $storedSubjects = array_map(fn (array $sc) => [
            'col' => $sc['col'],
            'code' => $sc['code'],
            'name' => $sc['name'],
            'display_name' => $sc['display_name'],
            'type' => $sc['type'],
        ], $subjectColumns);

        $storedEkskuls = array_map(fn (array $ec) => [
            'col' => $ec['col'],
            'name' => $ec['name'],
        ], $ekskulColumns);

        // 7. Simpan dalam transaksi database (Upsert batch pada kombinasi school_year + semester + class_name)
        return DB::transaction(function () use (
            $matchedTahun,
            $matchedRombel,
            $schoolYear,
            $semester,
            $className,
            $schoolName,
            $storedSubjects,
            $storedEkskuls,
            $originalFilename,
            $uploadedBy,
            $parsedStudents,
            $syncToMasterBookPeriod
        ) {
            $existingBatch = EraporLegerBatch::query()
                ->where('school_year', $schoolYear)
                ->where('semester', $semester)
                ->whereRaw('LOWER(class_name) = ?', [mb_strtolower($className)])
                ->first();

            $matchedCount = collect($parsedStudents)->whereNotNull('master_siswa_id')->count();
            $totalCount = count($parsedStudents);

            $batchPayload = [
                'tahun_pelajaran_id' => $matchedTahun?->id,
                'rombel_id' => $matchedRombel?->id,
                'school_year' => $schoolYear,
                'semester' => $semester,
                'class_name' => $className,
                'school_name' => $schoolName,
                'subject_columns' => $storedSubjects,
                'ekskul_columns' => $storedEkskuls,
                'original_filename' => $originalFilename,
                'total_rows' => $totalCount,
                'matched_rows' => $matchedCount,
                'unmatched_rows' => max(0, $totalCount - $matchedCount),
                'uploaded_by' => $uploadedBy,
            ];

            if ($existingBatch) {
                $existingBatch->update($batchPayload);
                $existingBatch->entries()->delete();
                $batch = $existingBatch;
            } else {
                $batch = EraporLegerBatch::create($batchPayload);
            }

            foreach ($parsedStudents as $row) {
                $matchedStudent = $row['matched_student'];
                unset($row['matched_student']);

                $entry = $batch->entries()->create($row);

                if ($syncToMasterBookPeriod && $matchedStudent) {
                    $this->syncEntryToStudentMasterBook($matchedStudent, $batch, $entry->toArray(), $uploadedBy);
                }
            }

            return $batch->fresh(['entries.student', 'rombel.kelas', 'uploader']);
        });
    }

    /**
     * Sinkronkan 1 entry leger ke StudentMasterBookPeriod (Bagian G) agar Buku Induk konsisten.
     */
    public function syncEntryToStudentMasterBook(
        MasterSiswa $student,
        EraporLegerBatch $batch,
        array $entryData,
        ?int $userId = null
    ): void {
        $book = StudentMasterBook::firstOrCreate(
            ['master_siswa_id' => $student->id],
            [
                'previous_school' => $student->dapodik?->sekolah_asal,
                'student_status' => $student->status === 'alumni' ? 'lulus' : ($student->status ?? 'aktif'),
                'updated_by' => $userId,
            ]
        );

        $periodGrades = collect($entryData['grades'] ?? [])
            ->filter(fn ($g) => isset($g['score']) && is_numeric($g['score']))
            ->map(fn ($g) => [
                'subject' => (string) ($g['display_subject'] ?? $g['subject'] ?? $g['code']),
                'score' => (float) $g['score'],
            ])
            ->values()
            ->all();

        $periodEkskuls = collect($entryData['extracurriculars'] ?? [])
            ->map(fn ($ek) => [
                'name' => (string) ($ek['name'] ?? ''),
                'predicate' => (string) ($ek['predicate'] ?? $ek['code'] ?? 'Baik'),
                'description' => 'Nilai Ekstrakurikuler e-Rapor (' . ($ek['code'] ?? '-') . ')',
            ])
            ->values()
            ->all();

        $book->periods()->updateOrCreate(
            [
                'school_year' => $batch->school_year,
                'semester' => $batch->semester,
            ],
            [
                'tahun_pelajaran_id' => $batch->tahun_pelajaran_id,
                'rombel_id' => $batch->rombel_id,
                'grades' => $periodGrades,
                'extracurriculars' => $periodEkskuls,
                'sick_days' => (int) ($entryData['sick_days'] ?? 0),
                'permitted_days' => (int) ($entryData['permitted_days'] ?? 0),
                'absent_days' => (int) ($entryData['absent_days'] ?? 0),
                'conduct' => 'Baik',
                'updated_by' => $userId,
            ]
        );
    }

    /**
     * Coba hubungkan ulang seluruh entry yang belum memiliki master_siswa_id pada suatu batch.
     */
    public function relinkUnmatchedEntries(EraporLegerBatch $batch, ?int $userId = null): int
    {
        $this->cachedStudents = null; // Refresh cache
        $batch->loadMissing(['entries', 'rombel.kelas']);

        $newlyMatched = 0;
        foreach ($batch->entries as $entry) {
            if ($entry->master_siswa_id) {
                continue;
            }

            $matched = $this->matchStudent(
                $entry->student_name,
                $entry->nisn,
                $entry->nis,
                $batch->rombel,
                $batch->class_name
            );

            if ($matched) {
                $entry->update([
                    'master_siswa_id' => $matched->id,
                    'nis' => $entry->nis ?: $matched->nis,
                ]);
                $this->syncEntryToStudentMasterBook($matched, $batch, $entry->fresh()->toArray(), $userId);
                $newlyMatched++;
            }
        }

        $batch->refreshCounts();

        return $newlyMatched;
    }

    public function matchStudent(
        string $studentName,
        ?string $nisn,
        ?string $nis,
        ?Rombel $matchedRombel,
        string $className
    ): ?MasterSiswa {
        $students = $this->allStudents();

        // 1. Cocokkan via NIS
        if ($nis && $nis !== '-') {
            $byNis = $students->first(fn (MasterSiswa $s) => (string) $s->nis === $nis || (string) $s->dapodik?->nipd === $nis);
            if ($byNis) {
                return $byNis;
            }
        }

        // 2. Cocokkan via NISN (exact atau tanpa leading zero)
        if ($nisn && $nisn !== '-') {
            $trimmedNisn = ltrim($nisn, '0');
            $byNisn = $students->first(function (MasterSiswa $s) use ($nisn, $trimmedNisn) {
                $dbNisn = trim((string) ($s->dapodik?->nisn ?? ''));
                if ($dbNisn === '') {
                    return false;
                }

                return $dbNisn === $nisn || ($trimmedNisn !== '' && ltrim($dbNisn, '0') === $trimmedNisn);
            });
            if ($byNisn) {
                return $byNisn;
            }
        }

        // 3. Cocokkan via Nama Lengkap dalam Rombel / Kelas yang sesuai
        $normTargetName = $this->normalizeName($studentName);
        $normClass = $this->normalizeClassName($className);

        if ($normTargetName !== '') {
            $inClassCandidates = $students->filter(function (MasterSiswa $s) use ($normTargetName, $matchedRombel, $normClass) {
                if ($this->normalizeName($s->nama_lengkap) !== $normTargetName) {
                    return false;
                }

                if ($matchedRombel && $s->rombels->contains('id', $matchedRombel->id)) {
                    return true;
                }

                foreach ($s->rombels as $r) {
                    if ($this->normalizeClassName($r->kelas?->nama_kelas ?? '') === $normClass) {
                        return true;
                    }
                }

                return $this->normalizeClassName($s->dapodik?->rombel_saat_ini ?? '') === $normClass;
            });

            if ($inClassCandidates->count() === 1) {
                return $inClassCandidates->first();
            }

            // 4. Fallback nama lengkap unik secara global
            $globalCandidates = $students->filter(fn (MasterSiswa $s) => $this->normalizeName($s->nama_lengkap) === $normTargetName);
            if ($globalCandidates->count() === 1) {
                return $globalCandidates->first();
            }
        }

        return null;
    }

    private function allStudents(): Collection
    {
        if ($this->cachedStudents === null) {
            $this->cachedStudents = MasterSiswa::with(['dapodik', 'rombels.kelas'])->get();
        }

        return $this->cachedStudents;
    }

    private function matchTahunPelajaran(string $schoolYear, string $semester): ?TahunPelajaran
    {
        if ($this->cachedTahunPelajarans === null) {
            $this->cachedTahunPelajarans = TahunPelajaran::orderByDesc('is_active')->orderByDesc('id')->get();
        }

        $exact = $this->cachedTahunPelajarans->first(function (TahunPelajaran $tp) use ($schoolYear, $semester) {
            return trim((string) $tp->tahun) === $schoolYear
                && mb_strtolower(trim((string) $tp->semester)) === mb_strtolower($semester);
        });

        if ($exact) {
            return $exact;
        }

        return $this->cachedTahunPelajarans->first(fn (TahunPelajaran $tp) => trim((string) $tp->tahun) === $schoolYear);
    }

    private function matchRombel(string $className, string $schoolYear): ?Rombel
    {
        if ($this->cachedRombels === null) {
            $this->cachedRombels = Rombel::with(['kelas', 'tahunPelajaran'])->orderByDesc('id')->get();
        }

        $normTarget = $this->normalizeClassName($className);
        if ($normTarget === '') {
            return null;
        }

        // Prioritas 1: Nama kelas cocok & tahun pelajaran cocok
        $exactYear = $this->cachedRombels->first(function (Rombel $r) use ($normTarget, $schoolYear) {
            return $this->normalizeClassName($r->kelas?->nama_kelas ?? '') === $normTarget
                && trim((string) ($r->tahunPelajaran?->tahun ?? '')) === $schoolYear;
        });

        if ($exactYear) {
            return $exactYear;
        }

        // Prioritas 2: Nama kelas cocok pada tahun pelajaran aktif / terbaru
        return $this->cachedRombels->first(
            fn (Rombel $r) => $this->normalizeClassName($r->kelas?->nama_kelas ?? '') === $normTarget
        );
    }

    private function collectRowText(array $row): string
    {
        return trim(implode(' ', array_filter(array_map(fn ($v) => trim((string) $v), $row))));
    }

    private function extractColonValue(array $row): ?string
    {
        foreach ($row as $idx => $cell) {
            if ($idx === 1) {
                $str = (string) $cell;
                if (str_contains($str, ':')) {
                    $after = trim(explode(':', $str, 2)[1] ?? '');
                    if ($after !== '') {
                        return $after;
                    }
                }
                continue;
            }

            $val = trim(ltrim((string) $cell, ':'));
            if ($val !== '') {
                return $val;
            }
        }

        return null;
    }

    private function normalizeSemester(?string $raw): string
    {
        $lower = mb_strtolower(trim((string) $raw));
        if (str_contains($lower, 'genap') || $lower === '2' || $lower === 'ii') {
            return 'Genap';
        }

        return 'Ganjil';
    }

    private function normalizeIdentifier(mixed $value, bool $isNisn): ?string
    {
        if ($value === null) {
            return null;
        }

        $str = trim((string) $value);
        if ($str === '' || $str === '-' || $str === '0') {
            return null;
        }

        // Hilangkan desimal .0 jika terbaca float dari Excel
        if (preg_match('/^(\d+)\.0+$/', $str, $m)) {
            $str = $m[1];
        }

        if ($isNisn && ctype_digit($str) && strlen($str) >= 7 && strlen($str) < 10) {
            $str = str_pad($str, 10, '0', STR_PAD_LEFT);
        }

        return $str;
    }

    private function normalizeName(?string $name): string
    {
        $clean = preg_replace('/[^a-z0-9\s]/iu', ' ', mb_strtolower(trim((string) $name))) ?? '';

        return trim(preg_replace('/\s+/u', ' ', $clean) ?? '');
    }

    private function normalizeClassName(?string $className): string
    {
        $clean = mb_strtoupper(trim((string) $className));
        $clean = str_replace(['-', '_'], ' ', $clean);

        return trim(preg_replace('/\s+/u', ' ', $clean) ?? '');
    }

    private function expandEkskulPredicate(string $code): string
    {
        return match (mb_strtoupper(trim($code))) {
            'SB', 'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            'K', 'D' => 'Kurang',
            default => trim($code),
        };
    }

    private function activeTahunString(): string
    {
        $active = TahunPelajaran::where('is_active', true)->orderByDesc('id')->first()
            ?? TahunPelajaran::orderByDesc('id')->first();

        return $active?->tahun ?: now()->format('Y') . '/' . (now()->year + 1);
    }
}
