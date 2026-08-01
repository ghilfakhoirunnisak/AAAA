@extends('internal/layouts/template')
@section('page_title', 'SESI UJIAN')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data Sesi Ujian</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('sesi.update', $sesi->id_sesi) }}" method="POST" class="form-valide-with-icon needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_sesi">Nama Sesi</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-tag text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('nama_sesi') is-invalid @enderror" id="nama_sesi" name="nama_sesi"
                                            placeholder="Cth: Sesi I, Sesi II..." value="{{ old('nama_sesi', $sesi->nama_sesi) }}" required>
                                        @error('nama_sesi')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Nama sesi wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="waktu_mulai">Waktu Mulai</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-clock text-primary"></i>
                                        </span>
                                        <input type="time" class="form-control br-style @error('waktu_mulai') is-invalid @enderror" id="waktu_mulai" name="waktu_mulai"
                                            value="{{ old('waktu_mulai', \Carbon\Carbon::parse($sesi->waktu_mulai)->format('H:i')) }}" required>
                                        @error('waktu_mulai')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Waktu mulai wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="waktu_selesai">Waktu Selesai</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-clock text-primary"></i>
                                        </span>
                                        <input type="time" class="form-control br-style @error('waktu_selesai') is-invalid @enderror" id="waktu_selesai" name="waktu_selesai"
                                            value="{{ old('waktu_selesai', \Carbon\Carbon::parse($sesi->waktu_selesai)->format('H:i')) }}" required>
                                        @error('waktu_selesai')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Waktu selesai wajib diisi.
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
                                            <option value="aktif" {{ old('status', $sesi->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status', $sesi->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                                    <a href="{{ route('sesi.index') }}" class="btn btn-danger light">Cancel</a>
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