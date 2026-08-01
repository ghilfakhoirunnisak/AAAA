<?php

namespace App\Http\Controllers\Eksternal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $penguji = Auth::guard('eksternal')->user();

        return view('eksternal.profil.index', compact('penguji'));
    }

    public function update(Request $request)
    {
        $penguji = Auth::guard('eksternal')->user();

        $validated = $request->validate([
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = [
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-penguji', 'public');
        }

        $penguji->update($data);

        return redirect()->route('eksternal.profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
