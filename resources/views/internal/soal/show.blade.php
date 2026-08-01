@extends('internal/layouts/template')
@section('page_title', 'DETAIL SOAL UJIAN OSCE')

@section('styles')
    <style>
        .soal-doc-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 12px;
        }

        .soal-doc-header img {
            width: 78px;
            height: 78px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .soal-doc-header .institusi {
            flex: 1;
            text-align: center;
        }

        .soal-doc-header .institusi h6 {
            margin: 0;
            font-weight: 700;
            color: #1e293b;
            font-size: 13.5px;
            line-height: 1.4;
        }

        .soal-doc-header .institusi h4 {
            margin: 2px 0;
            font-weight: 800;
            color: #0b3d91;
            font-size: 19px;
            letter-spacing: 0.3px;
        }

        .soal-doc-header .kontak {
            flex-shrink: 0;
            text-align: right;
            font-size: 10.5px;
            color: #334155;
            line-height: 1.55;
        }

        .soal-doc-divider {
            border: none;
            border-top: 3px solid #0b3d91;
            margin: 0 0 18px 0;
        }

        .soal-doc-title {
            text-align: center;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: 0.5px;
            color: #1e293b;
            margin-bottom: 18px;
            text-transform: uppercase;
        }

        .soal-doc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            color: #1e293b;
        }

        .soal-doc-table>tbody>tr>td {
            border: 1px solid #94a3b8;
            padding: 8px 12px;
            vertical-align: top;
        }

        .soal-doc-table>tbody>tr>td:first-child {
            width: 28px;
            text-align: center;
            font-weight: 700;
        }

        .soal-doc-table>tbody>tr>td:nth-child(2) {
            width: 190px;
            font-weight: 700;
        }

        .soal-doc-table .soal-section-title {
            font-weight: 700;
            text-decoration: underline;
            text-transform: uppercase;
            display: block;
            margin-bottom: 6px;
        }

        .soal-doc-table .soal-pre {
            white-space: pre-line;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .soal-doc-table ol {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .soal-doc-table ol li {
            margin-bottom: 3px;
        }

        .soal-doc-table .kategori-selected {
            font-weight: 700;
        }

        .alat-row {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 4px;
        }

        .alat-dash {
            flex-shrink: 0;
        }

        .alat-nama {
            flex: 0 0 200px;
        }

        .alat-value {
            flex: 1 1 200px;
        }

        .rubrik-doc-table th,
        .rubrik-doc-table td {
            border: 1px solid #94a3b8;
            padding: 8px 10px;
            font-size: 12.5px;
            vertical-align: top;
        }

        .rubrik-doc-table thead th {
            background-color: #f1f5f9;
            text-align: center;
            font-weight: 700;
            vertical-align: middle;
        }

        .rubrik-doc-table tbody td {
            white-space: pre-line;
        }

        .soal-doc-setting-img {
            max-width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    @can('soal.edit')
                        <a href="{{ route('soal.edit', $soal->id_soal) }}" class="btn btn-warning btn-sm text-white shadow-sm">
                            <i class="fa fa-pencil me-2"></i>Edit Soal
                        </a>
                    @endcan
                    @can('soal.export')
                        <a href="{{ route('soal.export-pdf', $soal->id_soal) }}"
                            class="btn btn-danger btn-sm text-white shadow-sm" target="_blank">
                            <i class="fa fa-file-pdf me-2"></i>Export PDF
                        </a>
                    @endcan
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="soal-doc-header">
                            <img src="{{ asset('assets3/images/unuja.png') }}" alt="Logo Universitas Nurul Jadid">
                            <div class="institusi">
                                <h6>YAYASAN NURUL JADID PAITON</h6>
                                <h6>FAKULTAS KESEHATAN</h6>
                                <h4>UNIVERSITAS NURUL JADID</h4>
                                <h6>PROBOLINGGO JAWA TIMUR</h6>
                            </div>
                            <div class="kontak">
                                PP. Nurul Jadid<br>
                                Karanganyar Paiton<br>
                                Probolinggo 67291<br>
                                (0335) 771732<br>
                                fkes@unuja.ac.id
                            </div>
                        </div>
                        <hr class="soal-doc-divider">

                        <div class="soal-doc-title">
                            Soal OSCE {{ $soal->periode->programStudi->nama_program_studi ?? '' }}
                        </div>

                        <table class="soal-doc-table">
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Nomor station</td>
                                    <td></td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>Judul station</td>
                                    <td>{{ $soal->judul_tema }}</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>Waktu yang dibutuhkan</td>
                                    <td>{{ $soal->waktu_tema }} menit</td>
                                </tr>

                                <!-- 4. Tujuan Station -->
                                <tr>
                                    <td>4</td>
                                    <td>Tujuan station</td>
                                    <td>{{ $soal->tujuan_tema }}</td>
                                </tr>

                                <!-- 5. Kompetensi (detail kompetensi terkait soal ini) -->
                                <tr>
                                    <td>5</td>
                                    <td>Kompetensi</td>
                                    <td>
                                        @if ($soal->detailKompetensi->isEmpty())
                                            -
                                        @else
                                            <ol style="list-style-type: decimal; padding-left: 20px;">
                                                @foreach ($soal->detailKompetensi as $dk)
                                                    <li>{{ $dk->kompetensi->nama_kompetensi ?? '-' }}</li>
                                                @endforeach
                                            </ol>
                                        @endif
                                    </td>
                                </tr>

                                <!-- 6. Kategori -->
                                <tr>
                                    <td>6</td>
                                    <td>Kategori</td>
                                    <td>{{ $soal->kategoriTema->nama_kategori_tema ?? '-' }}</td>
                                </tr>

                                <!-- 7. Instruksi Peserta Ujian -->
                                <tr>
                                    <td>7</td>
                                    <td>Instruksi untuk peserta ujian</td>
                                    <td>
                                        <span class="soal-section-title">Skenario Klinik:</span>
                                        <div class="soal-pre">{{ $soal->skenario_klinik }}</div>
                                        <span class="soal-section-title">Tugas:</span>
                                        <div class="soal-pre mb-0">{{ $soal->tugas }}</div>
                                    </td>
                                </tr>

                                <!-- 8. Instruksi Penguji -->
                                <tr>
                                    <td>8</td>
                                    <td>Instruksi untuk penguji</td>
                                    <td>
                                        <span class="soal-section-title">Skenario Klinik:</span>
                                        <div class="soal-pre">{{ $soal->skenario_klinik }}</div>
                                        <span class="soal-section-title">Tugas:</span>
                                        <div class="soal-pre">{{ $soal->tugas }}</div>
                                        <span class="soal-section-title">Instruksi Penguji:</span>
                                        <div class="soal-pre mb-0">{{ $soal->instruksi_penguji }}</div>
                                    </td>
                                </tr>

                                <!-- 9. Instruksi Klien Standar -->
                                <tr>
                                    <td>9</td>
                                    <td>Instruksi untuk klien standar</td>
                                    <td>
                                        @if ($soal->instruksi_klien_standar)
                                            <div class="soal-pre mb-0">{{ $soal->instruksi_klien_standar }}</div>
                                        @else
                                            Tidak ada KS
                                        @endif
                                    </td>
                                </tr>

                                <!-- 10. Setting Station -->
                                <tr>
                                    <td>10</td>
                                    <td>Setting station</td>
                                    <td>
                                        <div class="row align-items-start">
                                            <div class="{{ $soal->gambar_setting_station ? 'col-md-7' : 'col-12' }}">
                                                <span class="soal-section-title">Keterangan:</span>
                                                <div class="soal-pre mb-0">{{ $soal->setting_station }}</div>
                                            </div>
                                            @if ($soal->gambar_setting_station)
                                                <div class="col-md-5 text-center mt-2 mt-md-0">
                                                    <img src="{{ asset('storage/' . $soal->gambar_setting_station) }}"
                                                        alt="Setting Station" class="soal-doc-setting-img">
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- 11. Peralatan yang Dibutuhkan (+ Laboran & Tugas Laboran di bawahnya) -->
                                <tr>
                                    <td>11</td>
                                    <td>Peralatan yang dibutuhkan</td>
                                    <td>
                                        @if ($soal->alat->isEmpty())
                                            Tidak memerlukan peralatan khusus.
                                        @else
                                            <div class="alat-list">
                                                @foreach ($soal->alat as $a)
                                                    <div class="alat-row">
                                                        <span class="alat-dash">-</span>
                                                        <span class="alat-nama">{{ $a->nama_alat }}</span>
                                                        <span class="alat-value">: {{ $a->pivot->jumlah }} buah</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <span class="soal-section-title mt-3">Laboran:</span>
                                        <div class="mb-2">{{ $soal->status_laboran === 'ada' ? 'Ada' : 'Tidak ada' }}
                                        </div>

                                        @if ($soal->status_laboran === 'ada' && $soal->tugas_laboran)
                                            <span class="soal-section-title">Tugas Laboran:</span>
                                            <div class="soal-pre mb-0">{{ $soal->tugas_laboran }}</div>
                                        @endif
                                    </td>
                                </tr>

                                <!-- 12. Penulis -->
                                <tr>
                                    <td>12</td>
                                    <td>Penulis</td>
                                    <td>{{ $soal->penulis ?: '-' }}</td>
                                </tr>

                                <!-- 13. Referensi -->
                                <tr>
                                    <td>13</td>
                                    <td>Referensi</td>
                                    <td>{{ $soal->referensi ?: '-' }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Rubrik Penilaian Kompetensi -->
                        <div class="mt-4">
                            @if ($soal->detailKompetensi->isEmpty())
                                <p class="text-muted mb-0">Belum ada rubrik kompetensi untuk soal ini.</p>
                            @else
                                <table class="soal-doc-table rubrik-doc-table">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 22%;">KOMPETENSI</th>
                                            <th colspan="4">SKOR (S)</th>
                                            <th rowspan="2" style="width: 70px;">BOBOT<br>(B)</th>
                                            <th rowspan="2" style="width: 90px;">NILAI<br>(S X B)</th>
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
                                                <td class="text-black">
                                                    {{ $dk->kompetensi->nama_kompetensi ?? '-' }}
                                                </td>
                                                <td>{{ $dk->skor_0 ?? '-' }}</td>
                                                <td>{{ $dk->skor_1 ?? '-' }}</td>
                                                <td>{{ $dk->skor_2 ?? '-' }}</td>
                                                <td>{{ $dk->skor_3 ?? '-' }}</td>
                                                <td class="text-center">{{ $dk->bobot }}</td>
                                                <td></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
