<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('programStudi')->orderBy('nama_mahasiswa', 'asc')->get();
        $totalMahasiswa = Mahasiswa::count();
        $totalProdi = ProgramStudi::count();
        $programStudis = ProgramStudi::withCount('mahasiswa')->get();
        return view('internal.user.mahasiswa.index', compact('mahasiswa', 'totalMahasiswa', 'totalProdi', 'programStudis'));
    }

    public function create()
    {
        $prodi = ProgramStudi::all();
        return view('internal.user.mahasiswa.create', compact('prodi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mahasiswa' => 'required|string|max:150',
            'nim' => 'required|string|max:20|unique:mahasiswa,nim',
            'id_program_studi' => 'required|exists:program_studi,id_program_studi',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email|unique:mahasiswa,email',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_mahasiswa.required' => 'Nama lengkap wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'id_program_studi.required' => 'Program studi wajib dipilih.',
            'id_program_studi.exists' => 'Program studi tidak valid.',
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
                $fotoPath = $request->file('foto')->store('foto-mahasiswa', 'public');
            }

            $user = User::create([
                'name' => $request->nama_mahasiswa,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('Mahasiswa');

            Mahasiswa::create([
                'user_id' => $user->id,
                'id_program_studi' => $request->id_program_studi,
                'nim' => $request->nim,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'foto' => $fotoPath,
            ]);

            DB::commit();
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id_mahasiswa)
    {
        $mahasiswa = Mahasiswa::findOrFail($id_mahasiswa);
        $prodi = ProgramStudi::all();
        return view('internal.user.mahasiswa.edit', compact('mahasiswa', 'prodi'));
    }

    public function update(Request $request, $id_mahasiswa)
    {
        $mahasiswa = Mahasiswa::findOrFail($id_mahasiswa);

        $request->validate([
            'nama_mahasiswa' => 'required|string|max:150',
            'nim' => 'required|string|max:20|unique:mahasiswa,nim,' . $id_mahasiswa . ',id_mahasiswa',
            'id_program_studi' => 'required|exists:program_studi,id_program_studi',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:mahasiswa,email,' . $id_mahasiswa . ',id_mahasiswa|unique:users,email,' . ($mahasiswa->user_id ?? 0),
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_mahasiswa.required' => 'Nama lengkap wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'id_program_studi.required' => 'Program studi wajib dipilih.',
            'id_program_studi.exists' => 'Program studi tidak valid.',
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
            $user = $mahasiswa->user;
            if ($user) {
                $userData = [
                    'name' => $request->nama_mahasiswa,
                    'email' => $request->email,
                ];
                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }
                $user->update($userData);
            }

            $fotoPath = $mahasiswa->foto;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto-mahasiswa', 'public');
            }

            $mahasiswa->update([
                'id_program_studi' => $request->id_program_studi,
                'nim' => $request->nim,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'foto' => $fotoPath,
            ]);

            DB::commit();
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id_mahasiswa)
    {
        $mahasiswa = Mahasiswa::findOrFail($id_mahasiswa);
        DB::beginTransaction();
        try {
            $user = $mahasiswa->user;
            $mahasiswa->user_id = null;
            $mahasiswa->save();

            if ($user) {
                $user->delete();
            }
            $mahasiswa->delete();

            DB::commit();
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('mahasiswa.index')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
