<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dosen;

class DekanKaprodiController extends Controller
{
    public function index()
    {
        $dosen = Dosen::whereHas('user.roles', function ($q) {
            $q->whereIn('name', ['Dekan', 'Kaprodi']);
        })
            ->with('user.roles')
            ->orderBy('nama_dosen', 'asc')
            ->get();

        return view('internal.user.dekan-kaprodi.index', compact('dosen'));
    }
}
