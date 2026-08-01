@extends('internal/layouts/template')
@section('page_title', 'PERIODE')

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data Periode</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('periode.update', $periode->id_periode) }}" method="POST" enctype="multipart/form-data" class="form-valide-with-icon needs-validation" novalidate>
                                @csrf
                                @method('PUT')

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="nama_periode">Nama Periode</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-calendar text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('nama_periode') is-invalid @enderror" id="nama_periode" name="nama_periode"
                                            placeholder="Masukkan nama periode..." value="{{ old('nama_periode', $periode->nama_periode) }}" required>
                                        @error('nama_periode')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Nama periode wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="id_program_studi">Program Studi</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-graduation-cap text-primary"></i>
                                        </span>
                                        <select class="form-control default-select wide br-style @error('id_program_studi') is-invalid @enderror" id="id_program_studi" name="id_program_studi" required>
                                            <option value="" disabled>Pilih Program Studi</option>
                                            @foreach($programStudi as $prodi)
                                                <option value="{{ $prodi->id_program_studi }}" {{ old('id_program_studi', $periode->id_program_studi) == $prodi->id_program_studi ? 'selected' : '' }}>
                                                    {{ $prodi->nama_program_studi }} ({{ $prodi->jenjang }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('id_program_studi')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Program studi wajib dipilih.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="tahun_akademik">Tahun Akademik</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-book text-primary"></i>
                                        </span>
                                        <input type="text" class="form-control br-style @error('tahun_akademik') is-invalid @enderror" id="tahun_akademik" name="tahun_akademik"
                                            placeholder="Cth: 2025/2026" value="{{ old('tahun_akademik', $periode->tahun_akademik) }}" required>
                                        @error('tahun_akademik')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Tahun akademik wajib diisi.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="semester">Semester</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-list-ol text-primary"></i>
                                        </span>
                                        <select class="form-control default-select wide br-style @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                            <option value="" disabled>Pilih Semester</option>
                                            <option value="ganjil" {{ old('semester', $periode->semester) == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                                            <option value="genap" {{ old('semester', $periode->semester) == 'genap' ? 'selected' : '' }}>Genap</option>
                                        </select>
                                        @error('semester')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @else
                                            <div class="invalid-feedback">
                                                Semester wajib dipilih.
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="tanggal_mulai">Tanggal Mulai Pendaftaran</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i class="fa fa-calendar text-primary"></i>
                                            </span>
                                            <input type="date" class="form-control br-style @error('tanggal_mulai') is-invalid @enderror" id="tanggal_mulai" name="tanggal_mulai"
                                                value="{{ old('tanggal_mulai', $periode->tanggal_mulai) }}" required>
                                            @error('tanggal_mulai')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Tanggal mulai wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3 vertical-radius">
                                        <label class="text-label form-label required" for="tanggal_selesai">Tanggal Selesai Pendaftaran</label>
                                        <div class="input-group">
                                            <span class="input-group-text search_icon"> <i class="fa fa-calendar text-primary"></i>
                                            </span>
                                            <input type="date" class="form-control br-style @error('tanggal_selesai') is-invalid @enderror" id="tanggal_selesai" name="tanggal_selesai"
                                                value="{{ old('tanggal_selesai', $periode->tanggal_selesai) }}" required>
                                            @error('tanggal_selesai')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @else
                                                <div class="invalid-feedback">
                                                    Tanggal selesai wajib diisi.
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="file_tata_tertib">File Tata Tertib (PDF)</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"> <i class="fa fa-file text-primary"></i>
                                        </span>
                                        <input type="file" class="form-control br-style @error('file_tata_tertib') is-invalid @enderror" id="file_tata_tertib" name="file_tata_tertib" accept=".pdf">
                                        @error('file_tata_tertib')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- PDF Live Preview Container -->
                                    <div id="pdf-preview-container" class="mt-3 {{ $periode->file_tata_tertib ? '' : 'd-none' }}">
                                        <label class="form-label font-w600 text-black">Preview Dokumen Terpilih:</label>
                                        <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-between mb-2">
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-file-text text-primary fa-2x me-3"></i>
                                                <div>
                                                    <span id="pdf-preview-filename" class="font-w600 text-black d-block">
                                                        {{ $periode->file_tata_tertib ? basename($periode->file_tata_tertib) : '' }}
                                                    </span>
                                                    <span id="pdf-preview-filesize" class="text-muted small">Dokumen tersimpan</span>
                                                </div>
                                            </div>
                                            <a id="pdf-preview-btn" href="{{ $periode->file_tata_tertib ? asset('storage/' . $periode->file_tata_tertib) : '#' }}" target="_blank" class="btn btn-primary btn-sm light">
                                                <i class="fa fa-eye me-1"></i>Lihat File
                                            </a>
                                        </div>
                                        <div class="mt-2 border rounded" style="height: 350px; overflow: hidden;">
                                            <iframe id="pdf-preview-iframe" src="{{ $periode->file_tata_tertib ? asset('storage/' . $periode->file_tata_tertib) : '' }}" style="width:100%; height:100%; border:none;"></iframe>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="text-label form-label required">Syarat Pendaftaran</label>
                                    <div class="table-responsive mt-2">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="width: 80px;" class="text-center">Pilih</th>
                                                    <th class="text-start" style="text-align: left !important;">Nama Syarat</th>
                                                    <th class="text-start" style="text-align: left !important;">Deskripsi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($syarat as $s)
                                                    <tr>
                                                        <td class="text-center">
                                                            <div class="form-check custom-checkbox checkbox-primary d-inline-block">
                                                                <input type="checkbox" class="form-check-input" id="syarat_{{ $s->id_syarat }}" name="id_syarat[]" value="{{ $s->id_syarat }}"
                                                                    {{ (is_array(old('id_syarat')) && in_array($s->id_syarat, old('id_syarat'))) || (!is_array(old('id_syarat')) && $periode->syarat->contains($s->id_syarat)) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="syarat_{{ $s->id_syarat }}"></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-start" style="text-align: left !important;">
                                                            <label for="syarat_{{ $s->id_syarat }}" class="form-label mb-0 cursor-pointer" style="font-weight: 500;">
                                                                {{ $s->nama_syarat }}
                                                            </label>
                                                        </td>
                                                        <td class="text-start text-muted" style="text-align: left !important;">{{ $s->deskripsi ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @error('id_syarat')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary me-2">Update</button>
                                    <a href="{{ route('periode.index') }}" class="btn btn-danger light">Cancel</a>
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

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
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

        // PDF Live Preview Listener
        $('#file_tata_tertib').on('change', function() {
            const file = this.files[0];
            if (file && file.type === "application/pdf") {
                const fileURL = URL.createObjectURL(file);
                
                // Set details
                $('#pdf-preview-filename').text(file.name);
                const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                $('#pdf-preview-filesize').text(sizeInMB + ' MB');
                
                // Set preview links
                $('#pdf-preview-btn').attr('href', fileURL);
                $('#pdf-preview-iframe').attr('src', fileURL);
                
                // Show container
                $('#pdf-preview-container').removeClass('d-none');
            } else {
                // If user clears input but there is an old file, revert to showing the old file
                @if($periode->file_tata_tertib)
                    $('#pdf-preview-filename').text("{{ basename($periode->file_tata_tertib) }}");
                    $('#pdf-preview-filesize').text('Dokumen tersimpan');
                    $('#pdf-preview-btn').attr('href', "{{ asset('storage/' . $periode->file_tata_tertib) }}");
                    $('#pdf-preview-iframe').attr('src', "{{ asset('storage/' . $periode->file_tata_tertib) }}");
                    $('#pdf-preview-container').removeClass('d-none');
                @else
                    $('#pdf-preview-container').addClass('d-none');
                @endif
            }
        });
    </script>

    @if($errors->any())
        <script>
            Swal.fire("Gagal Memperbarui!", "Mohon periksa kembali form input Anda.", "error");
        </script>
    @endif
@endsection