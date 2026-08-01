<?php

namespace App\Exports\Nilai;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class NilaiPerStationSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    protected $stationNo;
    protected $sections;

    public function __construct($stationNo, $sections)
    {
        $this->stationNo = $stationNo;
        $this->sections = $sections;
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->sections as $section) {
            $isIstirahat = $section['jenis_station'] === 'istirahat';

            foreach ($section['jadwals'] as $item) {
                $mhs = $item->pendaftaran->mahasiswa ?? null;
                $presensi = $item->presensi;
                $isHadir = $presensi && $presensi->status_presensi === 'hadir';
                $nilai = $presensi->nilai ?? null;
                $forceZero = $isIstirahat || ($presensi && !$isHadir);

                if ($forceZero) {
                    $actualMark = 0;
                    $globalRating = 0;
                } elseif ($nilai) {
                    $actualMark = (float) $nilai->actual_mark;
                    $globalRating = $nilai->global_rating !== null ? (int) $nilai->global_rating : '-';
                } else {
                    $actualMark = '-';
                    $globalRating = '-';
                }

                if ($item->id_dosen) {
                    $penguji = ($item->dosen->nama_dosen ?? '-') . ' (Internal)';
                } elseif ($item->id_penguji_eksternal) {
                    $penguji = ($item->pengujiEksternal->nama_penguji_eksternal ?? '-') . ' (Eksternal)';
                } else {
                    $penguji = '-';
                }

                $rows[] = [
                    $no++,
                    $mhs->nim ?? '-',
                    $mhs->nama_mahasiswa ?? '-',
                    $this->zeroSafe($actualMark),
                    $this->zeroSafe($globalRating),
                    $penguji,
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
        return ['No', 'NIM', 'Nama Mahasiswa', 'Actual Mark', 'Global Rating', 'Penguji'];
    }

    public function title(): string
    {
        return 'ST' . $this->stationNo;
    }
}
