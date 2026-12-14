<?php

namespace App\Exports\Sheets;

use App\Models\PilketosDpt;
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

class PilketosRekapRingkasanSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected int $kandidatCount = 0;

    public function __construct(
        protected ?PilketosPeriode $periode
    ) {}

    public function title(): string
    {
        return 'Hasil Perolehan';
    }

    public function array(): array
    {
        $totalDpt = $this->periode ? $this->periode->total_dpt : 0;
        $totalVotes = $this->periode ? $this->periode->total_votes : 0;
        $belumMemilih = max(0, $totalDpt - $totalVotes);
        $turnout = $this->periode ? $this->periode->turnout_percentage : 0;

        $onlineVotes = $this->periode
            ? PilketosVote::where('pilketos_periode_id', $this->periode->id)
                ->where('bilik_id', 'Bilik Online')
                ->count()
            : 0;
        $fisikVotes = max(0, $totalVotes - $onlineVotes);

        $dptSudah = $this->periode
            ? PilketosDpt::where('pilketos_periode_id', $this->periode->id)
                ->where('status_memilih', 'sudah_memilih')
                ->count()
            : 0;

        $kandidats = $this->periode
            ? $this->periode->kandidats()->withCount('votes')->orderBy('nomor_urut')->get()
            : collect();

        $this->kandidatCount = $kandidats->count();
        $maxVotes = $kandidats->max('votes_count') ?? 0;

        $rows = [
            ['LAPORAN REKAPITULASI HASIL PEMILIHAN KETUA & WAKIL KETUA OSIS'],
            [
                'Periode: ' . ($this->periode?->nama_periode ?? '-')
                . ' | Tahun Pelajaran: ' . ($this->periode?->tahun_pelajaran ?? '-')
                . ' | Status: ' . strtoupper(str_replace('_', ' ', (string) ($this->periode?->status ?? '-')))
                . ' | Diunduh: ' . now()->format('d/m/Y H:i') . ' WIB',
            ],
            [''],
            ['RINGKASAN PARTISIPASI PEMILIH', '', '', '', '', '', '', ''],
            ['Indikator', 'Nilai', 'Keterangan', '', '', '', '', ''],
            ['Total DPT Terdaftar', $totalDpt, 'Seluruh pemilih sah yang terdaftar dalam sistem', '', '', '', '', ''],
            ['Total Suara Masuk (Sah)', $totalVotes, 'Total kertas suara digital yang terekam di kotak suara', '', '', '', '', ''],
            ['DPT Tercatat Sudah Memilih', $dptSudah, 'Sinkronisasi status memilih pada tabel DPT', '', '', '', '', ''],
            ['Belum Menggunakan Hak Pilih', $belumMemilih, 'Selisih antara total DPT dan suara masuk', '', '', '', '', ''],
            ['Tingkat Partisipasi (Turnout)', $turnout . '%', 'Persentase kehadiran pemilih terhadap total DPT', '', '', '', '', ''],
            ['Suara via Bilik Fisik', $fisikVotes, 'Pemilihan langsung melalui perangkat bilik di sekolah', '', '', '', '', ''],
            ['Suara via Bilik Online', $onlineVotes, 'Pemilihan mandiri melalui jalur Bilik Online', '', '', '', '', ''],
            [''],
            ['PEROLEHAN SUARA PASANGAN CALON', '', '', '', '', '', '', ''],
            ['No. Urut', 'Nama Calon Ketua', 'Kelas Ketua', 'Nama Calon Wakil', 'Kelas Wakil', 'Jumlah Suara', 'Persentase (%)', 'Keterangan'],
        ];

        foreach ($kandidats as $k) {
            $pct = $totalVotes > 0 ? round(($k->votes_count / $totalVotes) * 100, 2) : 0;
            $ket = ($maxVotes > 0 && $k->votes_count === $maxVotes) ? 'Suara Terbanyak' : '-';

            $rows[] = [
                '0' . $k->nomor_urut,
                $k->nama_ketua,
                $k->kelas_ketua ?? '-',
                $k->nama_wakil ?? '-',
                $k->kelas_wakil ?? '-',
                $k->votes_count,
                $pct . '%',
                $ket,
            ];
        }

        $rows[] = [
            '',
            'TOTAL SUARA SAH MASUK',
            '',
            '',
            '',
            $totalVotes,
            ($totalVotes > 0 ? '100%' : '0%'),
            '',
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');
                $sheet->mergeCells('A4:C4');
                $sheet->mergeCells('A14:H14');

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

                // Section 1: Ringkasan
                $sheet->getStyle('A4:C4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
                ]);
                $sheet->getStyle('A5:C5')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                ]);
                $sheet->getStyle('A5:C12')->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                ]);
                $sheet->getStyle('B6:B12')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Section 2: Perolehan Paslon
                $sheet->getStyle('A14:H14')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
                ]);
                $sheet->getStyle('A15:H15')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'BE123C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(15)->setRowHeight(24);

                $startRow = 16;
                $totalRow = $startRow + $this->kandidatCount;

                $sheet->getStyle("A15:H{$totalRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                ]);
                $sheet->getStyle("A{$startRow}:A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$startRow}:H{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                for ($r = $startRow; $r < $totalRow; $r++) {
                    if ($sheet->getCell("H{$r}")->getValue() === 'Suara Terbanyak') {
                        $sheet->getStyle("A{$r}:H{$r}")->applyFromArray([
                            'font' => ['bold' => true, 'color' => ['rgb' => '065F46']],
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']],
                        ]);
                    }
                }

                $sheet->getStyle("A{$totalRow}:H{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);
            },
        ];
    }
}
