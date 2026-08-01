<?php

use App\Http\Controllers\Master\ProgramStudiController;
use App\Http\Controllers\Master\SyaratController;
use App\Http\Controllers\Master\PeriodeController;
use App\Http\Controllers\Master\RuanganController;
use App\Http\Controllers\Master\SesiController;
use App\Http\Controllers\Master\KompetensiController;
use App\Http\Controllers\Master\AlatController;
use App\Http\Controllers\Master\KategoriTemaController;
use App\Http\Controllers\Soal\SoalController;
use App\Http\Controllers\User\DekanKaprodiController;
use App\Http\Controllers\User\PetugasLabController;
use App\Http\Controllers\User\DosenController;
use App\Http\Controllers\User\KaryawanController;
use App\Http\Controllers\User\MahasiswaController;
use App\Http\Controllers\User\PengujiEksternalController;
use App\Http\Controllers\Rbac\RoleController;
use App\Http\Controllers\Rbac\PermissionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignInController;
use App\Http\Controllers\Eksternal\ProfileController as EksternalProfileController;
use App\Http\Controllers\Eksternal\PenilaianController as EksternalPenilaianController;
use App\Http\Controllers\Eksternal\JadwalController as EksternalJadwalController;
use App\Http\Controllers\Eksternal\DashboardController as EksternalDashboardController;
use App\Http\Controllers\Transaksi\PendaftaranController;
use App\Http\Controllers\Transaksi\PesertaController;
use App\Http\Controllers\Transaksi\VerifikasiController;
use App\Http\Controllers\Jadwal\JadwalController;
use App\Http\Controllers\Jadwal\JadwalMahasiswaController;
use App\Http\Controllers\Jadwal\JadwalPengujiController;
use App\Http\Controllers\Nilai\PenilaianController;
use App\Http\Controllers\Nilai\PresensiController;
use App\Http\Controllers\Nilai\NilaiController;
use App\Http\Controllers\Nilai\RekapNilaiController;
use App\Http\Controllers\Nilai\NilaiMahasiswaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index']);

    Route::prefix('dekan-kaprodi')->name('dekan-kaprodi.')->group(function () {
        Route::get('/', [DekanKaprodiController::class, 'index'])
            ->middleware('permission:dekan-kaprodi.view')
            ->name('index');
    });

    Route::prefix('petugas-lab')->name('petugas-lab.')->group(function () {
        Route::get('/', [PetugasLabController::class, 'index'])
            ->middleware('permission:petugas-lab.view')
            ->name('index');
    });

    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/', [DosenController::class, 'index'])
            ->middleware('permission:dosen.view')
            ->name('index');
        Route::get('/create', [DosenController::class, 'create'])
            ->middleware('permission:dosen.create')
            ->name('create');
        Route::post('/', [DosenController::class, 'store'])
            ->middleware('permission:dosen.create')
            ->name('store');
        Route::get('/{id_dosen}/edit', [DosenController::class, 'edit'])
            ->middleware('permission:dosen.edit')
            ->name('edit');
        Route::put('/{id_dosen}', [DosenController::class, 'update'])
            ->middleware('permission:dosen.edit')
            ->name('update');
        Route::delete('/{id_dosen}', [DosenController::class, 'destroy'])
            ->middleware('permission:dosen.delete')
            ->name('destroy');
    });

    Route::prefix('karyawan')->name('karyawan.')->group(function () {
        Route::get('/', [KaryawanController::class, 'index'])
            ->middleware('permission:karyawan.view')
            ->name('index');
        Route::post('/sync', [KaryawanController::class, 'sync'])
            ->middleware('permission:karyawan.sinkron')
            ->name('sync');
        Route::get('/create', [KaryawanController::class, 'create'])
            ->middleware('permission:karyawan.create')
            ->name('create');
        Route::post('/', [KaryawanController::class, 'store'])
            ->middleware('permission:karyawan.create')
            ->name('store');
        Route::get('/{id_karyawan}/edit', [KaryawanController::class, 'edit'])
            ->middleware('permission:karyawan.edit')
            ->name('edit');
        Route::put('/{id_karyawan}', [KaryawanController::class, 'update'])
            ->middleware('permission:karyawan.edit')
            ->name('update');
        Route::delete('/{id_karyawan}', [KaryawanController::class, 'destroy'])
            ->middleware('permission:karyawan.delete')
            ->name('destroy');
    });

    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', [MahasiswaController::class, 'index'])
            ->middleware('permission:mahasiswa.view')
            ->name('index');
        Route::get('/create', [MahasiswaController::class, 'create'])
            ->middleware('permission:mahasiswa.create')
            ->name('create');
        Route::post('/', [MahasiswaController::class, 'store'])
            ->middleware('permission:mahasiswa.create')
            ->name('store');
        Route::get('/{id_mahasiswa}/edit', [MahasiswaController::class, 'edit'])
            ->middleware('permission:mahasiswa.edit')
            ->name('edit');
        Route::put('/{id_mahasiswa}', [MahasiswaController::class, 'update'])
            ->middleware('permission:mahasiswa.edit')
            ->name('update');
        Route::delete('/{id_mahasiswa}', [MahasiswaController::class, 'destroy'])
            ->middleware('permission:mahasiswa.delete')
            ->name('destroy');
    });

    Route::prefix('penguji-eksternal')->name('penguji-eksternal.')->group(function () {
        Route::get('/', [PengujiEksternalController::class, 'index'])
            ->middleware('permission:penguji-eksternal.view')
            ->name('index');
        Route::get('/create', [PengujiEksternalController::class, 'create'])
            ->middleware('permission:penguji-eksternal.create')
            ->name('create');
        Route::post('/', [PengujiEksternalController::class, 'store'])
            ->middleware('permission:penguji-eksternal.create')
            ->name('store');
        Route::get('/{id_penguji_eksternal}/edit', [PengujiEksternalController::class, 'edit'])
            ->middleware('permission:penguji-eksternal.edit')
            ->name('edit');
        Route::put('/{id_penguji_eksternal}', [PengujiEksternalController::class, 'update'])
            ->middleware('permission:penguji-eksternal.edit')
            ->name('update');
        Route::delete('/{id_penguji_eksternal}', [PengujiEksternalController::class, 'destroy'])
            ->middleware('permission:penguji-eksternal.delete')
            ->name('destroy');
    });

    Route::prefix('prodi')->name('prodi.')->group(function () {
        Route::get('/', [ProgramStudiController::class, 'index'])
            ->middleware('permission:prodi.view')
            ->name('index');
    });

    Route::prefix('periode')->name('periode.')->group(function () {
        Route::get('/', [PeriodeController::class, 'index'])
            ->middleware('permission:periode.view')
            ->name('index');
        Route::get('/create', [PeriodeController::class, 'create'])
            ->middleware('permission:periode.create')
            ->name('create');
        Route::post('/', [PeriodeController::class, 'store'])
            ->middleware('permission:periode.create')
            ->name('store');
        Route::get('/{id_periode}/edit', [PeriodeController::class, 'edit'])
            ->middleware('permission:periode.edit')
            ->name('edit');
        Route::put('/{id_periode}', [PeriodeController::class, 'update'])
            ->middleware('permission:periode.edit')
            ->name('update');
        Route::delete('/{id_periode}', [PeriodeController::class, 'destroy'])
            ->middleware('permission:periode.delete')
            ->name('destroy');
    });

    Route::prefix('syarat')->name('syarat.')->group(function () {
        Route::get('/', [SyaratController::class, 'index'])
            ->middleware('permission:syarat.view')
            ->name('index');
        Route::get('/create', [SyaratController::class, 'create'])
            ->middleware('permission:syarat.create')
            ->name('create');
        Route::post('/', [SyaratController::class, 'store'])
            ->middleware('permission:syarat.create')
            ->name('store');
        Route::get('/{id_syarat}/edit', [SyaratController::class, 'edit'])
            ->middleware('permission:syarat.edit')
            ->name('edit');
        Route::put('/{id_syarat}', [SyaratController::class, 'update'])
            ->middleware('permission:syarat.edit')
            ->name('update');
        Route::delete('/{id_syarat}', [SyaratController::class, 'destroy'])
            ->middleware('permission:syarat.delete')
            ->name('destroy');
    });

    Route::prefix('ruangan')->name('ruangan.')->group(function () {
        Route::get('/', [RuanganController::class, 'index'])
            ->middleware('permission:ruangan.all|ruangan.view')
            ->name('index');
        Route::get('/create', [RuanganController::class, 'create'])
            ->middleware('permission:ruangan.all|ruangan.create')
            ->name('create');
        Route::post('/', [RuanganController::class, 'store'])
            ->middleware('permission:ruangan.all|ruangan.create')
            ->name('store');
        Route::get('/{id_ruangan}/edit', [RuanganController::class, 'edit'])
            ->middleware('permission:ruangan.all|ruangan.edit')
            ->name('edit');
        Route::put('/{id_ruangan}', [RuanganController::class, 'update'])
            ->middleware('permission:ruangan.all|ruangan.edit')
            ->name('update');
        Route::delete('/{id_ruangan}', [RuanganController::class, 'destroy'])
            ->middleware('permission:ruangan.all|ruangan.delete')
            ->name('destroy');
    });

    Route::prefix('sesi')->name('sesi.')->group(function () {
        Route::get('/', [SesiController::class, 'index'])
            ->middleware('permission:sesi.view')
            ->name('index');
        Route::get('/create', [SesiController::class, 'create'])
            ->middleware('permission:sesi.create')
            ->name('create');
        Route::post('/', [SesiController::class, 'store'])
            ->middleware('permission:sesi.create')
            ->name('store');
        Route::get('/{id_sesi}/edit', [SesiController::class, 'edit'])
            ->middleware('permission:sesi.edit')
            ->name('edit');
        Route::put('/{id_sesi}', [SesiController::class, 'update'])
            ->middleware('permission:sesi.edit')
            ->name('update');
        Route::delete('/{id_sesi}', [SesiController::class, 'destroy'])
            ->middleware('permission:sesi.delete')
            ->name('destroy');
    });

    Route::prefix('alat')->name('alat.')->group(function () {
        Route::get('/', [AlatController::class, 'index'])
            ->middleware('permission:alat.all|alat.view')
            ->name('index');
        Route::get('/create', [AlatController::class, 'create'])
            ->middleware('permission:alat.all|alat.create')
            ->name('create');
        Route::post('/', [AlatController::class, 'store'])
            ->middleware('permission:alat.all|alat.create')
            ->name('store');
        Route::get('/{id_alat}/edit', [AlatController::class, 'edit'])
            ->middleware('permission:alat.all|alat.edit')
            ->name('edit');
        Route::put('/{id_alat}', [AlatController::class, 'update'])
            ->middleware('permission:alat.all|alat.edit')
            ->name('update');
        Route::delete('/{id_alat}', [AlatController::class, 'destroy'])
            ->middleware('permission:alat.all|alat.delete')
            ->name('destroy');
    });

    Route::prefix('kompetensi')->name('kompetensi.')->group(function () {
        Route::get('/', [KompetensiController::class, 'index'])
            ->middleware('permission:kompetensi.view')
            ->name('index');
        Route::get('/create', [KompetensiController::class, 'create'])
            ->middleware('permission:kompetensi.create')
            ->name('create');
        Route::post('/', [KompetensiController::class, 'store'])
            ->middleware('permission:kompetensi.create')
            ->name('store');
        Route::get('/{id_kompetensi}/edit', [KompetensiController::class, 'edit'])
            ->middleware('permission:kompetensi.edit')
            ->name('edit');
        Route::put('/{id_kompetensi}', [KompetensiController::class, 'update'])
            ->middleware('permission:kompetensi.edit')
            ->name('update');
        Route::delete('/{id_kompetensi}', [KompetensiController::class, 'destroy'])
            ->middleware('permission:kompetensi.delete')
            ->name('destroy');
    });

    Route::prefix('kategori-tema')->name('kategori-tema.')->group(function () {
        Route::get('/', [KategoriTemaController::class, 'index'])
            ->middleware('permission:kategori-tema.view')
            ->name('index');
        Route::get('/create', [KategoriTemaController::class, 'create'])
            ->middleware('permission:kategori-tema.create')
            ->name('create');
        Route::post('/', [KategoriTemaController::class, 'store'])
            ->middleware('permission:kategori-tema.create')
            ->name('store');
        Route::get('/{id_kategori_tema}/edit', [KategoriTemaController::class, 'edit'])
            ->middleware('permission:kategori-tema.edit')
            ->name('edit');
        Route::put('/{id_kategori_tema}', [KategoriTemaController::class, 'update'])
            ->middleware('permission:kategori-tema.edit')
            ->name('update');
        Route::delete('/{id_kategori_tema}', [KategoriTemaController::class, 'destroy'])
            ->middleware('permission:kategori-tema.delete')
            ->name('destroy');
    });

    Route::prefix('soal')->name('soal.')->group(function () {
        Route::get('/', [SoalController::class, 'index'])
            ->middleware('permission:soal.view')
            ->name('index');
        Route::get('/create', [SoalController::class, 'create'])
            ->middleware('permission:soal.create')
            ->name('create');
        Route::post('/', [SoalController::class, 'store'])
            ->middleware('permission:soal.create')
            ->name('store');
        Route::get('/{id_soal}', [SoalController::class, 'show'])
            ->middleware('permission:soal.detail')
            ->name('show');
        Route::get('/{id_soal}/export-pdf', [SoalController::class, 'exportPdf'])
            ->middleware('permission:soal.export')
            ->name('export-pdf');
        Route::get('/{id_soal}/edit', [SoalController::class, 'edit'])
            ->middleware('permission:soal.edit')
            ->name('edit');
        Route::put('/{id_soal}', [SoalController::class, 'update'])
            ->middleware('permission:soal.edit')
            ->name('update');
        Route::delete('/{id_soal}', [SoalController::class, 'destroy'])
            ->middleware('permission:soal.delete')
            ->name('destroy');
    });

    Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
        Route::get('/', [PendaftaranController::class, 'index'])
            ->middleware('permission:pendaftaran.all|pendaftaran.view')
            ->name('index');
        Route::get('/create', [PendaftaranController::class, 'create'])
            ->middleware('permission:pendaftaran.all|pendaftaran.create')
            ->name('create');
        Route::post('/', [PendaftaranController::class, 'store'])
            ->middleware('permission:pendaftaran.all|pendaftaran.create')
            ->name('store');
        Route::get('/edit', [PendaftaranController::class, 'edit'])
            ->middleware('permission:pendaftaran.all')
            ->name('edit');
        Route::get('/{id_pendaftaran}', [PendaftaranController::class, 'show'])
            ->middleware('permission:pendaftaran.all|pendaftaran.detail')
            ->name('show')->where('id_pendaftaran', '[0-9]+');
        Route::delete('/{id_pendaftaran}', [PendaftaranController::class, 'destroy'])
            ->middleware('permission:pendaftaran.all|pendaftaran.delete')
            ->name('destroy')->where('id_pendaftaran', '[0-9]+');
    });

    Route::prefix('peserta')->name('peserta.')->group(function () {
        Route::get('/', [PesertaController::class, 'index'])
            ->middleware('permission:peserta.view')
            ->name('index');
        Route::get('/detail/{id_pendaftaran}', [PesertaController::class, 'detail'])
            ->middleware('permission:peserta.view')
            ->name('detail');
        Route::get('/export/{id_periode}', [PesertaController::class, 'export'])
            ->middleware('permission:peserta.export')
            ->name('export');
        Route::get('/{id_periode}', [PesertaController::class, 'show'])
            ->middleware('permission:peserta.view')
            ->name('show');
    });

    Route::prefix('verifikasi')->name('verifikasi.')->group(function () {
        Route::get('/', [VerifikasiController::class, 'index'])
            ->middleware('permission:verifikasi.view')
            ->name('index');
        Route::get('/show/{id_pendaftaran}', [VerifikasiController::class, 'show'])
            ->middleware('permission:verifikasi.detail')
            ->name('show');
        Route::get('/riwayat', [VerifikasiController::class, 'riwayat'])
            ->middleware('permission:verifikasi.history')
            ->name('riwayat');
        Route::post('/verifikasi/{id_pendaftaran}', [VerifikasiController::class, 'verifikasi'])
        
        ->name('proses');
        Route::post('/verifikasi-bersama', [VerifikasiController::class, 'verifikasiBersama'])->name('verifikasi-bersama');

        Route::post('/bulk', [VerifikasiController::class, 'bulkForm'])
            ->middleware('permission:verifikasi.bulk')
            ->name('bulk-form');
        Route::post('/bulk/simpan', [VerifikasiController::class, 'simpanBulk'])
            ->middleware('permission:verifikasi.bulk')
            ->name('bulk-simpan');
    });

    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [JadwalController::class, 'index'])
            ->middleware('permission:jadwal.view')
            ->name('index');
        Route::get('/create', [JadwalController::class, 'create'])
            ->middleware('permission:jadwal.create')
            ->name('create');
        Route::post('/', [JadwalController::class, 'store'])
            ->middleware('permission:jadwal.create')
            ->name('store');
        Route::get('/export/{id_periode}', [JadwalController::class, 'exportJadwal'])
            ->middleware('permission:jadwal.export')
            ->name('export');
        Route::get('/{id_jadwal}', [JadwalController::class, 'show'])
            ->middleware('permission:jadwal.detail')
            ->name('show');
        Route::get('/{id_jadwal}/edit', [JadwalController::class, 'edit'])
            ->middleware('permission:jadwal.edit')
            ->name('edit');
        Route::put('/{id_jadwal}', [JadwalController::class, 'update'])
            ->middleware('permission:jadwal.edit')
            ->name('update');
        Route::delete('/{id_jadwal}', [JadwalController::class, 'destroy'])
            ->middleware('permission:jadwal.delete')
            ->name('destroy');
    });

    Route::prefix('jadwal-mahasiswa')->name('jadwal-mahasiswa.')->group(function () {
        Route::get('/', [JadwalMahasiswaController::class, 'index'])
            ->middleware('permission:jadwal-mahasiswa.view')
            ->name('index');
        Route::get('/{id_pendaftaran}', [JadwalMahasiswaController::class, 'show'])
            ->middleware('permission:jadwal-mahasiswa.view')
            ->name('show');
    });

    Route::prefix('jadwal-penguji')->name('jadwal-penguji.')->group(function () {
        Route::get('/', [JadwalPengujiController::class, 'index'])
            ->middleware('permission:jadwal-penguji.view')
            ->name('index');
        Route::get('/{id_periode}', [JadwalPengujiController::class, 'show'])
            ->middleware('permission:jadwal-penguji.view')
            ->name('show');
    });

    Route::prefix('penilaian')->name('penilaian.')->group(function () {
        Route::get('/', [PenilaianController::class, 'index'])
            ->middleware('permission:penilaian.all|penilaian.view')
            ->name('index');
        Route::get('/riwayat', [PenilaianController::class, 'riwayat'])
            ->middleware('permission:penilaian.all|penilaian.view')
            ->name('riwayat');
        Route::get('/riwayat/{id_periode}', [PenilaianController::class, 'riwayatShow'])
            ->middleware('permission:penilaian.all|penilaian.view|penilaian.detail')
            ->name('riwayat.show');
        Route::post('/jadwal/{id_jadwal}/presensi', [PresensiController::class, 'store'])
            ->middleware('permission:penilaian.all|penilaian.create')
            ->name('presensi.store');
        Route::post('/jadwal/{id_jadwal}/nilai', [NilaiController::class, 'store'])
            ->middleware('permission:penilaian.all|penilaian.create')
            ->name('nilai.store');
        Route::post('/jadwal/{id_jadwal}/nilai/unlock', [NilaiController::class, 'unlock'])
            ->middleware('permission:penilaian.unlock')
            ->name('nilai.unlock');
        Route::get('/jadwal/{id_jadwal}/form', [PenilaianController::class, 'form'])
            ->middleware('permission:penilaian.all|penilaian.view')
            ->name('form');
        Route::get('/{id_periode}', [PenilaianController::class, 'show'])
            ->middleware('permission:penilaian.all|penilaian.view')
            ->name('show');
    });

    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [RekapNilaiController::class, 'index'])
            ->middleware('permission:nilai.view')
            ->name('index');
        Route::get('/jadwal/{id_jadwal}/detail', [RekapNilaiController::class, 'detail'])
            ->middleware('permission:nilai.view')
            ->name('detail');
        Route::get('/{id_periode}/export/nilai-per-station', [RekapNilaiController::class, 'exportNilaiPerStation'])
            ->middleware('permission:nilai.view')
            ->name('export.nilai-per-station');
        Route::get('/{id_periode}/export/rekap-nilai', [RekapNilaiController::class, 'exportRekapNilai'])
            ->middleware('permission:nilai.view')
            ->name('export.rekap-nilai');
        Route::get('/{id_periode}', [RekapNilaiController::class, 'show'])
            ->middleware('permission:nilai.view')
            ->name('show');
    });

    Route::prefix('nilai-mahasiswa')->name('nilai-mahasiswa.')->group(function () {
        Route::get('/', [NilaiMahasiswaController::class, 'index'])
            ->middleware('permission:nilai-mahasiswa.view')
            ->name('index');
        Route::get('/{id_pendaftaran}', [NilaiMahasiswaController::class, 'show'])
            ->middleware('permission:nilai-mahasiswa.view')
            ->name('show');
    });

    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [PresensiController::class, 'index'])
            ->middleware('permission:presensi.view')
            ->name('index');
        Route::get('/{id_periode}', [PresensiController::class, 'show'])
            ->middleware('permission:presensi.view')
            ->name('show');
    });

    Route::prefix('rbac')->name('rbac.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])
            ->middleware('permission:rbac.view')
            ->name('index');
        Route::get('/role/create', [RoleController::class, 'create'])
            ->middleware('permission:rbac.view')
            ->name('role.create');
        Route::post('/role', [RoleController::class, 'store'])
            ->middleware('permission:rbac.view')
            ->name('role.store');
        Route::get('/role/{id}/edit', [RoleController::class, 'edit'])
            ->middleware('permission:rbac.view')
            ->name('role.edit');
        Route::put('/role/{id}', [RoleController::class, 'update'])
            ->middleware('permission:rbac.view')
            ->name('role.update');
        Route::delete('/role/{id}', [RoleController::class, 'destroy'])
            ->middleware('permission:rbac.view')
            ->name('role.destroy');

        Route::get('/role/{id}/permissions', [PermissionController::class, 'getRolePermissions'])
            ->middleware('permission:rbac.view')
            ->name('role.permissions');
        Route::post('/permission/sync', [PermissionController::class, 'syncRolePermissions'])
            ->middleware('permission:rbac.view')
            ->name('permission.sync');

        Route::put('/user/{id}/role', [RoleController::class, 'updateUserRole'])
            ->middleware('permission:rbac.view')
            ->name('user.role.update');
    });

    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('/', [ProfileController::class, 'update'])->name('update');
    });

    Route::post('/switch-role', [ProfileController::class, 'switchRole'])->name('switch-role');
});




Route::get('/eksternal/signin', [SignInController::class, 'showSignInForm'])->name('eksternal.signin');
Route::post('/eksternal/signin', [SignInController::class, 'login'])->name('eksternal.login');

Route::prefix('eksternal')->middleware('eksternal.auth')->name('eksternal.')->group(function () {
    Route::post('/logout', [SignInController::class, 'logout'])->name('logout');

    Route::get('/', [EksternalDashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [EksternalJadwalController::class, 'index'])->name('jadwal');
    Route::get('/jadwal/riwayat', [EksternalJadwalController::class, 'riwayat'])->name('jadwal.riwayat');
    Route::get('/penilaian', [EksternalPenilaianController::class, 'index'])->name('penilaian');
    Route::get('/penilaian/jadwal/{id_jadwal}/form', [EksternalPenilaianController::class, 'form'])->name('penilaian.form');
    Route::post('/penilaian/jadwal/{id_jadwal}/nilai', [EksternalPenilaianController::class, 'storeNilai'])->name('penilaian.nilai.store');
    Route::post('/penilaian/jadwal/{id_jadwal}/presensi', [PresensiController::class, 'store'])->name('penilaian.presensi.store');
    Route::get('/penilaian/{id_periode}', [EksternalPenilaianController::class, 'show'])->name('penilaian.show');

    Route::get('/profil', [EksternalProfileController::class, 'index'])->name('profil');
    Route::post('/profil', [EksternalProfileController::class, 'update'])->name('profil.update');
});
