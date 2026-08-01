<?php

namespace App\Exports\Peserta;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class PesertaExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    protected $pendaftarans;

    public function __construct($pendaftarans)
    {
        $this->pendaftarans = $pendaftarans;
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->pendaftarans as $item) {
            $mhs = $item->mahasiswa;

            $rows[] = [
                $no++,
                $mhs->nama_mahasiswa ?? '-',
                $mhs->programStudi->nama_program_studi ?? '-',
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama Mahasiswa', 'Program Studi'];
    }

    public function title(): string
    {
        return 'Data Peserta';
    }
}
