<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ClientSSO;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SyncKaryawan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-karyawan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync employee (karyawan) data from SSO API';

    /**
     * Execute the console command.
     */
    public function handle(ClientSSO $clientSSO)
    {
        $this->info('Starting employee synchronization from SSO...');

        DB::beginTransaction();
        try {
            $apiKaryawan = $clientSSO->getKaryawanFromApi();
            $total = count($apiKaryawan);
            $this->info("Found {$total} employees to process.");

            $count = 0;
            foreach ($apiKaryawan as $item) {
                $nik = $item['id_penduduk'];
                $nama = $item['nama_penduduk'];
                $email = strtolower($nik) . '@sso.unuja.ac.id';
                $no_hp = '-';

                $this->line("Processing: {$nama} ({$nik})");

                // Find or create User
                $user = User::where('email', $email)->first();
                if (!$user) {
                    $user = User::create([
                        'name' => $nama,
                        'email' => $email,
                        'password' => Hash::make('password'),
                    ]);
                    $this->line("  -> Created User: {$email}");
                } else {
                    $user->update([
                        'name' => $nama,
                    ]);
                    $this->line("  -> Updated User: {$email}");
                }

                // Determine Spatie Role based on 'struktur'
                $struktur = strtolower($item['struktur'] ?? '');
                $roleName = 'TU';

                if (str_contains($struktur, 'dekan')) {
                    $roleName = 'Dekan';
                } elseif (str_contains($struktur, 'kaprodi') || str_contains($struktur, 'ketua prodi')) {
                    $roleName = 'Kaprodi';
                } elseif (str_contains($struktur, 'laboratorium') || str_contains($struktur, 'lab')) {
                    $roleName = 'Petugas Lab';
                } elseif (str_contains($struktur, 'tata usaha') || str_contains($struktur, 'staf') || str_contains($struktur, 'administrasi') || str_contains($struktur, 'tu')) {
                    $roleName = 'TU';
                }

                // Sync/assign Spatie role
                if (!$user->hasRole($roleName)) {
                    $user->syncRoles([$roleName]);
                    $this->line("  -> Assigned role: {$roleName}");
                }

                // Create or update Karyawan
                Karyawan::updateOrCreate(
                    ['nik' => $nik],
                    [
                        'user_id' => $user->id,
                        'nama_karyawan' => $nama,
                        'no_hp' => $no_hp,
                        'email' => $email,
                    ]
                );

                $count++;
            }

            DB::commit();
            $this->info("Successfully synchronized {$count} employee records.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Failed to sync: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
