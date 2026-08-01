@extends('eksternal.layout')
@section('page_title', 'PROFILE')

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
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('eksternal') }}" class="text-decoration-none text-muted small">
                        Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold small" aria-current="page">
                    PROFIL
                </li>
            </ol>
        </nav>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2" style="font-size: 0.85rem;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="mb-4">
                <h4 class="fw-bold mb-1 text-black">Profile</h4>
                <p class="text-muted mb-0">Kelola avatar dan data profil kamu</p>
            </div>

            <form action="{{ route('eksternal.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="profile-form-grid mb-4">
                    <label class="profile-form-label">Avatar</label>
                    <div>
                        <div class="profile-avatar-wrap">
                            <img src="{{ $penguji->foto ? asset('storage/' . $penguji->foto) : asset('assets3/images/no-img-avatar.png') }}"
                                alt="Avatar" class="profile-avatar" id="fotoPreview">
                            <label for="fotoInput" class="profile-avatar-edit" title="Ubah Foto">
                                <i class="bi bi-pencil-fill"></i>
                            </label>
                            <input type="file" name="foto" id="fotoInput" class="d-none"
                                accept="image/jpeg,image/png,image/jpg">
                        </div>
                    </div>
                </div>

                <div class="profile-form-grid">
                    <label for="email" class="profile-form-label">Email</label>
                    <div>
                        <input type="email" id="email" class="form-control profile-input-muted"
                            value="{{ $penguji->email }}" readonly>
                    </div>

                    <label for="name" class="profile-form-label">Nama Lengkap</label>
                    <div>
                        <input type="text" id="name" class="form-control profile-input-muted"
                            value="{{ $penguji->nama_penguji_eksternal }}" readonly>
                    </div>

                    <label for="instansi" class="profile-form-label">Instansi</label>
                    <div>
                        <input type="text" id="instansi" class="form-control profile-input-muted"
                            value="{{ $penguji->instansi }}" readonly>
                    </div>

                    <label for="no_hp" class="profile-form-label">Nomor Telepon / WhatsApp</label>
                    <div>
                        <input type="text" name="no_hp" id="no_hp" class="form-control"
                            placeholder="Masukkan nomor telepon atau WhatsApp"
                            value="{{ old('no_hp', $penguji->no_hp ?? '') }}">
                    </div>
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
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
