<?php

namespace App\Services;

use App\Models\CbtQuiz;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CbtExcelExportService
{
    private function applyStyle($sheet, string $range, array $style): void
    {
        $sheet->getStyle($range)->applyFromArray($style);
    }

    private function styleTableHeader($sheet, string $range, string $bg = '1E3A8A'): void
    {
        $this->applyStyle($sheet, $range, [
            'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
        ]);
    }

    private function badgeColors(string $type): array
    {
        return match ($type) {
            'good' => ['fill' => 'DCFCE7', 'font' => '166534'],
            'warn' => ['fill' => 'FEF3C7', 'font' => '92400E'],
            'bad' => ['fill' => 'FEE2E2', 'font' => '991B1B'],
            'info' => ['fill' => 'DBEAFE', 'font' => '1E40AF'],
            default => ['fill' => 'F1F5F9', 'font' => '475569'],
        };
    }

    private function styleBadge($sheet, string $cell, string $type, bool $bold = true): void
    {
        $c = $this->badgeColors($type);
        $this->applyStyle($sheet, $cell, [
            'font' => ['name' => 'Calibri', 'bold' => $bold, 'size' => 10, 'color' => ['rgb' => $c['font']]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $c['fill']]],
        ]);
    }

    private function loadStudents(CbtQuiz $quiz, ?string $rombelFilter)
    {
        $query = $quiz->results()
            ->orderBy('rombel')
            ->orderBy('nama_lengkap')
            ->orderBy('username');

        if ($rombelFilter !== null && $rombelFilter !== '' && $rombelFilter !== 'ALL') {
            $query->where('rombel', $rombelFilter);
        }

        return $query->get();
    }

    private function safeFilename(string $prefix, CbtQuiz $quiz, ?string $rombelFilter): string
    {
        $base = $quiz->fullname;
        if ($rombelFilter && $rombelFilter !== 'ALL') {
            $base .= '_' . $rombelFilter;
        }
        $safe = trim((string) preg_replace('/[^A-Za-z0-9_\-]+/', '_', $base), '_');

        return "{$prefix}_{$safe}.xlsx";
    }

    private function streamSpreadsheet(Spreadsheet $spreadsheet, string $filename): BinaryFileResponse
    {
        foreach ($spreadsheet->getAllSheets() as $ws) {
            $ws->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
            $ws->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
            $ws->getPageSetup()->setFitToWidth(1);
            $ws->getPageSetup()->setFitToHeight(0);
        }
        $spreadsheet->setActiveSheetIndex(0);

        $tmpFile = tempnam(sys_get_temp_dir(), 'cbt_xlsx_');
        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save($tmpFile);

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function exportNilai(CbtQuiz $quiz, ?string $rombelFilter = null, float $kkm = 75.0): BinaryFileResponse
    {
        $quiz->loadMissing('category');
        $students = $this->loadStudents($quiz, $rombelFilter);
        $numQuestions = max(1, (int) $quiz->question_count);
        $maxGrade = (float) ($quiz->max_grade ?: 100);
        $categoryName = $quiz->category?->name ?? '-';
        $syncedStr = $quiz->last_synced_at ? $quiz->last_synced_at->timezone('Asia/Jakarta')->format('d-m-Y H:i') : '-';
        $rombelLabel = ($rombelFilter && $rombelFilter !== 'ALL') ? $rombelFilter : 'Semua Kelas';

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Sisfo SMK Telkom Lampung')
            ->setTitle('Daftar Nilai Ujian - ' . $quiz->fullname);
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);

        $ws = $spreadsheet->getActiveSheet();
        $ws->setTitle('Daftar Nilai');

        $ws->mergeCells('A1:L1');
        $ws->setCellValue('A1', 'DAFTAR NILAI HASIL UJIAN CBT — ' . mb_strtoupper($quiz->fullname, 'UTF-8'));
        $this->applyStyle($ws, 'A1:L1', [
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $ws->getRowDimension(1)->setRowHeight(30);

        $ws->mergeCells('A2:L2');
        $ws->setCellValue('A2', "Kategori: {$categoryName}  |  Kode: {$quiz->shortname}  |  Kelas: {$rombelLabel}  |  Soal: {$numQuestions}  |  Ditarik dari CBT: {$syncedStr} WIB");
        $this->applyStyle($ws, 'A2:L2', [
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $ws->getRowDimension(2)->setRowHeight(20);

        $ws->setCellValue('A3', 'Acuan KKM:');
        $ws->setCellValue('B3', $kkm);
        $this->applyStyle($ws, 'A3:B3', [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '92400E']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $ws->getRowDimension(3)->setRowHeight(19);

        $hdrRow = 5;
        $firstRow = 6;
        $lastRow = max($firstRow, $firstRow + $students->count() - 1);

        $headers = ['No', 'NIS / Kode Peserta', 'Nama Lengkap', 'Kelas / Rombel', 'Ruang', 'Status Ujian', 'Mulai', 'Selesai', 'Durasi (Mnt)', 'Jml Benar', 'Nilai Akhir (0-100)', 'Ketuntasan'];
        foreach ($headers as $ci => $title) {
            $colL = Coordinate::stringFromColumnIndex($ci + 1);
            $ws->setCellValue("{$colL}{$hdrRow}", $title);
        }
        $this->styleTableHeader($ws, "A{$hdrRow}:L{$hdrRow}", '1E3A8A');
        $ws->getRowDimension($hdrRow)->setRowHeight(24);

        foreach ($students as $idx => $st) {
            $r = $firstRow + $idx;
            $zebra = ($idx % 2 === 1) ? 'F8FAFC' : 'FFFFFF';
            $isFinished = $st->status === 'Selesai';
            $scores = is_array($st->answers_scores) ? $st->answers_scores : [];
            $benarCount = $isFinished ? array_sum(array_map('intval', $scores)) : null;

            $ws->setCellValue("A{$r}", $idx + 1);
            $ws->setCellValueExplicit("B{$r}", (string) $st->username, DataType::TYPE_STRING);
            $ws->setCellValue("C{$r}", $st->nama_lengkap);
            $ws->setCellValue("D{$r}", $st->rombel);
            $ws->setCellValue("E{$r}", $st->ruang ?: '-');
            $ws->setCellValue("F{$r}", $st->status);
            $ws->setCellValue("G{$r}", $st->started_at ? $st->started_at->format('H:i:s') : '-');
            $ws->setCellValue("H{$r}", $st->finished_at ? $st->finished_at->format('H:i:s') : '-');
            $ws->setCellValue("I{$r}", $st->duration_minutes !== null ? $st->duration_minutes : '-');

            $this->applyStyle($ws, "A{$r}:L{$r}", [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $zebra]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $ws->getStyle("A{$r}:B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $ws->getStyle("D{$r}:L{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($isFinished) {
                $finalScore = (float) ($st->final_score ?? 0);
                $ws->setCellValue("J{$r}", $benarCount);
                $ws->setCellValue("K{$r}", $finalScore);
                $ws->setCellValue("L{$r}", "=IF(K{$r}>=\$B\$3,\"Tuntas\",\"Belum Tuntas\")");
                $ws->getStyle("K{$r}")->getNumberFormat()->setFormatCode('0.00');
                $ws->getStyle("K{$r}")->getFont()->setBold(true);
                $this->styleBadge($ws, "F{$r}", 'good', false);
                $this->styleBadge($ws, "L{$r}", $finalScore >= $kkm ? 'good' : 'bad', true);
            } else {
                $ws->setCellValue("J{$r}", '-');
                $ws->setCellValue("K{$r}", '-');
                $ws->setCellValue("L{$r}", 'Belum Ujian');
                $this->styleBadge($ws, "F{$r}", $st->status === 'Sedang Mengerjakan' ? 'warn' : 'neutral', false);
                $this->styleBadge($ws, "L{$r}", 'neutral', false);
            }
            $ws->getRowDimension($r)->setRowHeight(20);
        }

        $sumRow = $lastRow + 2;
        $ws->mergeCells("A{$sumRow}:H{$sumRow}");
        $ws->setCellValue("A{$sumRow}", 'RINGKASAN NILAI');
        $ws->setCellValue("I{$sumRow}", 'Rata-rata:');
        $ws->setCellValue("J{$sumRow}", "=IFERROR(AVERAGE(J{$firstRow}:J{$lastRow}),0)");
        $ws->setCellValue("K{$sumRow}", "=IFERROR(AVERAGE(K{$firstRow}:K{$lastRow}),0)");
        $ws->setCellValue("L{$sumRow}", "=IFERROR(COUNTIF(L{$firstRow}:L{$lastRow},\"Tuntas\")/COUNT(K{$firstRow}:K{$lastRow}),0)");
        $this->applyStyle($ws, "A{$sumRow}:L{$sumRow}", [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
        ]);
        $ws->getStyle("J{$sumRow}:K{$sumRow}")->getNumberFormat()->setFormatCode('0.00');
        $ws->getStyle("L{$sumRow}")->getNumberFormat()->setFormatCode('0.0%');

        $ws->freezePane('D6');
        $ws->setAutoFilter("A{$hdrRow}:L{$hdrRow}");
        foreach (['A' => 5, 'B' => 16, 'C' => 30, 'D' => 14, 'E' => 8, 'F' => 15, 'G' => 10, 'H' => 10, 'I' => 12, 'J' => 11, 'K' => 16, 'L' => 15] as $cl => $w) {
            $ws->getColumnDimension($cl)->setWidth($w);
        }

        return $this->streamSpreadsheet($spreadsheet, $this->safeFilename('Daftar_Nilai', $quiz, $rombelFilter));
    }

    public function exportAnalisisButirSoal(CbtQuiz $quiz, ?string $rombelFilter = null, float $kkm = 75.0): BinaryFileResponse
    {
        @set_time_limit(180);
        @ini_set('memory_limit', '512M');

        $quiz->loadMissing('category');
        $questions = is_array($quiz->questions_json) ? $quiz->questions_json : [];
        $numQuestions = count($questions);
        if ($numQuestions === 0) {
            abort(400, 'Data butir soal belum tersedia untuk ujian ini.');
        }

        $students = $this->loadStudents($quiz, $rombelFilter);
        $maxGrade = (float) ($quiz->max_grade ?: 100);
        $categoryName = $quiz->category?->name ?? '-';
        $syncedStr = $quiz->last_synced_at ? $quiz->last_synced_at->timezone('Asia/Jakarta')->format('d-m-Y H:i') : '-';
        $rombelLabel = ($rombelFilter && $rombelFilter !== 'ALL') ? $rombelFilter : 'Semua Kelas';

        $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        $maxOpt = 4;
        foreach ($questions as $q) {
            $oc = is_array($q['options'] ?? null) ? count($q['options']) : 0;
            if ($oc > $maxOpt) {
                $maxOpt = min($oc, 6);
            }
        }
        $optLetters = array_slice($letters, 0, $maxOpt);

        $finishedStudents = [];
        $rombelStats = [];
        foreach ($students as $st) {
            $rm = trim((string) $st->rombel) !== '' ? trim((string) $st->rombel) : '-';
            if (! isset($rombelStats[$rm])) {
                $rombelStats[$rm] = ['total' => 0, 'finished' => 0, 'scores' => []];
            }
            $rombelStats[$rm]['total']++;
            if ($st->status === 'Selesai') {
                $finishedStudents[] = $st;
                $rombelStats[$rm]['finished']++;
                $rombelStats[$rm]['scores'][] = (float) ($st->final_score ?? 0);
            }
        }

        $nFinished = count($finishedStudents);
        $sortedFin = $finishedStudents;
        usort($sortedFin, fn($a, $b) => ((float) $b->final_score) <=> ((float) $a->final_score));
        $groupN = $nFinished >= 4 ? max(1, (int) round($nFinished * 0.27)) : 0;
        $upperSet = $groupN > 0 ? array_slice($sortedFin, 0, $groupN) : [];
        $lowerSet = $groupN > 0 ? array_slice($sortedFin, -$groupN) : [];

        // Precompute item stats
        $itemStats = [];
        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $q = $questions[$qi];
            $benar = 0;
            $salah = 0;
            $kosong = 0;
            $optCounts = array_fill_keys($optLetters, 0);
            $xs = [];
            $ys = [];

            foreach ($finishedStudents as $fst) {
                $sc = (int) (($fst->answers_scores[$qi] ?? 0));
                $ltr = (string) (($fst->answers_letters[$qi] ?? '-'));
                $sc === 1 ? $benar++ : $salah++;
                if ($ltr === '-') {
                    $kosong++;
                } elseif (isset($optCounts[$ltr])) {
                    $optCounts[$ltr]++;
                }
                $xs[] = $sc;
                $ys[] = (float) ($fst->final_score ?? 0);
            }

            $pVal = $nFinished > 0 ? ($benar / $nFinished) : 0.0;

            $rPbis = 0.0;
            if ($nFinished >= 2) {
                $meanX = array_sum($xs) / $nFinished;
                $meanY = array_sum($ys) / $nFinished;
                $num = 0.0;
                $denX = 0.0;
                $denY = 0.0;
                for ($i = 0; $i < $nFinished; $i++) {
                    $dx = $xs[$i] - $meanX;
                    $dy = $ys[$i] - $meanY;
                    $num += $dx * $dy;
                    $denX += $dx * $dx;
                    $denY += $dy * $dy;
                }
                if ($denX > 0 && $denY > 0) {
                    $rPbis = $num / sqrt($denX * $denY);
                }
            }

            $d27 = 0.0;
            if ($groupN > 0) {
                $upR = 0;
                foreach ($upperSet as $u) {
                    $upR += (int) ($u->answers_scores[$qi] ?? 0);
                }
                $loR = 0;
                foreach ($lowerSet as $l) {
                    $loR += (int) ($l->answers_scores[$qi] ?? 0);
                }
                $d27 = ($upR - $loR) / $groupN;
            }

            $keyLtr = (string) ($q['correct_letter'] ?? '?');
            $qOptCnt = is_array($q['options'] ?? null) ? count($q['options']) : count($optLetters);
            $weakDist = [];
            for ($oi = 0; $oi < min($qOptCnt, count($optLetters)); $oi++) {
                $ol = $optLetters[$oi];
                if (str_contains($keyLtr, $ol)) {
                    continue;
                }
                $pct = $nFinished > 0 ? ($optCounts[$ol] / $nFinished) : 0.0;
                if ($pct < 0.05) {
                    $weakDist[] = $ol;
                }
            }

            if ($nFinished === 0) {
                $pCat = 'Belum Ada Data';
                $rec = 'Menunggu Peserta';
                $recType = 'neutral';
                $distNote = '-';
            } else {
                $pCat = ($pVal > 0.70) ? 'Mudah' : (($pVal >= 0.30) ? 'Sedang' : 'Sukar');
                if ($rPbis < 0 || ($rPbis < 0.20 && ($pVal < 0.15 || $pVal > 0.90))) {
                    $rec = 'Ganti / Buang';
                    $recType = 'bad';
                } elseif ($rPbis < 0.20 || $pVal < 0.20 || $pVal > 0.85) {
                    $rec = 'Perlu Revisi';
                    $recType = 'warn';
                } else {
                    $rec = 'Baik (Layak Pakai)';
                    $recType = 'good';
                }
                $distNote = empty($weakDist)
                    ? 'Semua pengecoh berfungsi'
                    : ('Pengecoh lemah (<5%): ' . implode(', ', $weakDist));
            }

            $itemStats[$qi] = [
                'p_cat' => $pCat,
                'r_pbis' => $rPbis,
                'd_27' => $d27,
                'dist_note' => $distNote,
                'rec' => $rec,
                'rec_type' => $recType,
            ];
        }

        // Build Workbook
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Sisfo SMK Telkom Lampung')
            ->setTitle('Analisis Butir Soal - ' . $quiz->fullname);
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);

        $sheetSummary = $spreadsheet->getActiveSheet();
        $sheetSummary->setTitle('Ringkasan Eksekutif');
        $sheetScore = $spreadsheet->createSheet();
        $sheetScore->setTitle('Analisis Skor (0-1)');
        $sheetAnswers = $spreadsheet->createSheet();
        $sheetAnswers->setTitle('Matriks Jawaban (A-E)');
        $sheetItems = $spreadsheet->createSheet();
        $sheetItems->setTitle('Analisis Butir Soal');

        $nStudents = $students->count();
        $s2HeaderRow = 5;
        $s2KeyRow = 6;
        $s2FirstRow = 7;
        $s2LastRow = max($s2FirstRow, $s2FirstRow + $nStudents - 1);

        $firstQColIdx = 10; // J
        $lastQColIdx = $firstQColIdx + $numQuestions - 1;
        $firstQCol = Coordinate::stringFromColumnIndex($firstQColIdx);
        $lastQCol = Coordinate::stringFromColumnIndex($lastQColIdx);

        $colBenar = Coordinate::stringFromColumnIndex($lastQColIdx + 1);
        $colSalah = Coordinate::stringFromColumnIndex($lastQColIdx + 2);
        $colSkor = Coordinate::stringFromColumnIndex($lastQColIdx + 3);
        $colStatus = Coordinate::stringFromColumnIndex($lastQColIdx + 4);

        // =========================================================================
        // SHEET 2: ANALISIS SKOR (0-1)
        // =========================================================================
        $s2EndCol = $colStatus;
        $sheetScore->mergeCells("A1:{$s2EndCol}1");
        $sheetScore->setCellValue('A1', 'MATRIKS SKOR JAWABAN SISWA (1 = BENAR, 0 = SALAH) — ' . mb_strtoupper($quiz->fullname, 'UTF-8'));
        $this->applyStyle($sheetScore, "A1:{$s2EndCol}1", [
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetScore->getRowDimension(1)->setRowHeight(28);

        $sheetScore->mergeCells("A2:{$s2EndCol}2");
        $sheetScore->setCellValue('A2', "Kategori: {$categoryName}  |  Kode: {$quiz->shortname}  |  Kelas: {$rombelLabel}  |  Soal: {$numQuestions}  |  Ditarik dari CBT: {$syncedStr} WIB");
        $this->applyStyle($sheetScore, "A2:{$s2EndCol}2", [
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetScore->getRowDimension(2)->setRowHeight(20);

        $sheetScore->setCellValue('A3', 'Acuan KKM:');
        $sheetScore->setCellValue('B3', "='Ringkasan Eksekutif'!C8");
        $this->applyStyle($sheetScore, 'A3:B3', [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E40AF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheetScore->getRowDimension(3)->setRowHeight(18);

        foreach (['No', 'NIS / Username', 'Nama Lengkap', 'Kelas / Rombel', 'Ruang', 'Status Ujian', 'Mulai', 'Selesai', 'Durasi (Mnt)'] as $ci => $h) {
            $colL = Coordinate::stringFromColumnIndex($ci + 1);
            $sheetScore->setCellValue("{$colL}{$s2HeaderRow}", $h);
        }
        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $colL = Coordinate::stringFromColumnIndex($firstQColIdx + $qi);
            $sheetScore->setCellValue("{$colL}{$s2HeaderRow}", $qi + 1);
            $sheetScore->setCellValue("{$colL}{$s2KeyRow}", $questions[$qi]['correct_letter'] ?? '?');
        }
        $sheetScore->setCellValue("{$colBenar}{$s2HeaderRow}", 'Jml Benar');
        $sheetScore->setCellValue("{$colSalah}{$s2HeaderRow}", 'Jml Salah');
        $sheetScore->setCellValue("{$colSkor}{$s2HeaderRow}", 'Skor (0-100)');
        $sheetScore->setCellValue("{$colStatus}{$s2HeaderRow}", 'Ketuntasan');
        $this->styleTableHeader($sheetScore, "A{$s2HeaderRow}:{$s2EndCol}{$s2HeaderRow}", '1E3A8A');
        $sheetScore->getRowDimension($s2HeaderRow)->setRowHeight(24);

        $sheetScore->mergeCells("A{$s2KeyRow}:I{$s2KeyRow}");
        $sheetScore->setCellValue("A{$s2KeyRow}", 'KUNCI JAWABAN');
        $sheetScore->setCellValue("{$colBenar}{$s2KeyRow}", $numQuestions);
        $sheetScore->setCellValue("{$colSalah}{$s2KeyRow}", 0);
        $sheetScore->setCellValue("{$colSkor}{$s2KeyRow}", $maxGrade);
        $sheetScore->setCellValue("{$colStatus}{$s2KeyRow}", 'Kunci');
        $this->applyStyle($sheetScore, "A{$s2KeyRow}:{$s2EndCol}{$s2KeyRow}", [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '92400E']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheetScore->getRowDimension($s2KeyRow)->setRowHeight(20);

        foreach ($students as $si => $st) {
            $r = $s2FirstRow + $si;
            $isFin = $st->status === 'Selesai';
            $zebra = ($si % 2 === 1) ? 'F8FAFC' : 'FFFFFF';
            $scoresArr = is_array($st->answers_scores) ? $st->answers_scores : [];

            $sheetScore->setCellValue("A{$r}", $si + 1);
            $sheetScore->setCellValueExplicit("B{$r}", (string) $st->username, DataType::TYPE_STRING);
            $sheetScore->setCellValue("C{$r}", $st->nama_lengkap);
            $sheetScore->setCellValue("D{$r}", $st->rombel);
            $sheetScore->setCellValue("E{$r}", $st->ruang ?: '-');
            $sheetScore->setCellValue("F{$r}", $st->status);
            $sheetScore->setCellValue("G{$r}", $st->started_at ? $st->started_at->format('H:i:s') : '-');
            $sheetScore->setCellValue("H{$r}", $st->finished_at ? $st->finished_at->format('H:i:s') : '-');
            $sheetScore->setCellValue("I{$r}", $st->duration_minutes !== null ? $st->duration_minutes : '-');

            $this->applyStyle($sheetScore, "A{$r}:{$s2EndCol}{$r}", [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $zebra]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheetScore->getStyle("A{$r}:B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheetScore->getStyle("D{$r}:I{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($isFin) {
                $this->styleBadge($sheetScore, "F{$r}", 'good', false);
                for ($qi = 0; $qi < $numQuestions; $qi++) {
                    $colL = Coordinate::stringFromColumnIndex($firstQColIdx + $qi);
                    $sc = (int) ($scoresArr[$qi] ?? 0);
                    $sheetScore->setCellValue("{$colL}{$r}", $sc);
                    $sheetScore->getStyle("{$colL}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $this->styleBadge($sheetScore, "{$colL}{$r}", $sc === 1 ? 'good' : 'bad', false);
                }
                $sheetScore->setCellValue("{$colBenar}{$r}", "=SUM({$firstQCol}{$r}:{$lastQCol}{$r})");
                $sheetScore->setCellValue("{$colSalah}{$r}", "=COUNTIF({$firstQCol}{$r}:{$lastQCol}{$r},0)");
                $sheetScore->setCellValue("{$colSkor}{$r}", "=ROUND(({$colBenar}{$r}/{$numQuestions})*{$maxGrade},2)");
                $sheetScore->setCellValue("{$colStatus}{$r}", "=IF({$colSkor}{$r}>=\$B\$3,\"Tuntas\",\"Belum Tuntas\")");
                $sheetScore->getStyle("{$colBenar}{$r}:{$colStatus}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheetScore->getStyle("{$colSkor}{$r}")->getNumberFormat()->setFormatCode('0.00');
                $sheetScore->getStyle("{$colSkor}{$r}")->getFont()->setBold(true);
                $this->styleBadge($sheetScore, "{$colStatus}{$r}", ((float) $st->final_score) >= $kkm ? 'good' : 'bad', true);
            } else {
                $this->styleBadge($sheetScore, "F{$r}", $st->status === 'Sedang Mengerjakan' ? 'warn' : 'neutral', false);
                for ($qi = 0; $qi < $numQuestions; $qi++) {
                    $colL = Coordinate::stringFromColumnIndex($firstQColIdx + $qi);
                    $sheetScore->setCellValue("{$colL}{$r}", '-');
                    $sheetScore->getStyle("{$colL}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheetScore->getStyle("{$colL}{$r}")->getFont()->getColor()->setRGB('94A3B8');
                }
                $sheetScore->setCellValue("{$colBenar}{$r}", '-');
                $sheetScore->setCellValue("{$colSalah}{$r}", '-');
                $sheetScore->setCellValue("{$colSkor}{$r}", '-');
                $sheetScore->setCellValue("{$colStatus}{$r}", 'Belum Ujian');
                $sheetScore->getStyle("{$colBenar}{$r}:{$colStatus}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $this->styleBadge($sheetScore, "{$colStatus}{$r}", 'neutral', false);
            }
            $sheetScore->getRowDimension($r)->setRowHeight(19);
        }

        $s2SumRow = $s2LastRow + 1;
        $s2PctRow = $s2LastRow + 2;
        $s2PbisRow = $s2LastRow + 3;

        $sheetScore->mergeCells("A{$s2SumRow}:I{$s2SumRow}");
        $sheetScore->setCellValue("A{$s2SumRow}", 'JUMLAH SISWA MENJAWAB BENAR');
        $sheetScore->mergeCells("A{$s2PctRow}:I{$s2PctRow}");
        $sheetScore->setCellValue("A{$s2PctRow}", 'TINGKAT KESUKARAN (P = PROP. BENAR)');
        $sheetScore->mergeCells("A{$s2PbisRow}:I{$s2PbisRow}");
        $sheetScore->setCellValue("A{$s2PbisRow}", 'DAYA BEDA (KORELASI POINT-BISERIAL)');

        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $colL = Coordinate::stringFromColumnIndex($firstQColIdx + $qi);
            $sheetScore->setCellValue("{$colL}{$s2SumRow}", "=SUM({$colL}{$s2FirstRow}:{$colL}{$s2LastRow})");
            $sheetScore->setCellValue("{$colL}{$s2PctRow}", "=IFERROR(COUNTIF({$colL}{$s2FirstRow}:{$colL}{$s2LastRow},1)/COUNT({$colL}{$s2FirstRow}:{$colL}{$s2LastRow}),0)");
            $sheetScore->setCellValue("{$colL}{$s2PbisRow}", "=IF(OR(COUNT({$colL}{$s2FirstRow}:{$colL}{$s2LastRow})<2,VARP({$colL}{$s2FirstRow}:{$colL}{$s2LastRow})=0,VARP({$colSkor}{$s2FirstRow}:{$colSkor}{$s2LastRow})=0),0,IFERROR(CORREL({$colL}{$s2FirstRow}:{$colL}{$s2LastRow},{$colSkor}{$s2FirstRow}:{$colSkor}{$s2LastRow}),0))");
            $sheetScore->getStyle("{$colL}{$s2PctRow}")->getNumberFormat()->setFormatCode('0.00');
            $sheetScore->getStyle("{$colL}{$s2PbisRow}")->getNumberFormat()->setFormatCode('0.00');
        }
        $sheetScore->setCellValue("{$colSkor}{$s2SumRow}", "=IFERROR(AVERAGE({$colSkor}{$s2FirstRow}:{$colSkor}{$s2LastRow}),0)");
        $sheetScore->getStyle("{$colSkor}{$s2SumRow}")->getNumberFormat()->setFormatCode('0.00');

        $this->applyStyle($sheetScore, "A{$s2SumRow}:{$s2EndCol}{$s2PbisRow}", [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
        ]);
        $sheetScore->getStyle("A{$s2SumRow}:A{$s2PbisRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheetScore->freezePane('J7');
        $sheetScore->setAutoFilter("A{$s2HeaderRow}:{$s2EndCol}{$s2HeaderRow}");

        foreach (['A' => 5, 'B' => 14, 'C' => 28, 'D' => 14, 'E' => 7, 'F' => 14, 'G' => 10, 'H' => 10, 'I' => 11] as $cl => $w) {
            $sheetScore->getColumnDimension($cl)->setWidth($w);
        }
        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $sheetScore->getColumnDimension(Coordinate::stringFromColumnIndex($firstQColIdx + $qi))->setWidth(5);
        }
        $sheetScore->getColumnDimension($colBenar)->setWidth(10);
        $sheetScore->getColumnDimension($colSalah)->setWidth(10);
        $sheetScore->getColumnDimension($colSkor)->setWidth(12);
        $sheetScore->getColumnDimension($colStatus)->setWidth(15);

        // =========================================================================
        // SHEET 3: MATRIKS JAWABAN (A-E)
        // =========================================================================
        $s3FirstQIdx = 6; // F
        $s3LastQIdx = $s3FirstQIdx + $numQuestions - 1;
        $s3SkorCol = Coordinate::stringFromColumnIndex($s3LastQIdx + 1);
        $s3EndCol = $s3SkorCol;

        $sheetAnswers->mergeCells("A1:{$s3EndCol}1");
        $sheetAnswers->setCellValue('A1', 'MATRIKS PILIHAN JAWABAN SISWA (A-E) — ' . mb_strtoupper($quiz->fullname, 'UTF-8'));
        $this->applyStyle($sheetAnswers, "A1:{$s3EndCol}1", [
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F766E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetAnswers->getRowDimension(1)->setRowHeight(28);

        $sheetAnswers->mergeCells("A2:{$s3EndCol}2");
        $sheetAnswers->setCellValue('A2', 'Hijau = Jawaban Benar  |  Merah = Jawaban Salah  |  Huruf sudah dinormalkan ke urutan opsi asli meskipun soal & jawaban diacak');
        $this->applyStyle($sheetAnswers, "A2:{$s3EndCol}2", [
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '115E59']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'CCFBF1']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetAnswers->getRowDimension(2)->setRowHeight(20);

        $s3HeaderRow = 4;
        $s3KeyRow = 5;
        $s3FirstRow = 6;
        $s3LastRow = max($s3FirstRow, $s3FirstRow + $nStudents - 1);

        foreach (['No', 'NIS / Username', 'Nama Lengkap', 'Kelas / Rombel', 'Status'] as $ci => $h) {
            $colL = Coordinate::stringFromColumnIndex($ci + 1);
            $sheetAnswers->setCellValue("{$colL}{$s3HeaderRow}", $h);
        }
        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $colL = Coordinate::stringFromColumnIndex($s3FirstQIdx + $qi);
            $sheetAnswers->setCellValue("{$colL}{$s3HeaderRow}", $qi + 1);
            $sheetAnswers->setCellValue("{$colL}{$s3KeyRow}", $questions[$qi]['correct_letter'] ?? '?');
        }
        $sheetAnswers->setCellValue("{$s3SkorCol}{$s3HeaderRow}", 'Skor (0-100)');
        $this->styleTableHeader($sheetAnswers, "A{$s3HeaderRow}:{$s3EndCol}{$s3HeaderRow}", '0F766E');
        $sheetAnswers->getRowDimension($s3HeaderRow)->setRowHeight(24);

        $sheetAnswers->mergeCells("A{$s3KeyRow}:E{$s3KeyRow}");
        $sheetAnswers->setCellValue("A{$s3KeyRow}", 'KUNCI JAWABAN');
        $sheetAnswers->setCellValue("{$s3SkorCol}{$s3KeyRow}", $maxGrade);
        $this->applyStyle($sheetAnswers, "A{$s3KeyRow}:{$s3EndCol}{$s3KeyRow}", [
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '92400E']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheetAnswers->getRowDimension($s3KeyRow)->setRowHeight(20);

        foreach ($students as $si => $st) {
            $r = $s3FirstRow + $si;
            $s2r = $s2FirstRow + $si;
            $isFin = $st->status === 'Selesai';
            $zebra = ($si % 2 === 1) ? 'F8FAFC' : 'FFFFFF';
            $lettersArr = is_array($st->answers_letters) ? $st->answers_letters : [];
            $scoresArr = is_array($st->answers_scores) ? $st->answers_scores : [];

            $sheetAnswers->setCellValue("A{$r}", $si + 1);
            $sheetAnswers->setCellValueExplicit("B{$r}", (string) $st->username, DataType::TYPE_STRING);
            $sheetAnswers->setCellValue("C{$r}", $st->nama_lengkap);
            $sheetAnswers->setCellValue("D{$r}", $st->rombel);
            $sheetAnswers->setCellValue("E{$r}", $st->status);

            $this->applyStyle($sheetAnswers, "A{$r}:{$s3EndCol}{$r}", [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $zebra]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheetAnswers->getStyle("A{$r}:B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheetAnswers->getStyle("D{$r}:E{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($isFin) {
                $this->styleBadge($sheetAnswers, "E{$r}", 'good', false);
                for ($qi = 0; $qi < $numQuestions; $qi++) {
                    $colL = Coordinate::stringFromColumnIndex($s3FirstQIdx + $qi);
                    $ltr = (string) ($lettersArr[$qi] ?? '-');
                    $sc = (int) ($scoresArr[$qi] ?? 0);
                    $sheetAnswers->setCellValue("{$colL}{$r}", $ltr);
                    $sheetAnswers->getStyle("{$colL}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $this->styleBadge($sheetAnswers, "{$colL}{$r}", $sc === 1 ? 'good' : 'bad', false);
                }
                $sheetAnswers->setCellValue("{$s3SkorCol}{$r}", "='Analisis Skor (0-1)'!{$colSkor}{$s2r}");
                $sheetAnswers->getStyle("{$s3SkorCol}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheetAnswers->getStyle("{$s3SkorCol}{$r}")->getNumberFormat()->setFormatCode('0.00');
                $sheetAnswers->getStyle("{$s3SkorCol}{$r}")->getFont()->setBold(true);
            } else {
                $this->styleBadge($sheetAnswers, "E{$r}", 'neutral', false);
                for ($qi = 0; $qi < $numQuestions; $qi++) {
                    $colL = Coordinate::stringFromColumnIndex($s3FirstQIdx + $qi);
                    $sheetAnswers->setCellValue("{$colL}{$r}", '-');
                    $sheetAnswers->getStyle("{$colL}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheetAnswers->getStyle("{$colL}{$r}")->getFont()->getColor()->setRGB('94A3B8');
                }
                $sheetAnswers->setCellValue("{$s3SkorCol}{$r}", '-');
                $sheetAnswers->getStyle("{$s3SkorCol}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
            $sheetAnswers->getRowDimension($r)->setRowHeight(19);
        }

        $s3DistStart = $s3LastRow + 1;
        foreach ($optLetters as $oi => $ol) {
            $dr = $s3DistStart + $oi;
            $sheetAnswers->mergeCells("A{$dr}:E{$dr}");
            $sheetAnswers->setCellValue("A{$dr}", "Jumlah Pemilih Opsi {$ol}");
            for ($qi = 0; $qi < $numQuestions; $qi++) {
                $colL = Coordinate::stringFromColumnIndex($s3FirstQIdx + $qi);
                $sheetAnswers->setCellValue("{$colL}{$dr}", "=COUNTIF({$colL}{$s3FirstRow}:{$colL}{$s3LastRow},\"{$ol}\")");
            }
            $this->applyStyle($sheetAnswers, "A{$dr}:{$s3EndCol}{$dr}", [
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E293B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            ]);
            $sheetAnswers->getStyle("A{$dr}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        $sheetAnswers->freezePane('F6');
        $sheetAnswers->setAutoFilter("A{$s3HeaderRow}:{$s3EndCol}{$s3HeaderRow}");
        foreach (['A' => 5, 'B' => 14, 'C' => 28, 'D' => 14, 'E' => 14] as $cl => $w) {
            $sheetAnswers->getColumnDimension($cl)->setWidth($w);
        }
        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $sheetAnswers->getColumnDimension(Coordinate::stringFromColumnIndex($s3FirstQIdx + $qi))->setWidth(4.5);
        }
        $sheetAnswers->getColumnDimension($s3SkorCol)->setWidth(12);

        // =========================================================================
        // SHEET 4: ANALISIS BUTIR SOAL
        // =========================================================================
        $s4OptStartIdx = 12; // L
        $s4OptEndIdx = $s4OptStartIdx + count($optLetters) - 1;
        $s4PqCol = Coordinate::stringFromColumnIndex($s4OptEndIdx + 1);
        $s4DistNoteCol = Coordinate::stringFromColumnIndex($s4OptEndIdx + 2);
        $s4RecCol = Coordinate::stringFromColumnIndex($s4OptEndIdx + 3);
        $s4EndCol = $s4RecCol;

        $sheetItems->mergeCells("A1:{$s4EndCol}1");
        $sheetItems->setCellValue('A1', 'ANALISIS KUALITAS BUTIR SOAL — ' . mb_strtoupper($quiz->fullname, 'UTF-8'));
        $this->applyStyle($sheetItems, "A1:{$s4EndCol}1", [
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetItems->getRowDimension(1)->setRowHeight(28);

        $sheetItems->mergeCells("A2:{$s4EndCol}2");
        $sheetItems->setCellValue('A2', "Peserta Selesai: {$nFinished} siswa  |  Kelompok Atas/Bawah (27%): {$groupN} siswa  |  Kesukaran (P): Mudah >0.70, Sedang 0.30-0.70, Sukar <0.30  |  Daya Beda (r_pbis): >=0.40 Sangat Baik, 0.30-0.39 Baik, 0.20-0.29 Cukup, <0.20 Jelek");
        $this->applyStyle($sheetItems, "A2:{$s4EndCol}2", [
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetItems->getRowDimension(2)->setRowHeight(20);

        $s4HdrRow = 4;
        $s4FirstRow = 5;
        $s4LastRow = $s4FirstRow + $numQuestions - 1;

        foreach ([
            'A' => 'No. Soal', 'B' => 'Cuplikan Pertanyaan', 'C' => 'Kunci', 'D' => 'Jml Benar', 'E' => 'Jml Salah',
            'F' => 'Kosong', 'G' => 'Tingkat Kesukaran (P)', 'H' => 'Kategori Kesukaran',
            'I' => 'Daya Beda (r_pbis)', 'J' => 'Daya Beda (27%)', 'K' => 'Kategori Daya Beda',
        ] as $cl => $ht) {
            $sheetItems->setCellValue("{$cl}{$s4HdrRow}", $ht);
        }
        foreach ($optLetters as $oi => $ol) {
            $cl = Coordinate::stringFromColumnIndex($s4OptStartIdx + $oi);
            $sheetItems->setCellValue("{$cl}{$s4HdrRow}", "Opsi {$ol} (%)");
        }
        $sheetItems->setCellValue("{$s4PqCol}{$s4HdrRow}", 'Varians Butir (p*q)');
        $sheetItems->setCellValue("{$s4DistNoteCol}{$s4HdrRow}", 'Analisis Pengecoh');
        $sheetItems->setCellValue("{$s4RecCol}{$s4HdrRow}", 'Keputusan / Rekomendasi');
        $this->styleTableHeader($sheetItems, "A{$s4HdrRow}:{$s4EndCol}{$s4HdrRow}", '1E3A8A');
        $sheetItems->getRowDimension($s4HdrRow)->setRowHeight(28);

        for ($qi = 0; $qi < $numQuestions; $qi++) {
            $r = $s4FirstRow + $qi;
            $q = $questions[$qi];
            $ist = $itemStats[$qi];
            $s2Col = Coordinate::stringFromColumnIndex($firstQColIdx + $qi);
            $s3Col = Coordinate::stringFromColumnIndex($s3FirstQIdx + $qi);
            $zebra = ($qi % 2 === 1) ? 'F8FAFC' : 'FFFFFF';
            $keyLtr = (string) ($q['correct_letter'] ?? '?');

            $sheetItems->setCellValue("A{$r}", $q['no'] ?? ($qi + 1));
            $sheetItems->setCellValue("B{$r}", $q['question_text'] ?? '');
            $sheetItems->setCellValue("C{$r}", $keyLtr);
            $sheetItems->setCellValue("D{$r}", "='Analisis Skor (0-1)'!{$s2Col}{$s2SumRow}");
            $sheetItems->setCellValue("E{$r}", "=COUNTIF('Analisis Skor (0-1)'!{$s2Col}{$s2FirstRow}:{$s2Col}{$s2LastRow},0)");
            $sheetItems->setCellValue("F{$r}", "=COUNTIFS('Matriks Jawaban (A-E)'!E{$s3FirstRow}:E{$s3LastRow},\"Selesai\",'Matriks Jawaban (A-E)'!{$s3Col}{$s3FirstRow}:{$s3Col}{$s3LastRow},\"-\")");
            $sheetItems->setCellValue("G{$r}", "='Analisis Skor (0-1)'!{$s2Col}{$s2PctRow}");
            $sheetItems->setCellValue("H{$r}", "=IF(D{$r}+E{$r}=0,\"Belum Ada Data\",IF(G{$r}>0.7,\"Mudah\",IF(G{$r}>=0.3,\"Sedang\",\"Sukar\")))");
            $sheetItems->setCellValue("I{$r}", "='Analisis Skor (0-1)'!{$s2Col}{$s2PbisRow}");
            $sheetItems->setCellValue("J{$r}", round($ist['d_27'], 4));
            $sheetItems->setCellValue("K{$r}", "=IF(D{$r}+E{$r}<2,\"Belum Ada Data\",IF(I{$r}>=0.4,\"Sangat Baik\",IF(I{$r}>=0.3,\"Baik\",IF(I{$r}>=0.2,\"Cukup\",IF(I{$r}>=0,\"Jelek\",\"Negatif (Cek Kunci)\")))))");

            foreach ($optLetters as $oi => $ol) {
                $cl = Coordinate::stringFromColumnIndex($s4OptStartIdx + $oi);
                $s3DistRow = $s3DistStart + $oi;
                $sheetItems->setCellValue("{$cl}{$r}", "=IFERROR('Matriks Jawaban (A-E)'!{$s3Col}{$s3DistRow}/(D{$r}+E{$r}),0)");
                $sheetItems->getStyle("{$cl}{$r}")->getNumberFormat()->setFormatCode('0.0%');
            }
            $sheetItems->setCellValue("{$s4PqCol}{$r}", "=G{$r}*(1-G{$r})");
            $sheetItems->setCellValue("{$s4DistNoteCol}{$r}", $ist['dist_note']);
            $sheetItems->setCellValue("{$s4RecCol}{$r}", $ist['rec']);

            $this->applyStyle($sheetItems, "A{$r}:{$s4EndCol}{$r}", [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $zebra]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheetItems->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheetItems->getStyle("B{$r}")->getAlignment()->setWrapText(true);
            $sheetItems->getStyle("C{$r}:{$s4PqCol}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheetItems->getStyle("{$s4RecCol}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheetItems->getStyle("C{$r}")->getFont()->setBold(true);
            $sheetItems->getStyle("G{$r}")->getNumberFormat()->setFormatCode('0.00');
            $sheetItems->getStyle("I{$r}:J{$r}")->getNumberFormat()->setFormatCode('0.00');
            $sheetItems->getStyle("{$s4PqCol}{$r}")->getNumberFormat()->setFormatCode('0.000');

            if ($nFinished > 0) {
                $pBadge = ($ist['p_cat'] === 'Sedang') ? 'good' : (($ist['p_cat'] === 'Mudah') ? 'info' : 'warn');
                $this->styleBadge($sheetItems, "H{$r}", $pBadge, true);

                $dBadge = ($ist['r_pbis'] >= 0.30) ? 'good' : (($ist['r_pbis'] >= 0.20) ? 'warn' : 'bad');
                $this->styleBadge($sheetItems, "K{$r}", $dBadge, true);

                foreach ($optLetters as $oi => $ol) {
                    if (str_contains($keyLtr, $ol)) {
                        $cl = Coordinate::stringFromColumnIndex($s4OptStartIdx + $oi);
                        $this->styleBadge($sheetItems, "{$cl}{$r}", 'good', true);
                    }
                }
            }
            $this->styleBadge($sheetItems, "{$s4RecCol}{$r}", $ist['rec_type'], true);

            $linesEst = max(1, (int) ceil(mb_strlen((string) ($q['question_text'] ?? ''), 'UTF-8') / 52));
            $sheetItems->getRowDimension($r)->setRowHeight(max(22, $linesEst * 15 + 6));
        }

        $s4TotRow = $s4LastRow + 1;
        $sheetItems->mergeCells("A{$s4TotRow}:F{$s4TotRow}");
        $sheetItems->setCellValue("A{$s4TotRow}", 'RATA-RATA / TOTAL VARIANS BUTIR');
        $sheetItems->setCellValue("G{$s4TotRow}", "=AVERAGE(G{$s4FirstRow}:G{$s4LastRow})");
        $sheetItems->setCellValue("I{$s4TotRow}", "=AVERAGE(I{$s4FirstRow}:I{$s4LastRow})");
        $sheetItems->setCellValue("J{$s4TotRow}", "=AVERAGE(J{$s4FirstRow}:J{$s4LastRow})");
        $sheetItems->setCellValue("{$s4PqCol}{$s4TotRow}", "=SUM({$s4PqCol}{$s4FirstRow}:{$s4PqCol}{$s4LastRow})");
        $this->applyStyle($sheetItems, "A{$s4TotRow}:{$s4EndCol}{$s4TotRow}", [
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
        ]);
        $sheetItems->getStyle("G{$s4TotRow}:J{$s4TotRow}")->getNumberFormat()->setFormatCode('0.00');
        $sheetItems->getStyle("{$s4PqCol}{$s4TotRow}")->getNumberFormat()->setFormatCode('0.000');

        $sheetItems->freezePane('D5');
        $sheetItems->setAutoFilter("A{$s4HdrRow}:{$s4EndCol}{$s4HdrRow}");
        foreach (['A' => 9, 'B' => 48, 'C' => 7, 'D' => 10, 'E' => 10, 'F' => 9, 'G' => 14, 'H' => 16, 'I' => 14, 'J' => 13, 'K' => 18] as $cl => $w) {
            $sheetItems->getColumnDimension($cl)->setWidth($w);
        }
        foreach ($optLetters as $oi => $ol) {
            $sheetItems->getColumnDimension(Coordinate::stringFromColumnIndex($s4OptStartIdx + $oi))->setWidth(10);
        }
        $sheetItems->getColumnDimension($s4PqCol)->setWidth(14);
        $sheetItems->getColumnDimension($s4DistNoteCol)->setWidth(28);
        $sheetItems->getColumnDimension($s4RecCol)->setWidth(20);

        // =========================================================================
        // SHEET 1: RINGKASAN EKSEKUTIF
        // =========================================================================
        $sheetSummary->mergeCells('A1:G1');
        $sheetSummary->setCellValue('A1', 'LAPORAN ANALISIS BUTIR SOAL — ' . mb_strtoupper($quiz->fullname, 'UTF-8'));
        $this->applyStyle($sheetSummary, 'A1:G1', [
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetSummary->getRowDimension(1)->setRowHeight(32);

        $sheetSummary->mergeCells('A2:G2');
        $sheetSummary->setCellValue('A2', "Sisfo SMK Telkom Lampung  |  Kelas: {$rombelLabel}  |  Ditarik dari CBT: {$syncedStr} WIB");
        $this->applyStyle($sheetSummary, 'A2:G2', [
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheetSummary->getRowDimension(2)->setRowHeight(20);

        $sheetSummary->mergeCells('A4:C4');
        $sheetSummary->setCellValue('A4', 'INFORMASI UJIAN');
        $this->styleTableHeader($sheetSummary, 'A4:C4', '1E3A8A');

        $sheetSummary->setCellValue('A5', 'Mata Pelajaran');
        $sheetSummary->mergeCells('B5:C5');
        $sheetSummary->setCellValue('B5', $quiz->fullname);
        $sheetSummary->setCellValue('A6', 'Kode Course');
        $sheetSummary->mergeCells('B6:C6');
        $sheetSummary->setCellValue('B6', $quiz->shortname);
        $sheetSummary->setCellValue('A7', 'Kategori Test');
        $sheetSummary->mergeCells('B7:C7');
        $sheetSummary->setCellValue('B7', $categoryName);
        $sheetSummary->setCellValue('A8', 'KKM / Batas Tuntas');
        $sheetSummary->setCellValue('B8', '(Edit angka ->)');
        $sheetSummary->setCellValue('C8', $kkm);
        $sheetSummary->setCellValue('A9', 'Jumlah Butir Soal');
        $sheetSummary->mergeCells('B9:C9');
        $sheetSummary->setCellValue('B9', $numQuestions);
        $sheetSummary->setCellValue('A10', 'Nilai Maksimal');
        $sheetSummary->mergeCells('B10:C10');
        $sheetSummary->setCellValue('B10', $maxGrade);

        $this->applyStyle($sheetSummary, 'A5:C10', [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheetSummary->getStyle('A5:A10')->getFont()->setBold(true);
        $sheetSummary->getStyle('C8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $this->styleBadge($sheetSummary, 'C8', 'warn', true);
        $sheetSummary->getStyle('B8')->getFont()->setItalic(true)->getColor()->setRGB('64748B');

        $sheetSummary->mergeCells('E4:G4');
        $sheetSummary->setCellValue('E4', 'STATISTIK HASIL & RELIABILITAS');
        $this->styleTableHeader($sheetSummary, 'E4:G4', '0F766E');

        $s2SkorRange = "'Analisis Skor (0-1)'!{$colSkor}{$s2FirstRow}:{$colSkor}{$s2LastRow}";
        $s2BenarRange = "'Analisis Skor (0-1)'!{$colBenar}{$s2FirstRow}:{$colBenar}{$s2LastRow}";
        $s2StatRange = "'Analisis Skor (0-1)'!{$colStatus}{$s2FirstRow}:{$colStatus}{$s2LastRow}";
        $s4PqTotal = "'Analisis Butir Soal'!{$s4PqCol}{$s4TotRow}";
        $kr20Formula = ($numQuestions > 1)
            ? "=IF(OR(G6<2,VAR({$s2BenarRange})=0),0,IFERROR(({$numQuestions}/({$numQuestions}-1))*(1-({$s4PqTotal}/VAR({$s2BenarRange}))),0))"
            : '=0';

        $statRows = [
            5 => ['Total Peserta Terdaftar', $nStudents, '0'],
            6 => ['Peserta Selesai Ujian', "=COUNTIF('Analisis Skor (0-1)'!F{$s2FirstRow}:F{$s2LastRow},\"Selesai\")", '0'],
            7 => ['Peserta Belum Ujian', '=G5-G6', '0'],
            8 => ['Rata-rata Nilai (Mean)', "=IFERROR(AVERAGE({$s2SkorRange}),0)", '0.00'],
            9 => ['Nilai Tertinggi (Max)', "=IFERROR(MAX({$s2SkorRange}),0)", '0.00'],
            10 => ['Simpangan Baku (SD)', "=IFERROR(STDEV({$s2SkorRange}),0)", '0.00'],
            11 => ['Tuntas (>= KKM)', "=COUNTIF({$s2StatRange},\"Tuntas\")", '0'],
            12 => ['Persentase Ketuntasan', '=IFERROR(G11/G6,0)', '0.0%'],
            13 => ['Nilai Terendah (Min)', "=IFERROR(MIN({$s2SkorRange}),0)", '0.00'],
            14 => ['Reliabilitas Tes (KR-20)', $kr20Formula, '0.000'],
            15 => ['Interpretasi Reliabilitas', '=IF(G14>=0.8,"Sangat Tinggi",IF(G14>=0.6,"Tinggi",IF(G14>=0.4,"Cukup","Rendah")))', '@'],
        ];
        foreach ($statRows as $rn => $item) {
            $sheetSummary->mergeCells("E{$rn}:F{$rn}");
            $sheetSummary->setCellValue("E{$rn}", $item[0]);
            $sheetSummary->setCellValue("G{$rn}", $item[1]);
            if ($item[2] !== '@') {
                $sheetSummary->getStyle("G{$rn}")->getNumberFormat()->setFormatCode($item[2]);
            }
        }
        $this->applyStyle($sheetSummary, 'E5:G15', [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheetSummary->getStyle('E5:E15')->getFont()->setBold(true);
        $sheetSummary->getStyle('G5:G15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheetSummary->getStyle('G5:G15')->getFont()->setBold(true);
        $this->styleBadge($sheetSummary, 'G12', 'good', true);
        $this->styleBadge($sheetSummary, 'G14', 'info', true);
        $this->styleBadge($sheetSummary, 'G15', 'info', true);

        $sheetSummary->mergeCells('A12:C12');
        $sheetSummary->setCellValue('A12', 'REKAP KUALITAS BUTIR SOAL');
        $this->styleTableHeader($sheetSummary, 'A12:C12', '334155');

        $s4PcatRng = "'Analisis Butir Soal'!H{$s4FirstRow}:H{$s4LastRow}";
        $s4DcatRng = "'Analisis Butir Soal'!K{$s4FirstRow}:K{$s4LastRow}";
        $s4RecRng = "'Analisis Butir Soal'!{$s4RecCol}{$s4FirstRow}:{$s4RecCol}{$s4LastRow}";

        $qSummary = [
            13 => ['Tingkat Kesukaran: Mudah (>0.70)', "=COUNTIF({$s4PcatRng},\"Mudah\")", 'info'],
            14 => ['Tingkat Kesukaran: Sedang (0.30-0.70)', "=COUNTIF({$s4PcatRng},\"Sedang\")", 'good'],
            15 => ['Tingkat Kesukaran: Sukar (<0.30)', "=COUNTIF({$s4PcatRng},\"Sukar\")", 'warn'],
            16 => ['Daya Beda: Sangat Baik (>=0.40)', "=COUNTIF({$s4DcatRng},\"Sangat Baik\")", 'good'],
            17 => ['Daya Beda: Baik (0.30-0.39)', "=COUNTIF({$s4DcatRng},\"Baik\")", 'good'],
            18 => ['Daya Beda: Cukup (0.20-0.29)', "=COUNTIF({$s4DcatRng},\"Cukup\")", 'warn'],
            19 => ['Daya Beda: Jelek / Negatif (<0.20)', "=COUNTIF({$s4DcatRng},\"Jelek\")+COUNTIF({$s4DcatRng},\"Negatif (Cek Kunci)\")", 'bad'],
            20 => ['Keputusan: Baik (Layak Pakai)', "=COUNTIF({$s4RecRng},\"Baik (Layak Pakai)\")", 'good'],
            21 => ['Keputusan: Perlu Revisi', "=COUNTIF({$s4RecRng},\"Perlu Revisi\")", 'warn'],
            22 => ['Keputusan: Ganti / Buang', "=COUNTIF({$s4RecRng},\"Ganti / Buang\")", 'bad'],
        ];
        foreach ($qSummary as $rn => $rowinfo) {
            $sheetSummary->mergeCells("A{$rn}:B{$rn}");
            $sheetSummary->setCellValue("A{$rn}", $rowinfo[0]);
            $sheetSummary->setCellValue("C{$rn}", $rowinfo[1]);
            $this->styleBadge($sheetSummary, "C{$rn}", $rowinfo[2], true);
            $sheetSummary->getStyle("C{$rn}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        $this->applyStyle($sheetSummary, 'A13:C22', [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheetSummary->mergeCells('A24:G24');
        $sheetSummary->setCellValue('A24', 'REKAPITULASI NILAI PER KELAS / ROMBEL');
        $this->styleTableHeader($sheetSummary, 'A24:G24', '1E3A8A');

        foreach (['No', 'Kelas / Rombel', 'Terdaftar', 'Selesai', 'Rata-rata', 'Min / Max', 'Tuntas (%)'] as $ci => $ht) {
            $cl = Coordinate::stringFromColumnIndex($ci + 1);
            $sheetSummary->setCellValue("{$cl}25", $ht);
        }
        $this->styleTableHeader($sheetSummary, 'A25:G25', '334155');

        $rr = 26;
        $ri = 1;
        ksort($rombelStats);
        foreach ($rombelStats as $rombel => $rst) {
            $scList = $rst['scores'];
            $cntFin = count($scList);
            $avgRm = $cntFin > 0 ? round(array_sum($scList) / $cntFin, 2) : 0;
            $minRm = $cntFin > 0 ? round(min($scList), 2) : 0;
            $maxRm = $cntFin > 0 ? round(max($scList), 2) : 0;
            $tuntasRm = count(array_filter($scList, fn($sv) => $sv >= $kkm));
            $pctTuntas = $cntFin > 0 ? ($tuntasRm / $cntFin) : 0;

            $sheetSummary->setCellValue("A{$rr}", $ri);
            $sheetSummary->setCellValue("B{$rr}", $rombel);
            $sheetSummary->setCellValue("C{$rr}", $rst['total']);
            $sheetSummary->setCellValue("D{$rr}", $rst['finished']);
            $sheetSummary->setCellValue("E{$rr}", $cntFin > 0 ? $avgRm : '-');
            $sheetSummary->setCellValue("F{$rr}", $cntFin > 0 ? "{$minRm} / {$maxRm}" : '-');
            $sheetSummary->setCellValue("G{$rr}", $cntFin > 0 ? $pctTuntas : '-');
            if ($cntFin > 0) {
                $sheetSummary->getStyle("E{$rr}")->getNumberFormat()->setFormatCode('0.00');
                $sheetSummary->getStyle("G{$rr}")->getNumberFormat()->setFormatCode('0.0%');
            }
            $zebra = ($ri % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
            $this->applyStyle($sheetSummary, "A{$rr}:G{$rr}", [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $zebra]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheetSummary->getStyle("B{$rr}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheetSummary->getRowDimension($rr)->setRowHeight(20);
            $rr++;
            $ri++;
        }

        foreach (['A' => 24, 'B' => 18, 'C' => 18, 'D' => 4, 'E' => 20, 'F' => 16, 'G' => 18] as $cl => $w) {
            $sheetSummary->getColumnDimension($cl)->setWidth($w);
        }
        for ($r = 4; $r <= 25; $r++) {
            $sheetSummary->getRowDimension($r)->setRowHeight(21);
        }

        return $this->streamSpreadsheet($spreadsheet, $this->safeFilename('Analisis_Butir_Soal', $quiz, $rombelFilter));
    }
}
