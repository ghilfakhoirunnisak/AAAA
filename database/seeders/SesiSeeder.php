<?php

namespace Database\Seeders;

use App\Models\Sesi;
use Illuminate\Database\Seeder;

class SesiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sesiData = [
            [
                'nama_sesi' => 'Sesi 1',
                'waktu_mulai' => '08:00',
                'waktu_selesai' => '09:30',
                'status' => 'aktif',
            ],
            [
                'nama_sesi' => 'Sesi 2',
                'waktu_mulai' => '09:45',
                'waktu_selesai' => '11:15',
                'status' => 'aktif',
            ],
            [
                'nama_sesi' => 'Sesi 3',
                'waktu_mulai' => '13:00',
                'waktu_selesai' => '14:30',
                'status' => 'aktif',
            ],
            [
                'nama_sesi' => 'Sesi 4',
                'waktu_mulai' => '14:45',
                'waktu_selesai' => '16:15',
                'status' => 'aktif',
            ],
            [
                'nama_sesi' => 'Sesi 5',
                'waktu_mulai' => '16:30',
                'waktu_selesai' => '18:00',
                'status' => 'aktif',
            ],
        ];

        foreach ($sesiData as $data) {
            Sesi::updateOrCreate(
                ['nama_sesi' => $data['nama_sesi']],
                [
                    'waktu_mulai' => $data['waktu_mulai'],
                    'waktu_selesai' => $data['waktu_selesai'],
                    'status' => $data['status'],
                ]
            );
        }
    }
}
