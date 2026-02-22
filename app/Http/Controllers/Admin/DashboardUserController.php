<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Models\Penilaian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardUserController extends Controller
{
    public function index()
    {
        $totalPenilaian = Penilaian::count();

        $rataRata =
            Penilaian::where("tanggal", ">=", Carbon::now()->subDays(7))->avg(
                "rata_rata",
            ) ?? 0;

        $today = Penilaian::whereDate("tanggal", Carbon::today())->exists();

        $statusHariIni = $today ? "Sudah Dinilai" : "Belum Dinilai";

        $chartData = Penilaian::join(
            "kelas",
            "penilaian.kelas_id",
            "=",
            "kelas.id",
        )
            ->where("penilaian.tanggal", ">=", Carbon::now()->subDays(7))
            ->select(
                "kelas.nama_kelas",
                DB::raw("AVG(penilaian.rata_rata) as rata"),
            )
            ->groupBy("kelas.nama_kelas")
            ->orderByDesc("rata")
            ->get();

        return view(
            "dashboard",
            compact("totalPenilaian", "rataRata", "statusHariIni", "chartData"),
        );
    }

    // cari kelas
    public function searchKelas(Request $request)
    {
        $search = $request->search;

        $kelas = Kelas::where("nama_kelas", "like", "%$search%")
            ->limit(10)
            ->get(["id", "nama_kelas"]);

        return response()->json($kelas);
    }

    // ambil laporan berdasarkan kelas
    public function laporanKelas($id)
    {
        $data = Penilaian::where("kelas_id", $id)
            ->orderBy("tanggal", "desc")
            ->get();

        return response()->json($data);
    }
}
