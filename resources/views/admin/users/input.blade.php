@extends('admin.layouts.app')

@section('content')

<h2>Tambah User</h2>

<div style="background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);max-width:500px;">

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" required
            style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #ccc;">

        <label>Email</label>
        <input type="email" name="email" required
            style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #ccc;">

        <label>Password</label>
        <input type="password" name="password" required
            style="width:100%;padding:8px;margin-bottom:15px;border-radius:6px;border:1px solid #ccc;">

        <label>Role</label>
        <select name="role" value="role">
            <option value="admin">Admin</option>
            <option value="penilai">Penilai</option>
            <option value="guru">Guru</option>
        </select>

        <br><br>

        <button style="background:#16a34a;color:white;padding:8px 15px;border:none;border-radius:6px;">
            Simpan
        </button>

        <button type="button"
            onclick="window.location='{{ route('admin.users.index') }}'"
            style="background:gray;color:white;padding:8px 15px;border:none;border-radius:6px;">
            Kembali
        </button>

    </form>

</div>

@endsection
