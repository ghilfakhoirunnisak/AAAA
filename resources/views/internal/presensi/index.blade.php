@extends('internal/layouts/template')
@section('page_title', 'DATA PRESENSI')

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger py-2 small">
                <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success py-2 small">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card"
                    style="background-color: #f0f4fd; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15); box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black fw-bold mb-2 fs-3">Data Presensi</h3>
                                <p class="text-black mb-0 small fw-normal"
                                    style="line-height: 1.6; color: #556080; max-width: 650px;">
                                    Daftar periode ujian beserta rekap kehadiran mahasiswa per station.
                                </p>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 100px; height: 100px; background-color: rgba(11, 87, 208, 0.1);">
                                    <i class="fa fa-check-square" style="font-size: 42px; color: #0b57d0;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h4 class="card-title text-black">Daftar Periode Ujian</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="presensiTable" class="display w-100">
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
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-bold text-black">{{ $item->nama_periode }}</td>
                                            <td>{{ $item->tahun_akademik }} (Semester {{ ucfirst($item->semester) }})
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                                    <i class="bi bi-layers me-1"></i>{{ $item->total_station }} Station
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill">
                                                    <i class="bi bi-people me-1"></i>{{ $item->total_mahasiswa }} Mahasiswa
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('presensi.show', $item->id_periode) }}"
                                                    class="btn btn-info btn-sm light d-inline-flex align-items-center">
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
            jQuery('#presensiTable').DataTable({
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
