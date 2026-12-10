<?php

namespace App\Exports\Sheets;

use App\Models\PilketosPeriode;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PilketosDptKelasSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents, WithColumnFormatting
{
    public function __construct(
        protected ?PilketosPeriode $periode,
        protected string $kelasName,
        protected string $sheetTitle,
        protected Collection $voters
    ) {}

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function array(): array
    {
        $total = $this->voters->count();
        $sudah = $this->voters->where('status_memilih', 'sudah_memilih')->count();
        $belum = $total - $sudah;

        $rows = [
            ['DAFTAR PEMILIH TETAP (DPT) PILKETOS — ' . strtoupper($this->kelasName)],
            ["Total Pemilih: {$total} | Sudah Memilih: {$sudah} | Belum Memilih: {$belum} | Periode: " . ($this->periode?->nama_periode ?? '-')],
            [],
            ['No', 'NIS / NIP', 'Nama Lengkap Pemilih', 'L/P', 'Status Memilih', 'Waktu Memilih', 'Bilik / Jalur', 'Token Barcode'],
        ];

        $sorted = $this->voters
            ->sortBy([
                fn ($a, $b) => ($a->status_memilih === 'sudah_memilih' ? 1 : 0) <=> ($b->status_memilih === 'sudah_memilih' ? 1 : 0),
                fn ($a, $b) => strcasecmp((string) $a->nama_pemilih, (string) $b->nama_pemilih),
            ])
            ->values();

        foreach ($sorted as $index => $v) {
            $isSudah = $v->status_memilih === 'sudah_memilih';
            $rows[] = [
                $index + 1,
                (string) $v->nis,
                $v->nama_pemilih,
                $v->jenis_kelamin ?: '-',
                $isSudah ? 'Sudah Memilih' : 'Belum Memilih',
                $isSudah && $v->waktu_memilih ? $v->waktu_memilih->format('d/m/Y H:i') . ' WIB' : '-',
                $isSudah ? ($v->bilik_id ?: 'Bilik Fisik') : '-',
                (string) $v->barcode_token,
            ];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $dataStart = 5;
                $lastRow = 4 + $this->voters->count();

                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(26);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '334155']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A4:H4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'BE123C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);

                if ($lastRow >= $dataStart) {
                    $sheet->getStyle("A4:H{$lastRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                        ],
                    ]);
                    $sheet->getStyle("A{$dataStart}:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$dataStart}:E{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    for ($row = $dataStart; $row <= $lastRow; $row++) {
                        $statusVal = $sheet->getCell("E{$row}")->getValue();
                        if ($statusVal === 'Sudah Memilih') {
                            $sheet->getStyle("E{$row}")->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '065F46']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']],
                            ]);
                        } else {
                            $sheet->getStyle("E{$row}")->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '9F1239']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFE4E6']],
                            ]);
                        }
                    }
                }

                $sheet->setAutoFilter('A4:H4');
                $sheet->freezePane('A5');
            },
        ];
    }
}
