<?php

namespace App\Exports;

use App\Exports\Sheets\PilketosDptKelasSheet;
use App\Exports\Sheets\PilketosDptRingkasanSheet;
use App\Models\PilketosDpt;
use App\Models\PilketosPeriode;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PilketosDptRekapExport implements WithMultipleSheets
{
    public function __construct(
        protected ?PilketosPeriode $periode,
        protected ?string $kelasFilter = null
    ) {}

    public function sheets(): array
    {
        $query = PilketosDpt::query()
            ->when($this->periode, fn ($q) => $q->where('pilketos_periode_id', $this->periode->id))
            ->when($this->kelasFilter, fn ($q) => $q->where('kelas', $this->kelasFilter))
            ->orderBy('kelas')
            ->orderBy('nama_pemilih');

        $grouped = $query->get()->groupBy(fn ($d) => $d->kelas ?: 'Umum');

        $sheets = [
            new PilketosDptRingkasanSheet($this->periode, $grouped),
        ];

        $usedTitles = ['Ringkasan'];
        foreach ($grouped as $kelasName => $voters) {
            $clean = preg_replace('/[\\\\\/\?\*\[\]\:]/', '-', (string) $kelasName);
            $clean = trim($clean) ?: 'Umum';
            $baseTitle = mb_substr($clean, 0, 28);
            $title = mb_substr($clean, 0, 31);
            $counter = 2;

            while (in_array(strtolower($title), array_map('strtolower', $usedTitles), true)) {
                $suffix = ' ' . $counter++;
                $title = mb_substr($baseTitle, 0, 31 - strlen($suffix)) . $suffix;
            }
            $usedTitles[] = $title;

            $sheets[] = new PilketosDptKelasSheet($this->periode, (string) $kelasName, $title, $voters);
        }

        return $sheets;
    }
}
