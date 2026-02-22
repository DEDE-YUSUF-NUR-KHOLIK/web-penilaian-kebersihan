@extends('admin.layouts.app')

@section('content')

<h2>Edit Kriteria</h2>

<div style="background:white;padding:25px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.08);max-width:600px;">

    @if($errors->any())
        <div style="background:#dc2626;color:white;padding:10px;border-radius:6px;margin-bottom:15px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.kriteria.update', $kriteria->id) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold;">Nama Kriteria</label>
            <input type="text"
                   name="nama_kriteria"
                   value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}"
                   required
                   style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="font-weight:bold;">Bobot</label>
            <input type="number"
                   name="bobot"
                   value="{{ old('bobot', $kriteria->bobot) }}"
                   required
                   style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;">
        </div>

        <div style="display:flex;gap:10px;">

            <button type="submit"
                style="background:#16a34a;color:white;padding:8px 15px;border-radius:6px;border:none;">
                Update
            </button>

            <a href="{{ route('admin.kriteria.index') }}"
               style="background:gray;color:white;padding:8px 15px;border-radius:6px;text-decoration:none;">
               Kembali
            </a>

        </div>

    </form>

</div>

@endsection
