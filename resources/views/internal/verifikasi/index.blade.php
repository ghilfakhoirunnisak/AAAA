@extends('internal/layouts/template')
@section('page_title', 'VERIFIKASI PENDAFTARAN')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-xl-4 col-md-4 mb-3">
                <div class="card stat-card-amber-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #ffedd5; color: #ea580c; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-hourglass-half"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #7c2d12 !important;">Menunggu Verifikasi</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 26px; line-height: 1.1;">{{ $totalMenunggu }}</span>
                            <span class="text-muted d-block"
                                style="font-size: 12px; color: #64748b !important;">Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 mb-3">
                <div class="card stat-card-purple-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #f3e8ff; color: #8b5cf6; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #581c87 !important;">Periode Aktif</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 22px; line-height: 1.1;">{{ $periodeAktif->nama_periode ?? 'Tidak Ada' }}</span>
                            <span class="text-muted d-block" style="font-size: 12px; color: #64748b !important;">Tahun
                                {{ $periodeAktif->tahun_akademik ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 mb-3">
                <div class="card stat-card-blue-h h-100 shadow-none">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-4"
                            style="width: 60px; height: 60px; background-color: #dbeafe; color: #2563eb; font-size: 24px; flex-shrink: 0;">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div>
                            <span class="d-block mb-1 text-black font-weight-bold"
                                style="font-size: 13px; color: #1e3a8a !important;">Pendaftaran Hari Ini</span>
                            <span class="d-block text-black font-weight-bold"
                                style="font-size: 26px; line-height: 1.1;">{{ $totalHariIni }}</span>
                            <span class="text-muted d-block"
                                style="font-size: 12px; color: #64748b !important;">Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Data Pendaftaran</h4>
                        @can('verifikasi.bulk')
                            <button type="submit" form="bulkVerifikasiForm" class="btn btn-primary btn-sm"
                                id="btnVerifikasiBersama" disabled>
                                <i class="fa fa-check-square-o me-1.5"></i><span id="btnVerifikasiBersamaText">Verifikasi Data</span>
                            </button>
                        @endcan
                    </div>
                    <div class="card-body">
                        <form id="bulkVerifikasiForm" action="{{ route('verifikasi.bulk-form') }}" method="POST">
                            @csrf
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check custom-checkbox">
                                            <input type="checkbox" class="form-check-input" id="checkAll">
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Foto</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NIM</th>
                                    <th>Periode</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    @can('verifikasi.detail')
                                        <th>Aksi</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftarans as $item)
                                    <tr>
                                        <td>
                                            <div class="form-check custom-checkbox">
                                                <input type="checkbox" class="form-check-input check-item"
                                                    id="chk-{{ $item->id_pendaftaran }}" name="ids[]" value="{{ $item->id_pendaftaran }}"
                                                    data-status="{{ $item->status_pendaftaran }}">
                                                <label class="form-check-label"
                                                    for="chk-{{ $item->id_pendaftaran }}"></label>
                                            </div>
                                        </td>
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
                                        <td>@tglIndo($item->created_at)</td>
                                        <td>
                                            @if ($item->status_pendaftaran == 'disetujui')
                                                <span class="badge badge-success border-0 py-1.5 px-3 rounded-pill"
                                                    style="font-size: 11px;">Diverifikasi</span>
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
                                            @can('verifikasi.detail')
                                                <a href="{{ route('verifikasi.show', $item->id_pendaftaran) }}"
                                                    class="btn btn-primary btn-xs text-white" title="Verifikasi">
                                                    <i class="fa fa-check-circle me-1.5"></i> Verifikasi
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </form>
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
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        /* Horizontal Stats Cards with Custom Colored Borders */
        .stat-card-amber-h {
            background-color: #fffbeb !important;
            border: 1px solid #fed7aa !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card-amber-h:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(234, 88, 12, 0.05);
        }

        .stat-card-purple-h {
            background-color: #faf5ff !important;
            border: 1px solid #e9d5ff !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card-purple-h:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(139, 92, 246, 0.05);
        }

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
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/datatables.init.js') }}"></script>
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Toggle check all checkboxes
            $('#checkAll').on('change', function() {
                var checked = this.checked;
                $('tbody input[type="checkbox"]').each(function() {
                    this.checked = checked;
                });
                updateBulkButton();
            });

            // Handle single checkbox change
            $('tbody').on('change', 'input[type="checkbox"]', function() {
                var allChecked = ($('tbody input[type="checkbox"]').length === $(
                    'tbody input[type="checkbox"]:checked').length);
                $('#checkAll').prop('checked', allChecked);
                updateBulkButton();
            });

            // The bulk-verify button always stays visible; only its enabled state and
            // label reflect how many rows are currently checked.
            function updateBulkButton() {
                var count = $('tbody input.check-item:checked').length;
                var $btn = $('#btnVerifikasiBersama');
                if (count > 0) {
                    $('#btnVerifikasiBersamaText').text('Verifikasi Data (' + count + ')');
                    $btn.prop('disabled', false);
                } else {
                    $('#btnVerifikasiBersamaText').text('Verifikasi Data');
                    $btn.prop('disabled', true);
                }
            }

            // Submitting the form navigates to the bulk-verification review page
            // (internal.verifikasi.verifikasi), it does not verify anything itself.
            $('#bulkVerifikasiForm').on('submit', function(e) {
                var checkedItems = $('tbody input.check-item:checked');
                if (checkedItems.length === 0) {
                    e.preventDefault();
                    return;
                }

                var invalidCount = 0;
                checkedItems.each(function() {
                    if ($(this).data('status') !== 'menunggu') {
                        invalidCount++;
                    }
                });

                if (invalidCount > 0) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Peringatan',
                        text: 'Hanya pendaftaran dengan status "Menunggu" yang dapat diverifikasi.',
                        icon: 'warning',
                        confirmButtonColor: '#8b5cf6'
                    });
                }
            });
        });
    </script>
@endsection
