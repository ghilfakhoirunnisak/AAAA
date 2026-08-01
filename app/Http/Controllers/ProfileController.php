<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profileType = 'admin';
        $profile = null;

        if ($user->mahasiswa) {
            $profileType = 'mahasiswa';
            $profile = $user->mahasiswa;
        } elseif ($user->dosen) {
            $profileType = 'dosen';
            $profile = $user->dosen;
        }

        return view('internal.profil.index', compact('user', 'profileType', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $profile = $user->mahasiswa ?? $user->dosen;

        // Nama Lengkap and Email are read-only on this page (managed by an admin elsewhere);
        // only the phone number and photo can be self-updated here.
        $rules = [
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
        $messages = [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ];
        if ($profile) {
            $rules['no_hp'] = 'nullable|string|max:20';
        }

        $validated = $request->validate($rules, $messages);

        try {
            if ($profile) {
                $profileData = [];

                if (array_key_exists('no_hp', $validated)) {
                    $profileData['no_hp'] = $validated['no_hp'];
                }

                if ($request->hasFile('foto')) {
                    $folder = $profile instanceof Mahasiswa ? 'foto-mahasiswa' : 'foto-dosen';
                    $profileData['foto'] = $request->file('foto')->store($folder, 'public');
                }

                if (!empty($profileData)) {
                    $profile->update($profileData);
                }
            }
        } catch (\Exception $e) {
            return redirect()->route('profil.index')->with('error', $e->getMessage());
        }

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function switchRole(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'role' => 'required|string',
        ]);

        if (!method_exists($user, 'hasRole') || !$user->hasRole($request->role)) {
            abort(403, 'Anda tidak memiliki role tersebut.');
        }

        session(['active_role' => $request->role]);

        return redirect()->back()->with('success', 'Role aktif berhasil diubah ke ' . $request->role . '.');
    }
}
