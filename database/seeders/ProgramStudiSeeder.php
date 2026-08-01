<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ProgramStudi;

class ProgramStudiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'kode_program_studi' => 'S1-KBD',
                'nama_program_studi' => 'Kebidanan',
                'jenjang' => 'S1',
                'status' => 'aktif',
            ],
            [
                'kode_program_studi' => 'S1-KPR',
                'nama_program_studi' => 'Keperawatan',
                'jenjang' => 'S1',
                'status' => 'aktif',
            ],
            [
                'kode_program_studi' => 'PRF-NRS',
                'nama_program_studi' => 'Ners',
                'jenjang' => 'Profesi',
                'status' => 'aktif',
            ],
        ];

        foreach ($data as $item) {
            ProgramStudi::updateOrCreate(
                ['kode_program_studi' => $item['kode_program_studi']],
                $item
            );
        }
    }
}
