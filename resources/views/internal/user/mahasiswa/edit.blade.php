@extends('internal/layouts/template')
@section('page_title', 'MAHASISWA')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .profile-form-grid {
            display: grid;
            grid-template-columns: 200px minmax(0, 1fr);
            gap: 20px 28px;
            align-items: center;
        }

        .profile-form-label {
            margin: 0;
            font-weight: 600;
            color: #1e293b;
            font-size: 14px;
        }

        .profile-form-grid .form-control,
        .profile-form-grid .form-select {
            min-height: 46px;
            border-radius: 8px;
            border-color: #e2e8f0;
            color: #1e293b;
        }

        .profile-avatar-wrap {
            position: relative;
            width: 110px;
            height: 110px;
        }

        .profile-avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f0f4fd;
        }

        .profile-avatar-edit {
            position: absolute;
            right: -2px;
            bottom: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background-color: #0b57d0;
            border: 3px solid #fff;
            cursor: pointer;
            font-size: 12px;
        }

        @media (max-width: 767.98px) {
            .profile-form-grid {
                grid-template-columns: 1fr;
                gap: 6px 0;
            }

            .profile-form-label {
                margin-top: 10px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h4 class="fw-bold mb-1 text-black">Edit Data Mahasiswa</h4>
                            <p class="text-muted mb-0">Kelola foto dan data mahasiswa</p>
                        </div>

                        <form action="{{ route('mahasiswa.update', $mahasiswa->id_mahasiswa) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="profile-form-grid mb-4">
                                <label class="profile-form-label">Foto</label>
                                <div>
                                    <div class="profile-avatar-wrap">
                                        <img src="{{ $mahasiswa->foto ? asset('storage/' . $mahasiswa->foto) : asset('assets3/images/no-img-avatar.png') }}"
                                            alt="Foto Mahasiswa" class="profile-avatar" id="fotoPreview">
                                        <label for="fotoInput" class="profile-avatar-edit" title="Ubah Foto">
                                            <i class="fa fa-pencil"></i>
                                        </label>
                                        <input type="file" name="foto" id="fotoInput" class="d-none"
                                            accept="image/jpeg,image/png,image/jpg">
                                    </div>
                                    @error('foto')
                                        <div class="text-danger mt-2" style="font-size: 12.5px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="profile-form-grid">
                                <label for="nama_mahasiswa" class="profile-form-label">Nama Lengkap</label>
                                <div>
                                    <input type="text" name="nama_mahasiswa" id="nama_mahasiswa"
                                        class="form-control @error('nama_mahasiswa') is-invalid @enderror"
                                        value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}">
                                    @error('nama_mahasiswa')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <label for="nim" class="profile-form-label">NIM</label>
                                <div>
                                    <input type="text" name="nim" id="nim"
                                        class="form-control @error('nim') is-invalid @enderror"
                                        value="{{ old('nim', $mahasiswa->nim) }}">
                                    @error('nim')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <label for="id_program_studi" class="profile-form-label">Program Studi</label>
                                <div>
                                    <select name="id_program_studi" id="id_program_studi"
                                        class="form-select @error('id_program_studi') is-invalid @enderror">
                                        <option value="">-- Pilih Program Studi --</option>
                                        @foreach ($prodi as $p)
                                            <option value="{{ $p->id_program_studi }}"
                                                {{ old('id_program_studi', $mahasiswa->id_program_studi) == $p->id_program_studi ? 'selected' : '' }}>
                                                {{ $p->nama_program_studi }} ({{ $p->jenjang }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_program_studi')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <label for="email" class="profile-form-label">Email</label>
                                <div>
                                    <input type="email" name="email" id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $mahasiswa->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <label for="no_hp" class="profile-form-label">Nomor Telepon / WhatsApp</label>
                                <div>
                                    <input type="text" name="no_hp" id="no_hp"
                                        class="form-control @error('no_hp') is-invalid @enderror"
                                        value="{{ old('no_hp', $mahasiswa->no_hp) }}">
                                    @error('no_hp')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <label for="password" class="profile-form-label">Password Baru</label>
                                <div>
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Kosongkan jika tidak ingin mengubah password">
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4" style="gap: 8px;">
                                <a href="{{ route('mahasiswa.index') }}" class="btn btn-light text-black"
                                    style="border: 1px solid #cbd5e1; font-weight: 600;">Batal</a>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm"
                                    style="background-color: #0b57d0; border-color: #0b57d0;">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            var fotoInput = document.getElementById('fotoInput');
            var fotoPreview = document.getElementById('fotoPreview');
            if (fotoInput && fotoPreview) {
                fotoInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            fotoPreview.src = e.target.result;
                        };
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
        });
    </script>

    @if ($errors->any())
        <script>
            Swal.fire({
                title: "Gagal Menyimpan!",
                text: "Mohon periksa kembali form input Anda.",
                type: "error",
                confirmButtonColor: "#0b57d0"
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Gagal Menyimpan!",
                text: "{{ session('error') }}",
                type: "error",
                confirmButtonColor: "#0b57d0"
            });
        </script>
    @endif
@endsection
