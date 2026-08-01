<?php

namespace App\Exports\Nilai;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class NilaiPerStationExport implements WithMultipleSheets
{
    protected $stationGroup;

    public function __construct($stationGroup)
    {
        $this->stationGroup = $stationGroup;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->stationGroup as $stationNo => $sections) {
            $sheets[] = new NilaiPerStationSheet($stationNo, $sections);
        }

        return $sheets;
    }
}
