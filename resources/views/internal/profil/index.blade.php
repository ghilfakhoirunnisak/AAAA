@extends('internal/layouts/template')
@section('page_title', 'PROFIL SAYA')

@section('styles')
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

        .profile-form-grid .form-control {
            min-height: 46px;
            border-radius: 8px;
            border-color: #e2e8f0;
            color: #1e293b;
        }

        .profile-form-grid .profile-input-muted {
            background-color: #f1f5f9;
            border-color: #f1f5f9;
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
        @if (session('success'))
            <div class="alert alert-success py-2" style="font-size: 0.85rem;">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                <i class="fa fa-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h4 class="fw-bold mb-1 text-black">Profile</h4>
                            <p class="text-muted mb-0">Kelola avatar dan data profil kamu</p>
                        </div>

                        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="profile-form-grid mb-4">
                                <label class="profile-form-label">Avatar</label>
                                <div>
                                    <div class="profile-avatar-wrap">
                                        <img src="{{ $profile && $profile->foto ? asset('storage/' . $profile->foto) : asset('assets3/images/no-img-avatar.png') }}"
                                            alt="Avatar" class="profile-avatar" id="fotoPreview">
                                        @if ($profile)
                                            <label for="fotoInput" class="profile-avatar-edit" title="Ubah Foto">
                                                <i class="fa fa-pencil"></i>
                                            </label>
                                            <input type="file" name="foto" id="fotoInput" class="d-none"
                                                accept="image/jpeg,image/png,image/jpg">
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="profile-form-grid">
                                <label for="email" class="profile-form-label">Email</label>
                                <div>
                                    <input type="email" id="email" class="form-control profile-input-muted"
                                        value="{{ $user->email }}" readonly>
                                </div>

                                <label for="name" class="profile-form-label">Nama Lengkap</label>
                                <div>
                                    <input type="text" name="name" id="name" class="form-control profile-input-muted"
                                        value="{{ $user->name }}" readonly>
                                </div>

                                @if ($profileType === 'mahasiswa')
                                    <label for="nim" class="profile-form-label">NIM</label>
                                    <div>
                                        <input type="text" id="nim" class="form-control profile-input-muted"
                                            value="{{ $profile->nim ?? '-' }}" readonly>
                                    </div>

                                    <label for="prodi" class="profile-form-label">Program Studi</label>
                                    <div>
                                        <input type="text" id="prodi" class="form-control profile-input-muted"
                                            value="{{ $profile->programStudi->nama_program_studi ?? '-' }}" readonly>
                                    </div>

                                    <label for="no_hp" class="profile-form-label">Nomor Telepon / WhatsApp</label>
                                    <div>
                                        <input type="text" name="no_hp" id="no_hp" class="form-control"
                                            placeholder="Masukkan nomor telepon atau WhatsApp"
                                            value="{{ old('no_hp', $profile->no_hp ?? '') }}">
                                    </div>
                                @elseif ($profileType === 'dosen')
                                    <label for="nidn" class="profile-form-label">NIDN</label>
                                    <div>
                                        <input type="text" id="nidn" class="form-control profile-input-muted"
                                            value="{{ $profile->nidn ?? '-' }}" readonly>
                                    </div>

                                    <label for="no_hp" class="profile-form-label">Nomor Telepon / WhatsApp</label>
                                    <div>
                                        <input type="text" name="no_hp" id="no_hp" class="form-control"
                                            placeholder="Masukkan nomor telepon atau WhatsApp"
                                            value="{{ old('no_hp', $profile->no_hp ?? '') }}">
                                    </div>
                                @else
                                    <label for="no_hp" class="profile-form-label">Nomor Telepon / WhatsApp</label>
                                    <div>
                                        <input type="text" class="form-control profile-input-muted" value="-"
                                            disabled>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-end mt-4">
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
@endsection
