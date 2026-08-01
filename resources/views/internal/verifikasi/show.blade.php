@extends('internal/layouts/template')
@section('page_title', 'DETAIL VERIFIKASI PENDAFTARAN')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-7 col-lg-7 mb-4">
                <div class="card border-0 shadow-none mb-4"
                    style="border-radius: 16px; background-color: #ffffff; height: auto !important;">
                    <div class="card-body p-4">
                        <h5 class="text-black font-weight-bold mb-3" style="font-size: 15px; color: #0f172a;">Informasi
                            Mahasiswa</h5>
                        <div class="d-flex align-items-center">
                            <div class="me-4 position-relative">
                                @if ($pendaftaran->mahasiswa && $pendaftaran->mahasiswa->foto)
                                    <img class="rounded-circle border" width="110" height="110"
                                        src="{{ asset('storage/' . $pendaftaran->mahasiswa->foto) }}"
                                        style="object-fit: cover; border-color: #e2e8f0 !important;">
                                @else
                                    <img class="rounded-circle border" width="110" height="110"
                                        src="{{ asset('assets3/images/profile/profile.png') }}"
                                        onerror="this.src='{{ asset('assets3/images/no-profile.jpg') }}'"
                                        style="object-fit: cover; border-color: #e2e8f0 !important;">
                                @endif
                            </div>
                            <div>
                                <h4 class="text-black font-weight-bold mb-2" style="font-size: 19px; color: #0f172a;">
                                    {{ $pendaftaran->mahasiswa->nama_mahasiswa ?? '-' }}</h4>
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control"
                                        value="{{ $pendaftaran->mahasiswa->nim ?? '-' }}" readonly>
                                </div>

                                <div class="form-group mb-0">
                                    <input type="text" class="form-control"
                                        value="{{ $pendaftaran->mahasiswa->programStudi->nama_program_studi ?? '-' }}"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Pendaftaran -->
                <div class="card border-0 shadow-none mb-0"
                    style="border-radius: 16px; background-color: #ffffff; height: auto !important;">
                    <div class="card-body p-4">
                        <h5 class="text-black font-weight-bold mb-4" style="font-size: 15px;">Informasi Pendaftaran</h5>
                        <div class="p-0 bg-white mt-3">
                            <!-- Periode -->
                            <div class="d-flex align-items-center py-2 border-bottom"
                                style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center" style="width: 240px; flex-shrink: 0;">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded me-3"
                                        style="width: 40px; height: 40px; background-color: rgba(11, 87, 208, 0.1) !important; color: #0b57d0 !important; font-size: 16px; flex-shrink: 0;">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <span class="text-black font-weight-bold"
                                        style="font-size: 13.5px; color: #475569 !important;">Periode</span>
                                </div>
                                <span class="text-black font-weight-bold"
                                    style="font-size: 13.5px; color: #1e293b !important;">{{ $pendaftaran->periode->nama_periode ?? '-' }}</span>
                            </div>

                            <!-- Tahun Akademik -->
                            <div class="d-flex align-items-center py-2 border-bottom"
                                style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center" style="width: 240px; flex-shrink: 0;">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded me-3"
                                        style="width: 40px; height: 40px; background-color: rgba(11, 87, 208, 0.1) !important; color: #0b57d0 !important; font-size: 16px; flex-shrink: 0;">
                                        <i class="fa fa-graduation-cap"></i>
                                    </div>
                                    <span class="text-black font-weight-bold"
                                        style="font-size: 13.5px; color: #475569 !important;">Tahun Akademik</span>
                                </div>
                                <span class="text-black font-weight-bold"
                                    style="font-size: 13.5px; color: #1e293b !important;">{{ $pendaftaran->periode->tahun_akademik ?? '-' }}</span>
                            </div>

                            <!-- Tanggal Daftar -->
                            <div class="d-flex align-items-center py-2 border-bottom"
                                style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center" style="width: 240px; flex-shrink: 0;">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded me-3"
                                        style="width: 40px; height: 40px; background-color: rgba(11, 87, 208, 0.1) !important; color: #0b57d0 !important; font-size: 16px; flex-shrink: 0;">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <span class="text-black font-weight-bold"
                                        style="font-size: 13.5px; color: #475569 !important;">Tanggal Daftar</span>
                                </div>
                                <span class="text-black font-weight-bold"
                                    style="font-size: 13.5px; color: #1e293b !important;">@tglIndo($pendaftaran->created_at),
                                    {{ $pendaftaran->created_at->format('H:i') }} WIB</span>
                            </div>

                            <!-- Status Pendaftaran -->
                            <div class="d-flex align-items-center py-2 border-bottom"
                                style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center" style="width: 240px; flex-shrink: 0;">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded me-3"
                                        style="width: 40px; height: 40px; background-color: rgba(11, 87, 208, 0.1) !important; color: #0b57d0 !important; font-size: 16px; flex-shrink: 0;">
                                        <i class="fa fa-info-circle"></i>
                                    </div>
                                    <span class="text-black font-weight-bold"
                                        style="font-size: 13.5px; color: #475569 !important;">Status Pendaftaran</span>
                                </div>
                                @if ($pendaftaran->status_pendaftaran == 'disetujui')
                                    <span
                                        style="display: inline-block; padding: 6px 14px; border-radius: 12px; background-color: #d1fae5; color: #065f46; font-weight: 600; font-size: 12px; line-height: 1;">
                                        Diverifikasi
                                    </span>
                                @elseif($pendaftaran->status_pendaftaran == 'ditolak')
                                    <span
                                        style="display: inline-block; padding: 6px 14px; border-radius: 12px; background-color: #fee2e2; color: #991b1b; font-weight: 600; font-size: 12px; line-height: 1;">
                                        Ditolak
                                    </span>
                                @elseif($pendaftaran->status_pendaftaran == 'dibatalkan')
                                    <span
                                        style="display: inline-block; padding: 6px 14px; border-radius: 12px; background-color: #f1f5f9; color: #475569; font-weight: 600; font-size: 12px; line-height: 1;">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span
                                        style="display: inline-block; padding: 6px 14px; border-radius: 12px; background-color: #fef3c7; color: #d97706; font-weight: 600; font-size: 12px; line-height: 1;">
                                        Menunggu Verifikasi
                                    </span>
                                @endif
                            </div>

                            <!-- Setuju Tata Tertib -->
                            <div class="d-flex align-items-center py-2" style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center" style="width: 240px; flex-shrink: 0;">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded me-3"
                                        style="width: 40px; height: 40px; background-color: rgba(11, 87, 208, 0.1) !important; color: #0b57d0 !important; font-size: 16px; flex-shrink: 0;">
                                        <i class="fa fa-shield"></i>
                                    </div>
                                    <span class="text-black font-weight-bold"
                                        style="font-size: 13.5px; color: #475569 !important;">Setuju Tata Tertib</span>
                                </div>
                                <span
                                    style="display: inline-block; padding: 6px 14px; border-radius: 12px; background-color: #d1fae5; color: #059669; font-weight: 600; font-size: 12px; line-height: 1;">
                                    Ya
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Verifikasi Berkas -->
            <div class="col-xl-5 col-lg-5 mb-4">
                <div class="card border-0 shadow-none"
                    style="border-radius: 16px; background-color: #ffffff; height: 100%;">
                    <div
                        class="card-header d-flex justify-content-between align-items-center border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="text-black font-weight-bold mb-0" style="font-size: 15px;">Verifikasi Berkas</h5>
                        <span
                            style="display: inline-block; padding: 6px 12px; border-radius: 12px; background-color: #d1fae5; color: #065f46; font-weight: 600; font-size: 11px; line-height: 1;">
                            {{ $pendaftaran->berkasPendaftaran->count() }} Berkas
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="p-3 mb-4 d-flex align-items-start"
                            style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px;">
                            <i class="fa fa-check-circle text-success mt-0.5"
                                style="font-size: 15px; margin-right: 10px;"></i>
                            <span class="text-black fs-12" style="color: #166534 !important; line-height: 1.4;">Pastikan
                                berkas telah sesuai syarat sebelum memberi keputusan.</span>
                        </div>

                        <!-- Berkas Pendaftaran List -->
                        <div class="p-3 border bg-white mb-4"
                            style="border-radius: 12px; border-color: #e2e8f0 !important;">
                            @forelse($pendaftaran->berkasPendaftaran as $berkas)
                                <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                                    style="border-color: #f1f5f9 !important;">
                                    <div class="d-flex align-items-center">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                            style="width: 24px; height: 24px; background-color: #d1fae5; color: #10b981; font-size: 11px; flex-shrink: 0; margin-right: 12px;">
                                            <i class="fa fa-check"></i>
                                        </div>
                                        <span class="text-black font-weight-bold"
                                            style="font-size: 13px;">{{ $berkas->syarat->nama_syarat ?? 'Berkas Persyaratan' }}</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $berkas->file) }}" target="_blank"
                                        class="btn btn-outline-primary btn-xs btn-preview-doc"
                                        style="width: 32px; height: 32px; border-radius: 8px; border-color: #0b57d0; color: #0b57d0; display: inline-flex; align-items: center; justify-content: center; padding: 0;">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted">Tidak ada berkas yang diunggah.</div>
                            @endforelse
                        </div>

                        <!-- Catatan Verifikasi -->
                        <div class="mb-4">
                            <label class="text-black font-weight-bold mb-1 fs-12">Catatan Verifikasi</label>
                            <textarea id="catatan_verifikasi" class="form-control p-2.5 fs-13 border" rows="3"
                                placeholder="Tulis catatan jika diperlukan..."
                                style="border-radius: 10px; border-color: #e2e8f0 !important; background-color: #ffffff; resize: none;"
                                {{ $pendaftaran->status_pendaftaran != 'menunggu' ? 'readonly' : '' }}>{{ $pendaftaran->catatan_verifikasi }}</textarea>
                        </div>

                        <!-- Tombol Keputusan -->
                        @if ($pendaftaran->status_pendaftaran == 'menunggu')
                            <div class="row g-2">
                                <!-- Tombol Tolak -->
                                <div class="col-6">
                                    <div id="btn-tolak-pendaftaran"
                                        class="d-flex flex-column align-items-center justify-content-center border p-3 bg-light-red text-center"
                                        style="border-radius: 12px; border-color: #fecaca !important; background-color: #fef2f2; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; min-height: 100px;">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-1.5"
                                            style="width: 36px; height: 36px; background-color: #fee2e2; color: #dc2626; font-size: 16px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-times"></i>
                                        </div>
                                        <span class="text-danger font-weight-bold mb-0"
                                            style="font-size: 13.5px;">Tolak</span>
                                        <span class="text-muted mt-0.5"
                                            style="font-size: 10px; color: #7f1d1d !important;">Pendaftaran ditolak</span>
                                    </div>
                                </div>

                                <!-- Tombol Setuju -->
                                <div class="col-6">
                                    <div id="btn-setuju-pendaftaran"
                                        class="d-flex flex-column align-items-center justify-content-center border p-3 bg-light-green text-center"
                                        style="border-radius: 12px; border-color: #bbf7d0 !important; background-color: #f0fdf4; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; min-height: 100px;">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-1.5"
                                            style="width: 36px; height: 36px; background-color: #d1fae5; color: #16a34a; font-size: 16px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-check"></i>
                                        </div>
                                        <span class="text-success font-weight-bold mb-0"
                                            style="font-size: 13.5px;">Setujui</span>
                                        <span class="text-muted mt-0.5"
                                            style="font-size: 10px; color: #14532d !important;">Pendaftaran
                                            disetujui</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info text-center border-0 mb-0 py-3"
                                style="border-radius: 12px; background-color: #f0f4fd; color: #0b57d0;">
                                <i class="fa fa-info-circle me-1.5"></i> Status pendaftaran ini adalah
                                <strong>{{ ucfirst($pendaftaran->status_pendaftaran == 'disetujui' ? 'diverifikasi' : $pendaftaran->status_pendaftaran) }}</strong>.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        #btn-tolak-pendaftaran:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(220, 38, 38, 0.05);
        }

        #btn-setuju-pendaftaran:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(22, 163, 74, 0.05);
        }

        .btn-preview-doc:hover {
            background-color: #0b57d0 !important;
            color: #ffffff !important;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Tolak Button Trigger
            $('#btn-tolak-pendaftaran').on('click', function() {
                var catatan = $('#catatan_verifikasi').val();

                Swal.fire({
                    title: 'Tolak Pendaftaran?',
                    text: 'Apakah Anda yakin ingin menolak berkas pendaftaran mahasiswa ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Ya, Tolak!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('verifikasi.proses', $pendaftaran->id_pendaftaran) }}",
                            method: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                status: "ditolak",
                                catatan_verifikasi: catatan
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: 'Ditolak!',
                                        text: response.message,
                                        icon: 'success',
                                        confirmButtonColor: '#dc2626'
                                    }).then(() => {
                                        window.location.href =
                                            "{{ route('verifikasi.index') }}";
                                    });
                                } else {
                                    Swal.fire('Gagal!', response.message, 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Gagal!', 'Terjadi kesalahan pada server.',
                                    'error');
                            }
                        });
                    }
                });
            });

            // Setuju Button Trigger
            $('#btn-setuju-pendaftaran').on('click', function() {
                var catatan = $('#catatan_verifikasi').val();

                Swal.fire({
                    title: 'Setujui Pendaftaran?',
                    text: 'Apakah Anda yakin ingin menyetujui berkas pendaftaran mahasiswa ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Ya, Setujui!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            url: "{{ route('verifikasi.proses', $pendaftaran->id_pendaftaran) }}",
                            method: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                status: "disetujui",
                                catatan_verifikasi: catatan
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: 'Disetujui!',
                                        text: response.message,
                                        icon: 'success',
                                        confirmButtonColor: '#16a34a'
                                    }).then(() => {
                                        window.location.href =
                                            "{{ route('verifikasi.index') }}";
                                    });
                                } else {
                                    Swal.fire('Gagal!', response.message, 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Gagal!', 'Terjadi kesalahan pada server.',
                                    'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
