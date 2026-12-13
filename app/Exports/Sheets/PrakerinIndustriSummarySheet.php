<?php

namespace App\Exports\Sheets;

use App\Models\PrakerinIndustri;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PrakerinIndustriSummarySheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected int $bidangRowStart = 0;
    protected int $bidangRowEnd = 0;
    protected int $kerjasamaRowStart = 0;
    protected int $kerjasamaRowEnd = 0;

    public function __construct(
        protected Collection $industriList
    ) {}

    public function title(): string
    {
        return 'Ringkasan Eksekutif';
    }

    public function array(): array
    {
        $total = $this->industriList->count();
        $pct = fn (int $n) => $total > 0 ? round(($n / $total) * 100, 1) . '%' : '0%';

        $statusCounts = [
            'MoU Aktif' => $this->industriList->filter(fn ($i) => $i->status_mou === 'aktif')->count(),
            'Segera Berakhir (<= 60 Hari)' => $this->industriList->filter(fn ($i) => $i->status_mou === 'segera_berakhir')->count(),
            'Sudah Berakhir' => $this->industriList->filter(fn ($i) => $i->status_mou === 'berakhir')->count(),
            'Nonaktif' => $this->industriList->filter(fn ($i) => $i->status_mou === 'nonaktif')->count(),
            'Tanpa Dokumen Tanggal MoU' => $this->industriList->filter(fn ($i) => $i->status_mou === 'tanpa_mou')->count(),
        ];

        $rows = [
            ['RINGKASAN EKSEKUTIF MITRA INDUSTRI KERJASAMA (HUBIN & ALUMNI)'],
            ['Rekapitulasi Status MoU, Distribusi Bidang Usaha, dan Lingkup Kerjasama | Diunduh: ' . now()->format('d/m/Y H:i') . ' WIB'],
            [],
            ['1. REKAPITULASI STATUS MASA BERLAKU MoU', '', '', '', ''],
            ['No', 'Kategori Status MoU', 'Jumlah Mitra', 'Persentase', 'Keterangan'],
        ];

        $notes = [
            'MoU Aktif' => 'Kerjasama berjalan aktif (> 60 hari / tanpa batas akhir)',
            'Segera Berakhir (<= 60 Hari)' => 'Perlu tindak lanjut perpanjangan MoU',
            'Sudah Berakhir' => 'Melewati tanggal akhir masa berlaku MoU',
            'Nonaktif' => 'Dinonaktifkan secara administratif',
            'Tanpa Dokumen Tanggal MoU' => 'Mitra terdaftar namun tanggal MoU belum dilengkapi',
        ];

        $no = 1;
        foreach ($statusCounts as $label => $cnt) {
            $rows[] = [$no++, $label, $cnt, $pct($cnt), $notes[$label] ?? '-'];
        }
        $rows[] = ['', 'TOTAL MITRA INDUSTRI', $total, ($total > 0 ? '100%' : '0%'), ''];
        $rows[] = [];

        // Section 2: Distribusi Bidang Usaha
        $rows[] = ['2. DISTRIBUSI MITRA BERDASARKAN BIDANG USAHA', '', '', '', ''];
        $rows[] = ['No', 'Bidang Usaha', 'Jumlah Mitra', 'Total Rombel PKL', 'Total Siswa PKL'];
        $this->bidangRowStart = count($rows);

        $byBidang = $this->industriList
            ->groupBy(fn ($i) => $i->bidang_usaha ?: 'Bidang Umum / Belum Dikategorikan')
            ->sortByDesc(fn ($items) => $items->count());

        $bNo = 1;
        foreach ($byBidang as $bidang => $items) {
            $rows[] = [
                $bNo++,
                $bidang,
                $items->count(),
                (int) $items->sum(fn ($x) => $x->rombels_count ?? 0),
                (int) $items->sum(fn ($x) => $x->siswa_pkl_count ?? 0),
            ];
        }
        if ($byBidang->isEmpty()) {
            $rows[] = [1, '-', 0, 0, 0];
        }
        $this->bidangRowEnd = count($rows);
        $rows[] = [];

        // Section 3: Distribusi Bentuk Kerjasama
        $rows[] = ['3. DISTRIBUSI BERDASARKAN LINGKUP / BENTUK KERJASAMA', '', '', '', ''];
        $rows[] = ['No', 'Bentuk Kerjasama', 'Jumlah Mitra', 'Proporsi dari Total Mitra', 'Status'];
        $this->kerjasamaRowStart = count($rows);

        $kNo = 1;
        foreach (PrakerinIndustri::BENTUK_KERJASAMA_OPTIONS as $bentuk) {
            $cnt = $this->industriList->filter(
                fn ($i) => is_array($i->bentuk_kerjasama) && in_array($bentuk, $i->bentuk_kerjasama, true)
            )->count();
            $rows[] = [$kNo++, $bentuk, $cnt, $pct($cnt), $cnt > 0 ? 'Aktif Berjalan' : 'Belum Ada Mitra'];
        }
        $this->kerjasamaRowEnd = count($rows);

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:E1');
                $sheet->mergeCells('A2:E2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '9F1239']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'italic' => true, 'size' => 10, 'color' => ['rgb' => '475569']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Helper style section
                $styleSection = function (int $titleRow, int $headerRow, int $endRow, bool $hasTotalRow = false) use ($sheet) {
                    $sheet->mergeCells("A{$titleRow}:E{$titleRow}");
                    $sheet->getStyle("A{$titleRow}:E{$titleRow}")->applyFromArray([
                        'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F172A']],
                    ]);
                    $sheet->getRowDimension($titleRow)->setRowHeight(22);

                    $sheet->getStyle("A{$headerRow}:E{$headerRow}")->applyFromArray([
                        'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                    $sheet->getRowDimension($headerRow)->setRowHeight(22);

                    $sheet->getStyle("A{$headerRow}:E{$endRow}")->applyFromArray([
                        'font' => ['name' => 'Calibri', 'size' => 10],
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                        ],
                    ]);

                    $dataStart = $headerRow + 1;
                    $sheet->getStyle("A{$dataStart}:A{$endRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("C{$dataStart}:D{$endRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    if ($hasTotalRow) {
                        $sheet->getStyle("A{$endRow}:E{$endRow}")->applyFromArray([
                            'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                        ]);
                    }
                };

                // Section 1: rows 4..11
                $styleSection(4, 5, 11, true);

                // Section 2: Bidang Usaha
                if ($this->bidangRowStart > 0) {
                    $styleSection($this->bidangRowStart - 1, $this->bidangRowStart, $this->bidangRowEnd, false);
                    $sheet->getStyle("E" . ($this->bidangRowStart + 1) . ":E{$this->bidangRowEnd}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Section 3: Bentuk Kerjasama
                if ($this->kerjasamaRowStart > 0) {
                    $styleSection($this->kerjasamaRowStart - 1, $this->kerjasamaRowStart, $this->kerjasamaRowEnd, false);
                    $sheet->getStyle("E" . ($this->kerjasamaRowStart + 1) . ":E{$this->kerjasamaRowEnd}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            },
        ];
    }
}
