@extends('internal/layouts/template')
@section('page_title', 'SOAL UJIAN OSCE')

@section('styles')
    <style>
        /* Base Stat Card Styles */
        .stat-card {
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card-rose {
            background-color: #fff1f2 !important;
            border: 1px solid #fecdd3 !important;
        }
        .stat-card-rose:hover {
            box-shadow: 0 8px 16px rgba(244, 63, 94, 0.08);
        }

        .stat-card-amber {
            background-color: #fffbeb !important;
            border: 1px solid #fed7aa !important;
        }
        .stat-card-amber:hover {
            box-shadow: 0 8px 16px rgba(245, 158, 11, 0.08);
        }

        .stat-card-emerald {
            background-color: #f0fdf4 !important;
            border: 1px solid #a7f3d0 !important;
        }
        .stat-card-emerald:hover {
            box-shadow: 0 8px 16px rgba(34, 197, 94, 0.08);
        }

        .stat-card-purple {
            background-color: #faf5ff !important;
            border: 1px solid #e9d5ff !important;
        }
        .stat-card-purple:hover {
            box-shadow: 0 8px 16px rgba(168, 85, 247, 0.08);
        }

        /* Icon Circles inside cards */
        .icon-circle {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }
        .icon-circle-rose { background-color: #f43f5e; }
        .icon-circle-amber { background-color: #f59e0b; }
        .icon-circle-emerald { background-color: #22c55e; }
        .icon-circle-purple { background-color: #a855f7; }

        /* Strong Yellow File Explorer Folder Cards */
        .folder-container {
            margin-top: 20px;
            filter: drop-shadow(0 4px 10px rgba(217, 119, 6, 0.08));
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: calc(100% - 20px);
        }
        .folder-container:hover {
            filter: drop-shadow(0 8px 20px rgba(217, 119, 6, 0.16));
            transform: translateY(-4px);
        }

        .folder-card, .folder-card-dashed {
            position: relative;
            border-radius: 0 16px 16px 16px;
            padding: 20px;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s;
        }

        .folder-card {
            border: 1px solid #f59e0b;
            background-color: #fef08a;
        }

        .folder-card::before, .folder-card-dashed::before {
            content: '';
            position: absolute;
            top: -16px;
            height: 16px;
            width: 110px;
            background-color: inherit;
            border-radius: 12px 16px 0 0;
        }

        .folder-card::before {
            left: -1px;
            border-top: 1px solid #f59e0b;
            border-left: 1px solid #f59e0b;
            border-right: 1px solid #f59e0b;
        }

        .dots-circle {
            width: 26px;
            height: 26px;
            background: rgba(255, 255, 255, 0.7);
            color: #b45309;
            transition: background 0.2s;
        }
        .dots-circle:hover {
            background: #ffffff;
            color: #78350f;
        }

        .folder-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .folder-info {
            font-size: 12px;
            color: #334155;
        }

        .folder-divider {
            height: 1px;
            background-color: rgba(217, 119, 6, 0.15);
            margin: 12px 0;
        }

        /* Lihat Soal Link Button */
        .lihat-soal-btn {
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(217, 119, 6, 0.3);
            color: #92400e;
            transition: all 0.2s;
        }

        .lihat-soal-btn:hover {
            background: #ffffff;
            border-color: #b45309;
            color: #78350f;
            box-shadow: 0 2px 6px rgba(217, 119, 6, 0.08);
        }

        /* Dashed Add Folder Card */
        .folder-card-dashed {
            align-items: center;
            justify-content: center;
            text-align: center;
            background-color: #fafafa;
            border: 1.5px dashed #cbd5e1;
        }

        .folder-card-dashed::before {
            left: -2.5px;
            border-top: 1.5px dashed #cbd5e1;
            border-left: 1.5px dashed #cbd5e1;
            border-right: 1.5px dashed #cbd5e1;
        }

        .folder-card-dashed:hover {
            border-color: #f59e0b;
            background-color: #fffbeb;
        }

        .dashed-icon-circle {
            width: 44px;
            height: 44px;
            background-color: rgba(245, 158, 11, 0.08);
            color: #d97706;
            font-size: 18px;
            margin-bottom: 10px;
            transition: all 0.2s;
        }

        .folder-card-dashed:hover .dashed-icon-circle {
            background-color: #f59e0b;
            color: #ffffff;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <!-- Total Periode -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                <div class="card stat-card stat-card-rose h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle icon-circle-rose rounded-circle text-white d-flex align-items-center justify-content-center mb-3">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalPeriode }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Periode</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Periode tersimpan</div>
                    </div>
                </div>
            </div>
            <!-- Total Soal -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                <div class="card stat-card stat-card-amber h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle icon-circle-amber rounded-circle text-white d-flex align-items-center justify-content-center mb-3">
                            <i class="fa fa-file-text"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalSoal }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Soal</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Soal di semua periode</div>
                    </div>
                </div>
            </div>
            <!-- Periode Berjalan -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                <div class="card stat-card stat-card-emerald h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle icon-circle-emerald rounded-circle text-white d-flex align-items-center justify-content-center mb-3">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1 text-truncate" style="line-height: 1.1; font-size: 16px;" title="{{ $activePeriode->nama_periode ?? 'Tidak Ada' }}">{{ $activePeriode->nama_periode ?? 'Tidak Ada' }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Periode Berjalan</div>
                        <div class="fs-11 text-muted text-truncate" style="color: #64748b !important;">
                            @if($activePeriode)
                                {{ \Carbon\Carbon::parse($activePeriode->tanggal_mulai)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($activePeriode->tanggal_selesai)->translatedFormat('d M Y') }}
                            @else
                                Tidak ada periode aktif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!-- Soal Periode Berjalan -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                <div class="card stat-card stat-card-purple h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle icon-circle-purple rounded-circle text-white d-flex align-items-center justify-content-center mb-3">
                            <i class="fa fa-folder-open"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $activePeriodeSoalCount }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Soal Periode Berjalan</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Soal pada periode aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Soal Ujian OSCE</h4>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            {{-- Tambah Periode --}}
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                                <div class="folder-container">
                                    <a href="{{ route('periode.create') }}" class="folder-card-dashed text-decoration-none">
                                        <div class="dashed-icon-circle rounded-circle d-flex align-items-center justify-content-center shadow-xs">
                                            <i class="fa fa-plus"></i>
                                        </div>
                                        <h5 class="text-black fw-bold mb-1" style="font-size: 15px;">Tambah Periode Baru</h5>
                                        <p class="text-muted fs-12 mb-0">Buat periode ujian OSCE baru</p>
                                    </a>
                                </div>
                            </div>

                            {{-- Card Periode --}}
                            @foreach ($periode as $item)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                                    <div class="folder-container">
                                        <div class="folder-card">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <i class="fa fa-folder text-warning fs-22" style="color: #d97706 !important;"></i>
                                                <div class="dropdown">
                                                    <button class="btn btn-link p-0 border-0 bg-transparent" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <div class="dots-circle rounded-circle d-flex align-items-center justify-content-center"><i class="fa fa-ellipsis-v"></i></div>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                        <a class="dropdown-item py-2" href="{{ route('soal.index', ['id_periode' => $item->id_periode]) }}"><i class="fa fa-info-circle text-primary me-2"></i>Detail</a>
                                                        <a class="dropdown-item py-2" href="{{ route('soal.create', ['id_periode' => $item->id_periode]) }}"><i class="fa fa-plus text-success me-2"></i>Tambah Soal</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <h4 class="folder-title">{{ $item->nama_periode }}</h4>
                                            </div>
                                            <div class="folder-info mb-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fa fa-calendar me-2" style="color: #d97706; width: 14px;"></i>
                                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}</span>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <i class="fa fa-copy me-2" style="color: #d97706; width: 14px;"></i>
                                                    <span>{{ $item->soal_count }} Soal</span>
                                                </div>
                                            </div>

                                            <div>
                                                <div class="folder-divider"></div>
                                                <a href="{{ route('soal.index', ['id_periode' => $item->id_periode]) }}" class="lihat-soal-btn d-flex align-items-center justify-content-between text-decoration-none">
                                                    <span>Lihat Soal</span>
                                                    <i class="fa fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
