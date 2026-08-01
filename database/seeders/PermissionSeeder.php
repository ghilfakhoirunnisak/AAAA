<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'dekan-kaprodi.view',
            'dekan-kaprodi.create',
            'dekan-kaprodi.edit',
            'dekan-kaprodi.detail',
            'dekan-kaprodi.sinkron',
            'dekan-kaprodi.delete',

            'dosen.view',
            'dosen.create',
            'dosen.edit',
            'dosen.detail',
            'dosen.sinkron',
            'dosen.delete',

            'petugas-lab.view',
            'petugas-lab.create',
            'petugas-lab.edit',
            'petugas-lab.detail',
            'petugas-lab.sinkron',
            'petugas-lab.delete',

            'penguji-eksternal.view',
            'penguji-eksternal.create',
            'penguji-eksternal.edit',
            'penguji-eksternal.detail',
            'penguji-eksternal.delete',

            'karyawan.view',
            'karyawan.create',
            'karyawan.edit',
            'karyawan.detail',
            'karyawan.sinkron',
            'karyawan.delete',

            'mahasiswa.view',
            'mahasiswa.create',
            'mahasiswa.edit',
            'mahasiswa.detail',
            'mahasiswa.sinkron',
            'mahasiswa.delete',

            'prodi.view',
            'prodi.create',
            'prodi.edit',
            'prodi.sinkron',
            'prodi.delete',

            'periode.view',
            'periode.create',
            'periode.edit',
            'periode.detail',
            'periode.delete',

            'syarat.view',
            'syarat.create',
            'syarat.edit',
            'syarat.delete',

            'ruangan.view',
            'ruangan.create',
            'ruangan.edit',
            'ruangan.delete',
            'ruangan.all',

            'sesi.view',
            'sesi.create',
            'sesi.edit',
            'sesi.delete',

            'alat.view',
            'alat.create',
            'alat.edit',
            'alat.delete',
            'alat.all',

            'kompetensi.view',
            'kompetensi.create',
            'kompetensi.edit',
            'kompetensi.delete',

            'kategori-tema.view',
            'kategori-tema.create',
            'kategori-tema.edit',
            'kategori-tema.delete',

            'soal.view',
            'soal.create',
            'soal.edit',
            'soal.detail',
            'soal.delete',
            'soal.export',

            'pendaftaran.all',
            'pendaftaran.view',
            'pendaftaran.create',
            'pendaftaran.detail',
            'pendaftaran.delete',

            'verifikasi.view',
            'verifikasi.detail',
            'verifikasi.bulk',
            'verifikasi.history',

            'peserta.view',
            'peserta.export',

            'jadwal.view',
            'jadwal.create',
            'jadwal.edit',
            'jadwal.detail',
            'jadwal.delete',
            'jadwal.export',

            'jadwal-mahasiswa.all',
            'jadwal-mahasiswa.view',
            'jadwal-mahasiswa.detail',
            'jadwal-mahasiswa.history',

            'jadwal-penguji.all',
            'jadwal-penguji.view',
            'jadwal-penguji.detail',
            'jadwal-penguji.history',

            'presensi.view',
            'presensi.create',
            'presensi.edit',
            'presensi.detail',

            'penilaian.all',
            'penilaian.view',
            'penilaian.create',
            'penilaian.edit',
            'penilaian.detail',
            'penilaian.unlock',

            'nilai.view',
            'nilai.edit',
            'nilai.detail',
            'nilai.export',
            'nilai.history',

            'nilai-mahasiswa.view',

            'rbac.view'
        ];

        foreach ($permissions as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }

        // Assign permissions to Petugas Lab
        $petugasLabRole = Role::where('name', 'Petugas Lab')->first();
        if ($petugasLabRole) {
            $petugasLabRole->syncPermissions([
                'ruangan.all',
                'alat.all',
            ]);
        }

        // Assign permissions to Mahasiswa
        $mahasiswaRole = Role::where('name', 'Mahasiswa')->first();
        if ($mahasiswaRole) {
            $mahasiswaRole->syncPermissions([
                'jadwal-mahasiswa.all',
                'jadwal-mahasiswa.detail',
                'jadwal-mahasiswa.history',
                'jadwal-mahasiswa.view',
                'pendaftaran.all',
                'pendaftaran.create',
                'pendaftaran.delete',
                'pendaftaran.detail',
                'pendaftaran.view',
                'nilai-mahasiswa.view',
            ]);
        }

        // Assign permissions to Penguji
        $pengujiRole = Role::where('name', 'Penguji')->first();
        if ($pengujiRole) {
            $pengujiRole->syncPermissions([
                'jadwal-penguji.all',
                'jadwal-penguji.detail',
                'jadwal-penguji.history',
                'jadwal-penguji.view',
                'penilaian.all',
                'penilaian.create',
                'penilaian.detail',
                'penilaian.edit',
                'penilaian.view',
            ]);
        }

        // Assign permissions to Kaprodi
        $kaprodiPermissions = [
            'dekan-kaprodi.view',
            'dekan-kaprodi.create',
            'dekan-kaprodi.edit',
            'dekan-kaprodi.detail',
            'dekan-kaprodi.sinkron',
            'dekan-kaprodi.delete',

            'dosen.view',
            'dosen.create',
            'dosen.edit',
            'dosen.detail',
            'dosen.sinkron',
            'dosen.delete',

            'penguji-eksternal.view',
            'penguji-eksternal.create',
            'penguji-eksternal.edit',
            'penguji-eksternal.detail',
            'penguji-eksternal.delete',

            'karyawan.view',
            'karyawan.create',
            'karyawan.edit',
            'karyawan.detail',
            'karyawan.sinkron',
            'karyawan.delete',

            'mahasiswa.view',
            'mahasiswa.create',
            'mahasiswa.edit',
            'mahasiswa.detail',
            'mahasiswa.sinkron',
            'mahasiswa.delete',

            'prodi.view',
            'prodi.create',
            'prodi.edit',
            'prodi.sinkron',
            'prodi.delete',

            'periode.view',
            'periode.create',
            'periode.edit',
            'periode.detail',
            'periode.delete',

            'syarat.view',
            'syarat.create',
            'syarat.edit',
            'syarat.delete',

            'ruangan.view',

            'sesi.view',
            'sesi.create',
            'sesi.edit',
            'sesi.delete',

            'alat.view',

            'kompetensi.view',
            'kompetensi.create',
            'kompetensi.edit',
            'kompetensi.delete',

            'kategori-tema.view',
            'kategori-tema.create',
            'kategori-tema.edit',
            'kategori-tema.delete',

            'soal.view',
            'soal.create',
            'soal.edit',
            'soal.detail',
            'soal.delete',
            'soal.export',

            'verifikasi.view',
            'verifikasi.history',

            'peserta.view',
            'peserta.export',

            'jadwal.view',
            'jadwal.create',
            'jadwal.edit',
            'jadwal.detail',
            'jadwal.delete',
            'jadwal.export',

            'presensi.view',
            'presensi.create',
            'presensi.edit',
            'presensi.detail',

            'penilaian.all',
            'penilaian.view',
            'penilaian.create',
            'penilaian.edit',
            'penilaian.detail',
            'penilaian.unlock',

            'nilai.view',
            'nilai.edit',
            'nilai.detail',
            'nilai.export',
            'nilai.history',
        ];

        $kaprodiRole = Role::where('name', 'Kaprodi')->first();
        if ($kaprodiRole) {
            $kaprodiRole->syncPermissions($kaprodiPermissions);
        }

        // Assign permissions to Dekan (view + detail only)
        $dekanPermissions = array_values(array_filter($kaprodiPermissions, function ($perm) {
            return str_ends_with($perm, '.view') || str_ends_with($perm, '.detail');
        }));

        $dekanRole = Role::where('name', 'Dekan')->first();
        if ($dekanRole) {
            $dekanRole->syncPermissions($dekanPermissions);
        }

        // Assign permissions to TU
        $tuRole = Role::where('name', 'TU')->first();
        if ($tuRole) {
            $tuRole->syncPermissions([
                'verifikasi.view',
                'verifikasi.detail',
                'verifikasi.bulk',
                'verifikasi.history',
                'peserta.view',
                'peserta.export',
                'jadwal.view',
                'nilai.view',
                'nilai.export',
            ]);
        }
    }
}
