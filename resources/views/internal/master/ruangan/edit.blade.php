@extends('internal/layouts/template')
@section('page_title', 'RUANGAN UJIAN')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data Ruangan Ujian</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('ruangan.update', $ruangan->id_ruangan) }}" method="POST" class="form-valide-with-icon needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_ruangan">Nama Ruangan</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-home text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('nama_ruangan') is-invalid @enderror" id="nama_ruangan" name="nama_ruangan"
                                            placeholder="Masukkan nama ruangan..." value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
                                        @error('nama_ruangan')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Nama ruangan wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="lokasi">Lokasi Ruangan</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-map-marker text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi"
                                            placeholder="Masukkan lokasi ruangan (Cth: Lab Keperawatan Gd. A)..." value="{{ old('lokasi', $ruangan->lokasi) }}" required>
                                        @error('lokasi')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Lokasi ruangan wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="kapasitas">Kapasitas Peserta</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-users text-primary"></i>
                                        </span>
                                        <input type="number" class="form-control br-style @error('kapasitas') is-invalid @enderror" id="kapasitas" name="kapasitas"
                                            placeholder="Masukkan kapasitas peserta..." value="{{ old('kapasitas', $ruangan->kapasitas) }}" min="0" required>
                                        @error('kapasitas')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Kapasitas wajib diisi (minimal 0).
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="status">Status</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-info-circle text-primary"></i>
                                        </span>
                                        <select class="form-control default-select wide br-style @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="" disabled>Pilih Status</option>
                                            <option value="aktif" {{ old('status', $ruangan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status', $ruangan->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Status wajib dipilih.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary me-2">Update</button>
                                    <a href="{{ route('ruangan.index') }}" class="btn btn-danger light">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/jquery.validate-init.js') }}"></script>
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>

    <script>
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
    </script>

    @if($errors->any())
        <script>
            Swal.fire("Gagal Memperbarui!", "Mohon periksa kembali form input Anda.", "error");
        </script>
    @endif
@endsection