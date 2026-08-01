<?php

namespace Database\Seeders;

use App\Models\Kompetensi;
use Illuminate\Database\Seeder;

class KompetensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kompetensiData = [
            [
                'nama_kompetensi' => 'Komunikasi, edukasi, dan konseling',
                'deskripsi' => 'Keterampilan melakukan komunikasi terapeutik, edukasi kesehatan, dan konseling kepada pasien atau keluarga.',
                'status' => 'aktif',
            ],
            [
                'nama_kompetensi' => 'Pengkajian',
                'deskripsi' => 'Kemampuan melakukan pengumpulan data subjektif dan objektif pasien secara sistematis.',
                'status' => 'aktif',
            ],
            [
                'nama_kompetensi' => 'Diagnosa dan perencanaan',
                'deskripsi' => 'Kemampuan merumuskan diagnosis keperawatan/kebidanan dan merencanakan intervensi tindakan medis.',
                'status' => 'aktif',
            ],
            [
                'nama_kompetensi' => 'Implementasi',
                'deskripsi' => 'Keterampilan melaksanakan tindakan atau prosedur klinis keperawatan/kebidanan sesuai rencana.',
                'status' => 'aktif',
            ],
            [
                'nama_kompetensi' => 'Evaluasi',
                'deskripsi' => 'Kemampuan menilai respon pasien terhadap tindakan dan efektivitas intervensi yang telah dilakukan.',
                'status' => 'aktif',
            ],
            [
                'nama_kompetensi' => 'Perilaku professional',
                'deskripsi' => 'Penerapan etika profesi, empati, keselamatan kerja, serta tanggung jawab profesional selama tindakan.',
                'status' => 'aktif',
            ],
        ];

        foreach ($kompetensiData as $data) {
            Kompetensi::updateOrCreate(
                ['nama_kompetensi' => $data['nama_kompetensi']],
                [
                    'deskripsi' => $data['deskripsi'],
                    'status' => $data['status'],
                ]
            );
        }
    }
}
