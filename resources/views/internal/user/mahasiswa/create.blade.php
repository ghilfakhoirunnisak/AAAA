@extends('internal/layouts/template')
@section('page_title', 'MAHASISWA')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data"
            class="needs-validation form-valide-with-icon" novalidate>
            @csrf

            <div class="row">
                <div class="col-xl-4 col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Foto Mahasiswa</h4>
                        </div>
                        <div class="card-body">
                            <div class="custom-dashed-upload d-flex flex-column align-items-center justify-content-center p-4 text-center position-relative"
                                onclick="document.getElementById('foto_input').click();">
                                <div class="mb-3 position-relative">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded bg-light"
                                        style="width: 60px; height: 60px; color: #94a3b8; font-size: 28px;">
                                        <i class="fa fa-image"></i>
                                    </div>
                                    <span
                                        class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 22px; height: 22px; font-size: 12px; border: 2px solid #ffffff; background-color: #8b5cf6 !important;">
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </div>
                                <span class="text-black font-weight-bold mb-1" style="font-size: 14px;">Upload foto
                                    mahasiswa</span>
                                <span class="text-muted" style="font-size: 11px;">Format JPG, PNG. Maksimal 2MB.</span>

                                <button type="button" class="btn btn-outline-primary mt-3 btn-sm"
                                    onclick="event.stopPropagation(); document.getElementById('foto_input').click();">
                                    <i class="fa fa-upload me-2"></i> Pilih Foto
                                </button>
                                <input type="file" name="foto" id="foto_input" class="d-none"
                                    accept="image/png, image/jpeg, image/jpg">
                            </div>

                            <div class="d-flex flex-column align-items-center text-center mt-4">
                                <h6 class="text-black font-weight-bold mb-3 align-self-start" style="font-size: 13.5px;">
                                    Preview Foto</h6>

                                <div class="mb-3 border rounded-circle p-1 bg-light"
                                    style="width: 130px; height: 130px; overflow: hidden; border-color: #e2e8f0 !important;">
                                    <img id="foto_preview" src="{{ asset('assets3/images/no-profile.jpg') }}"
                                        class="rounded-circle w-100 h-100" style="object-fit: cover;">
                                </div>

                                <button type="button" id="btn_hapus_foto" class="btn btn-outline-danger btn-sm">
                                    <i class="fa fa-trash me-2"></i> Hapus Foto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8 col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Tambah Data Mahasiswa</h4>
                        </div>
                        <div class="card-body">
                            <div class="basic-form">

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nim">NIM</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i
                                                class="fa fa-id-card text-primary"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('nim') is-invalid @enderror" id="nim"
                                            name="nim" placeholder="Masukkan NIM" value="{{ old('nim') }}" required>
                                        @error('nim')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">NIM wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_mahasiswa">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i
                                                class="fa fa-user text-primary"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('nama_mahasiswa') is-invalid @enderror"
                                            id="nama_mahasiswa" name="nama_mahasiswa" placeholder="Masukkan nama lengkap"
                                            value="{{ old('nama_mahasiswa') }}" required>
                                        @error('nama_mahasiswa')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="id_program_studi">Program
                                        Studi</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i
                                                class="fa fa-graduation-cap text-primary"></i></span>
                                        <select
                                            class="form-control br-style @error('id_program_studi') is-invalid @enderror"
                                            id="id_program_studi" name="id_program_studi" required>
                                            <option value="">-- Pilih Program Studi --</option>
                                            @foreach ($prodi as $p)
                                                <option value="{{ $p->id_program_studi }}"
                                                    {{ old('id_program_studi') == $p->id_program_studi ? 'selected' : '' }}>
                                                    {{ $p->nama_program_studi }} ({{ $p->jenjang }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('id_program_studi')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Program studi wajib dipilih.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="no_hp">No. Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i
                                                class="fa fa-phone text-primary"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('no_hp') is-invalid @enderror"
                                            id="no_hp" name="no_hp" placeholder="Masukkan nomor telepon"
                                            value="{{ old('no_hp') }}" required>
                                        @error('no_hp')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="email">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i
                                                class="fa fa-envelope text-primary"></i></span>
                                        <input type="email"
                                            class="form-control br-style @error('email') is-invalid @enderror"
                                            id="email" name="email" placeholder="Masukkan email"
                                            value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Email wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4 vertical-radius">
                                    <label class="text-label form-label required" for="password">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i
                                                class="fa fa-lock text-primary"></i></span>
                                        <input type="password"
                                            class="form-control br-style @error('password') is-invalid @enderror"
                                            id="password" name="password" placeholder="Masukkan password" required>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Password wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger light">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .custom-dashed-upload {
            border: 2px dashed rgba(139, 92, 246, 0.3);
            border-radius: 16px;
            background-color: #faf9ff;
            cursor: pointer;
            transition: all 0.2s ease;
            min-height: 180px;
        }

        .custom-dashed-upload:hover {
            border-color: #8b5cf6;
            background-color: #f5f3ff;
        }

        .required::after {
            content: " *";
            color: #ef4444;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/jquery.validate-init.js') }}"></script>
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#foto_input').on('change', function() {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#foto_preview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            $('#btn_hapus_foto').on('click', function() {
                $('#foto_input').val('');
                $('#foto_preview').attr('src', "{{ asset('assets3/images/no-img-avatar.png') }}");
            });

            (function() {
                'use strict'
                var forms = document.querySelectorAll('.needs-validation')
                Array.prototype.slice.call(forms)
                    .forEach(function(form) {
                        form.addEventListener('submit', function(event) {
                            if (!form.checkValidity()) {
                                event.preventDefault()
                                event.stopPropagation()
                            }
                            form.classList.add('was-validated')
                        }, false)
                    })
            })()
        });
    </script>
    @if ($errors->any())
        <script>
            Swal.fire({
                title: "Gagal Menyimpan!",
                text: "Mohon periksa kembali form input Anda.",
                type: "error",
                confirmButtonColor: "#8b5cf6"
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Gagal Menyimpan!",
                text: "{{ session('error') }}",
                type: "error",
                confirmButtonColor: "#8b5cf6"
            });
        </script>
    @endif
@endsection
