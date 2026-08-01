<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            Ruangan::updateOrCreate(
                ['nama_ruangan' => 'Station ' . $i],
                [
                    'lokasi' => 'Gedung F Lantai 2',
                    'kapasitas' => rand(5, 15), // Kapasitas acak antara 5 dan 15 peserta
                    'status' => 'aktif',
                ]
            );
        }
    }
}
