<?php

namespace Database\Seeders;

use App\Models\Syarat;
use Illuminate\Database\Seeder;

class SyaratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $syaratData = [
            [
                'nama_syarat' => 'Kartu Rencana Studi (KRS)',
                'deskripsi' => 'Upload KRS semester berjalan yang telah disahkan oleh dosen pembimbing akademik.',
                'status' => 'aktif',
            ],
            [
                'nama_syarat' => 'Kartu Hasil Studi (KHS)',
                'deskripsi' => 'Upload KHS semester terakhir sebagai bukti telah memenuhi persyaratan akademik.',
                'status' => 'aktif',
            ],
            [
                'nama_syarat' => 'Sertifikat Kompetensi',
                'deskripsi' => 'Upload sertifikat kompetensi atau pelatihan yang menjadi syarat mengikuti OSCE sesuai ketentuan program studi.',
                'status' => 'aktif',
            ],
            [
                'nama_syarat' => 'Bukti Pembayaran Ujian OSCE',
                'deskripsi' => 'Upload bukti pembayaran biaya pelaksanaan ujian OSCE.',
                'status' => 'aktif',
            ],
            [
                'nama_syarat' => 'Pas Foto 3×4',
                'deskripsi' => 'Upload pas foto terbaru berwarna dengan latar belakang sesuai ketentuan fakultas.',
                'status' => 'aktif',
            ],
        ];

        foreach ($syaratData as $data) {
            Syarat::updateOrCreate(
                ['nama_syarat' => $data['nama_syarat']],
                [
                    'deskripsi' => $data['deskripsi'],
                    'status' => $data['status']
                ]
            );
        }
    }
}
