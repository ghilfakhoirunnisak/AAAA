<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dosen;

class PetugasLabController extends Controller
{
    public function index()
    {
        $dosen = Dosen::whereHas('user.roles', function ($q) {
            $q->where('name', 'Petugas Lab');
        })
            ->with('user.roles')
            ->orderBy('nama_dosen', 'asc')
            ->get();

        return view('internal.user.petugas-lab.index', compact('dosen'));
    }
}
