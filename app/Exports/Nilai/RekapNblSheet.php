<?php

namespace App\Exports\Nilai;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapNblSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    protected $nblGroup;

    public function __construct($nblGroup)
    {
        $this->nblGroup = $nblGroup;
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->nblGroup as $group) {
            foreach ($group['stations'] as $st) {
                $rows[] = [
                    $group['sesi']->nama_sesi ?? '-',
                    'Station ' . $st['nomor_station'],
                    $this->zeroSafe($st['nbl'] !== null ? round($st['nbl'], 2) : '-'),
                    $this->zeroSafe($st['jumlah_borderline']),
                ];
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Sesi', 'Station', 'NBL', 'Jumlah Borderline'];
    }

    public function title(): string
    {
        return 'Rekap NBL';
    }

    /**
     * maatwebsite/excel writes a literal numeric 0 as a blank cell instead of "0",
     * which would make a genuine zero count look like missing data.
     */
    private function zeroSafe($value)
    {
        return $value === 0 || $value === 0.0 ? (string) $value : $value;
    }
}
