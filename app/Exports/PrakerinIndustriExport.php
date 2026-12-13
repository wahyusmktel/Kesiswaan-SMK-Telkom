<?php

namespace App\Exports;

use App\Exports\Sheets\PrakerinIndustriMainSheet;
use App\Exports\Sheets\PrakerinIndustriSummarySheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PrakerinIndustriExport implements WithMultipleSheets
{
    public function __construct(
        protected Collection $industriList,
        protected array $filterMeta = []
    ) {}

    public function sheets(): array
    {
        return [
            new PrakerinIndustriMainSheet($this->industriList, $this->filterMeta),
            new PrakerinIndustriSummarySheet($this->industriList),
        ];
    }
}
