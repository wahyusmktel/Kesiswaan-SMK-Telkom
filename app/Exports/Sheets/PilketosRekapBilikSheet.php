<?php

namespace App\Exports\Sheets;

use App\Models\PilketosPeriode;
use App\Models\PilketosVote;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PilketosRekapBilikSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected int $rowCount = 0;

    public function __construct(
        protected ?PilketosPeriode $periode
    ) {}

    public function title(): string
    {
        return 'Audit Bilik Suara';
    }

    public function array(): array
    {
        $rows = [
            ['AUDIT PEROLEHAN SUARA PER BILIK / JALUR VOTING'],
            ['Periode: ' . ($this->periode?->nama_periode ?? '-') . ' | Diunduh: ' . now()->format('d/m/Y H:i') . ' WIB'],
            [''],
            ['No', 'Nama / ID Bilik Suara', 'Jumlah Suara Masuk', 'Persentase (%)', 'Suara Pertama', 'Suara Terakhir'],
        ];

        $biliks = $this->periode
            ? PilketosVote::where('pilketos_periode_id', $this->periode->id)
                ->select(
                    'bilik_id',
                    DB::raw('count(*) as total_votes'),
                    DB::raw('min(voted_at) as first_vote'),
                    DB::raw('max(voted_at) as last_vote')
                )
                ->groupBy('bilik_id')
                ->orderByDesc('total_votes')
                ->get()
            : collect();

        $this->rowCount = $biliks->count();
        $grandTotal = (int) $biliks->sum('total_votes');

        foreach ($biliks as $index => $b) {
            $pct = $grandTotal > 0 ? round(($b->total_votes / $grandTotal) * 100, 2) : 0;
            $rows[] = [
                $index + 1,
                $b->bilik_id ?: 'Bilik Digital Umum',
                (int) $b->total_votes,
                $pct . '%',
                $b->first_vote ? Carbon::parse($b->first_vote)->format('d/m/Y H:i:s') . ' WIB' : '-',
                $b->last_vote ? Carbon::parse($b->last_vote)->format('d/m/Y H:i:s') . ' WIB' : '-',
            ];
        }

        $rows[] = ['', 'TOTAL SUARA MASUK', $grandTotal, ($grandTotal > 0 ? '100%' : '0%'), '-', '-'];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = 4 + $this->rowCount + 1;

                $sheet->mergeCells('A1:F1');
                $sheet->mergeCells('A2:F2');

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

                $sheet->getStyle('A4:F4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'BE123C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);

                $sheet->getStyle("A4:F{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                ]);
                $sheet->getStyle("A5:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C5:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("A{$lastRow}:F{$lastRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);

                $sheet->setAutoFilter('A4:F4');
                $sheet->freezePane('A5');
            },
        ];
    }
}
