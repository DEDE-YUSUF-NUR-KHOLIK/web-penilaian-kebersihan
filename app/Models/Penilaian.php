<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = "penilaian";

    protected $fillable = [
        "kelas_id",
        "tanggal",
        "lantai",
        "meja",
        "dinding",
        "jendela",
        "rata_rata",
        "foto",
    ];

    public function kelas()
    {
        return $this->belongsTo(\App\Models\Kelas::class);
    }
}
