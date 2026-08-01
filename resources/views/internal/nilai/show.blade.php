@extends('internal/layouts/template')
@section('page_title', 'REKAP NILAI')

@section('styles')
    <style>
        .tab-outside-pill {
            display: inline-flex;
            background-color: #f1f5f9;
            padding: 6px;
            border-radius: 14px;
            gap: 4px;
        }

        .tab-outside-pill .nav-link {
            border: none !important;
            border-radius: 10px !important;
            color: #64748b !important;
            font-weight: 600;
            font-size: 13.5px;
            padding: 10px 22px !important;
            background: transparent !important;
            transition: all 0.2s ease;
        }

        .tab-outside-pill .nav-link:hover:not(.active) {
            color: #0b57d0 !important;
        }

        .tab-outside-pill .nav-link.active {
            background-color: #0b57d0 !important;
            color: #fff !important;
            box-shadow: 0 2px 8px rgba(11, 87, 208, 0.28);
        }

        .nilai-group-row td {
            background-color: #f8fafc !important;
            font-weight: 700;
            color: #334155;
            font-size: 12.5px;
            padding: 10px 14px !important;
        }

        .stat-card-custom {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .icon-circle-custom {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        /* Rekap Nilai tab: modern table + NBL tiles */
        .modern-rekap-table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .modern-rekap-table thead th {
            border: none !important;
            background-color: #f8fafc;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-weight: 700;
            color: #64748b;
            padding: 12px 14px;
        }

        .modern-rekap-table thead th:first-child {
            border-radius: 10px 0 0 10px;
        }

        .modern-rekap-table thead th:last-child {
            border-radius: 0 10px 10px 0;
        }

        .modern-rekap-table tbody td {
            border: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 12px 14px;
            vertical-align: middle;
            font-size: 13px;
            color: #000;
        }
        .table-bordered td {
            color: #000;
        }

        .modern-rekap-table tbody tr:hover td {
            background-color: #f8fafc;
        }

        .sesi-chip {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 8px;
        }

        .rekap-no-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: 700;
            font-size: 11.5px;
        }

        .nbl-tile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            background-color: #f8fafc;
            border: 1px solid #eef2f7;
            margin-bottom: 8px;
        }

        .nbl-tile:last-child {
            margin-bottom: 0;
        }

        .nbl-station-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background-color: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 12.5px;
            flex-shrink: 0;
        }

        .nbl-value {
            font-size: 16px;
            font-weight: 700;
            color: #0b57d0;
            white-space: nowrap;
        }

        .nbl-caption {
            font-size: 10.5px;
            color: #94a3b8;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Stat Cards -->
        <div class="row mb-4">
            <!-- Total Mahasiswa -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #ecfdf5; color: #059669;">
                            <i class="fa fa-users"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total
                                Mahasiswa</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 18px; line-height: 1.2;">{{ $totalMahasiswa }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Station -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #eff6ff; color: #1d4ed8;">
                            <i class="fa fa-map-marker"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total
                                Station</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 18px; line-height: 1.2;">{{ $totalStation }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tanggal Ujian -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #fffbeb; color: #d97706;">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div class="overflow-hidden">
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal
                                Ujian</span>
                            @if ($tanggalUjian->isEmpty())
                                <span class="d-block text-muted font-weight-bold" style="font-size: 13px;">-</span>
                            @else
                                <div class="d-flex flex-wrap" style="gap: 4px;">
                                    @foreach ($tanggalUjian as $tgl)
                                        <span class="badge px-2 py-1"
                                            style="background-color: #fffbeb; color: #92400e; font-size: 10.5px; font-weight: 600;">
                                            {{ \Carbon\Carbon::parse($tgl)->translatedFormat('d M Y') }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Penilaian -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4"
                            style="background-color: {{ $statusPenilaian === 'selesai' ? '#ecfdf5' : '#fef2f2' }}; color: {{ $statusPenilaian === 'selesai' ? '#059669' : '#dc2626' }};">
                            <i class="fa {{ $statusPenilaian === 'selesai' ? 'fa-check-circle' : 'fa-hourglass-half' }}"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Status
                                Penilaian</span>
                            @if ($statusPenilaian === 'selesai')
                                <span class="badge light badge-success border border-success">Selesai</span>
                            @else
                                <span class="badge light badge-warning border border-warning">Belum Selesai</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <ul class="nav tab-outside-pill" id="mainTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-data-nilai" data-bs-toggle="tab"
                            data-bs-target="#content-data-nilai" type="button" role="tab"
                            aria-controls="content-data-nilai" aria-selected="true">
                            Data Nilai per Station
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-rekap-nilai" data-bs-toggle="tab"
                            data-bs-target="#content-rekap-nilai" type="button" role="tab"
                            aria-controls="content-rekap-nilai" aria-selected="false">
                            Rekap Nilai
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-history-nilai" data-bs-toggle="tab"
                            data-bs-target="#content-history-nilai" type="button" role="tab"
                            aria-controls="content-history-nilai" aria-selected="false">
                            History Nilai
                        </button>
                    </li>
                </ul>
                <div class="dropdown">
                    <button class="btn btn-success btn-sm shadow-sm dropdown-toggle text-white d-inline-flex align-items-center"
                        type="button" id="exportDataDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                        style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-file-excel me-2"></i>Export Data
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDataDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('nilai.export.nilai-per-station', $periode->id_periode) }}">
                                <i class="fa fa-file-excel me-2 text-success"></i>Nilai per Station
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('nilai.export.rekap-nilai', $periode->id_periode) }}">
                                <i class="fa fa-file-excel me-2 text-success"></i>Rekap Nilai
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="tab-content" id="mainTabContent">
                    <!-- TAB: Data Nilai per Station -->
                    <div class="tab-pane fade show active" id="content-data-nilai" role="tabpanel"
                        aria-labelledby="tab-data-nilai">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                @if ($stationGroup->isEmpty())
                                    <div class="text-center py-5 text-muted">
                                        Tidak ada data station untuk periode ini.
                                    </div>
                                @else
                                    <ul class="nav nav-pills mb-3" id="stationTabs" role="tablist">
                                        @foreach ($stationGroup as $stationNo => $sections)
                                            <li class="nav-item" role="presentation">
                                                <button
                                                    class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                    id="station-tab-{{ $stationNo }}" data-bs-toggle="pill"
                                                    data-bs-target="#station-content-{{ $stationNo }}" type="button"
                                                    role="tab" aria-controls="station-content-{{ $stationNo }}"
                                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                    style="font-size: 13px; font-weight: 600;">
                                                    Station {{ $stationNo }}
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="tab-content" id="stationTabContent">
                                        @foreach ($stationGroup as $stationNo => $sections)
                                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                                id="station-content-{{ $stationNo }}" role="tabpanel"
                                                aria-labelledby="station-tab-{{ $stationNo }}">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered text-black mb-0">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    No</th>
                                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    Timestamp</th>
                                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    Nama Mahasiswa</th>
                                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    Actual Mark</th>
                                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    Rating Scale</th>
                                                                <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    Penguji</th>
                                                                <th class="font-weight-bold text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                                    Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($sections as $section)
                                                                @php $isIstirahat = $section['jenis_station'] === 'istirahat'; @endphp
                                                                <tr class="nilai-group-row">
                                                                    <td colspan="7" class="text-center">
                                                                        Tanggal : {{ \Carbon\Carbon::parse($section['tanggal_ujian'])->translatedFormat('d F Y') }}
                                                                        <br>
                                                                        {{ $section['sesi']->nama_sesi ?? 'Sesi belum ditentukan' }}
                                                                        @if (isset($section['sesi']->waktu_mulai))
                                                                            ({{ substr($section['sesi']->waktu_mulai, 0, 5) }} - {{ substr($section['sesi']->waktu_selesai, 0, 5) }} WIB)
                                                                        @endif
                                                                        <br>
                                                                        @if ($isIstirahat)
                                                                            Station Istirahat
                                                                        @else
                                                                            Soal: {{ $section['soal']->judul_tema ?? '-' }}
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                @foreach ($section['jadwals'] as $item)
                                                                    @php
                                                                        $mhs = $item->pendaftaran->mahasiswa ?? null;
                                                                        $presensi = $item->presensi;
                                                                        $isHadir = $presensi && $presensi->status_presensi === 'hadir';
                                                                        $nilai = $presensi->nilai ?? null;
                                                                        $ratingLabels = [
                                                                            0 => 'Tidak Lulus',
                                                                            1 => 'Borderline',
                                                                            2 => 'Lulus',
                                                                            3 => 'Superior',
                                                                        ];
                                                                        // Break stations and non-hadir presensi both auto-score as 0
                                                                        $forceZero = $isIstirahat || ($presensi && !$isHadir);
                                                                        if ($forceZero) {
                                                                            $actualMarkDisplay = number_format(0, 2);
                                                                            $ratingIndex = 0;
                                                                            $timestampDisplay = '-';
                                                                        } elseif ($nilai) {
                                                                            $actualMarkDisplay = number_format($nilai->actual_mark, 2);
                                                                            $ratingIndex = $nilai->global_rating;
                                                                            $timestampDisplay = $nilai->locked_at ? $nilai->locked_at->translatedFormat('d M Y, H:i') : '-';
                                                                        } else {
                                                                            $actualMarkDisplay = '-';
                                                                            $ratingIndex = null;
                                                                            $timestampDisplay = '-';
                                                                        }
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="align-middle">{{ $item->putaran }}</td>
                                                                        <td class="align-middle">{{ $timestampDisplay }}</td>
                                                                        <td class="align-middle font-weight-bold">
                                                                            {{ $mhs->nama_mahasiswa ?? '-' }}
                                                                            @if ($mhs?->nim)
                                                                                <br><small class="text-muted">NIM. {{ $mhs->nim }}</small>
                                                                            @endif
                                                                        </td>
                                                                        <td class="align-middle">{{ $actualMarkDisplay }}</td>
                                                                        <td class="align-middle">
                                                                            {{ $ratingIndex !== null ? $ratingIndex . ' (' . ($ratingLabels[$ratingIndex] ?? '-') . ')' : '-' }}
                                                                        </td>
                                                                        <td class="align-middle">
                                                                            @if ($item->id_dosen)
                                                                                {{ $item->dosen->nama_dosen }}
                                                                            @elseif ($item->id_penguji_eksternal)
                                                                                {{ $item->pengujiEksternal->nama_penguji_eksternal }}
                                                                            @else
                                                                                <span class="text-muted">-</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="align-middle text-center">
                                                                            @if ($isIstirahat)
                                                                                <span class="text-muted">-</span>
                                                                            @else
                                                                                <a href="{{ route('nilai.detail', $item->id_jadwal) }}"
                                                                                    class="btn btn-info btn-sm light d-inline-flex align-items-center">
                                                                                    <i class="fa fa-file-alt me-2"></i> Lihat Nilai
                                                                                </a>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- TAB: Rekap Nilai -->
                    <div class="tab-pane fade" id="content-rekap-nilai" role="tabpanel"
                        aria-labelledby="tab-rekap-nilai">
                                @if ($rekapStationGroup->isEmpty())
                                    <div class="text-center py-5 text-muted">
                                        Tidak ada data station ujian untuk periode ini.
                                    </div>
                                @else
                                    <div class="row">
                                        <!-- LEFT: Data Rekap Nilai -->
                                        <div class="col-lg-8 mb-3">
                                            <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
                                                <div class="card-header bg-white d-flex align-items-center"
                                                    style="border-radius: 16px 16px 0 0; gap: 10px;">
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                        style="width: 32px; height: 32px; background-color: #eef2ff;">
                                                        <i class="fa fa-clipboard-check" style="color: #4f46e5; font-size: 13px;"></i>
                                                    </div>
                                                    <h5 class="card-title text-black fw-bold mb-0">Data Rekap Nilai</h5>
                                                </div>
                                                <div class="card-body">
                                                    <ul class="nav tab-outside-pill mb-3" id="rekapStationTabs"
                                                        role="tablist">
                                                        @foreach ($rekapStationGroup as $stationNo => $sections)
                                                            <li class="nav-item" role="presentation">
                                                                <button
                                                                    class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                                    id="rekap-station-tab-{{ $stationNo }}"
                                                                    data-bs-toggle="pill"
                                                                    data-bs-target="#rekap-station-content-{{ $stationNo }}"
                                                                    type="button" role="tab"
                                                                    aria-controls="rekap-station-content-{{ $stationNo }}"
                                                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                                    style="font-size: 13px; font-weight: 600;">
                                                                    Station {{ $stationNo }}
                                                                </button>
                                                            </li>
                                                        @endforeach
                                                    </ul>

                                                    <div class="tab-content" id="rekapStationTabContent">
                                                        @foreach ($rekapStationGroup as $stationNo => $sections)
                                                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                                                id="rekap-station-content-{{ $stationNo }}"
                                                                role="tabpanel"
                                                                aria-labelledby="rekap-station-tab-{{ $stationNo }}">
                                                                <div class="table-responsive">
                                                                    <table class="table modern-rekap-table mb-0">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Sesi &amp; Tanggal</th>
                                                                                <th class="text-center">No</th>
                                                                                <th>Nama Mahasiswa</th>
                                                                                <th>Actual Mark</th>
                                                                                <th>Status Kelulusan</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($sections as $section)
                                                                                @php
                                                                                    $sesiId = $section['sesi']->id_sesi ?? null;
                                                                                    $nblValue = $nblAverage->get($stationNo . '|' . $sesiId);
                                                                                @endphp
                                                                                @foreach ($section['jadwals'] as $item)
                                                                                    @php
                                                                                        $mhs = $item->pendaftaran->mahasiswa ?? null;
                                                                                        $presensi = $item->presensi;
                                                                                        $isHadir = $presensi && $presensi->status_presensi === 'hadir';
                                                                                        $nilai = $presensi->nilai ?? null;
                                                                                        $forceZero = $presensi && !$isHadir;

                                                                                        if ($forceZero) {
                                                                                            $actualMarkRaw = 0.0;
                                                                                            $actualMarkDisplay = number_format(0, 2);
                                                                                        } elseif ($nilai) {
                                                                                            $actualMarkRaw = (float) $nilai->actual_mark;
                                                                                            $actualMarkDisplay = number_format($nilai->actual_mark, 2);
                                                                                        } else {
                                                                                            $actualMarkRaw = null;
                                                                                            $actualMarkDisplay = '-';
                                                                                        }

                                                                                        if ($actualMarkRaw === null || $nblValue === null) {
                                                                                            $statusKelulusan = null;
                                                                                        } elseif ($actualMarkRaw >= $nblValue) {
                                                                                            $statusKelulusan = 'lulus';
                                                                                        } else {
                                                                                            $statusKelulusan = 'tidak_lulus';
                                                                                        }
                                                                                    @endphp
                                                                                    <tr>
                                                                                        <td>
                                                                                            <span class="sesi-chip">{{ $section['sesi']->nama_sesi ?? '-' }}</span>
                                                                                            <div class="text-muted mt-1" style="font-size: 11px;">
                                                                                                {{ \Carbon\Carbon::parse($section['tanggal_ujian'])->translatedFormat('d M Y') }}
                                                                                            </div>
                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            <span class="rekap-no-badge">{{ $loop->iteration }}</span>
                                                                                        </td>
                                                                                        <td class="font-weight-bold">
                                                                                            {{ $mhs->nama_mahasiswa ?? '-' }}
                                                                                            @if ($mhs?->nim)
                                                                                                <br><small class="text-muted font-weight-normal">NIM. {{ $mhs->nim }}</small>
                                                                                            @endif
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ $actualMarkDisplay }}
                                                                                        </td>
                                                                                        <td>
                                                                                            @if ($statusKelulusan === 'lulus')
                                                                                                <span class="badge px-3 py-1.5"
                                                                                                    style="background-color: #ecfdf5; color: #065f46; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">
                                                                                                    Lulus
                                                                                                </span>
                                                                                            @elseif ($statusKelulusan === 'tidak_lulus')
                                                                                                <span class="badge px-3 py-1.5"
                                                                                                    style="background-color: #fef2f2; color: #b91c1c; border-radius: 9999px; font-size: 11.5px; font-weight: 600;">
                                                                                                    Tidak Lulus
                                                                                                </span>
                                                                                            @else
                                                                                                <span class="text-muted">-</span>
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- RIGHT: Data Rekap NBL -->
                                        <div class="col-lg-4 mb-3">
                                            <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
                                                <div class="card-header bg-white d-flex align-items-center"
                                                    style="border-radius: 16px 16px 0 0; gap: 10px;">
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                        style="width: 32px; height: 32px; background-color: #fef3c7;">
                                                        <i class="fa fa-chart-line" style="color: #d97706; font-size: 13px;"></i>
                                                    </div>
                                                    <h5 class="card-title text-black fw-bold mb-0">Data Rekap NBL</h5>
                                                </div>
                                                <div class="card-body">
                                                    @foreach ($nblGroup as $group)
                                                        <div class="mb-4">
                                                            <div class="d-flex align-items-center mb-2" style="gap: 6px;">
                                                                <i class="fa fa-clock text-muted" style="font-size: 11px;"></i>
                                                                <span class="text-uppercase text-muted font-weight-bold"
                                                                    style="font-size: 11px; letter-spacing: 0.4px;">
                                                                    Rekap NBL {{ $group['sesi']->nama_sesi ?? 'Sesi' }}
                                                                </span>
                                                            </div>
                                                            @foreach ($group['stations'] as $st)
                                                                <div class="nbl-tile">
                                                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                                                        <span class="nbl-station-badge">{{ $st['nomor_station'] }}</span>
                                                                        <div>
                                                                            <div class="text-black font-weight-bold" style="font-size: 12.5px;">
                                                                                Station {{ $st['nomor_station'] }}
                                                                            </div>
                                                                            <div class="nbl-caption">{{ $st['jumlah_borderline'] }} data borderline</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="nbl-value">
                                                                        {{ $st['nbl'] !== null ? number_format($st['nbl'], 2) : '-' }}
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- TAB: History Nilai -->
                    <div class="tab-pane fade" id="content-history-nilai" role="tabpanel"
                        aria-labelledby="tab-history-nilai">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                @if ($nilaiHistory->isEmpty())
                                    <div class="text-center py-5 text-muted">
                                        Belum ada riwayat perubahan nilai untuk periode ini.
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-bordered align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">No</th>
                                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Mahasiswa</th>
                                                    <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Station</th>
                                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Waktu Diubah</th>
                                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Diubah Oleh</th>
                                                    <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Nilai (Lama)</th>
                                                    <th class="text-center" style="font-size: 13px; color: #475569; background-color: #f8fafc;">Global Rating (Lama)</th>
                                                    <th style="font-size: 13px; color: #475569; background-color: #f8fafc;">Catatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($nilaiHistory as $h)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="font-weight-bold text-black">
                                                            {{ $h['mahasiswa']->nama_mahasiswa ?? '-' }}
                                                            <br><small class="text-muted">NIM. {{ $h['mahasiswa']->nim ?? '-' }}</small>
                                                        </td>
                                                        <td class="text-center">Station {{ $h['nomor_station'] ?? '-' }}</td>
                                                        <td>{{ $h['archived_at'] ? $h['archived_at']->translatedFormat('d M Y, H:i') : '-' }}</td>
                                                        <td>{{ $h['changed_by'] }}</td>
                                                        <td class="text-center">{{ $h['actual_mark'] }}</td>
                                                        <td class="text-center">{{ $h['global_rating_label'] }}</td>
                                                        <td>{{ $h['catatan'] ?: '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection
