<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\PengujiEksternal;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Hash;

class PendudukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil Program Studi Ners
        $prodiNers = ProgramStudi::where('nama_program_studi', 'Ners')->first();
        if (!$prodiNers) {
            $prodiNers = ProgramStudi::create([
                'kode_program_studi' => 'PRF-NRS',
                'nama_program_studi' => 'Ners',
                'jenjang' => 'Profesi',
                'status' => 'aktif',
            ]);
        }

        // 2. Data Mahasiswa (10 Orang)
        $mahasiswaData = [
            ['nama' => 'Ahmad', 'nim' => 'NRS001'],
            ['nama' => 'Budi', 'nim' => 'NRS002'],
            ['nama' => 'Citra', 'nim' => 'NRS003'],
            ['nama' => 'Dewi', 'nim' => 'NRS004'],
            ['nama' => 'Eko', 'nim' => 'NRS005'],
            ['nama' => 'Fani', 'nim' => 'NRS006'],
            ['nama' => 'Gita', 'nim' => 'NRS007'],
            ['nama' => 'Hadi', 'nim' => 'NRS008'],
            ['nama' => 'Indra', 'nim' => 'NRS009'],
            ['nama' => 'Joko', 'nim' => 'NRS010'],
        ];

        foreach ($mahasiswaData as $data) {
            $email = strtolower($data['nama']) . '@gmail.com';
            
            // Simpan User
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $data['nama'],
                    'password' => Hash::make('password'),
                ]
            );

            // Assign role Mahasiswa
            $user->assignRole('Mahasiswa');

            // Simpan Mahasiswa
            Mahasiswa::firstOrCreate(
                ['nim' => $data['nim']],
                [
                    'user_id' => $user->id,
                    'id_program_studi' => $prodiNers->id_program_studi,
                    'nama_mahasiswa' => $data['nama'],
                    'no_hp' => '08123456789' . rand(0, 9),
                    'email' => $email,
                ]
            );
        }

        // 3. Data Dosen (10 Orang)
        $dosenData = [
            ['nama' => 'Anton', 'nidn' => 'DSN001'],
            ['nama' => 'Bambang', 'nidn' => 'DSN002'],
            ['nama' => 'Candra', 'nidn' => 'DSN003'],
            ['nama' => 'Doni', 'nidn' => 'DSN004'],
            ['nama' => 'Endang', 'nidn' => 'DSN005'],
            ['nama' => 'Farida', 'nidn' => 'DSN006'],
            ['nama' => 'Gunawan', 'nidn' => 'DSN007'],
            ['nama' => 'Hery', 'nidn' => 'DSN008'],
            ['nama' => 'Irwan', 'nidn' => 'DSN009'],
            ['nama' => 'Joni', 'nidn' => 'DSN010'],
        ];

        foreach ($dosenData as $data) {
            $email = strtolower($data['nama']) . '@gmail.com';

            // Simpan User
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $data['nama'],
                    'password' => Hash::make('password'),
                ]
            );

            // Role dosen tidak diatur sesuai instruksi

            // Simpan Dosen
            Dosen::firstOrCreate(
                ['nidn' => $data['nidn']],
                [
                    'user_id' => $user->id,
                    'nama_dosen' => 'Dr. ' . $data['nama'],
                    'no_hp' => '08223456789' . rand(0, 9),
                    'email' => $email,
                ]
            );
        }

        // 4. Data Penguji Eksternal (10 Orang)
        $pengujiData = [
            ['nama' => 'Kris', 'instansi' => 'RSUD Graha'],
            ['nama' => 'Lukman', 'instansi' => 'RS Bhayangkara'],
            ['nama' => 'Maman', 'instansi' => 'Klinik Sehat'],
            ['nama' => 'Nining', 'instansi' => 'RS Medika'],
            ['nama' => 'Oki', 'instansi' => 'RS Islam'],
            ['nama' => 'Putu', 'instansi' => 'RS Siloam'],
            ['nama' => 'Qomar', 'instansi' => 'Puskesmas Raya'],
            ['nama' => 'Roni', 'instansi' => 'RS Hermina'],
            ['nama' => 'Susi', 'instansi' => 'RS Sentosa'],
            ['nama' => 'Taufik', 'instansi' => 'RS Mitra'],
        ];

        foreach ($pengujiData as $data) {
            $email = strtolower($data['nama']) . '@gmail.com';

            // Simpan Penguji Eksternal
            $penguji = PengujiEksternal::firstOrCreate(
                ['email' => $email],
                [
                    'nama_penguji_eksternal' => 'Penguji ' . $data['nama'],
                    'instansi' => $data['instansi'],
                    'no_hp' => '08323456789' . rand(0, 9),
                    'password' => Hash::make('password'),
                ]
            );

            // Assign role Penguji
            $penguji->assignRole('Penguji');
        }
    }
}
