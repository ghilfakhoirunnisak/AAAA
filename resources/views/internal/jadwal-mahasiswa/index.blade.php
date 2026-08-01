@extends('internal/layouts/template')
@section('page_title', 'JADWAL MAHASISWA')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card border"
                    style="background-color: #f5f3ff !important; border-radius: 12px; border: 1px solid rgba(124, 58, 237, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(124, 58, 237, 0.02);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                                <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">Jadwal Ujian OSCE Anda</h3>
                                <p class="text-secondary mb-0"
                                    style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #4b5563 !important; max-width: 650px;">
                                    Berikut adalah daftar jadwal pelaksanaan ujian OSCE Anda yang telah diplot oleh panitia.<br>
                                    Silakan klik tombol <strong>Detail</strong> untuk melihat rincian stasi (station), sesi, dan putaran Anda.
                                </p>
                            </div>
                            <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                                <i class="fa fa-calendar-check-o text-primary" style="font-size: 80px; opacity: 0.15; color: #7c3aed !important;"></i>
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
                        <h4 class="card-title">Jadwal Ujian Aktif</h4>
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
                                    <th>Tanggal Ujian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftarans as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        @if (Auth::user()->hasRole('Super-Admin'))
                                            <td class="text-black font-weight-semibold">{{ $item->mahasiswa->nim ?? '-' }}</td>
                                            <td class="text-black">{{ $item->mahasiswa->nama_mahasiswa ?? '-' }}</td>
                                        @endif
                                        <td class="text-black font-weight-semibold">{{ $item->periode->nama_periode ?? '-' }}</td>
                                        <td>
                                            @if($item->jadwal->isNotEmpty())
                                                @tglIndo($item->jadwal->first()->tanggal_ujian)
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('jadwal-mahasiswa.show', $item->id_pendaftaran) }}"
                                                class="btn btn-info btn-sm light d-inline-flex align-items-center"
                                                style="border-radius: 6px;">
                                                <i class="fa fa-eye me-2"></i> Detail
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
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/datatables.init.js') }}"></script>
@endsection
