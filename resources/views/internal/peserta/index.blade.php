@extends('internal/layouts/template')
@section('page_title', 'PESERTA UJIAN')

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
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
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">Peserta Ujian OSCE</h3>
                                <p class="text-secondary mb-0"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                                    Pilih periode ujian untuk melihat daftar mahasiswa yang pendaftarannya telah
                                    disetujui.
                                </p>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <i class="fa fa-users text-primary" style="font-size: 80px; opacity: 0.15; color: #0b57d0 !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 16px;">
                    <div class="card-header">
                        <h4 class="card-title">Data Periode Ujian</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="pesertaTable" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Periode Ujian</th>
                                        <th>Tahun Akademik</th>
                                        <th>Total Peserta</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($periodes as $item)
                                        <tr>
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
                                                    style="background-color: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 600;">
                                                    <i class="fa fa-user-graduate me-1"></i>{{ $item->total_peserta }} Mahasiswa
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('peserta.show', $item->id_periode) }}"
                                                    class="btn btn-primary btn-sm d-inline-flex align-items-center"
                                                    style="border-radius: 8px; font-weight: 600; background-color: #0b57d0; border-color: #0b57d0;">
                                                    <i class="fa fa-eye me-2"></i> Lihat Peserta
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
            jQuery('#pesertaTable').DataTable({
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
