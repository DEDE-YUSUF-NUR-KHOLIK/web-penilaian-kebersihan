<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy("id", "asc")->get();

        return view("admin.kelas.index", compact("kelas"));
    }
}
