<?php

namespace App\Exports\Jadwal;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class JadwalPerStationExport implements WithMultipleSheets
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
            $sheets[] = new JadwalPerStationSheet($stationNo, $sections);
        }

        return $sheets;
    }
}
