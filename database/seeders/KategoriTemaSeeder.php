<?php

namespace Database\Seeders;

use App\Models\KategoriTema;
use Illuminate\Database\Seeder;

class KategoriTemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriTemaData = [
            [
                'nama_kategori_tema' => 'Oksigenasi',
                'deskripsi' => 'Kategori tema tindakan pemenuhan kebutuhan oksigenasi pasien.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Sirkulasi',
                'deskripsi' => 'Kategori tema tindakan pemenuhan kebutuhan hemodinamik dan sirkulasi kardiovaskular.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Cairan dan elektrolit',
                'deskripsi' => 'Kategori tema tindakan pemenuhan kebutuhan cairan, elektrolit, dan keseimbangan asam-basa.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Nutrisi',
                'deskripsi' => 'Kategori tema tindakan pemenuhan kebutuhan nutrisi dan metabolisme tubuh.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Aman dan nyaman',
                'deskripsi' => 'Kategori tema proteksi dari bahaya fisik/infeksi serta pemenuhan kenyamanan bebas dari rasa nyeri.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Psikososial',
                'deskripsi' => 'Kategori tema asuhan terhadap aspek emosional, mental, sosial, spiritual, dan konsep diri pasien.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Eliminasi',
                'deskripsi' => 'Kategori tema tindakan pemenuhan kebutuhan eliminasi urine (berkemih) dan eliminasi alvi (defekasi).',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Aktivitas dan istirahat',
                'deskripsi' => 'Kategori tema tindakan pemenuhan mobilisasi fisik, tidur, kenyamanan, serta terapi gerak.',
                'status' => 'aktif',
            ],
            [
                'nama_kategori_tema' => 'Seksual dan reproduksi',
                'deskripsi' => 'Kategori tema tindakan pemenuhan kesehatan seksual, asuhan kehamilan, persalinan, nifas, dan KB.',
                'status' => 'aktif',
            ],
        ];

        foreach ($kategoriTemaData as $data) {
            KategoriTema::updateOrCreate(
                ['nama_kategori_tema' => $data['nama_kategori_tema']],
                [
                    'deskripsi' => $data['deskripsi'],
                    'status' => $data['status'],
                ]
            );
        }
    }
}
