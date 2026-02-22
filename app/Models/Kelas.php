<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = [
        "nama_kelas",
        "tingkat",
        "jurusan",
        "wali_kelas",
        "status",
    ];

    public function penilaian()
    {
        return $this->hasMany(\App\Models\Penilaian::class);
    }
}
