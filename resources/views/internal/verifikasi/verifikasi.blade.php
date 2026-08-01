@extends('internal/layouts/template')
@section('page_title', 'VERIFIKASI BERSAMA')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .verif-no-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background-color: #4f46e5;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .verif-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            height: auto !important;
        }

        .verif-card.is-disetujui {
            border-color: #86efac;
            background-color: #f0fdf4;
        }

        .verif-card.is-ditolak {
            border-color: #fca5a5;
            background-color: #fef2f2;
        }

        .verif-info-box {
            background-color: #f8fafc;
            border: 1px solid #eef0f4;
            border-radius: 10px;
            padding: 10px 14px;
        }

        .btn-verif-action {
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            padding: 9px 16px;
            transition: all 0.15s ease;
        }

        .btn-verif-setuju.is-active {
            background-color: #16a34a;
            border-color: #16a34a;
            color: #fff;
        }

        .btn-verif-tolak.is-active {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }

        .berkas-doc-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .berkas-doc-row:last-child {
            border-bottom: none;
        }

        .berkas-panel-sticky {
            position: sticky;
            top: 15px;
            align-self: flex-start;
            height: auto !important;
        }

        .berkas-panel-sticky .card,
        .berkas-panel-sticky .card-body {
            height: auto !important;
            flex: none !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        <form id="bulkSaveForm" action="{{ route('verifikasi.bulk-simpan') }}" method="POST">
            @csrf
            <div class="row">
                <!-- LEFT: List mahasiswa -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 mb-3"
                        style="border-radius: 16px; border: 1px solid #eef0f4; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05); height: auto !important;">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap"
                            style="gap: 16px;">
                            <div class="d-flex align-items-center" style="gap: 14px;">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                    style="width: 48px; height: 48px; background-color: #ede9fe; color: #7c3aed; font-size: 20px;">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div>
                                    <h5 class="text-black fw-bold mb-1" style="font-size: 15.5px;">
                                        {{ $pendaftarans->count() }} Mahasiswa Dipilih</h5>
                                    <p class="text-muted mb-0" style="font-size: 12.5px; max-width: 320px; line-height: 1.5;">
                                        Periksa berkas masing-masing mahasiswa sebelum memberikan keputusan.
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex flex-shrink-0" style="gap: 10px;">
                                <button type="button" id="btnSetujuiSemua" class="btn btn-success shadow-sm"
                                    style="border-radius: 10px; font-weight: 600; font-size: 13.5px; padding: 10px 18px;">
                                    <i class="fa fa-check-circle me-2"></i>Setujui Semua
                                </button>
                                <button type="button" id="btnTolakSemua" class="btn btn-danger shadow-sm"
                                    style="border-radius: 10px; font-weight: 600; font-size: 13.5px; padding: 10px 18px;">
                                    <i class="fa fa-times-circle me-2"></i>Tolak Semua
                                </button>
                            </div>
                        </div>
                    </div>

                    @foreach ($pendaftarans as $p)
                        @php
                            $mhs = $p->mahasiswa;
                            $uploaded = $p->berkasPendaftaran->count();
                            $total = $p->total_syarat;
                            $lengkap = $total > 0 && $uploaded >= $total;
                        @endphp
                        <div class="card verif-card mb-3" data-id="{{ $p->id_pendaftaran }}">
                            <div class="card-body p-3">
                                <!-- Info row: 3 separated boxes (foto | identitas | periode & status) -->
                                <div class="d-flex flex-wrap align-items-stretch" style="gap: 12px;">
                                    <!-- Kotak 1: Foto -->
                                    <div class="verif-info-box d-flex align-items-center justify-content-center flex-shrink-0"
                                        style="width: 90px; position: relative;">
                                        <span class="verif-no-badge"
                                            style="position: absolute; top: -8px; left: -8px;">{{ $loop->iteration }}</span>
                                        <img src="{{ $mhs && $mhs->foto ? asset('storage/' . $mhs->foto) : asset('assets3/images/no-img-avatar.png') }}"
                                            class="rounded-circle" width="56" height="56"
                                            style="object-fit: cover;" alt="Foto">
                                    </div>

                                    <!-- Kotak 2: Identitas Mahasiswa -->
                                    <div class="verif-info-box flex-grow-1" style="min-width: 260px;">
                                        <div class="text-muted mb-2" style="font-size: 11px;">Identitas Mahasiswa
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center" style="gap: 18px;">
                                            <div>
                                                <span class="text-muted" style="font-size: 11.5px;">Nama:</span>
                                                <span class="fw-bold text-black ms-1" style="font-size: 13px;">
                                                    {{ $mhs->nama_mahasiswa ?? '-' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-muted" style="font-size: 11.5px;">NIM:</span>
                                                <span class="fw-semibold text-black ms-1" style="font-size: 13px;">
                                                    {{ $mhs->nim ?? '-' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-muted" style="font-size: 11.5px;">Program
                                                    Studi:</span>
                                                <span class="fw-semibold text-black ms-1" style="font-size: 13px;">
                                                    {{ $mhs->programStudi->nama_program_studi ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kotak 3: Periode Ujian, Tanggal Daftar, Berkas & Status Keputusan -->
                                    <div class="verif-info-box flex-grow-1" style="min-width: 260px;">
                                        <div class="row gy-2">
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted mb-1" style="font-size: 11px;">Periode</div>
                                                <div class="fw-semibold text-black" style="font-size: 12.5px;">
                                                    {{ $p->periode->nama_periode ?? '-' }}</div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted mb-1" style="font-size: 11px;">Tanggal Daftar
                                                </div>
                                                <div class="fw-semibold text-black" style="font-size: 12.5px;">
                                                    @tglIndo($p->created_at), {{ $p->created_at->format('H:i') }} WIB
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted mb-1" style="font-size: 11px;">Berkas</div>
                                                @if ($lengkap)
                                                    <span class="badge px-2 py-1"
                                                        style="background-color: #dcfce7; color: #15803d; font-size: 11px; font-weight: 600;">
                                                        {{ $uploaded }}/{{ $total }} Lengkap
                                                    </span>
                                                @else
                                                    <span class="badge px-2 py-1"
                                                        style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 600;">
                                                        {{ $uploaded }}/{{ $total }} Belum Lengkap
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted mb-1" style="font-size: 11px;">Status
                                                    Keputusan</div>
                                                <span class="badge status-badge px-2 py-1"
                                                    data-id="{{ $p->id_pendaftaran }}"
                                                    style="background-color: #f1f5f9; color: #64748b; font-size: 11px; font-weight: 600;">
                                                    Belum Diputuskan
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action row: catatan + keputusan -->
                                <div class="d-flex align-items-center flex-wrap mt-3" style="gap: 12px;">
                                    <div class="flex-grow-1" style="min-width: 200px;">
                                        <input type="text" class="form-control catatan-input"
                                            data-id="{{ $p->id_pendaftaran }}"
                                            name="keputusan[{{ $p->id_pendaftaran }}][catatan_verifikasi]"
                                            maxlength="255" placeholder="Tulis catatan jika diperlukan..."
                                            style="padding: 10px 14px; font-size: 13px;">
                                    </div>

                                    <div class="d-flex flex-shrink-0" style="gap: 8px;">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-verif-action btn-lihat-berkas"
                                            data-id="{{ $p->id_pendaftaran }}"
                                            data-nama="{{ $mhs->nama_mahasiswa ?? '-' }}">
                                            <i class="fa fa-folder-open me-1"></i>Lihat Berkas
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-success btn-verif-action btn-verif-setuju btn-quick-decision"
                                            data-id="{{ $p->id_pendaftaran }}" data-value="disetujui">
                                            <i class="fa fa-check me-1"></i>Setujui
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-danger btn-verif-action btn-verif-tolak btn-quick-decision"
                                            data-id="{{ $p->id_pendaftaran }}" data-value="ditolak">
                                            <i class="fa fa-times me-1"></i>Tolak
                                        </button>
                                    </div>
                                </div>

                                <input type="hidden" class="status-hidden" data-id="{{ $p->id_pendaftaran }}"
                                    name="keputusan[{{ $p->id_pendaftaran }}][status]" value="">
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-end align-items-center mt-4">
                        <button type="submit" class="btn btn-sm px-4 shadow-sm text-white"
                            style="background-color: #6d28d9; border-color: #6d28d9; font-weight: 600;">
                            <i class="fa fa-save me-2"></i>Simpan Semua Keputusan
                        </button>
                    </div>
                </div>

                <!-- RIGHT: Berkas panel -->
                <div class="col-lg-4 mb-4">
                    <div class="berkas-panel-sticky">
                        <div class="card shadow-sm border-0" style="height: auto !important;">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="text-black fw-bold mb-0" id="berkasPanelTitle">
                                    Berkas - {{ $pendaftarans->first()->mahasiswa->nama_mahasiswa ?? '-' }}
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="p-2 mb-3 d-flex align-items-start"
                                    style="background-color: #eff6ff; border-radius: 10px; font-size: 11.5px; color: #1d4ed8;">
                                    <i class="fa fa-info-circle me-2 mt-1"></i>
                                    <span>Pastikan berkas sesuai dan dapat dibaca dengan jelas.</span>
                                </div>

                                @foreach ($pendaftarans as $p)
                                    @php
                                        $mhs = $p->mahasiswa;
                                    @endphp
                                    <div class="berkas-panel {{ $loop->first ? '' : 'd-none' }}"
                                        data-id="{{ $p->id_pendaftaran }}">
                                        @forelse ($p->berkasPendaftaran as $berkas)
                                            @php
                                                $ext = strtolower(pathinfo($berkas->file, PATHINFO_EXTENSION));
                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                                                $sizeLabel = '-';
                                                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($berkas->file)) {
                                                    $bytes = \Illuminate\Support\Facades\Storage::disk('public')->size($berkas->file);
                                                    $sizeLabel = $bytes >= 1048576
                                                        ? round($bytes / 1048576, 1) . ' MB'
                                                        : round($bytes / 1024) . ' KB';
                                                }
                                            @endphp
                                            <div class="berkas-doc-row">
                                                <div class="d-flex align-items-center" style="gap: 10px; min-width: 0;">
                                                    @if ($isImage)
                                                        <img src="{{ asset('storage/' . $berkas->file) }}"
                                                            style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover; flex-shrink: 0;"
                                                            alt="Foto">
                                                    @else
                                                        <div class="d-inline-flex align-items-center justify-content-center rounded"
                                                            style="width: 38px; height: 38px; background-color: #fef2f2; color: #dc2626; flex-shrink: 0;">
                                                            <i class="fa fa-file-pdf"></i>
                                                        </div>
                                                    @endif
                                                    <div style="min-width: 0;">
                                                        <div class="text-black font-weight-bold text-truncate"
                                                            style="font-size: 12.5px; max-width: 170px;">
                                                            {{ $berkas->syarat->nama_syarat ?? 'Berkas' }}
                                                        </div>
                                                        <div class="text-muted" style="font-size: 10.5px;">
                                                            {{ $sizeLabel }}</div>
                                                    </div>
                                                </div>
                                                <a href="{{ asset('storage/' . $berkas->file) }}" target="_blank"
                                                    class="btn btn-outline-primary btn-xs flex-shrink-0"
                                                    style="border-radius: 8px; font-size: 11px; white-space: nowrap;">
                                                    <i class="fa fa-eye me-1"></i>Preview
                                                </a>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted py-3" style="font-size: 12.5px;">
                                                Belum ada berkas diunggah.
                                            </div>
                                        @endforelse
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            function setDecision(id, value) {
                jQuery('.status-hidden[data-id="' + id + '"]').val(value);

                var $card = jQuery('.verif-card[data-id="' + id + '"]');
                $card.removeClass('is-disetujui is-ditolak');

                jQuery('.btn-quick-decision[data-id="' + id + '"]').removeClass('is-active');

                var $badge = jQuery('.status-badge[data-id="' + id + '"]');

                if (value === 'disetujui') {
                    $card.addClass('is-disetujui');
                    jQuery('.btn-verif-setuju[data-id="' + id + '"]').addClass('is-active');
                    $badge.text('Disetujui').css({
                        'background-color': '#dcfce7',
                        'color': '#15803d'
                    });
                } else if (value === 'ditolak') {
                    $card.addClass('is-ditolak');
                    jQuery('.btn-verif-tolak[data-id="' + id + '"]').addClass('is-active');
                    $badge.text('Ditolak').css({
                        'background-color': '#fee2e2',
                        'color': '#dc2626'
                    });
                } else {
                    $badge.text('Belum Diputuskan').css({
                        'background-color': '#f1f5f9',
                        'color': '#64748b'
                    });
                }
            }

            // Quick Setujui/Tolak buttons per card
            jQuery(document).on('click', '.btn-quick-decision', function() {
                setDecision(jQuery(this).data('id'), jQuery(this).data('value'));
            });

            // Setujui Semua / Tolak Semua: bulk-apply a decision to every card
            jQuery('#btnSetujuiSemua').on('click', function() {
                jQuery('.verif-card').each(function() {
                    setDecision(jQuery(this).data('id'), 'disetujui');
                });
            });
            jQuery('#btnTolakSemua').on('click', function() {
                jQuery('.verif-card').each(function() {
                    setDecision(jQuery(this).data('id'), 'ditolak');
                });
            });

            // Lihat Berkas: switch the right-side panel to the clicked mahasiswa
            jQuery(document).on('click', '.btn-lihat-berkas', function() {
                var id = jQuery(this).data('id');
                var nama = jQuery(this).data('nama');

                jQuery('.berkas-panel').addClass('d-none');
                jQuery('.berkas-panel[data-id="' + id + '"]').removeClass('d-none');
                jQuery('#berkasPanelTitle').text('Berkas - ' + nama);
            });

            // Before submitting, make sure every mahasiswa has been given a decision.
            jQuery('#bulkSaveForm').on('submit', function(e) {
                var missing = jQuery('.status-hidden').filter(function() {
                    return !jQuery(this).val();
                }).length;

                if (missing > 0) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Belum Lengkap',
                        text: 'Masih ada ' + missing +
                            ' mahasiswa yang belum diberi keputusan. Pastikan semua mahasiswa sudah diberi keputusan.',
                        icon: 'warning',
                        confirmButtonColor: '#6d28d9'
                    });
                }
            });
        });
    </script>
@endsection
