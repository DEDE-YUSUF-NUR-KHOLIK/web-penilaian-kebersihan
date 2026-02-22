<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Models\Penilaian;

class PenilaianController extends Controller
{
    // Tampilkan semua kelas + search
    public function index(Request $request)
    {
        $search = $request->search;

        $kelas = \App\Models\Kelas::with("penilaian")
            ->when($search, function ($q) use ($search) {
                $q->where("nama_kelas", "like", "%$search%");
            })
            ->get();

        return view("admin.penilaian.index", compact("kelas", "search"));
    }

    // Input
    public function input($id)
    {
        $kelas = \App\Models\Kelas::findOrFail($id);

        // Semua role pakai view admin
        return view("admin.penilaian.input", compact("kelas"));
    }

    // Form input nilai
    public function store(Request $request)
    {
        $request->validate([
            "kelas_id" => "required",
            "tanggal" => "required|date",
            "lantai" => "required|numeric",
            "meja" => "required|numeric",
            "dinding" => "required|numeric",
            "jendela" => "required|numeric",
            "foto" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
        ]);

        $rata =
            ($request->lantai +
                $request->meja +
                $request->dinding +
                $request->jendela) /
            4;

        $namaFile = null;

        if ($request->hasFile("foto")) {
            $namaFile = $request->file("foto")->store("penilaian", "public");
        }

        \App\Models\Penilaian::create([
            "kelas_id" => $request->kelas_id,
            "tanggal" => $request->tanggal,
            "lantai" => $request->lantai,
            "meja" => $request->meja,
            "dinding" => $request->dinding,
            "jendela" => $request->jendela,
            "rata_rata" => $rata,
            "total_nilai" => $rata,
            "foto" => $namaFile,
        ]);

        return redirect(
            auth()->user()->role === "admin"
                ? "/admin/penilaian"
                : "/penilai/penilaian",
        )->with("success", "Penilaian berhasil ditambahkan.");
    }

    public function detail($id)
    {
        $kelas = \App\Models\Kelas::findOrFail($id);

        $penilaian = \App\Models\Penilaian::where("kelas_id", $id)
            ->orderBy("tanggal", "desc")
            ->get();

        return view("admin.penilaian.detail", compact("kelas", "penilaian"));
    }

    public function destroy($id)
    {
        \App\Models\Penilaian::findOrFail($id)->delete();

        return redirect(
            auth()->user()->role === "admin"
                ? "/admin/penilaian"
                : "/penilai/penilaian",
        )->with("success", "Data penilaian berhasil dihapus");
    }

    public function __construct()
    {
        $this->middleware("auth");

        $this->middleware("role:admin")->except([
            "index",
            "input",
            "detail",
            "store",
            "destroy",
        ]);
    }
}
