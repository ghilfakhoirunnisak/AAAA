<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::orderBy('nama_dosen', 'asc')->get();
        return view('internal.user.dosen.index', compact('dosen'));
    }

    public function create()
    {
        return view('internal.user.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dosen' => 'required|string|max:150',
            'nidn' => 'required|string|max:20|unique:dosen,nidn',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email|unique:dosen,email',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_dosen.required' => 'Nama lengkap wajib diisi.',
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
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
                $fotoPath = $request->file('foto')->store('foto-dosen', 'public');
            }

            // Simpan ke tabel users
            $user = User::create([
                'name' => $request->nama_dosen,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Simpan ke tabel dosen
            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $request->nidn,
                'nama_dosen' => $request->nama_dosen,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'foto' => $fotoPath,
            ]);

            DB::commit();
            return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id_dosen)
    {
        $dosen = Dosen::findOrFail($id_dosen);
        return view('internal.user.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id_dosen)
    {
        $dosen = Dosen::findOrFail($id_dosen);

        $request->validate([
            'nama_dosen' => 'required|string|max:150',
            'nidn' => 'required|string|max:20|unique:dosen,nidn,' . $id_dosen . ',id_dosen',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:dosen,email,' . $id_dosen . ',id_dosen|unique:users,email,' . ($dosen->user_id ?? 0),
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_dosen.required' => 'Nama lengkap wajib diisi.',
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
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
            $user = $dosen->user;
            if ($user) {
                $userData = [
                    'name' => $request->nama_dosen,
                    'email' => $request->email,
                ];
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                $user->update($userData);
            }

            $fotoPath = $dosen->foto;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto-dosen', 'public');
            }

            $dosen->update([
                'nidn' => $request->nidn,
                'nama_dosen' => $request->nama_dosen,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'foto' => $fotoPath,
            ]);

            DB::commit();
            return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id_dosen)
    {
        $dosen = Dosen::findOrFail($id_dosen);
        $dosen->delete();
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}
