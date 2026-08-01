@extends('internal/layouts/template')
@section('page_title', 'PENDAFTARAN')

@section('content')
    <div class="container-fluid">
        @if($periodes->isEmpty())
            <!-- Tampilan jika tidak ada periode aktif -->
            <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
                <div class="col-md-6 text-center">
                    <div class="card p-5 shadow-sm border" style="border-radius: 16px;">
                        <div class="mb-4 text-danger">
                            <i class="fa fa-calendar-times fs-1"></i>
                        </div>
                        <h4 class="text-black font-weight-bold mb-2">Tidak Ada Periode Aktif</h4>
                        <p class="text-muted">Saat ini tidak ada periode pendaftaran ujian OSCE yang sedang aktif atau dibuka.</p>
                        <a href="{{ route('pendaftaran.index') }}" class="btn btn-primary btn-sm mt-3"
                            style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important;">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Tampilan Card Awal -->
            <div class="row" id="card-view">
                @foreach($periodes as $p)
                    <div class="col-xl-4 col-md-6 col-12 mb-4">
                        <div class="card shadow-sm border-0 overflow-hidden"
                            style="border-radius: 16px; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;">
                            
                            <div class="p-3 text-white position-relative"
                                style="background: linear-gradient(135deg, #1e88e5, #0b57d0); min-height: 140px; display: flex; flex-direction: column; justify-content: space-between;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2);">
                                        <i class="fa fa-graduation-cap text-white" style="font-size: 16px;"></i>
                                    </div>
                                    <span class="badge px-3 py-2 text-white font-weight-bold"
                                        style="border-radius: 20px; font-size: 11px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18);">
                                        {{ $p->tahun_akademik }}
                                    </span>
                                </div>
                                <div class="mt-3">
                                    <h3 class="font-weight-bold text-white mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                        {{ $p->nama_periode }}
                                    </h3>
                                    <p class="text-uppercase mb-0 text-white-50 font-weight-bold" style="font-size: 10px; letter-spacing: 0.5px;">
                                        {{ $p->programStudi->nama_program_studi ?? 'UMUM' }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-3">
                                <h5 class="text-black font-weight-bold text-uppercase mb-2" style="font-size: 13px; letter-spacing: 0.5px;">
                                    {{ $p->nama_periode }}
                                </h5>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="rounded d-inline-flex align-items-center justify-content-center me-2"
                                        style="width: 24px; height: 24px; background-color: #fee2e2; border-radius: 6px;">
                                        <i class="fa fa-calendar-alt text-danger" style="font-size: 11px;"></i>
                                    </span>
                                    <span class="text-muted" style="font-size: 11.5px;">
                                        Batas Pendaftaran: <strong class="text-black">@tglIndo($p->tanggal_selesai)</strong>
                                    </span>
                                </div>
                                <div class="border-top my-3" style="border-top: 1px dashed #e2e8f0 !important;"></div>
                                @php
                                    $pendaftaran = isset($existingPendaftarans) ? $existingPendaftarans->get($p->id_periode) : null;
                                    $isAllowedToRegister = !$pendaftaran || in_array($pendaftaran->status_pendaftaran, ['ditolak', 'dibatalkan']);
                                @endphp
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($pendaftaran)
                                            @if($pendaftaran->status_pendaftaran == 'disetujui')
                                                <span class="badge light badge-success border border-success" style="font-size: 10px; font-weight: 600;">Diverifikasi</span>
                                            @elseif($pendaftaran->status_pendaftaran == 'ditolak')
                                                <span class="badge light badge-danger border border-danger" style="font-size: 10px; font-weight: 600;">Ditolak</span>
                                            @elseif($pendaftaran->status_pendaftaran == 'dibatalkan')
                                                <span class="badge light badge-light border text-muted" style="font-size: 10px; font-weight: 600;">Dibatalkan</span>
                                            @else
                                                <span class="badge light badge-warning border border-warning" style="font-size: 10px; font-weight: 600;">Menunggu Verifikasi</span>
                                            @endif
                                        @endif
                                    </div>
                                    
                                    @if($isAllowedToRegister)
                                        <a href="javascript:void(0);"
                                            class="btn btn-link text-decoration-none p-0 d-inline-flex align-items-center font-weight-bold btn-daftar-action"
                                            data-id-periode="{{ $p->id_periode }}"
                                            data-nama-periode="{{ $p->nama_periode }}"
                                            data-tahun-akademik="{{ $p->tahun_akademik }}"
                                            data-syarat='@json($p->syarat)'
                                            data-file-tata-tertib="{{ $p->file_tata_tertib }}"
                                            style="color: #0096ff; font-size: 14px; transition: transform 0.2s;">
                                            Daftar <i class="fa fa-arrow-right ms-2" style="font-size: 12px;"></i>
                                        </a>
                                    @else
                                        <span class="text-muted font-weight-bold" style="font-size: 12.5px;"><i class="fa fa-check-circle text-success me-1"></i> Terdaftar</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Include Form View -->
            @include('internal.pendaftaran.form')
        @endif
    </div>
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .required::after {
            content: " *";
            color: #ef4444;
            font-weight: bold;
        }
        .btn-daftar-action:hover {
            color: #0076cc !important;
        }
        .btn-daftar-action:hover i {
            transform: translateX(4px);
            transition: transform 0.2s ease-in-out;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Global state variables to store selected period details
            var selectedPeriodeName = "";
            var selectedPeriodeYear = "";

            $(document).on('click', '.btn-daftar-action', function(e) {
                e.preventDefault();
                var idPeriode = $(this).data('id-periode');
                selectedPeriodeName = $(this).data('nama-periode');
                selectedPeriodeYear = $(this).data('tahun-akademik');
                var syarat = $(this).data('syarat');
                var fileTataTertib = $(this).data('file-tata-tertib');

                $('#id_periode_input').val(idPeriode);
                $('#periode-nama-info').text(selectedPeriodeName + ' (' + selectedPeriodeYear + ')');

                // Update link tata tertib secara dinamis sesuai periode yang dipilih
                if (fileTataTertib) {
                    var linkUrl = fileTataTertib.indexOf('http') === 0 ? fileTataTertib : '{{ asset("storage") }}/' + fileTataTertib;
                    $('#tata-tertib-link').attr('href', linkUrl);
                } else {
                    $('#tata-tertib-link').attr('href', '{{ asset("assets/documents/tata_tertib_osce.pdf") }}');
                }

                var syaratContainer = $('#syarat-upload-container').empty();
                if (syarat && syarat.length > 0) {
                    syarat.forEach(function(item) {
                        var html = `
                            <div class="mb-4">
                                <label class="form-label text-black font-weight-bold required mb-1" style="font-size: 13px;">${item.nama_syarat}</label>
                                <div class="input-group">
                                    <input type="file" name="berkas[${item.id_syarat}]" class="form-control syarat-file-input" accept=".pdf,.png,.jpg,.jpeg" required style="border-radius: 8px;" data-id="${item.id_syarat}" data-name="${item.nama_syarat}">
                                    <div class="invalid-feedback">Berkas ini wajib diunggah.</div>
                                </div>
                            </div>
                        `;
                        syaratContainer.append(html);
                    });
                } else {
                    syaratContainer.append('<div class="text-center py-4 text-muted">Tidak ada berkas persyaratan khusus untuk periode ini.</div>');
                }

                $('#pendaftaranForm').removeClass('was-validated');
                $('#card-view').fadeOut(250, function() {
                    $('#form-view').removeClass('d-none').hide().fadeIn(250);
                });
            });

            $(document).on('click', '#btn-trigger-foto', function() {
                $('#foto-input').trigger('click');
            });

            $(document).on('change', '#foto-input', function(e) {
                var file = e.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran Melebihi Batas!',
                            text: 'Ukuran foto maksimal adalah 2MB.',
                            confirmButtonColor: '#8b5cf6'
                        });
                        $(this).val('');
                        return;
                    }
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        $('#foto-placeholder').addClass('d-none');
                        $('#foto-preview').attr('src', event.target.result).removeClass('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });

            $(document).on('change', '.syarat-file-input', function(e) {
                var file = e.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran Melebihi Batas!',
                            text: 'Ukuran berkas maksimal adalah 2MB.',
                            confirmButtonColor: '#8b5cf6'
                        });
                        $(this).val('');
                    }
                }
            });

            $('#btn-back-card').on('click', function(e) {
                e.preventDefault();
                $('#form-view').fadeOut(250, function() {
                    $('#form-view').addClass('d-none');
                    $('#card-view').fadeIn(250);
                });
            });

            var forms = document.getElementsByClassName('needs-validation');
            Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        });
    </script>

    @if(session('success'))
        <script>
            Swal.fire("Berhasil!", "{{ session('success') }}", "success");
        </script>
    @endif
    @if(session('error'))
        <script>
            Swal.fire("Gagal!", "{{ session('error') }}", "error");
        </script>
    @endif
    @if($errors->any())
        <script>
            Swal.fire("Gagal Menyimpan!", "Mohon periksa kembali form input Anda.", "error");
        </script>
    @endif
@endsection
