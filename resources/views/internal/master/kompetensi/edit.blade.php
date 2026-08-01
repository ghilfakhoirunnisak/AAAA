@extends('internal/layouts/template')
@section('page_title', 'KOMPETENSI')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data Kompetensi</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('kompetensi.update', $kompetensi->id_kompetensi) }}" method="POST" class="form-valide-with-icon needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_kompetensi">Nama Kompetensi</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-certificate text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('nama_kompetensi') is-invalid @enderror" id="nama_kompetensi" name="nama_kompetensi"
                                            placeholder="Masukkan nama kompetensi..." value="{{ old('nama_kompetensi', $kompetensi->nama_kompetensi) }}" required>
                                        @error('nama_kompetensi')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Nama kompetensi wajib diisi.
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
                                            placeholder="Masukkan deskripsi kompetensi (opsional)..." rows="4">{{ old('deskripsi', $kompetensi->deskripsi) }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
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
                                            <option value="aktif" {{ old('status', $kompetensi->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status', $kompetensi->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                                    <a href="{{ route('kompetensi.index') }}" class="btn btn-danger light">Cancel</a>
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
