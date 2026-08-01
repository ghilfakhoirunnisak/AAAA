@extends('internal/layouts/template')
@section('page_title', 'PLOTTING JADWAL UJIAN')

@section('styles')
    <style>
        .stat-card-custom {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .stat-card-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            border-color: #cbd5e1 !important;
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

        .jadwal-group-row td {
            background-color: #f8fafc !important;
            font-weight: 700;
            color: #334155;
            font-size: 12.5px;
            padding: 10px 14px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Card Totals Row -->
        <div class="row mb-4">
            <!-- Periode Ujian -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #e0e7ff; color: #4f46e5;">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div class="overflow-hidden">
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Periode
                                Ujian</span>
                            <span class="d-block text-black font-weight-bold text-truncate"
                                style="font-size: 15px; line-height: 1.2;"
                                title="{{ $periode->nama_periode }}">{{ $periode->nama_periode }}</span>
                            <span class="d-block mt-1">
                                @if ($status_ujian == 'Aktif')
                                    <span class="badge badge-success border-0 py-0.5 px-2 rounded"
                                        style="font-size: 10px; vertical-align: middle;">Aktif</span>
                                @elseif ($status_ujian == 'Selesai')
                                    <span class="badge badge-light border py-0.5 px-2 rounded"
                                        style="font-size: 10px; vertical-align: middle;">Selesai</span>
                                @else
                                    <span class="badge badge-warning text-white border-0 py-0.5 px-2 rounded"
                                        style="font-size: 10px; background-color: #f59e0b !important; vertical-align: middle;">Draft</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tahun Akademik -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #f5f3ff; color: #7c3aed;">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tahun
                                Akademik</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 15px; line-height: 1.2;">{{ ucfirst($periode->semester) }}</span>
                            <span class="text-muted d-block" style="font-size: 11.5px;">Tahun
                                {{ $periode->tahun_akademik }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tanggal Pelaksanaan -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #fffbeb; color: #d97706;">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal
                                Ujian</span>
                            @if ($tanggal_mulai_ujian && $tanggal_selesai_ujian)
                                <span class="d-block text-black font-weight-bold"
                                    style="font-size: 14px; line-height: 1.2;">
                                    {{ \Carbon\Carbon::parse($tanggal_mulai_ujian)->translatedFormat('d M') }} -
                                    {{ \Carbon\Carbon::parse($tanggal_selesai_ujian)->translatedFormat('d M Y') }}
                                </span>
                            @else
                                <span class="d-block text-muted font-weight-bold"
                                    style="font-size: 14px; line-height: 1.2;">Belum diplot</span>
                            @endif
                            <span class="text-muted d-block" style="font-size: 11.5px;">Jadwal Pelaksanaan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Peserta -->
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-custom h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-circle-custom me-4" style="background-color: #ecfdf5; color: #059669;">
                            <i class="fa fa-users"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-muted"
                                style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total
                                Peserta</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 15px; line-height: 1.2;">{{ $mahasiswa_count }} Mahasiswa</span>
                            <span class="text-muted d-block" style="font-size: 11.5px;">Mahasiswa Terdaftar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-end align-items-center">
                @can('jadwal.export')
                    <a href="{{ route('jadwal.export', $periode->id_periode) }}"
                        class="btn btn-success btn-sm shadow-sm me-2 text-white d-inline-flex align-items-center"
                        style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-file-excel me-2" aria-hidden="true"></i>Export Jadwal
                    </a>
                @endcan
                @can('jadwal.create')
                    <a href="{{ route('jadwal.create', ['id_periode' => $periode->id_periode]) }}" class="btn btn-primary btn-sm shadow-sm text-white"
                        style="border-radius: 8px; font-weight: 600; background-color: #0b57d0; border-color: #0b57d0;">
                        <i class="fa fa-plus me-2" aria-hidden="true"></i>Tambah Jadwal
                    </a>
                @endcan
            </div>
        </div>

        @if ($stationGroup->isEmpty())
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="text-center py-4">
                                <h4 class="text-black fw-bold mb-1">
                                    JADWAL UJIAN OSCE {{ strtoupper($periode->programStudi->nama_program_studi ?? '') }}
                                </h4>
                                <div class="text-muted" style="font-size: 13px; font-weight: 600;">
                                    TAHUN AKADEMIK {{ $periode->tahun_akademik }} (SEMESTER {{ strtoupper($periode->semester) }})
                                </div>
                            </div>
                            <div class="text-center py-5 text-muted">
                                Tidak ada data jadwal untuk periode ini.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row mb-3">
                <div class="col-12">
                    <ul class="nav tab-outside-pill" id="stationTabs" role="tablist">
                        @foreach ($stationGroup as $stationNo => $sections)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                    id="station-tab-{{ $stationNo }}" data-bs-toggle="pill"
                                    data-bs-target="#station-content-{{ $stationNo }}" type="button"
                                    role="tab" aria-controls="station-content-{{ $stationNo }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    Station {{ $stationNo }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="text-center py-4">
                                <h4 class="text-black fw-bold mb-1">
                                    JADWAL UJIAN OSCE {{ strtoupper($periode->programStudi->nama_program_studi ?? '') }}
                                </h4>
                                <div class="text-muted" style="font-size: 13px; font-weight: 600;">
                                    TAHUN AKADEMIK {{ $periode->tahun_akademik }} (SEMESTER {{ strtoupper($periode->semester) }})
                                </div>
                            </div>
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
                                                            Putaran</th>
                                                        <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                            Nama Mahasiswa</th>
                                                        <th class="font-weight-bold" style="font-size: 13px; color: #475569; background-color: #f8fafc;">
                                                            Penguji</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($sections as $section)
                                                        <tr class="jadwal-group-row">
                                                            <td colspan="3" class="text-center">
                                                                Tanggal : {{ \Carbon\Carbon::parse($section['tanggal_ujian'])->translatedFormat('d F Y') }}
                                                                <br>
                                                                {{ $section['sesi']->nama_sesi ?? 'Sesi belum ditentukan' }}
                                                                @if (isset($section['sesi']->waktu_mulai))
                                                                    ({{ substr($section['sesi']->waktu_mulai, 0, 5) }} - {{ substr($section['sesi']->waktu_selesai, 0, 5) }} WIB)
                                                                @endif
                                                                <br>
                                                                Soal: {{ $section['soal']->judul_tema ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        @foreach ($section['jadwals'] as $item)
                                                            <tr>
                                                                <td class="align-middle">{{ $item->putaran }}</td>
                                                                <td class="align-middle font-weight-bold">
                                                                    {{ $item->pendaftaran->mahasiswa->nama_mahasiswa ?? '-' }}
                                                                    @if (isset($item->pendaftaran->mahasiswa->nim))
                                                                        <br><small class="text-muted">NIM. {{ $item->pendaftaran->mahasiswa->nim }}</small>
                                                                    @endif
                                                                </td>
                                                                <td class="align-middle">
                                                                    @if ($item->id_dosen)
                                                                        {{ $item->dosen->nama_dosen ?? '-' }} (Internal)
                                                                    @elseif ($item->id_penguji_eksternal)
                                                                        {{ $item->pengujiEksternal->nama_penguji_eksternal ?? '-' }} (Eksternal)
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
            </div>
        @endif
    </div>
@endsection

@section('scripts')
@endsection
