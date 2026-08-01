@extends('internal/layouts/template')
@section('page_title', 'PESERTA UJIAN')

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <nav style="font-size: 12.5px;">
                    <a href="{{ route('peserta.index') }}" class="text-muted text-decoration-none">Peserta Ujian</a>
                    <span class="text-muted mx-1">&gt;</span>
                    <span class="text-black fw-bold">{{ $periode->nama_periode }}</span>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border"
                    style="background-color: #f0f4fd !important; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">{{ $periode->nama_periode }}</h3>
                                <p class="text-secondary mb-0"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                                    Tahun Akademik {{ $periode->tahun_akademik }} &middot; Semester
                                    {{ ucfirst($periode->semester) }}<br>
                                    Daftar mahasiswa yang pendaftarannya telah disetujui untuk mengikuti ujian OSCE
                                    pada periode ini.
                                </p>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <i class="fa fa-user-graduate text-primary" style="font-size: 80px; opacity: 0.15; color: #0b57d0 !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 16px;">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h4 class="card-title">Data Peserta</h4>
                        @can('peserta.export')
                            <a href="{{ route('peserta.export', $periode->id_periode) }}"
                                class="btn btn-success btn-sm shadow-sm text-white d-inline-flex align-items-center"
                                style="border-radius: 8px; font-weight: 600;">
                                <i class="fa fa-file-excel me-2"></i>Export Excel
                            </a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="pesertaMahasiswaTable" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama Mahasiswa</th>
                                        <th>Program Studi</th>
                                        <th>Status Pendaftaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pendaftarans as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @if ($item->mahasiswa && $item->mahasiswa->foto)
                                                    <img class="rounded-circle" width="38" height="38"
                                                        style="object-fit: cover;"
                                                        src="{{ asset('storage/' . $item->mahasiswa->foto) }}"
                                                        alt="Foto">
                                                @else
                                                    <img class="rounded-circle" width="38" height="38"
                                                        style="object-fit: cover;"
                                                        src="{{ asset('assets3/images/profile/profile.png') }}"
                                                        onerror="this.src='{{ asset('assets3/images/no-profile.jpg') }}'"
                                                        alt="Foto">
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-black font-weight-bold d-block"
                                                    style="font-size: 13.5px;">{{ $item->mahasiswa->nama_mahasiswa ?? '-' }}</span>
                                                <span class="text-muted" style="font-size: 11.5px;">NIM
                                                    {{ $item->mahasiswa->nim ?? '-' }}</span>
                                            </td>
                                            <td>{{ $item->mahasiswa->programStudi->nama_program_studi ?? '-' }}</td>
                                            <td>
                                                <span class="badge px-2 py-1"
                                                    style="background-color: #dcfce7; color: #15803d; font-size: 11.5px; font-weight: 600;">
                                                    Disetujui
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('peserta.detail', $item->id_pendaftaran) }}"
                                                    class="btn btn-info btn-sm light d-inline-flex align-items-center">
                                                    <i class="fa fa-file-alt me-2"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                Belum ada peserta yang disetujui untuk periode ini.
                                            </td>
                                        </tr>
                                    @endforelse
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
            jQuery('#pesertaMahasiswaTable').DataTable({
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
