@extends('internal/layouts/template')
@section('page_title', 'ALAT')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data Alat</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('alat.update', $alat->id_alat) }}" method="POST" class="form-valide-with-icon needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label" for="kode_alat">Kode Alat</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-barcode text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('kode_alat') is-invalid @enderror" id="kode_alat" name="kode_alat"
                                            placeholder="Masukkan kode alat (opsional)..." value="{{ old('kode_alat', $alat->kode_alat) }}">
                                        @error('kode_alat')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_alat">Nama Alat</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-wrench text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('nama_alat') is-invalid @enderror" id="nama_alat" name="nama_alat"
                                            placeholder="Masukkan nama alat..." value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                                        @error('nama_alat')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Nama alat wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="jenis_alat">Jenis Alat</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-info-circle text-primary"></i>
                                        </span>
                                        <select class="form-control default-select wide br-style @error('jenis_alat') is-invalid @enderror" id="jenis_alat" name="jenis_alat" required>
                                            <option value="" disabled>Pilih Jenis Alat</option>
                                            <option value="habis_pakai" {{ old('jenis_alat', $alat->jenis_alat) == 'habis_pakai' ? 'selected' : '' }}>Habis Pakai</option>
                                            <option value="non_habis_pakai" {{ old('jenis_alat', $alat->jenis_alat) == 'non_habis_pakai' ? 'selected' : '' }}>Non-Habis Pakai</option>
                                        </select>
                                        @error('jenis_alat')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Jenis alat wajib dipilih.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="satuan">Satuan</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-cube text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('satuan') is-invalid @enderror" id="satuan" name="satuan"
                                            placeholder="Masukkan satuan alat (Cth: Pcs, Unit, Lembar, dll)..." value="{{ old('satuan', $alat->satuan) }}" required>
                                        @error('satuan')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Satuan wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label" for="deskripsi">Deskripsi</label>
                                    <div class="input-group transparent-append">
                                        <span class="input-group-text search_icon"> <i class="fa fa-align-left text-primary"></i>
                                        </span>
                                        <textarea class="form-control br-style @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi"
                                            placeholder="Masukkan deskripsi alat (opsional)..." rows="4">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary me-2">Update</button>
                                    <a href="{{ route('alat.index') }}" class="btn btn-danger light">Cancel</a>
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
