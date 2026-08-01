<?php

namespace App\Exports\Nilai;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapNilaiStationSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    protected $stationNo;
    protected $sections;
    protected $nblAverage;

    public function __construct($stationNo, $sections, $nblAverage)
    {
        $this->stationNo = $stationNo;
        $this->sections = $sections;
        $this->nblAverage = $nblAverage;
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->sections as $section) {
            $sesiId = $section['sesi']->id_sesi ?? null;
            $nblValue = $this->nblAverage->get($this->stationNo . '|' . $sesiId);

            foreach ($section['jadwals'] as $item) {
                $mhs = $item->pendaftaran->mahasiswa ?? null;
                $presensi = $item->presensi;
                $isHadir = $presensi && $presensi->status_presensi === 'hadir';
                $nilai = $presensi->nilai ?? null;
                $forceZero = $presensi && !$isHadir;

                if ($forceZero) {
                    $actualMark = 0;
                } elseif ($nilai) {
                    $actualMark = (float) $nilai->actual_mark;
                } else {
                    $actualMark = null;
                }

                if ($actualMark === null || $nblValue === null) {
                    $statusKelulusan = '-';
                } elseif ($actualMark >= $nblValue) {
                    $statusKelulusan = 'Lulus';
                } else {
                    $statusKelulusan = 'Tidak Lulus';
                }

                $rows[] = [
                    $no++,
                    $mhs->nama_mahasiswa ?? '-',
                    $this->zeroSafe($actualMark ?? '-'),
                    $statusKelulusan,
                ];
            }
        }

        return $rows;
    }

    /**
     * maatwebsite/excel writes a literal numeric 0 as a blank cell instead of "0",
     * which would make an absent student's zero score look like it hasn't been graded.
     */
    private function zeroSafe($value)
    {
        return $value === 0 || $value === 0.0 ? (string) $value : $value;
    }

    public function headings(): array
    {
        return ['No', 'Nama Mahasiswa', 'Actual Mark', 'Status Kelulusan'];
    }

    public function title(): string
    {
        return 'ST' . $this->stationNo;
    }
}
