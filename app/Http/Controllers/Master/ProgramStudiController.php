<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index()
    {
        $programStudi = ProgramStudi::orderBy('nama_program_studi', 'asc')->get();
        return view('internal.master.prodi.index', compact('programStudi'));
    }
}
