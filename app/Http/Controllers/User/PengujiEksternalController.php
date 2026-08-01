<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PengujiEksternal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PengujiEksternalController extends Controller
{
    public function index()
    {
        $pengujiEksternal = PengujiEksternal::orderBy('nama_penguji_eksternal', 'asc')->get();
        return view('internal.user.penguji-eksternal.index', compact('pengujiEksternal'));
    }

    public function create()
    {
        return view('internal.user.penguji-eksternal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penguji_eksternal' => 'required|string|max:150',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:penguji_eksternal,email',
            'password' => 'required|string|min:6',
            'instansi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_penguji_eksternal.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'No. Telepon / WhatsApp wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'instansi.required' => 'Instansi wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto-penguji', 'public');
            }

            $penguji = PengujiEksternal::create([
                'nama_penguji_eksternal' => $request->nama_penguji_eksternal,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'instansi' => $request->instansi,
                'foto' => $fotoPath,
            ]);

            $penguji->assignRole('Penguji');

            DB::commit();
            return redirect()
                ->route('penguji-eksternal.index')
                ->with('success', 'Data penguji eksternal berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id_penguji_eksternal)
    {
        $penguji = PengujiEksternal::findOrFail($id_penguji_eksternal);
        return view('internal.user.penguji-eksternal.edit', compact('penguji'));
    }

    public function update(Request $request, $id_penguji_eksternal)
    {
        $penguji = PengujiEksternal::findOrFail($id_penguji_eksternal);

        $request->validate([
            'nama_penguji_eksternal' => 'required|string|max:150',
            'no_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:penguji_eksternal,email,' . $id_penguji_eksternal . ',id_penguji_eksternal',
            'password' => 'nullable|string|min:6',
            'instansi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_penguji_eksternal.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'No. Telepon / WhatsApp wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'instansi.required' => 'Instansi wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $fotoPath = $penguji->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-penguji', 'public');
        }

        $data = [
            'nama_penguji_eksternal' => $request->nama_penguji_eksternal,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'instansi' => $request->instansi,
            'foto' => $fotoPath,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $penguji->update($data);

        return redirect()
            ->route('penguji-eksternal.index')
            ->with('success', 'Data penguji eksternal berhasil diperbarui.');
    }

    public function destroy($id_penguji_eksternal)
    {
        $penguji = PengujiEksternal::findOrFail($id_penguji_eksternal);
        $penguji->delete();

        return redirect()
            ->route('penguji-eksternal.index')
            ->with('success', 'Data penguji eksternal berhasil dihapus.');
    }
}
