@extends('admin.layouts.app')

@section('content')

<h2>Edit Data Kelas</h2>

<div style="background:white;padding:20px;border-radius:10px;">
<form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div style="margin-bottom:10px;">
        <label>Nama Kelas</label><br>
        <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" required style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Tingkat</label><br>
        <input type="number" name="tingkat" value="{{ $kelas->tingkat }}" required style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Jurusan</label><br>
        <input type="text" name="jurusan" value="{{ $kelas->jurusan }}" required style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Wali Kelas</label><br>
        <input type="text" name="wali_kelas" value="{{ $kelas->wali_kelas }}" style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Status</label><br>
        <select name="status" style="width:100%;padding:8px;">
            <option value="Sudah Dinilai" {{ $kelas->status == 'Sudah Dinilai' ? 'selected' : '' }}>Sudah Dinilai</option>
            <option value="Belum Dinilai" {{ $kelas->status == 'Belum Dinilai' ? 'selected' : '' }}>Belum Dinilai</option>
        </select>
    </div>

    <button style="background:blue;color:white;padding:10px 15px;border:none;border-radius:5px;">
        Update
    </button>
</form>
</div>

@endsection
