@php
    $isMasterActive = request()->routeIs(
        'prodi.*',
        'periode.*',
        'syarat.*',
        'sesi.*',
        'ruangan.*',
        'kompetensi.*',
        'alat.*',
        'kategori-tema.*',
    );
    $isJadwalActive = request()->is('jadwal-ujian*') || request()->routeIs('jadwal.*', 'jadwal-mahasiswa.*', 'jadwal-penguji.*');
    $isNilaiActive = request()->routeIs('nilai.*', 'presensi.*', 'nilai-mahasiswa.*');
    $isVerifikasiActive = request()->is('verifikasi-berkas*') || request()->routeIs('verifikasi.*');
    $isPenggunaActive = request()->routeIs('dosen.*', 'karyawan.*', 'mahasiswa.*', 'penguji-eksternal.*', 'dekan-kaprodi.*', 'petugas-lab.*');
@endphp

<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">
            <li class="{{ request()->is('/') ? 'mm-active' : '' }}">
                <a href="{{ url('/') }}" aria-expanded="false">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">DASHBOARD</span>
                </a>
            </li>

            @canany(['dosen.view', 'karyawan.view', 'penguji-eksternal.view', 'mahasiswa.view'])
                <li class="{{ $isPenggunaActive ? 'mm-active' : '' }}">
                    <a class="has-arrow ai-icon" href="javascript:void(0);"
                        aria-expanded="{{ $isPenggunaActive ? 'true' : 'false' }}">
                        <i class="flaticon-381-user-9"></i>
                        <span class="nav-text">DATA PENGGUNA</span>
                    </a>
                    <ul aria-expanded="{{ $isPenggunaActive ? 'true' : 'false' }}"
                        class="{{ $isPenggunaActive ? 'mm-show' : '' }}">
                        @can('dekan-kaprodi.view')
                            <li class="{{ request()->routeIs('dekan-kaprodi.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('dekan-kaprodi.index') }}"
                                    class="{{ request()->routeIs('dekan-kaprodi.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Dekan & Kaprodi</a>
                            </li>
                        @endcan
                        @can('dosen.view')
                            <li class="{{ request()->routeIs('dosen.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('dosen.index') }}"
                                    class="{{ request()->routeIs('dosen.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Dosen</a>
                            </li>
                        @endcan
                        @can('petugas-lab.view')
                            <li class="{{ request()->routeIs('petugas-lab.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('petugas-lab.index') }}"
                                    class="{{ request()->routeIs('petugas-lab.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Petugas Laboratorium</a>
                            </li>
                        @endcan
                        @can('karyawan.view')
                            <li class="{{ request()->routeIs('karyawan.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('karyawan.index') }}"
                                    class="{{ request()->routeIs('karyawan.*') ? 'mm-active active font-weight-bold' : '' }}">Data Karyawan</a>
                            </li>
                        @endcan
                        @can('penguji-eksternal.view')
                            <li class="{{ request()->routeIs('penguji-eksternal.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('penguji-eksternal.index') }}"
                                    class="{{ request()->routeIs('penguji-eksternal.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Penguji Eksternal</a>
                            </li>
                        @endcan
                        @can('mahasiswa.view')
                            <li class="{{ request()->routeIs('mahasiswa.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('mahasiswa.index') }}"
                                    class="{{ request()->routeIs('mahasiswa.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Mahasiswa</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @canany(['prodi.view', 'periode.view', 'syarat.view', 'ruangan.view', 'sesi.view', 'kompetensi.view',
                'alat.view', 'kategori-tema.view'])
                <li class="{{ $isMasterActive ? 'mm-active' : '' }}">
                    <a class="has-arrow ai-icon" href="javascript:void(0);"
                        aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}">
                        <i class="flaticon-381-controls-3"></i>
                        <span class="nav-text">DATA MASTER</span>
                    </a>
                    <ul aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}"
                        class="{{ $isMasterActive ? 'mm-show' : '' }}">
                        @can('prodi.view')
                            <li class="{{ request()->routeIs('prodi.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('prodi.index') }}"
                                    class="{{ request()->routeIs('prodi.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Program Studi</a>
                            </li>
                        @endcan
                        @can('periode.view')
                            <li class="{{ request()->routeIs('periode.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('periode.index') }}"
                                    class="{{ request()->routeIs('periode.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Periode</a>
                            </li>
                        @endcan
                        @can('syarat.view')
                            <li class="{{ request()->routeIs('syarat.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('syarat.index') }}"
                                    class="{{ request()->routeIs('syarat.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Syarat Pendaftaran</a>
                            </li>
                        @endcan
                        @can('ruangan.view')
                            <li class="{{ request()->routeIs('ruangan.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('ruangan.index') }}"
                                    class="{{ request()->routeIs('ruangan.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Ruangan Ujian</a>
                            </li>
                        @endcan
                        @can('sesi.view')
                            <li class="{{ request()->routeIs('sesi.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('sesi.index') }}"
                                    class="{{ request()->routeIs('sesi.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Sesi Ujian</a>
                            </li>
                        @endcan
                        @can('alat.view')
                            <li class="{{ request()->routeIs('alat.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('alat.index') }}"
                                    class="{{ request()->routeIs('alat.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Alat</a>
                            </li>
                        @endcan
                        @can('kompetensi.view')
                            <li class="{{ request()->routeIs('kompetensi.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('kompetensi.index') }}"
                                    class="{{ request()->routeIs('kompetensi.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Kompetensi Ujian</a>
                            </li>
                        @endcan
                        @can('kategori-tema.view')
                            <li class="{{ request()->routeIs('kategori-tema.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('kategori-tema.index') }}"
                                    class="{{ request()->routeIs('kategori-tema.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Kategori Tema</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('soal.view')
                <li class="{{ request()->routeIs('soal.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('soal.index') }}"
                        class="{{ request()->routeIs('soal.*') ? 'active font-weight-bold' : '' }}">
                        <i class="flaticon-381-notepad"></i>
                        <span class="nav-text">DATA SOAL UJIAN</span>
                    </a>
                </li>
            @endcan

            @can('pendaftaran.view')
                <li class="{{ request()->routeIs('pendaftaran.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('pendaftaran.index') }}"
                        class="{{ request()->routeIs('pendaftaran.*') ? 'active font-weight-bold' : '' }}">
                        <i class="flaticon-381-user"></i>
                        <span class="nav-text">PENDAFTARAN</span>
                    </a>
                </li>
            @endcan

            @canany(['verifikasi.view', 'verifikasi.history'])
                <li class="{{ $isVerifikasiActive ? 'mm-active' : '' }}">
                    <a class="has-arrow ai-icon" href="javascript:void(0);"
                        aria-expanded="{{ $isVerifikasiActive ? 'true' : 'false' }}">
                        <i class="flaticon-381-id-card"></i>
                        <span class="nav-text">VERIFIKASI</span>
                    </a>
                    <ul aria-expanded="{{ $isVerifikasiActive ? 'true' : 'false' }}"
                        class="{{ $isVerifikasiActive ? 'mm-show' : '' }}">
                        @can('verifikasi.view')
                            <li
                                class="{{ request()->routeIs('verifikasi.index', 'verifikasi.show', 'verifikasi.create', 'verifikasi.edit') ? 'mm-active' : '' }}">
                                <a href="{{ route('verifikasi.index') }}"
                                    class="{{ request()->routeIs('verifikasi.index', 'verifikasi.show', 'verifikasi.create', 'verifikasi.edit') ? 'mm-active active font-weight-bold' : '' }}">Verifikasi
                                    Pendaftaran</a>
                            </li>
                        @endcan
                        @can('verifikasi.history')
                            <li class="{{ request()->routeIs('verifikasi.riwayat') ? 'mm-active' : '' }}">
                                <a href="{{ route('verifikasi.riwayat') }}"
                                    class="{{ request()->routeIs('verifikasi.riwayat') ? 'mm-active active font-weight-bold' : '' }}">Riwayat
                                    Pendaftaran</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('peserta.view')
                <li class="{{ request()->routeIs('peserta.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('peserta.index') }}"
                        class="{{ request()->routeIs('peserta.*') ? 'active font-weight-bold' : '' }}">
                        <i class="flaticon-381-user-9"></i>
                        <span class="nav-text">PESERTA UJIAN</span>
                    </a>
                </li>
            @endcan

            @canany(['jadwal.view', 'jadwal-mahasiswa.view', 'jadwal-penguji.view'])
                <li class="{{ $isJadwalActive ? 'mm-active' : '' }}">
                    <a class="has-arrow ai-icon" href="javascript:void(0);"
                        aria-expanded="{{ $isJadwalActive ? 'true' : 'false' }}">
                        <i class="flaticon-381-calendar"></i>
                        <span class="nav-text">JADWAL UJIAN</span>
                    </a>
                    <ul aria-expanded="{{ $isJadwalActive ? 'true' : 'false' }}"
                        class="{{ $isJadwalActive ? 'mm-show' : '' }}">
                        @can('jadwal.view')
                            <li class="{{ request()->routeIs('jadwal.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('jadwal.index') }}"
                                    class="{{ request()->routeIs('jadwal.*') ? 'mm-active active font-weight-bold' : '' }}">Plotting
                                    Jadwal Ujian</a>
                            </li>
                        @endcan
                        @can('jadwal-mahasiswa.view')
                            <li class="{{ request()->routeIs('jadwal-mahasiswa.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('jadwal-mahasiswa.index') }}"
                                    class="{{ request()->routeIs('jadwal-mahasiswa.*') ? 'mm-active active font-weight-bold' : '' }}">Jadwal
                                    Mahasiswa</a>
                            </li>
                        @endcan
                        @can('jadwal-penguji.view')
                            <li class="{{ request()->routeIs('jadwal-penguji.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('jadwal-penguji.index') }}"
                                    class="{{ request()->routeIs('jadwal-penguji.*') ? 'mm-active active font-weight-bold' : '' }}">Jadwal Penguji</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('penilaian.view')
                <li class="{{ request()->routeIs('penilaian.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('penilaian.index') }}"
                        class="{{ request()->routeIs('penilaian.*') ? 'active font-weight-bold' : '' }}">
                        <i class="flaticon-381-layer-1"></i>
                        <span class="nav-text">PENILAIAN</span>
                    </a>
                </li>
            @endcan

            @canany(['presensi.view', 'nilai.view', 'nilai-mahasiswa.view'])
                <li class="{{ $isNilaiActive ? 'mm-active' : '' }}">
                    <a class="has-arrow ai-icon" href="javascript:void(0);"
                        aria-expanded="{{ $isNilaiActive ? 'true' : 'false' }}">
                        <i class="flaticon-381-network"></i>
                        <span class="nav-text">NILAI UJIAN</span>
                    </a>
                    <ul aria-expanded="{{ $isNilaiActive ? 'true' : 'false' }}"
                        class="{{ $isNilaiActive ? 'mm-show' : '' }}">
                        @can('presensi.view')
                            <li class="{{ request()->routeIs('presensi.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('presensi.index') }}"
                                    class="{{ request()->routeIs('presensi.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Presensi</a>
                            </li>
                        @endcan
                        @can('nilai.view')
                            <li class="{{ request()->routeIs('nilai.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('nilai.index') }}"
                                    class="{{ request()->routeIs('nilai.*') ? 'mm-active active font-weight-bold' : '' }}">Data
                                    Rekap Nilai</a>
                            </li>
                        @endcan
                        @can('nilai-mahasiswa.view')
                            <li class="{{ request()->routeIs('nilai-mahasiswa.*') ? 'mm-active' : '' }}">
                                <a href="{{ route('nilai-mahasiswa.index') }}"
                                    class="{{ request()->routeIs('nilai-mahasiswa.*') ? 'mm-active active font-weight-bold' : '' }}">Nilai
                                    Ujian Saya</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('rbac.view')
                <li class="{{ request()->routeIs('rbac.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('rbac.index') }}" aria-expanded="false"
                        class="{{ request()->routeIs('rbac.*') ? 'mm-active active font-weight-bold' : '' }}">
                        <i class="flaticon-381-settings-2"></i>
                        <span class="nav-text">RBAC Manage</span>
                    </a>
                </li>
            @endcan

            <li class="{{ request()->routeIs('profil.*') ? 'mm-active' : '' }}">
                <a href="{{ route('profil.index') }}" aria-expanded="false"
                    class="{{ request()->routeIs('profil.*') ? 'mm-active active font-weight-bold' : '' }}">
                    <i class="flaticon-381-user"></i>
                    <span class="nav-text">Profil Saya</span>
                </a>
            </li>
        </ul>

        <div class="copyright">
            <p><strong>E-OSCE Admin Dashboard</strong> © 2026 All Rights Reserved</p>
            <p>Made with <span class="heart"></span> by FKes UNUJA</p>
        </div>
    </div>
</div>
