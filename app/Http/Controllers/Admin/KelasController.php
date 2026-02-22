<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $search = $request->search;

        $kelas = \App\Models\Kelas::when($search, function ($q) use ($search) {
            $q->where("nama_kelas", "like", "%$search%")
                ->orWhere("tingkat", "like", "%$search%")
                ->orWhere("jurusan", "like", "%$search%");
        })
            ->orderBy("id", "asc")
            ->get();

        return view("admin.kelas.index", compact("kelas", "search"));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function input()
    {
        return view("admin.kelas.input");
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            "nama_kelas" => "required",
            "tingkat" => "required",
            "jurusan" => "required",
            "wali_kelas" => "nullable",
            "status" => "required",
        ]);

        Kelas::create($request->all());

        return redirect()
            ->route("admin.kelas.index")
            ->with("success", "Data kelas berhasil ditambahkan");
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view("admin.kelas.edit", compact("kelas"));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            "nama_kelas" => "required",
            "tingkat" => "required",
            "jurusan" => "required",
            "wali_kelas" => "nullable",
            "status" => "required",
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());

        return redirect()
            ->route("admin.kelas.index")
            ->with("success", "Data kelas berhasil diupdate");
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()
            ->route("admin.kelas.index")
            ->with("success", "Data kelas berhasil dihapus");
    }
}
