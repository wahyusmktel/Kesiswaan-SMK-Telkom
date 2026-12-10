<?php

namespace App\Exports\Sheets;

use App\Models\PilketosPeriode;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PilketosDptRingkasanSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    public function __construct(
        protected ?PilketosPeriode $periode,
        protected Collection $groupedByKelas
    ) {}

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function array(): array
    {
        $rows = [
            ['REKAPITULASI PARTISIPASI PEMILIH PILKETOS PER KELAS / UNIT'],
            ['Periode: ' . ($this->periode?->nama_periode ?? '-') . ' | Diunduh: ' . now()->format('d/m/Y H:i') . ' WIB'],
            [],
            ['No', 'Kelas / Unit', 'Total DPT', 'Sudah Memilih', 'Belum Memilih', 'Partisipasi (%)', 'Via Bilik Online'],
        ];

        $no = 1;
        $sumTotal = 0;
        $sumSudah = 0;
        $sumBelum = 0;
        $sumOnline = 0;

        foreach ($this->groupedByKelas as $kelas => $items) {
            $total = $items->count();
            $sudah = $items->where('status_memilih', 'sudah_memilih')->count();
            $belum = $total - $sudah;
            $persen = $total > 0 ? round(($sudah / $total) * 100, 1) : 0;
            $online = $items->where('status_memilih', 'sudah_memilih')->where('bilik_id', 'Bilik Online')->count();

            $rows[] = [
                $no++,
                $kelas,
                $total,
                $sudah,
                $belum,
                $persen . '%',
                $online,
            ];

            $sumTotal += $total;
            $sumSudah += $sudah;
            $sumBelum += $belum;
            $sumOnline += $online;
        }

        $totalPersen = $sumTotal > 0 ? round(($sumSudah / $sumTotal) * 100, 1) : 0;
        $rows[] = [
            '',
            'TOTAL KESELURUHAN',
            $sumTotal,
            $sumSudah,
            $sumBelum,
            $totalPersen . '%',
            $sumOnline,
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = 4 + $this->groupedByKelas->count() + 1;

                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'BE123C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '475569']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A4:G4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);

                if ($lastRow > 5) {
                    $sheet->getStyle("A4:G{$lastRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                        ],
                    ]);
                    $sheet->getStyle("A5:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("C5:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("A{$lastRow}:G{$lastRow}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                    ]);
                }

                $sheet->setAutoFilter('A4:G4');
                $sheet->freezePane('A5');
            },
        ];
    }
}
