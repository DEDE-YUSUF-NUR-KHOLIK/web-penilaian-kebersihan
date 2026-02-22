<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PenilaianController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardUserController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get("/", function () {
    return view("welcome");
});

/*
|--------------------------------------------------------------------------
| DASHBOARD USER
|--------------------------------------------------------------------------
*/
Route::get("/dashboard", [DashboardController::class, "index"])
    ->middleware(["auth", "verified"])
    ->name("dashboard");

Route::get("/dashboard/search-kelas", [
    DashboardUserController::class,
    "searchKelas",
]);
Route::get("/dashboard/laporan-kelas/{id}", [
    DashboardUserController::class,
    "laporanKelas",
]);

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware("auth")->group(function () {
    Route::get("/profile", [ProfileController::class, "edit"])->name(
        "profile.edit",
    );

    Route::patch("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );

    Route::delete("/profile", [ProfileController::class, "destroy"])->name(
        "profile.destroy",
    );
});

/*
|--------------------------------------------------------------------------
| VIEWS PENILAI
|--------------------------------------------------------------------------
*/

Route::middleware(["auth", "role:penilai"])
    ->prefix("penilai")
    ->name("penilai.")
    ->group(function () {
        Route::get("/dashboard", function () {
            return view("penilai.dashboard");
        })->name("dashboard");

        Route::get("/penilaian", [PenilaianController::class, "index"])->name(
            "penilaian.index",
        );

        Route::get("/penilaian/input/{id}", [
            PenilaianController::class,
            "input",
        ])->name("penilaian.input");

        Route::post("/penilaian/store", [
            PenilaianController::class,
            "store",
        ])->name("penilaian.store");

        Route::get("/penilaian/detail/{id}", [
            PenilaianController::class,
            "detail",
        ])->name("penilaian.detail");

        Route::get("/penilaian/delete/{id}", [
            PenilaianController::class,
            "destroy",
        ])->name("penilaian.destroy");

        Route::get("/laporan", [LaporanController::class, "index"])->name(
            "laporan.index",
        );

        Route::get("/laporan/export/pdf", [
            LaporanController::class,
            "exportPdf",
        ])->name("laporan.export.pdf");
    });

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(["auth", "role:admin"])
    ->prefix("admin")
    ->name("admin.")
    ->group(function () {
        Route::get("/dashboard", function () {
            return view("admin.dashboard");
        })->name("dashboard");

        /*
|--------------------------------------------------------------------------
| KELAS
|--------------------------------------------------------------------------
*/
        Route::get("/kelas", [KelasController::class, "index"])->name(
            "kelas.index",
        );

        Route::get("/kelas/input", [KelasController::class, "input"])->name(
            "kelas.input",
        );

        Route::post("/kelas/store", [KelasController::class, "store"])->name(
            "kelas.store",
        );

        Route::get("/kelas/{id}/edit", [KelasController::class, "edit"])->name(
            "kelas.edit",
        );

        Route::put("/kelas/{id}/update", [
            KelasController::class,
            "update",
        ])->name("kelas.update");

        Route::delete("/kelas/{id}/destroy", [
            KelasController::class,
            "destroy",
        ])->name("kelas.destroy");

        /*
|--------------------------------------------------------------------------
| PENILAIAN
|--------------------------------------------------------------------------
*/
        Route::get("/penilaian", [PenilaianController::class, "index"])->name(
            "penilaian.index",
        );

        Route::get("/penilaian/input/{id}", [
            PenilaianController::class,
            "input",
        ])->name("penilaian.input");

        Route::post("/penilaian/store", [
            PenilaianController::class,
            "store",
        ])->name("penilaian.store");

        Route::get("/penilaian/detail/{id}", [
            PenilaianController::class,
            "detail",
        ])->name("penilaian.detail");

        Route::delete("/penilaian/{id}", [
            PenilaianController::class,
            "destroy",
        ])->name("penilaian.destroy");

        /*
|--------------------------------------------------------------------------
| KRITERIA
|--------------------------------------------------------------------------
*/
        Route::get("/kriteria", [KriteriaController::class, "index"])->name(
            "kriteria.index",
        );

        Route::get("/kriteria/input", [
            KriteriaController::class,
            "input",
        ])->name("kriteria.input");

        Route::post("/kriteria/store", [
            KriteriaController::class,
            "store",
        ])->name("kriteria.store");

        Route::get("/kriteria/edit/{id}", [
            KriteriaController::class,
            "edit",
        ])->name("kriteria.edit");

        Route::put("/kriteria/update/{id}", [
            KriteriaController::class,
            "update",
        ])->name("kriteria.update");

        Route::delete("/kriteria/delete/{id}", [
            KriteriaController::class,
            "destroy",
        ])->name("kriteria.destroy");

        /*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/
        Route::get("/laporan", [LaporanController::class, "index"])->name(
            "laporan.index",
        );

        Route::get("/laporan/export/pdf", [
            LaporanController::class,
            "exportPdf",
        ])->name("laporan.export.pdf");

        /*
|--------------------------------------------------------------------------
| USERS
|--------------------------------------------------------------------------
*/

        // index
        Route::get("/users", [UserController::class, "index"])->name(
            "users.index",
        );

        // tambah (INPUT)
        Route::get("/users/input", [UserController::class, "input"])->name(
            "users.input",
        );

        // simpan
        Route::post("/users/store", [UserController::class, "store"])->name(
            "users.store",
        );

        // edit
        Route::get("/users/{id}/edit", [UserController::class, "edit"])->name(
            "users.edit",
        );

        // update
        Route::put("/users/{id}/update", [
            UserController::class,
            "update",
        ])->name("users.update");

        // delete
        Route::delete("/users/{id}", [UserController::class, "destroy"])->name(
            "users.destroy",
        );
    });

require __DIR__ . "/auth.php";
