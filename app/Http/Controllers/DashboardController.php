<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPenilaian = Penilaian::count();

        $rataRata =
            Penilaian::whereDate(
                "tanggal",
                ">=",
                Carbon::today()->subDays(7),
            )->avg("rata_rata") ?? 0;

        $statusHariIni = Penilaian::whereDate(
            "tanggal",
            Carbon::today(),
        )->exists()
            ? "Sudah Dinilai"
            : "Belum Dinilai";

        // =========================
        // DATA CHART (7 hari terakhir)
        // =========================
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
}
