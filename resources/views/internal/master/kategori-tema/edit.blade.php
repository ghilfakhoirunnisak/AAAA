@extends('internal/layouts/template')
@section('page_title', 'KATEGORI TEMA')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data Kategori Tema</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('kategori-tema.update', $kategoriTema->id_kategori_tema) }}" method="POST" class="form-valide-with-icon needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_kategori_tema">Nama Kategori Tema</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-tags text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('nama_kategori_tema') is-invalid @enderror" id="nama_kategori_tema" name="nama_kategori_tema"
                                            placeholder="Masukkan nama kategori tema..." value="{{ old('nama_kategori_tema', $kategoriTema->nama_kategori_tema) }}" required>
                                        @error('nama_kategori_tema')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Nama kategori tema wajib diisi.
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
                                            placeholder="Masukkan deskripsi kategori tema (opsional)..." rows="4">{{ old('deskripsi', $kategoriTema->deskripsi) }}</textarea>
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
                                            <option value="aktif" {{ old('status', $kategoriTema->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status', $kategoriTema->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                                    <a href="{{ route('kategori-tema.index') }}" class="btn btn-danger light">Cancel</a>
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
