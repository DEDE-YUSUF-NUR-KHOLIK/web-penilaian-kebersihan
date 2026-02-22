@extends('admin.layouts.app')

@section('content')

<style>
    .card-box {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        max-width: 600px;
    }

    label {
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
        font-weight: 600;
    }

    input {
        width: 100%;
        padding: 8px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 12px;
    }

    .btn-green {
        background: #16a34a;
        color: white;
        padding: 8px 15px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-green:hover {
        background: #15803d;
    }
</style>

<h2>Tambah Kriteria</h2>

<div class="card-box">

<form method="POST" action="{{ route('admin.kriteria.store') }}">
    @csrf

    <label>Nama Kriteria</label>
    <input type="text" name="nama_kriteria" required>

    <label>Bobot</label>
    <input type="number" name="bobot" required>

    <button type="submit" class="btn-green">Simpan</button>
</form>

</div>

@endsection
