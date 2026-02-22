<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $penilaian = \App\Models\Penilaian::with("kelas")
            ->when($search, function ($q) use ($search) {
                $q->whereHas("kelas", function ($k) use ($search) {
                    $k->where("nama_kelas", "like", "%$search%")
                        ->orWhere("tingkat", "like", "%$search%")
                        ->orWhere("jurusan", "like", "%$search%");
                })->orWhere("tanggal", "like", "%$search%");
            })
            ->orderBy("tanggal", "desc")
            ->get();

        return view("admin.laporan.index", compact("penilaian", "search"));
    }

    public function exportPdf()
    {
        $penilaian = \App\Models\Penilaian::with("kelas")
            ->orderBy("tanggal", "desc")
            ->get();

        $pdf = Pdf::loadView("admin.laporan.pdf", compact("penilaian"));

        return $pdf->download("laporan-penilaian.pdf");
    }
}
