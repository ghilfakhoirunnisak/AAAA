@extends('internal/layouts/template')
@section('page_title', 'KARYAWAN')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data"
            class="needs-validation form-valide-with-icon" novalidate>
            @csrf

            <div class="row">
                <div class="col-xl-4 col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Foto Karyawan</h4>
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
                                <span class="text-black font-weight-bold mb-1" style="font-size: 14px;">Upload foto karyawan</span>
                                <span class="text-muted" style="font-size: 11px;">Format JPG, PNG. Maksimal 2MB.</span>

                                <button type="button" class="btn btn-outline-primary mt-3 btn-sm"
                                    onclick="event.stopPropagation(); document.getElementById('foto_input').click();">
                                    <i class="fa fa-upload me-2"></i> Pilih Foto
                                </button>
                                <input type="file" name="foto" id="foto_input" class="d-none"
                                    accept="image/png, image/jpeg, image/jpg">
                            </div>

                            <div class="d-flex flex-column align-items-center text-center mt-4">
                                <h6 class="text-black font-weight-bold mb-3 align-self-start" style="font-size: 13.5px;">Preview Foto</h6>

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
                            <h4 class="card-title">Tambah Data Karyawan</h4>
                        </div>
                        <div class="card-body">
                            <div class="basic-form">

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nik">NIK</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon" style="background-color: #f8fafc !important;"><i class="fa fa-id-card" style="color: #8b5cf6 !important;"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('nik') is-invalid @enderror" id="nik"
                                            name="nik" placeholder="Masukkan NIK" value="{{ old('nik') }}" required>
                                        @error('nik')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">NIK wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_karyawan">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon" style="background-color: #f8fafc !important;"><i class="fa fa-user" style="color: #8b5cf6 !important;"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('nama_karyawan') is-invalid @enderror"
                                            id="nama_karyawan" name="nama_karyawan" placeholder="Masukkan nama lengkap"
                                            value="{{ old('nama_karyawan') }}" required>
                                        @error('nama_karyawan')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="no_hp">No. Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon" style="background-color: #f8fafc !important;"><i class="fa fa-phone" style="color: #8b5cf6 !important;"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('no_hp') is-invalid @enderror" id="no_hp"
                                            name="no_hp" placeholder="Masukkan nomor telepon" value="{{ old('no_hp') }}" required>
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
                                        <span class="input-group-text search_icon" style="background-color: #f8fafc !important;"><i class="fa fa-envelope" style="color: #8b5cf6 !important;"></i></span>
                                        <input type="email"
                                            class="form-control br-style @error('email') is-invalid @enderror" id="email"
                                            name="email" placeholder="Masukkan alamat email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Email wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4 vertical-radius">
                                    <label class="text-label form-label required" for="password">Password Akun</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon" style="background-color: #f8fafc !important;"><i class="fa fa-lock" style="color: #8b5cf6 !important;"></i></span>
                                        <input type="password"
                                            class="form-control br-style @error('password') is-invalid @enderror"
                                            id="password" name="password" placeholder="Masukkan password untuk login" required>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Password wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('karyawan.index') }}" class="btn btn-danger light btn-sm">Batal</a>
                                    <button type="submit" class="btn btn-primary btn-sm" style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important;">Simpan</button>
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
    <style>
        .custom-dashed-upload {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        .custom-dashed-upload:hover {
            border-color: #8b5cf6;
            background-color: #f8fafc;
        }

        .required::after {
            content: " *";
            color: #ef4444;
            font-weight: bold;
        }

        .input-group-text {
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            border-right: none !important;
        }

        .br-style {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            border-left: none !important;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // HTML5 Validation Bootstrap
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Live Preview Foto Upload
        document.getElementById('foto_input').addEventListener('change', function(e) {
            var reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('foto_preview').src = event.target.result;
            }
            if (e.target.files[0]) {
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Hapus Foto Preview
        document.getElementById('btn_hapus_foto').addEventListener('click', function() {
            document.getElementById('foto_input').value = "";
            document.getElementById('foto_preview').src = "{{ asset('assets3/images/no-profile.jpg') }}";
        });
    </script>
@endsection
