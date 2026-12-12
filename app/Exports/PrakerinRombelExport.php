<?php

namespace App\Exports;

use App\Models\PrakerinSetting;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PrakerinRombelExport implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected int $maxMembers = 1;
    protected int $totalCols = 14;
    protected int $rowCount = 0;

    public function __construct(
        protected Collection $rombels,
        protected ?PrakerinSetting $globalSetting = null
    ) {
        $max = (int) $this->rombels->max(fn ($r) => $r->penempatans->count());
        $this->maxMembers = max(1, $max);
        $this->totalCols = 13 + $this->maxMembers;
        $this->rowCount = $this->rombels->count();
    }

    public function title(): string
    {
        return 'Rombel PKL & Anggota';
    }

    public function array(): array
    {
        $totalRombel = $this->rombels->count();
        $totalSiswa = (int) $this->rombels->sum(fn ($r) => $r->penempatans->count());

        $headers = [
            'No',
            'Nama Rombel PKL',
            'Status',
            'Periode Pelaksanaan',
            'Industri Mitra',
            'Kota / Kabupaten',
            'Bidang Usaha',
            'Alamat Industri',
            'Pembimbing Internal (Guru)',
            'Kode / Kontak Guru',
            'Pembimbing Industri',
            'Jabatan / Kontak Industri',
            'Jml Siswa',
        ];

        for ($i = 1; $i <= $this->maxMembers; $i++) {
            $headers[] = "Anggota {$i}";
        }

        $rows = [
            ['DAFTAR ROMBONGAN BELAJAR (ROMBEL) PKL & PEMETAAN ANGGOTA SISWA'],
            ["Total Rombel: {$totalRombel} | Total Siswa Terpetakan: {$totalSiswa} | Diunduh: " . now()->format('d/m/Y H:i') . ' WIB'],
            [],
            $headers,
        ];

        $globalPeriodeText = 'Periode Global Sekolah';
        if ($this->globalSetting?->tanggal_mulai) {
            $mulai = $this->globalSetting->tanggal_mulai->format('d/m/Y');
            $selesai = $this->globalSetting->tanggal_selesai?->format('d/m/Y') ?? '-';
            $globalPeriodeText = "{$mulai} s/d {$selesai} (Global)";
        }

        foreach ($this->rombels->values() as $idx => $rombel) {
            if ($rombel->gunakan_periode_kustom && $rombel->tanggal_mulai) {
                $periodeText = $rombel->tanggal_mulai->format('d/m/Y') . ' s/d ' . ($rombel->tanggal_selesai?->format('d/m/Y') ?? '-');
            } else {
                $periodeText = $globalPeriodeText;
            }

            $guru = $rombel->pembimbingInternal?->guru;
            $guruKontak = array_filter([
                $guru?->kode_guru ? 'Kode: ' . $guru->kode_guru : null,
                $rombel->pembimbingInternal?->telepon ?: $guru?->user?->phone,
            ]);

            $extNama = $rombel->pembimbingExternal?->nama
                ?: ($rombel->industri?->nama_pic ?: 'Belum ditentukan');
            $extInfo = array_filter([
                $rombel->pembimbingExternal?->jabatan ?: ($rombel->industri?->jabatan_pic ?: null),
                $rombel->pembimbingExternal?->telepon ?: ($rombel->industri?->no_hp_pic ?: null),
            ]);

            $members = $rombel->penempatans
                ->sortBy(fn ($p) => strtolower((string) ($p->siswa?->nama_lengkap ?? '')))
                ->values();

            $row = [
                $idx + 1,
                $rombel->nama_rombel,
                strtoupper((string) ($rombel->status ?: 'draft')),
                $periodeText,
                $rombel->industri?->nama_industri ?? '-',
                $rombel->industri?->kota ?? ($rombel->industri?->kabupaten_name ?? '-'),
                $rombel->industri?->bidang_usaha ?? '-',
                $rombel->industri?->alamat ?? '-',
                $rombel->pembimbingInternal?->nama ?? ($guru?->nama_lengkap ?? '-'),
                !empty($guruKontak) ? implode(' | ', $guruKontak) : '-',
                $extNama,
                !empty($extInfo) ? implode(' | ', $extInfo) : '-',
                $members->count(),
            ];

            for ($i = 0; $i < $this->maxMembers; $i++) {
                $penempatan = $members->get($i);
                $siswa = $penempatan?->siswa;
                if ($siswa) {
                    $kelas = $siswa->rombels->sortByDesc('id')->first()?->kelas?->nama_kelas
                        ?? $siswa->dapodik?->rombel_saat_ini
                        ?? '';
                    $meta = array_filter([$siswa->nis, $kelas]);
                    $row[] = $siswa->nama_lengkap . (!empty($meta) ? ' (' . implode(' - ', $meta) . ')' : '');
                } else {
                    $row[] = '';
                }
            }

            $rows[] = $row;
        }

        // Baris Total
        $totalRow = array_fill(0, $this->totalCols, '');
        $totalRow[1] = 'TOTAL KESELURUHAN';
        $totalRow[12] = $totalSiswa;
        $rows[] = $totalRow;

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastCol = Coordinate::stringFromColumnIndex($this->totalCols);
                $memberStartCol = Coordinate::stringFromColumnIndex(14);
                $dataStartRow = 5;
                $totalRowIdx = 4 + $this->rowCount + 1;

                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->mergeCells("A2:{$lastCol}2");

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

                // Header Utama (A4:M4)
                $sheet->getStyle('A4:M4')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                // Header Kolom Anggota 1..N (N4..LastCol4) dengan aksen warna berbeda agar mudah dibedakan
                $sheet->getStyle("{$memberStartCol}4:{$lastCol}4")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '312E81']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(24);

                // Border seluruh tabel termasuk baris total
                $sheet->getStyle("A4:{$lastCol}{$totalRowIdx}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                ]);

                if ($this->rowCount > 0) {
                    $lastDataRow = $totalRowIdx - 1;
                    $sheet->getStyle("A{$dataStartRow}:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("C{$dataStartRow}:C{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("M{$dataStartRow}:M{$totalRowIdx}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Styling Baris Total
                $sheet->getStyle("A{$totalRowIdx}:{$lastCol}{$totalRowIdx}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);

                $sheet->setAutoFilter("A4:{$lastCol}4");
                $sheet->freezePane('C5');
            },
        ];
    }
}
