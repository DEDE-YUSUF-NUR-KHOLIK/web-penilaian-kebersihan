<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy("id", "asc")->get();
        return view("admin.kriteria.index", compact("kriteria"));
    }

    public function input()
    {
        return view("admin.kriteria.input");
    }

    public function store(Request $request)
    {
        $request->validate([
            "nama_kriteria" => "required",
            "bobot" => "required|numeric",
        ]);

        Kriteria::create($request->all());

        return redirect()
            ->route("admin.kriteria.index")
            ->with("success", "Kriteria berhasil ditambahkan");
    }

    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view("admin.kriteria.edit", compact("kriteria"));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            "nama_kriteria" => "required",
            "bobot" => "required|numeric",
        ]);

        Kriteria::findOrFail($id)->update($request->all());

        return redirect()
            ->route("admin.kriteria.index")
            ->with("success", "Kriteria berhasil diupdate");
    }

    public function destroy($id)
    {
        Kriteria::findOrFail($id)->delete();

        return redirect()
            ->route("admin.kriteria.index")
            ->with("success", "Kriteria berhasil dihapus");
    }
}
