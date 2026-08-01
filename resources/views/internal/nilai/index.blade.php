@extends('internal/layouts/template')
@section('page_title', 'REKAP NILAI')

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
    <style>
        .nilai-index-row:hover {
            background-color: #f8fafc;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card border"
                    style="background-color: #f0f4fd !important; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">Rekap Nilai Ujian OSCE</h3>
                                <p class="text-secondary mb-0"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                                    Pilih periode ujian untuk melihat rincian nilai per station, rekap kelulusan, dan
                                    riwayat perubahan nilai mahasiswa.
                                </p>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <i class="fa fa-chart-bar text-primary" style="font-size: 80px; opacity: 0.15; color: #0b57d0 !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 shadow-none" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                            style="width: 54px; height: 54px; background-color: #dbeafe; color: #2563eb; font-size: 22px; flex-shrink: 0;">
                            <i class="fa fa-calendar-alt"></i>
                        </div>
                        <div>
                            <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalPeriode }}</span>
                            <span class="text-muted d-block" style="font-size: 12px;">Total Periode Ujian</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 shadow-none" style="background-color: #faf5ff; border: 1px solid #e9d5ff; border-radius: 16px;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                            style="width: 54px; height: 54px; background-color: #f3e8ff; color: #8b5cf6; font-size: 22px; flex-shrink: 0;">
                            <i class="fa fa-door-open"></i>
                        </div>
                        <div>
                            <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalStationKeseluruhan }}</span>
                            <span class="text-muted d-block" style="font-size: 12px;">Total Station Keseluruhan</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card h-100 shadow-none" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                            style="width: 54px; height: 54px; background-color: #dcfce7; color: #16a34a; font-size: 22px; flex-shrink: 0;">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                        <div>
                            <span class="d-block text-black font-weight-bold" style="font-size: 24px; line-height: 1.1;">{{ $totalMahasiswaDinilai }}</span>
                            <span class="text-muted d-block" style="font-size: 12px;">Total Mahasiswa Dinilai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 16px;">
                    <div class="card-header bg-white d-flex align-items-center" style="border-radius: 16px 16px 0 0; gap: 10px;">
                        <div class="d-flex align-items-center justify-content-center rounded-circle"
                            style="width: 32px; height: 32px; background-color: #eef2ff;">
                            <i class="fa fa-clipboard-list" style="color: #4f46e5; font-size: 13px;"></i>
                        </div>
                        <h4 class="card-title text-black fw-bold mb-0">Data Periode Ujian</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="rekapNilaiTable" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Periode Ujian</th>
                                        <th>Tahun Akademik</th>
                                        <th>Total Station</th>
                                        <th>Total Mahasiswa</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($periodes as $item)
                                        <tr class="nilai-index-row">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap: 10px;">
                                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                                        style="width: 36px; height: 36px; background-color: #dbeafe; color: #2563eb; font-size: 14px;">
                                                        <i class="fa fa-graduation-cap"></i>
                                                    </div>
                                                    <span class="font-weight-bold text-black">{{ $item->nama_periode }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge px-2 py-1"
                                                    style="background-color: #f1f5f9; color: #334155; font-size: 11.5px; font-weight: 600;">
                                                    {{ $item->tahun_akademik }} &middot; Semester {{ ucfirst($item->semester) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge px-2 py-1"
                                                    style="background-color: #f3e8ff; color: #7c3aed; font-size: 11.5px; font-weight: 600;">
                                                    <i class="fa fa-door-open me-1"></i>{{ $item->total_station }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge px-2 py-1"
                                                    style="background-color: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 600;">
                                                    <i class="fa fa-user-graduate me-1"></i>{{ $item->total_mahasiswa }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('nilai.show', $item->id_periode) }}"
                                                    class="btn btn-primary btn-sm d-inline-flex align-items-center"
                                                    style="border-radius: 8px; font-weight: 600; background-color: #0b57d0; border-color: #0b57d0;">
                                                    <i class="fa fa-file-alt me-2"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            jQuery('#rekapNilaiTable').DataTable({
                responsive: true,
                language: {
                    paginate: {
                        next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                        previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                    }
                }
            });
        });
    </script>
@endsection
