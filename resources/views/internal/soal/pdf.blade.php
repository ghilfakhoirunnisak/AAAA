<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Soal OSCE - {{ $soal->judul_tema }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 11px;
        }

        table.header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .header-logo {
            width: 70px;
        }

        .header-logo img {
            width: 62px;
            height: 62px;
        }

        .header-institusi {
            text-align: center;
        }

        .header-institusi .baris-kecil {
            margin: 0;
            font-weight: bold;
            color: #1e293b;
            font-size: 11.5px;
            line-height: 1.4;
        }

        .header-institusi .baris-besar {
            margin: 2px 0;
            font-weight: bold;
            color: #0b3d91;
            font-size: 16px;
            letter-spacing: 0.3px;
        }

        .header-kontak {
            width: 150px;
            text-align: right;
            font-size: 9px;
            color: #334155;
            line-height: 1.5;
        }

        .doc-divider {
            border: none;
            border-top: 3px solid #0b3d91;
            margin: 0 0 14px 0;
        }

        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            letter-spacing: 0.5px;
            color: #1e293b;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        table.doc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            color: #1e293b;
        }

        table.doc-table>tbody>tr>td {
            border: 1px solid #94a3b8;
            padding: 6px 9px;
            vertical-align: top;
        }

        table.doc-table>tbody>tr>td.no-col {
            width: 22px;
            text-align: center;
            font-weight: bold;
        }

        table.doc-table>tbody>tr>td.label-col {
            width: 150px;
            font-weight: bold;
        }

        .section-title {
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            display: block;
            margin-bottom: 4px;
        }

        .doc-pre {
            line-height: 1.5;
            margin-bottom: 8px;
        }

        ol {
            margin: 0 0 0 16px;
            padding: 0;
        }

        ol li {
            margin-bottom: 2px;
        }

        .kategori-selected {
            font-weight: bold;
        }

        table.alat-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        table.alat-table td {
            border: none;
            padding: 1px 0;
            font-size: 10.5px;
        }

        table.alat-table .alat-dash {
            width: 12px;
        }

        table.alat-table .alat-nama {
            width: 180px;
        }

        table.setting-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.setting-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        table.setting-table .setting-img-cell {
            width: 180px;
            text-align: center;
            padding-left: 10px;
        }

        table.setting-table .setting-img-cell img {
            max-width: 170px;
            border: 1px solid #cbd5e1;
        }

        table.rubrik-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-top: 10px;
        }

        table.rubrik-table th,
        table.rubrik-table td {
            border: 1px solid #94a3b8;
            padding: 6px 8px;
            vertical-align: top;
        }

        table.rubrik-table thead th {
            background-color: #f1f5f9;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td class="header-logo">
                @if ($logoPath)
                    <img src="{{ $logoPath }}" alt="Logo">
                @endif
            </td>
            <td class="header-institusi">
                <p class="baris-kecil">YAYASAN NURUL JADID PAITON</p>
                <p class="baris-kecil">FAKULTAS KESEHATAN</p>
                <p class="baris-besar">UNIVERSITAS NURUL JADID</p>
                <p class="baris-kecil">PROBOLINGGO JAWA TIMUR</p>
            </td>
            <td class="header-kontak">
                PP. Nurul Jadid<br>
                Karanganyar Paiton<br>
                Probolinggo 67291<br>
                (0335) 771732<br>
                fkes@unuja.ac.id
            </td>
        </tr>
    </table>
    <hr class="doc-divider">

    <div class="doc-title">Soal OSCE {{ $soal->periode->programStudi->nama_program_studi ?? '' }}</div>

    <table class="doc-table">
        <tbody>
            <tr>
                <td class="no-col">1</td>
                <td class="label-col">Nomor station</td>
                <td></td>
            </tr>
            <tr>
                <td class="no-col">2</td>
                <td class="label-col">Judul station</td>
                <td>{{ $soal->judul_tema }}</td>
            </tr>
            <tr>
                <td class="no-col">3</td>
                <td class="label-col">Waktu yang dibutuhkan</td>
                <td>{{ $soal->waktu_tema }} menit</td>
            </tr>
            <tr>
                <td class="no-col">4</td>
                <td class="label-col">Tujuan station</td>
                <td>{{ $soal->tujuan_tema }}</td>
            </tr>
            <tr>
                <td class="no-col">5</td>
                <td class="label-col">Kompetensi</td>
                <td>
                    @if ($soal->detailKompetensi->isEmpty())
                        -
                    @else
                        <ol>
                            @foreach ($soal->detailKompetensi as $dk)
                                <li>{{ $dk->kompetensi->nama_kompetensi ?? '-' }}</li>
                            @endforeach
                        </ol>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="no-col">6</td>
                <td class="label-col">Kategori</td>
                <td>{{ $soal->kategoriTema->nama_kategori_tema ?? '-' }}</td>
            </tr>
            <tr>
                <td class="no-col">7</td>
                <td class="label-col">Instruksi untuk peserta ujian</td>
                <td>
                    <span class="section-title">Skenario Klinik:</span>
                    <div class="doc-pre">{{ $soal->skenario_klinik }}</div>
                    <span class="section-title">Tugas:</span>
                    <div class="doc-pre">{{ $soal->tugas }}</div>
                </td>
            </tr>
            <tr>
                <td class="no-col">8</td>
                <td class="label-col">Instruksi untuk penguji</td>
                <td>
                    <span class="section-title">Skenario Klinik:</span>
                    <div class="doc-pre">{{ $soal->skenario_klinik }}</div>
                    <span class="section-title">Tugas:</span>
                    <div class="doc-pre">{{ $soal->tugas }}</div>
                    <span class="section-title">Instruksi Penguji:</span>
                    <div class="doc-pre">{{ $soal->instruksi_penguji }}</div>
                </td>
            </tr>
            <tr>
                <td class="no-col">9</td>
                <td class="label-col">Instruksi untuk klien standar</td>
                <td>
                    @if ($soal->instruksi_klien_standar)
                        <div class="doc-pre">{{ $soal->instruksi_klien_standar }}</div>
                    @else
                        Tidak ada KS
                    @endif
                </td>
            </tr>
            <tr>
                <td class="no-col">10</td>
                <td class="label-col">Setting station</td>
                <td>
                    <table class="setting-table">
                        <tr>
                            <td>
                                <span class="section-title">Keterangan:</span>
                                <div class="doc-pre">{{ $soal->setting_station }}</div>
                            </td>
                            @if ($settingImagePath)
                                <td class="setting-img-cell">
                                    <img src="{{ $settingImagePath }}" alt="Setting Station">
                                </td>
                            @endif
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="no-col">11</td>
                <td class="label-col">Peralatan yang dibutuhkan</td>
                <td>
                    @if ($soal->alat->isEmpty())
                        Tidak memerlukan peralatan khusus.
                    @else
                        <table class="alat-table">
                            @foreach ($soal->alat as $a)
                                <tr>
                                    <td class="alat-dash">-</td>
                                    <td class="alat-nama">{{ $a->nama_alat }}</td>
                                    <td>: {{ $a->pivot->jumlah }} buah</td>
                                </tr>
                            @endforeach
                        </table>
                    @endif

                    <span class="section-title">Laboran:</span>
                    <div class="doc-pre">{{ $soal->status_laboran === 'ada' ? 'Ada' : 'Tidak ada' }}</div>

                    @if ($soal->status_laboran === 'ada' && $soal->tugas_laboran)
                        <span class="section-title">Tugas Laboran:</span>
                        <div class="doc-pre">{{ $soal->tugas_laboran }}</div>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="no-col">12</td>
                <td class="label-col">Penulis</td>
                <td>{{ $soal->penulis ?: '-' }}</td>
            </tr>
            <tr>
                <td class="no-col">13</td>
                <td class="label-col">Referensi</td>
                <td>{{ $soal->referensi ?: '-' }}</td>
            </tr>
        </tbody>
    </table>

    @if ($soal->detailKompetensi->isNotEmpty())
        <table class="rubrik-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 22%;">KOMPETENSI</th>
                    <th colspan="4">SKOR (S)</th>
                    <th rowspan="2" style="width: 60px;">BOBOT (B)</th>
                    <th rowspan="2" style="width: 70px;">NILAI (S X B)</th>
                </tr>
                <tr>
                    <th>0</th>
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($soal->detailKompetensi as $dk)
                    <tr>
                        <td>{{ $dk->kompetensi->nama_kompetensi ?? '-' }}</td>
                        <td>{{ $dk->skor_0 ?? '-' }}</td>
                        <td>{{ $dk->skor_1 ?? '-' }}</td>
                        <td>{{ $dk->skor_2 ?? '-' }}</td>
                        <td>{{ $dk->skor_3 ?? '-' }}</td>
                        <td style="text-align: center;">{{ $dk->bobot }}</td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>

</html>
