<?php

namespace App\Exports\Sheets;

use App\Models\PilketosPeriode;
use App\Models\PilketosVote;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PilketosRekapLogSuaraSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected int $rowCount = 0;

    public function __construct(
        protected ?PilketosPeriode $periode
    ) {}

    public function title(): string
    {
        return 'Log Suara Masuk';
    }

    public function array(): array
    {
        $rows = [
            ['LOG AUDIT SUARA MASUK (ANONIM / RAHASIA)'],
            ['Periode: ' . ($this->periode?->nama_periode ?? '-') . ' | Tanpa identitas pemilih sesuai asas LUBER JURDIL'],
            [''],
            ['No', 'Waktu Memilih (WIB)', 'Bilik / Jalur', 'No. Urut', 'Pasangan Calon Dipilih'],
        ];

        $votes = $this->periode
            ? PilketosVote::with('kandidat')
                ->where('pilketos_periode_id', $this->periode->id)
                ->orderBy('voted_at')
                ->get()
            : collect();

        $this->rowCount = $votes->count();

        foreach ($votes as $index => $v) {
            $k = $v->kandidat;
            $paslonName = $k
                ? ($k->nama_ketua . ($k->nama_wakil ? ' & ' . $k->nama_wakil : ''))
                : '-';

            $rows[] = [
                $index + 1,
                $v->voted_at ? $v->voted_at->format('d/m/Y H:i:s') : '-',
                $v->bilik_id ?: 'Bilik Digital Umum',
                $k ? ('0' . $k->nomor_urut) : '-',
                $paslonName,
            ];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = 4 + $this->rowCount;

                $sheet->mergeCells('A1:E1');
                $sheet->mergeCells('A2:E2');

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

                $sheet->getStyle('A4:E4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'BE123C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);

                if ($lastRow >= 5) {
                    $sheet->getStyle("A4:E{$lastRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                        ],
                    ]);
                    $sheet->getStyle("A5:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D5:D{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $sheet->setAutoFilter('A4:E4');
                $sheet->freezePane('A5');
            },
        ];
    }
}
