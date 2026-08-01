@extends('internal/layouts/template')
@section('page_title', 'PENILAIAN OSCE')

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success py-2" style="font-size: 0.85rem;">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card border"
                    style="background-color: #f0f4fd !important; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">Penilaian OSCE</h3>
                                <p class="text-secondary mb-3"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                                    Daftar periode ujian yang masih menunggu penilaian Anda.<br>
                                    Periode yang seluruh mahasiswanya sudah selesai dinilai dapat dilihat di halaman
                                    Riwayat Penilaian.
                                </p>
                                <a href="{{ route('penilaian.riwayat') }}"
                                    class="btn btn-primary d-inline-flex align-items-center px-4 py-2"
                                    style="border-radius: 6px; font-size: 13px; font-weight: 600; background-color: #0b57d0; border-color: #0b57d0;">
                                    <i class="fa fa-history me-2" style="font-size: 13px;"></i> Riwayat Penilaian
                                </a>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 100px; height: 100px; background-color: rgba(11, 87, 208, 0.1);">
                                    <i class="fa fa-clipboard-check" style="font-size: 42px; color: #0b57d0;"></i>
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
                        <h4 class="card-title text-black">Daftar Penilaian Ujian</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="penilaianTable" class="display w-100">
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
                                            <td class="font-weight-bold text-black">{{ $item->nama_periode }}</td>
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
                                                <a href="{{ route('penilaian.show', $item->id_periode) }}"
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
            jQuery('#penilaianTable').DataTable({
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
