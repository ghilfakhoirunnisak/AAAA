@extends('internal/layouts/template')
@section('page_title', 'JADWAL UJIAN OSCE')

@section('styles')
    <style>
        .row > [class*="col-"] {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        /* Folder Style Cards with Soft Warning Colors */
        .folder-container {
            margin-top: 20px;
            filter: drop-shadow(0 4px 8px rgba(217, 119, 6, 0.04));
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: calc(100% - 20px);
            display: flex;
            flex-direction: column;
            width: 100%;
            flex-grow: 1;
        }

        /* Modern Minimalist Cards */
        .period-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 250px;
            height: 100%;
            width: 100%;
            flex-grow: 1;
        }

        .period-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px -8px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        /* Decorative top accent line in a single indigo color */
        .period-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background-color: #4f46e5; /* Single color theme: Indigo */
        }

        .icon-box-indigo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background-color: #f5f3ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .dots-circle-modern {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            transition: all 0.2s ease;
        }

        .dots-circle-modern:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        .badge-status {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 8px;
            display: inline-block;
        }

        .badge-status-active {
            background-color: #ecfdf5;
            color: #059669;
        }

        .badge-status-completed {
            background-color: #f1f5f9;
            color: #475569;
        }

        .badge-status-draft {
            background-color: #fffbeb;
            color: #d97706;
        }

        .period-title-modern {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }

        .period-info-item {
            font-size: 13px;
            color: #475569;
            display: flex;
            align-items: center;
        }

        .period-info-item i {
            color: #64748b;
            width: 18px;
        }

        /* Pill Badge for Schedules count */
        .pill-badge-schedules {
            font-size: 11px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            background-color: #f5f3ff;
            color: #4f46e5;
            display: inline-flex;
            align-items: center;
        }

        .divider-line {
            height: 1px;
            background-color: #f1f5f9;
            margin: 16px 0;
        }

        /* Modern CTA Button Row */
        .btn-action-modern {
            font-size: 12.5px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }

        .btn-action-blue {
            background-color: #eff6ff;
            border: 1px solid #dbeafe;
            color: #2563eb;
        }

        .btn-action-blue:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 8px rgba(37, 99, 235, 0.15);
        }

        .btn-action-red {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #dc2626;
        }

        .btn-action-red:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            box-shadow: 0 4px 8px rgba(220, 38, 38, 0.15);
        }

        .btn-action-modern i {
            transition: transform 0.2s ease;
        }

        .btn-action-modern:hover i {
            transform: translateX(3px);
        }

        /* Modern Dashed Card for Create Action */
        .period-card-dashed {
            background-color: #ffffff;
            border: 1.5px dashed #c0bcf4;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            min-height: 250px;
            height: 100%;
            width: 100%;
            flex-grow: 1;
            text-decoration: none !important;
            transition: all 0.3s ease;
        }

        .period-card-dashed:hover {
            border-color: #4f46e5;
            background-color: #f5f3ff;
            transform: translateY(-5px);
            box-shadow: 0 12px 20px -8px rgba(79, 70, 229, 0.08);
        }

        .dashed-circle-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .period-card-dashed:hover .dashed-circle-icon {
            background-color: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 4px 8px rgba(79, 70, 229, 0.2);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid pt-3">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title text-black font-weight-bold" style="font-size: 16px;">Pilih Periode Ujian</h4>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            {{-- Card Tambah Periode Baru --}}
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                                <a href="{{ route('periode.create') }}" class="period-card-dashed">
                                    <div class="dashed-circle-icon shadow-xs">
                                        <i class="fa fa-plus"></i>
                                    </div>
                                    <h5 class="text-black fw-bold mb-1" style="font-size: 15px;">Tambah Periode Baru</h5>
                                    <p class="text-muted fs-11 mb-0">Buat periode ujian OSCE<br>akademik baru</p>
                                </a>
                            </div>

                            {{-- Card List Periode --}}
                            @foreach ($periode as $item)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                                    <div class="period-card p-4">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="icon-box-indigo">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <div class="d-flex flex-column align-items-end">
                                                    @if ($item->status_ujian == 'Aktif')
                                                        <span class="badge-status badge-status-active">Aktif</span>
                                                    @elseif ($item->status_ujian == 'Selesai')
                                                        <span class="badge-status badge-status-completed">Selesai</span>
                                                    @else
                                                        <span class="badge-status badge-status-draft">Draft</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <h4 class="period-title-modern text-truncate mb-1" title="{{ $item->nama_periode }}">{{ $item->nama_periode }}</h4>
                                                <span class="text-muted fs-12">{{ ucfirst($item->semester) }} {{ $item->tahun_akademik }}</span>
                                            </div>

                                            @if ($item->jadwal_count > 0)
                                                <div class="period-info mb-3">
                                                    <div class="period-info-item mb-2.5">
                                                        <i class="fa fa-calendar me-2"></i>
                                                        @if ($item->tanggal_mulai_ujian && $item->tanggal_selesai_ujian)
                                                            <span class="text-truncate" style="font-weight: 500;">
                                                                {{ \Carbon\Carbon::parse($item->tanggal_mulai_ujian)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($item->tanggal_selesai_ujian)->translatedFormat('d M Y') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="period-info-item">
                                                        <span class="pill-badge-schedules">
                                                            {{ $item->jadwal_count }} Jadwal Terjadwal
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        @if ($item->jadwal_count == 0)
                                            <!-- Informasi jika belum di-plotting -->
                                            <div class="alert alert-warning py-2 px-3 fs-11 mb-3 border-0 d-flex align-items-center" style="border-radius: 8px; background-color: #fffbeb; color: #d97706; border: 1px solid #fef08a !important;">
                                                <i class="fa fa-info-circle me-2" style="color: #d97706;"></i>
                                                <span>Belum ada plotting jadwal</span>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="divider-line"></div>
                                            @if ($item->jadwal_count > 0)
                                                <a href="{{ route('jadwal.show', $item->id_periode) }}" class="btn-action-modern btn-action-blue">
                                                    <span>Kelola Jadwal</span>
                                                    <i class="fa fa-arrow-right"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('jadwal.show', $item->id_periode) }}" class="btn-action-modern btn-action-red">
                                                    <span>Kelola Jadwal</span>
                                                    <i class="fa fa-arrow-right"></i>
                                                </a>
                                            @endif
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
