<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PrakerinIndustriMainSheet implements FromArray, WithTitle, WithColumnWidths, WithColumnFormatting, WithEvents
{
    protected int $rowCount = 0;

    public function __construct(
        protected Collection $industriList,
        protected array $filterMeta = []
    ) {
        $this->rowCount = $this->industriList->count();
    }

    public function title(): string
    {
        return 'Daftar Mitra Industri';
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_TEXT,
            'L' => NumberFormat::FORMAT_TEXT,
            'O' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 32,  // Nama Perusahaan
            'C' => 28,  // Bidang Usaha
            'D' => 22,  // Website
            'E' => 20,  // Kota / Kab
            'F' => 18,  // Provinsi
            'G' => 38,  // Alamat Lengkap
            'H' => 16,  // Telepon Kantor
            'I' => 22,  // Koordinat GPS
            'J' => 24,  // Nama PIC
            'K' => 20,  // Jabatan PIC
            'L' => 18,  // No. HP / WA PIC
            'M' => 24,  // Email PIC
            'N' => 19,  // Status MoU
            'O' => 24,  // Nomor MoU
            'P' => 15,  // Tgl Mulai MoU
            'Q' => 15,  // Tgl Akhir MoU
            'R' => 14,  // Sisa Hari
            'S' => 15,  // Dokumen MoU
            'T' => 38,  // Lingkup Kerjasama
            'U' => 15,  // Jml Rombel PKL
            'V' => 15,  // Jml Siswa PKL
            'W' => 32,  // Catatan MoU
        ];
    }

    public function array(): array
    {
        $total = $this->industriList->count();
        $aktif = $this->industriList->filter(fn ($i) => $i->status_mou === 'aktif')->count();
        $segera = $this->industriList->filter(fn ($i) => $i->status_mou === 'segera_berakhir')->count();
        $berakhir = $this->industriList->filter(fn ($i) => in_array($i->status_mou, ['berakhir', 'nonaktif'], true))->count();

        $filterInfo = !empty($this->filterMeta)
            ? ' | Filter: ' . implode(', ', $this->filterMeta)
            : ' | Semua Data Mitra';

        $rows = [
            ['DIREKTORI MITRA INDUSTRI KERJASAMA (DUDI) — SMK TELKOM LAMPUNG'],
            ["Total Mitra: {$total}   •   MoU Aktif: {$aktif}   •   Segera Berakhir: {$segera}   •   Berakhir/Nonaktif: {$berakhir}{$filterInfo}   •   Diunduh: " . now()->format('d/m/Y H:i') . ' WIB'],
            [],
            [
                'PROFIL PERUSAHAAN / INSTANSI', '', '', '',
                'LOKASI & KONTAK PERUSAHAAN', '', '', '', '',
                'NARAHUBUNG (PIC INDUSTRI)', '', '', '',
                'LEGALITAS MoU & LINGKUP KERJASAMA', '', '', '', '', '', '',
                'AKTIVITAS PKL & CATATAN', '', '',
            ],
            [
                'No',
                'Nama Perusahaan / Mitra',
                'Bidang Usaha',
                'Website',
                'Kota / Kabupaten',
                'Provinsi',
                'Alamat Lengkap',
                'Telepon Kantor',
                'Koordinat GPS',
                'Nama PIC',
                'Jabatan PIC',
                'No. HP / WA PIC',
                'Email PIC',
                'Status MoU',
                'Nomor MoU',
                'Mulai MoU',
                'Akhir MoU',
                'Sisa Masa',
                'Berkas MoU',
                'Lingkup / Bentuk Kerjasama',
                'Rombel PKL',
                'Siswa PKL',
                'Catatan MoU',
            ],
        ];

        $sumRombel = 0;
        $sumSiswa = 0;

        foreach ($this->industriList->values() as $idx => $item) {
            $statusRaw = $item->status_mou;
            $statusLabel = match ($statusRaw) {
                'aktif' => 'AKTIF',
                'segera_berakhir' => 'SEGERA BERAKHIR',
                'berakhir' => 'SUDAH BERAKHIR',
                'nonaktif' => 'NONAKTIF',
                default => 'TANPA MoU',
            };

            $sisaHari = $item->sisa_hari_mou;
            $sisaText = '-';
            if ($sisaHari !== null) {
                $sisaText = $sisaHari >= 0 ? "{$sisaHari} Hari" : ('Lewat ' . abs($sisaHari) . ' Hari');
            }

            $bentuk = is_array($item->bentuk_kerjasama) && !empty($item->bentuk_kerjasama)
                ? implode('; ', $item->bentuk_kerjasama)
                : '-';

            $gps = ($item->latitude && $item->longitude)
                ? "{$item->latitude}, {$item->longitude}"
                : '-';

            $rombelCount = (int) ($item->rombels_count ?? $item->rombels->count());
            $siswaCount = (int) ($item->siswa_pkl_count ?? 0);
            $sumRombel += $rombelCount;
            $sumSiswa += $siswaCount;

            $rows[] = [
                $idx + 1,
                $item->nama_industri,
                $item->bidang_usaha ?: 'Bidang Umum',
                $item->website ?: '-',
                $item->kabupaten_name ?: ($item->kota ?: '-'),
                $item->provinsi_name ?: '-',
                $item->alamat ?: '-',
                $item->telepon ? (string) $item->telepon : '-',
                $gps,
                $item->nama_pic ?: '-',
                $item->jabatan_pic ?: '-',
                $item->no_hp_pic ? (string) $item->no_hp_pic : '-',
                $item->email_pic ?: '-',
                $statusLabel,
                $item->nomor_mou ? (string) $item->nomor_mou : '-',
                $item->tanggal_mou ? $item->tanggal_mou->format('d/m/Y') : '-',
                $item->tanggal_akhir_mou ? $item->tanggal_akhir_mou->format('d/m/Y') : '-',
                $sisaText,
                $item->file_mou ? 'Tersedia' : 'Belum Ada',
                $bentuk,
                $rombelCount,
                $siswaCount,
                $item->catatan_mou ?: '-',
            ];
        }

        $totalRow = array_fill(0, 23, '');
        $totalRow[1] = "TOTAL KESELURUHAN ({$total} MITRA INDUSTRI)";
        $totalRow[20] = $sumRombel;
        $totalRow[21] = $sumSiswa;
        $rows[] = $totalRow;

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $dataStart = 6;
                $totalRow = 5 + $this->rowCount + 1;

                // Judul & Subjudul Eksekutif
                $sheet->mergeCells('A1:W1');
                $sheet->mergeCells('A2:W2');

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '9F1239']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(32);

                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 10, 'color' => ['rgb' => '334155']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(22);

                // Super-Header Kategori (Row 4)
                $groups = [
                    ['A4:D4', '0F172A'], // Profil Perusahaan
                    ['E4:I4', '1E293B'], // Lokasi & Kontak
                    ['J4:M4', '312E81'], // PIC Industri
                    ['N4:T4', '881337'], // Legalitas MoU
                    ['U4:W4', '064E3B'], // Aktivitas PKL
                ];
                foreach ($groups as [$range, $bg]) {
                    $sheet->mergeCells($range);
                    $sheet->getStyle($range)->applyFromArray([
                        'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    ]);
                }
                $sheet->getRowDimension(4)->setRowHeight(21);

                // Header Kolom (Row 5)
                $sheet->getStyle('A5:W5')->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);
                $sheet->getRowDimension(5)->setRowHeight(26);

                // Border & Alignment Seluruh Tabel
                $sheet->getStyle("A4:W{$totalRow}")->applyFromArray([
                    'font' => ['name' => 'Calibri', 'size' => 10],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                        'outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '475569']],
                    ],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);

                if ($this->rowCount > 0) {
                    $lastData = $totalRow - 1;

                    // Wrap text untuk kolom panjang
                    foreach (['B', 'C', 'G', 'T', 'W'] as $col) {
                        $sheet->getStyle("{$col}{$dataStart}:{$col}{$lastData}")->getAlignment()->setWrapText(true);
                    }

                    // Center alignment untuk kolom kode/tanggal/angka/status
                    foreach (['A', 'H', 'I', 'L', 'N', 'P', 'Q', 'R', 'S', 'U', 'V'] as $col) {
                        $sheet->getStyle("{$col}{$dataStart}:{$col}{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }

                    // Nama perusahaan tebal
                    $sheet->getStyle("B{$dataStart}:B{$lastData}")->getFont()->setBold(true);

                    // Zebra striping & Badge warna Status MoU
                    for ($r = $dataStart; $r <= $lastData; $r++) {
                        $sheet->getRowDimension($r)->setRowHeight(-1);

                        if ($r % 2 === 1) {
                            $sheet->getStyle("A{$r}:W{$r}")->applyFromArray([
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
                            ]);
                        }

                        $statusVal = (string) $sheet->getCell("N{$r}")->getValue();
                        $badgeStyle = match ($statusVal) {
                            'AKTIF' => ['bg' => 'D1FAE5', 'fg' => '065F46'],
                            'SEGERA BERAKHIR' => ['bg' => 'FEF3C7', 'fg' => '92400E'],
                            'SUDAH BERAKHIR' => ['bg' => 'FFE4E6', 'fg' => '9F1239'],
                            default => ['bg' => 'E2E8F0', 'fg' => '475569'],
                        };

                        $sheet->getStyle("N{$r}")->applyFromArray([
                            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => $badgeStyle['fg']]],
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $badgeStyle['bg']]],
                        ]);

                        $berkasVal = (string) $sheet->getCell("S{$r}")->getValue();
                        if ($berkasVal === 'Tersedia') {
                            $sheet->getStyle("S{$r}")->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '047857']],
                            ]);
                        }
                    }
                }

                // Baris Total Keseluruhan
                $sheet->getStyle("A{$totalRow}:W{$totalRow}")->applyFromArray([
                    'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                    'borders' => [
                        'top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '475569']],
                    ],
                ]);
                $sheet->getRowDimension($totalRow)->setRowHeight(24);

                $sheet->setAutoFilter('A5:W5');
                $sheet->freezePane('C6');
            },
        ];
    }
}
