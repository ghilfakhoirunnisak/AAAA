<?php

namespace App\Exports\Jadwal;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class JadwalPerStationSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithEvents
{
    protected $stationNo;
    protected $sections;

    /** Row numbers (1-indexed, matching the sheet) that hold a "Tanggal/Sesi/Soal" banner. */
    protected $bannerRows = [];

    public function __construct($stationNo, $sections)
    {
        $this->stationNo = $stationNo;
        $this->sections = $sections;
    }

    public function array(): array
    {
        $rows = [];
        // Row 1 is the heading row written by WithHeadings; data starts at row 2.
        $rowNumber = 1;

        foreach ($this->sections as $section) {
            $tanggal = $section['tanggal_ujian']
                ? \Carbon\Carbon::parse($section['tanggal_ujian'])->translatedFormat('d F Y')
                : '-';
            $sesiNama = $section['sesi']->nama_sesi ?? 'Sesi belum ditentukan';
            $waktu = '';
            if (isset($section['sesi']->waktu_mulai)) {
                $waktu = ' (' . substr($section['sesi']->waktu_mulai, 0, 5) . ' - ' . substr($section['sesi']->waktu_selesai, 0, 5) . ' WIB)';
            }
            $soal = $section['soal']->judul_tema ?? '-';

            $banner = "Tanggal : {$tanggal}\n{$sesiNama}{$waktu}\nSoal: {$soal}";

            $rowNumber++;
            $this->bannerRows[] = $rowNumber;
            $rows[] = [$banner, '', ''];

            foreach ($section['jadwals'] as $item) {
                $mhs = $item->pendaftaran->mahasiswa ?? null;

                if ($item->id_dosen) {
                    $penguji = ($item->dosen->nama_dosen ?? '-') . ' (Internal)';
                } elseif ($item->id_penguji_eksternal) {
                    $penguji = ($item->pengujiEksternal->nama_penguji_eksternal ?? '-') . ' (Eksternal)';
                } else {
                    $penguji = '-';
                }

                $rowNumber++;
                $rows[] = [
                    $item->putaran,
                    $mhs->nama_mahasiswa ?? '-',
                    $penguji,
                ];
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama Mahasiswa', 'Penguji'];
    }

    public function title(): string
    {
        return 'ST' . $this->stationNo;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                foreach ($this->bannerRows as $rowNumber) {
                    $sheet->mergeCells("A{$rowNumber}:C{$rowNumber}");
                    $cell = $sheet->getCell("A{$rowNumber}");
                    $cell->getStyle()->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER)
                        ->setWrapText(true);
                    $cell->getStyle()->getFont()->setBold(true);
                    $cell->getStyle()->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F8FAFC');
                    $sheet->getRowDimension($rowNumber)->setRowHeight(50);
                }

                $sheet->getStyle('A1:C1')->getFont()->setBold(true);
            },
        ];
    }
}
