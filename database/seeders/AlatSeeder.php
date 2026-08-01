<?php

namespace Database\Seeders;

use App\Models\Alat;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alatData = [
            [
                'kode_alat' => 'ALT001',
                'nama_alat' => 'Stetoskop',
                'jenis_alat' => 'non_habis_pakai',
                'satuan' => 'Unit',
                'deskripsi' => 'Digunakan untuk pemeriksaan bunyi jantung dan paru.',
            ],
            [
                'kode_alat' => 'ALT002',
                'nama_alat' => 'Tensimeter Digital',
                'jenis_alat' => 'non_habis_pakai',
                'satuan' => 'Unit',
                'deskripsi' => 'Digunakan untuk mengukur tekanan darah pasien.',
            ],
            [
                'kode_alat' => 'ALT003',
                'nama_alat' => 'Termometer Digital',
                'jenis_alat' => 'non_habis_pakai',
                'satuan' => 'Unit',
                'deskripsi' => 'Digunakan untuk mengukur suhu tubuh.',
            ],
            [
                'kode_alat' => 'ALT004',
                'nama_alat' => 'Timbangan Badan',
                'jenis_alat' => 'non_habis_pakai',
                'satuan' => 'Unit',
                'deskripsi' => 'Digunakan untuk mengukur berat badan pasien.',
            ],
            [
                'kode_alat' => 'ALT005',
                'nama_alat' => 'Handscoon Steril',
                'jenis_alat' => 'habis_pakai',
                'satuan' => 'Pasang',
                'deskripsi' => 'Sarung tangan steril sekali pakai.',
            ],
            [
                'kode_alat' => 'ALT006',
                'nama_alat' => 'Spuit 3 ml',
                'jenis_alat' => 'habis_pakai',
                'satuan' => 'Buah',
                'deskripsi' => 'Digunakan untuk tindakan injeksi atau pengambilan cairan.',
            ],
            [
                'kode_alat' => 'ALT007',
                'nama_alat' => 'Kapas Alkohol',
                'jenis_alat' => 'habis_pakai',
                'satuan' => 'Bungkus',
                'deskripsi' => 'Digunakan untuk desinfeksi area tindakan.',
            ],
            [
                'kode_alat' => 'ALT008',
                'nama_alat' => 'Masker Medis',
                'jenis_alat' => 'habis_pakai',
                'satuan' => 'Buah',
                'deskripsi' => 'Digunakan sebagai alat pelindung diri saat praktik.',
            ],
            [
                'kode_alat' => 'ALT009',
                'nama_alat' => 'Phantom Lengan Injeksi',
                'jenis_alat' => 'non_habis_pakai',
                'satuan' => 'Unit',
                'deskripsi' => 'Media simulasi latihan tindakan injeksi.',
            ],
            [
                'kode_alat' => 'ALT010',
                'nama_alat' => 'Bengkok Stainless',
                'jenis_alat' => 'non_habis_pakai',
                'satuan' => 'Unit',
                'deskripsi' => 'Wadah peralatan atau limbah medis saat tindakan.',
            ],
        ];

        foreach ($alatData as $data) {
            Alat::updateOrCreate(
                ['kode_alat' => $data['kode_alat']],
                [
                    'nama_alat' => $data['nama_alat'],
                    'jenis_alat' => $data['jenis_alat'],
                    'satuan' => $data['satuan'],
                    'deskripsi' => $data['deskripsi'],
                ]
            );
        }
    }
}
