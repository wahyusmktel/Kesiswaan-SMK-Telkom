<?php

namespace App\Exports\Sheets;

use App\Models\PilketosDpt;
use App\Models\PilketosPeriode;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PilketosRekapKelasSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected int $rowCount = 0;

    public function __construct(
        protected ?PilketosPeriode $periode
    ) {}

    public function title(): string
    {
        return 'Partisipasi Kelas';
    }

    public function array(): array
    {
        $rows = [
            ['REKAPITULASI PARTISIPASI PEMILIH PER KELAS / UNIT'],
            ['Periode: ' . ($this->periode?->nama_periode ?? '-') . ' | Diunduh: ' . now()->format('d/m/Y H:i') . ' WIB'],
            [''],
            ['No', 'Kelas / Unit', 'Total DPT', 'Sudah Memilih', 'Belum Memilih', 'Partisipasi (%)', 'Bilik Fisik', 'Bilik Online'],
        ];

        $grouped = $this->periode
            ? PilketosDpt::where('pilketos_periode_id', $this->periode->id)
                ->orderBy('kelas')
                ->get()
                ->groupBy(fn ($d) => $d->kelas ?: 'Umum')
            : collect();

        $this->rowCount = $grouped->count();

        $no = 1;
        $sumTotal = 0;
        $sumSudah = 0;
        $sumBelum = 0;
        $sumFisik = 0;
        $sumOnline = 0;

        foreach ($grouped as $kelas => $items) {
            $total = $items->count();
            $sudah = $items->where('status_memilih', 'sudah_memilih')->count();
            $belum = $total - $sudah;
            $persen = $total > 0 ? round(($sudah / $total) * 100, 1) : 0;
            $online = $items->where('status_memilih', 'sudah_memilih')->where('bilik_id', 'Bilik Online')->count();
            $fisik = max(0, $sudah - $online);

            $rows[] = [$no++, $kelas, $total, $sudah, $belum, $persen . '%', $fisik, $online];

            $sumTotal += $total;
            $sumSudah += $sudah;
            $sumBelum += $belum;
            $sumFisik += $fisik;
            $sumOnline += $online;
        }

        $totalPersen = $sumTotal > 0 ? round(($sumSudah / $sumTotal) * 100, 1) : 0;
        $rows[] = ['', 'TOTAL KESELURUHAN', $sumTotal, $sumSudah, $sumBelum, $totalPersen . '%', $sumFisik, $sumOnline];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = 4 + $this->rowCount + 1;

                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(26);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '475569']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A4:H4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'BE123C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);

                $sheet->getStyle("A4:H{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                ]);
                $sheet->getStyle("A5:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C5:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("A{$lastRow}:H{$lastRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);

                $sheet->setAutoFilter('A4:H4');
                $sheet->freezePane('A5');
            },
        ];
    }
}
