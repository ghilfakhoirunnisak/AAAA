{{-- Welcome card shown to every role on the dashboard. --}}
<div class="row">
    <div class="col-12">
        <div class="card border"
            style="background-color: #f0f4fd !important; border-radius: 12px; border: 1px solid rgba(11, 87, 208, 0.15) !important; box-shadow: 0 4px 20px 0 rgba(11, 87, 208, 0.02);">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8 col-lg-8 mb-3 mb-md-0">
                        <h3 class="text-black font-w700 mb-2" style="font-size: 20px;">
                            Selamat Datang, {{ Auth::user()->name }}! 👋
                        </h3>
                        <p class="text-secondary mb-0"
                            style="font-size: 13px; line-height: 1.6; font-weight: 400; color: #556080 !important; max-width: 650px;">
                            Selamat datang di sistem E-OSCE Universitas Nurul Jadid. Gunakan menu di samping untuk
                            mengelola dan memantau seluruh proses pelaksanaan ujian OSCE sesuai dengan peran Anda.
                        </p>
                    </div>
                    <div class="col-md-4 col-lg-4 text-end d-none d-md-block">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                            style="width: 100px; height: 100px; background-color: rgba(11, 87, 208, 0.1);">
                            <i class="fa fa-user-md" style="font-size: 42px; color: #0b57d0;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
