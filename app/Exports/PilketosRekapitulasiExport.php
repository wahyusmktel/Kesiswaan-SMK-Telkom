<?php

namespace App\Exports;

use App\Exports\Sheets\PilketosRekapBilikSheet;
use App\Exports\Sheets\PilketosRekapKelasSheet;
use App\Exports\Sheets\PilketosRekapLogSuaraSheet;
use App\Exports\Sheets\PilketosRekapRingkasanSheet;
use App\Models\PilketosPeriode;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PilketosRekapitulasiExport implements WithMultipleSheets
{
    public function __construct(
        protected ?PilketosPeriode $periode
    ) {}

    public function sheets(): array
    {
        return [
            new PilketosRekapRingkasanSheet($this->periode),
            new PilketosRekapKelasSheet($this->periode),
            new PilketosRekapBilikSheet($this->periode),
            new PilketosRekapLogSuaraSheet($this->periode),
        ];
    }
}
