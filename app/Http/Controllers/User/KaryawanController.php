<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::orderBy('nama_karyawan', 'asc')->get();
        return view('internal.user.karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('internal.user.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_karyawan' => 'required|string|max:150',
            'nik' => 'required|string|max:20|unique:karyawan,nik',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email|unique:karyawan,email',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_karyawan.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'no_hp.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto-karyawan', 'public');
            }

            // Simpan ke tabel users
            $user = User::create([
                'name' => $request->nama_karyawan,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Simpan ke tabel karyawan
            Karyawan::create([
                'user_id' => $user->id,
                'nik' => $request->nik,
                'nama_karyawan' => $request->nama_karyawan,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'foto' => $fotoPath,
            ]);

            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id_karyawan)
    {
        $karyawan = Karyawan::findOrFail($id_karyawan);
        return view('internal.user.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id_karyawan)
    {
        $karyawan = Karyawan::findOrFail($id_karyawan);

        $request->validate([
            'nama_karyawan' => 'required|string|max:150',
            'nik' => 'required|string|max:20|unique:karyawan,nik,' . $id_karyawan . ',id_karyawan',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:karyawan,email,' . $id_karyawan . ',id_karyawan|unique:users,email,' . ($karyawan->user_id ?? 0),
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_karyawan.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'no_hp.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $user = $karyawan->user;
            if ($user) {
                $userData = [
                    'name' => $request->nama_karyawan,
                    'email' => $request->email,
                ];
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                $user->update($userData);
            }

            $fotoPath = $karyawan->foto;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto-karyawan', 'public');
            }

            $karyawan->update([
                'nik' => $request->nik,
                'nama_karyawan' => $request->nama_karyawan,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'foto' => $fotoPath,
            ]);

            DB::commit();
            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function sync(\App\Services\ClientSSO $clientSSO)
    {
        DB::beginTransaction();
        try {
            $apiKaryawan = $clientSSO->getKaryawanFromApi();
            $count = 0;

            foreach ($apiKaryawan as $item) {
                $nik = $item['id_penduduk'];
                $nama = $item['nama_penduduk'];
                $email = strtolower($nik) . '@sso.unuja.ac.id';
                $no_hp = '-';

                // Find or create User
                $user = User::where('email', $email)->first();
                if (!$user) {
                    $user = User::create([
                        'name' => $nama,
                        'email' => $email,
                        'password' => Hash::make('password'),
                    ]);
                } else {
                    $user->update([
                        'name' => $nama,
                    ]);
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
            return redirect()->route('karyawan.index')->with('success', "Berhasil sinkronisasi {$count} data karyawan dari SSO.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('karyawan.index')->with('error', "Gagal melakukan sinkronisasi: " . $e->getMessage());
        }
    }

    public function destroy($id_karyawan)
    {
        $karyawan = Karyawan::findOrFail($id_karyawan);
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
