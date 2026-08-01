<?php

namespace App\Exports\Nilai;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RekapNilaiExport implements WithMultipleSheets
{
    protected $rekapStationGroup;
    protected $nblAverage;
    protected $nblGroup;

    public function __construct($rekapStationGroup, $nblAverage, $nblGroup)
    {
        $this->rekapStationGroup = $rekapStationGroup;
        $this->nblAverage = $nblAverage;
        $this->nblGroup = $nblGroup;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->rekapStationGroup as $stationNo => $sections) {
            $sheets[] = new RekapNilaiStationSheet($stationNo, $sections, $this->nblAverage);
        }

        $sheets[] = new RekapNblSheet($this->nblGroup);

        return $sheets;
    }
}
