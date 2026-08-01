<!-- Tampilan Form Registrasi (Hidden by Default using Bootstrap d-none) -->
<div class="row justify-content-center d-none" id="form-view">
    <div class="col-12">
        <form id="pendaftaranForm" action="{{ route('pendaftaran.store') }}" method="POST"
            enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            <input type="hidden" name="id_periode" id="id_periode_input" value="">
            <input type="hidden" name="id_mahasiswa" value="{{ Auth::user()->mahasiswa->id_mahasiswa ?? '' }}">

            <div class="card shadow-sm border-0" style="border-radius: 16px; background-color: #ffffff;">
                <div class="card-header border-bottom-0 pb-0">
                    <h4 class="card-title text-black font-weight-bold" style="font-size: 16px;">Form Pendaftaran Ujian OSCE</h4>
                </div>

                <div class="card-body">
                    {{-- Identitas Mahasiswa --}}
                    <div class="p-3 p-md-4 border mb-4 bg-white" style="border-radius: 12px; border-color: #e2e8f0 !important;">
                        <h5 class="text-black font-weight-bold mb-3" style="font-size: 14px;">Identitas Mahasiswa</h5>
                        
                        <div class="alert alert-danger d-flex align-items-center mb-4 border-0" 
                             style="background-color: #fef2f2; color: #ef4444; border-radius: 12px; padding: 12px 16px;">
                            <span class="d-inline-flex align-items-center justify-content-center me-3 text-white" 
                                  style="width: 20px; height: 20px; background-color: #ef4444; border-radius: 50%; font-size: 10px;">
                                <i class="fa fa-info"></i>
                            </span>
                            <span style="font-size: 12px; font-weight: 500;">Wajib upload foto profil Anda.</span>
                        </div>

                        <div class="row align-items-start">
                            <div class="col-md-3 col-12 text-center text-md-start mb-4 mb-md-0">
                                <label class="form-label text-black font-weight-bold d-block text-start mb-2" style="font-size: 12px;">
                                    Foto Mahasiswa <span class="text-danger">*</span>
                                </label>
                                
                                <div class="position-relative mb-3" 
                                     style="width: 140px; height: 165px; border-radius: 12px; border: 2px dashed rgba(11, 87, 208, 0.4); background-color: #f0f4fd !important; padding: 4px; margin-left: 0;">
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center overflow-hidden" style="border-radius: 10px;">
                                        @if(Auth::user()->mahasiswa && Auth::user()->mahasiswa->foto)
                                            <img src="{{ asset('storage/' . Auth::user()->mahasiswa->foto) }}" id="foto-preview" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="text-center text-muted" id="foto-placeholder">
                                                <i class="fa fa-user" style="font-size: 56px; color: #cbd5e1;"></i>
                                            </div>
                                            <img src="" id="foto-preview" class="d-none" style="width: 100%; height: 100%; object-fit: cover;">
                                        @endif
                                    </div>
                                    
                                    <button type="button" class="position-absolute d-flex align-items-center justify-content-center text-white border-0" id="btn-trigger-foto"
                                            style="width: 32px; height: 32px; border-radius: 50%; background-color: #0b57d0; bottom: -8px; right: -8px; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 10;">
                                        <i class="fa fa-camera" style="font-size: 12px;"></i>
                                    </button>
                                    <input type="file" name="foto" id="foto-input" class="d-none" accept="image/*">
                                </div>
                                
                                <div class="text-start mt-2 text-muted" style="font-size: 10.5px; line-height: 1.4;">
                                    <span class="d-block">Format JPG/PNG, maks. 2MB</span>
                                </div>
                            </div>

                            <div class="col-md-9 col-12">
                                @php
                                    $m = Auth::user()->mahasiswa;
                                @endphp
                                
                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-3 col-form-label text-black font-weight-bold mb-0" style="font-size: 13px;">NIM</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control bg-light text-muted border-0" value="{{ $m->nim ?? '-' }}" readonly style="border-radius: 8px; font-size: 13px;">
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-3 col-form-label text-black font-weight-bold mb-0" style="font-size: 13px;">Nama Lengkap</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="student-nama-input" class="form-control bg-light text-muted border-0" value="{{ $m->nama_mahasiswa ?? '-' }}" readonly style="border-radius: 8px; font-size: 13px;">
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-3 col-form-label text-black font-weight-bold mb-0" style="font-size: 13px;">Program Studi</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="student-prodi-input" class="form-control bg-light text-muted border-0" value="{{ $m->programStudi->nama_program_studi ?? '-' }}" readonly style="border-radius: 8px; font-size: 13px;">
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-3 col-form-label text-black font-weight-bold mb-0" style="font-size: 13px;">Email</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control bg-light text-muted border-0" value="{{ $m->email ?? (Auth::user()->email ?? '-') }}" readonly style="border-radius: 8px; font-size: 13px;">
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <label class="col-sm-3 col-form-label text-black font-weight-bold mb-0" style="font-size: 13px;">No. Telepon</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control bg-light text-muted border-0" value="{{ $m->no_hp ?? '-' }}" readonly style="border-radius: 8px; font-size: 13px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Berkas Pendaftaran -->
                    <div class="p-3 p-md-4 border mb-4 bg-white" style="border-radius: 12px; border-color: #e2e8f0 !important;">
                        <h5 class="text-black font-weight-bold mb-3" style="font-size: 14px;">Berkas Pendaftaran</h5>
                        <div class="alert alert-primary d-flex align-items-center mb-4 border-0"
                            style="background-color: #f5f3ff; color: #8b5cf6; border-radius: 12px; padding: 12px 16px;">
                            <span class="d-inline-flex align-items-center justify-content-center me-3 text-white"
                                style="width: 20px; height: 20px; background-color: #8b5cf6; border-radius: 50%; font-size: 10px;">
                                <i class="fa fa-info"></i>
                            </span>
                            <span style="font-size: 12px; font-weight: 500;">Pastikan semua berkas sesuai ketentuan. File yang diunggah harus jelas dan dapat dibaca.</span>
                        </div>
                        
                        <!-- Dynamic requirements container -->
                        <div id="syarat-upload-container" class="mt-3">
                            <!-- Injected via JS -->
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="p-3 border mb-4 bg-white" style="border-radius: 12px; border-color: #e2e8f0 !important;">
                        <div class="form-check custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="setuju_tata_tertib" name="setuju_tata_tertib" value="1" required>
                            <label class="form-check-label text-black font-weight-bold" style="font-size: 12.5px; cursor: pointer; padding-left: 5px;" for="setuju_tata_tertib">
                                Saya menyatakan menyetujui seluruh <a id="tata-tertib-link" href="{{ asset('assets/documents/tata_tertib_osce.pdf') }}" target="_blank" class="text-primary text-decoration-underline" onclick="event.stopPropagation();">tata tertib ujian OSCE</a> dan menjamin keaslian berkas yang saya unggah.
                            </label>
                            <div class="invalid-feedback text-danger mt-1">Anda harus menyetujui persyaratan ini sebelum mengirim pendaftaran.</div>
                        </div>
                    </div>

                    <!-- Submit and Back Actions -->
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                        <button type="button" id="btn-back-card" class="btn btn-danger light btn-sm">Cancel</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
