@extends('internal/layouts/template')
@section('page_title', 'PENDAFTARAN')

@section('content')
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-12">
                <div class="card border"
                    style="background-color: #f0f4fd !important; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">

                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">Selamat Datang di Pendaftaran
                                    OSCE</h3>
                                <p class="text-secondary mb-3"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                                    Sistem ini digunakan untuk melakukan pendaftaran ujian OSCE secara online.<br>
                                    Pastikan Anda telah menyiapkan seluruh berkas yang diperlukan sebelum mendaftar.
                                </p>
                                @can('pendaftaran.create')
                                    <a href="{{ route('pendaftaran.create') }}"
                                        class="btn btn-primary d-inline-flex align-items-center px-4 py-2"
                                        style="border-radius: 6px; font-size: 13px; font-weight: 600; background-color: #0b57d0; border-color: #0b57d0;">
                                        <i class="far fa-edit me-2" style="font-size: 13px;"></i> Daftar Sekarang
                                    </a>
                                @endcan
                            </div>

                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <img src="{{ asset('assets3/images/pendaftaran-icon.png') }}" class="img-fluid"
                                    alt="OSCE Pendaftaran" style="max-height: 180px; object-fit: contain;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Data Pendaftaran</h4>
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    @if (Auth::user()->hasRole('Super-Admin'))
                                        <th>NIM</th>
                                        <th>Nama Mahasiswa</th>
                                    @endif
                                    <th>Periode</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftaran as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        @if (Auth::user()->hasRole('Super-Admin'))
                                            <td class="text-black font-weight-semibold">{{ $item->mahasiswa->nim ?? '-' }}
                                            </td>
                                            <td class="text-black">{{ $item->mahasiswa->nama_mahasiswa ?? '-' }}</td>
                                        @endif
                                        <td>{{ $item->periode->nama_periode ?? '-' }}</td>
                                        <td>@tglIndo($item->created_at)</td>
                                        <td>
                                            @if ($item->status_pendaftaran == 'disetujui')
                                                <span
                                                    class="badge light badge-success border border-success">Diverifikasi</span>
                                            @elseif($item->status_pendaftaran == 'ditolak')
                                                <span class="badge light badge-danger border border-danger">Ditolak</span>
                                            @elseif ($item->status_pendaftaran == 'dibatalkan')
                                                <span
                                                    class="badge light badge-secondary border border-secondary">Dibatalkan</span>
                                            @else
                                                <span class="badge light badge-warning border border-warning">Menunggu
                                                    Verifikasi</span>
                                            @endif
                                        </td>
                                        <td>
                                            @can('pendaftaran.detail')
                                                <a href="{{ route('pendaftaran.show', $item->id_pendaftaran) }}"
                                                    class="btn btn-info btn-sm light d-inline-flex align-items-center">
                                                    <i class="fa fa-file-alt me-2"></i> Detail
                                                </a>
                                            @endcan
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
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
    <style>
        @media (min-width: 768px) {
            .card-info-border {
                border-left: 1px solid rgba(0, 0, 0, 0.08) !important;
            }
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/datatables.init.js') }}"></script>
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            @if (session('success'))
                Swal.fire("Berhasil!", "{{ session('success') }}", "success");
            @endif
            @if (session('error'))
                Swal.fire("Gagal!", "{{ session('error') }}", "error");
            @endif
        });
    </script>
@endsection
