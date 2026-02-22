@extends('admin.layouts.app')

@section('content')

<h2>Tambah Data Kelas</h2>

<div style="background:white;padding:20px;border-radius:10px;">
<form action="{{ route('admin.kelas.store') }}" method="POST">
    @csrf

    <div style="margin-bottom:10px;">
        <label>Nama Kelas</label><br>
        <input type="text" name="nama_kelas" required style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Tingkat</label><br>
        <input type="number" name="tingkat" required style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Jurusan</label><br>
        <input type="text" name="jurusan" required style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Wali Kelas</label><br>
        <input type="text" name="wali_kelas" style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Status</label><br>
        <select name="status" style="width:100%;padding:8px;">
            <option value="Sudah Dinilai">Sudah Dinilai</option>
            <option value="Belum Dinilai">Belum Dinilai</option>
        </select>
    </div>

    <button style="background:#16a34a;color:white;padding:10px 15px;border:none;border-radius:5px;">
        Simpan
    </button>
</form>
</div>

@endsection
