@extends('internal/layouts/template')
@section('page_title', 'RIWAYAT VERIFIKASI PENDAFTARAN')

@section('content')
    <div class="container-fluid">
        <!-- Card Totals Row -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-blue-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #dbeafe; color: #2563eb; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-users"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #1e3a8a !important;">Total Pendaftaran</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 26px; line-height: 1.1;">{{ $totalSemua }}</span>
                            <span class="text-muted d-block"
                                style="font-size: 12px; color: #1d4ed8 !important;">Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-green-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #d1fae5; color: #16a34a; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-check"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #14532d !important;">Disetujui</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 26px; line-height: 1.1;">{{ $totalDisetujui }}</span>
                            <span class="text-muted d-block"
                                style="font-size: 12px; color: #15803d !important;">Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-red-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #fee2e2; color: #dc2626; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-times"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #7f1d1d !important;">Ditolak</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 26px; line-height: 1.1;">{{ $totalDitolak }}</span>
                            <span class="text-muted d-block"
                                style="font-size: 12px; color: #b91c1c !important;">Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card-slate-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #f1f5f9; color: #64748b; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-ban"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #0f172a !important;">Dibatalkan</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 26px; line-height: 1.1;">{{ $totalDibatalkan }}</span>
                            <span class="text-muted d-block"
                                style="font-size: 12px; color: #475569 !important;">Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-none" style="border-radius: 16px; background-color: #ffffff;">
                    <div class="card-header">
                        <h4 class="card-title text-black font-weight-bold mb-0" style="font-size: 16px;">Daftar Riwayat
                            Pendaftaran</h4>
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NIM</th>
                                    <th>Periode</th>
                                    <th>Tanggal Verifikasi</th>
                                    <th>Verified by</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftarans as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($item->mahasiswa && $item->mahasiswa->foto)
                                                <img class="rounded-circle" width="35" height="35"
                                                    src="{{ asset('storage/' . $item->mahasiswa->foto) }}" alt="Foto">
                                            @else
                                                <img class="rounded-circle" width="35" height="35"
                                                    src="{{ asset('assets3/images/profile/profile.png') }}"
                                                    onerror="this.src='{{ asset('assets3/images/no-profile.jpg') }}'"
                                                    alt="Foto">
                                            @endif
                                        </td>
                                        <td class="text-black font-w600" style="font-size: 13.5px;">
                                            {{ $item->mahasiswa->nama_mahasiswa ?? '-' }}</td>
                                        <td>{{ $item->mahasiswa->nim ?? '-' }}</td>
                                        <td>{{ $item->periode->nama_periode ?? '-' }}</td>
                                        <td>@tglIndo($item->verified_at)</td>
                                        <td>
                                            @if ($item->verifiedBy)
                                                <span class="fw-semibold" style="font-size: 13px; white-space: normal;">
                                                    {{ $item->verifiedBy->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status_pendaftaran == 'disetujui')
                                                <span class="badge badge-success border-0 py-1.5 px-3 rounded-pill"
                                                    style="font-size: 11px;">Disetujui</span>
                                            @elseif($item->status_pendaftaran == 'ditolak')
                                                <span class="badge badge-danger border-0 py-1.5 px-3 rounded-pill"
                                                    style="font-size: 11px;">Ditolak</span>
                                            @elseif($item->status_pendaftaran == 'dibatalkan')
                                                <span class="badge badge-light border text-muted py-1.5 px-3 rounded-pill"
                                                    style="font-size: 11px;">Dibatalkan</span>
                                            @else
                                                <span
                                                    class="badge badge-warning text-white border-0 py-1.5 px-3 rounded-pill"
                                                    style="font-size: 11px; background-color: #f59e0b !important;">Menunggu</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('verifikasi.show', $item->id_pendaftaran) }}"
                                                class="btn btn-info btn-xs text-white"
                                                style="border-radius: 8px; padding: 5px 12px; font-size: 11px; background-color: #0b57d0 !important; border-color: #0b57d0 !important;"
                                                title="Detail">
                                                <i class="fa fa-eye me-1.5"></i> Detail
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
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
    <style>
        .stat-card-blue-h {
            background-color: #eff6ff !important;
            border: 1px solid #bfdbfe !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card-blue-h:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.05);
        }

        .stat-card-green-h {
            background-color: #f0fdf4 !important;
            border: 1px solid #bbf7d0 !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card-green-h:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(22, 163, 74, 0.05);
        }

        .stat-card-red-h {
            background-color: #fef2f2 !important;
            border: 1px solid #fecaca !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card-red-h:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(220, 38, 38, 0.05);
        }

        .stat-card-slate-h {
            background-color: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card-slate-h:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(100, 116, 139, 0.05);
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/datatables.init.js') }}"></script>
@endsection
