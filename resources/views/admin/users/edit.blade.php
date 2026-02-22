@extends('admin.layouts.app')

@section('content')

<h2>Edit User</h2>

<div style="background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);max-width:500px;">

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="name" value="{{ $user->name }}" required
            style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #ccc;">

        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" required
            style="width:100%;padding:8px;margin-bottom:10px;border-radius:6px;border:1px solid #ccc;">

        <label>Password Baru (opsional)</label>
        <input type="password" name="password"
            style="width:100%;padding:8px;margin-bottom:15px;border-radius:6px;border:1px solid #ccc;">

        <button style="background:blue;color:white;padding:8px 15px;border:none;border-radius:6px;">
            Update
        </button>

        <button type="button"
            onclick="window.location='{{ route('admin.users.index') }}'"
            style="background:gray;color:white;padding:8px 15px;border:none;border-radius:6px;">
            Kembali
        </button>

    </form>

</div>

@endsection
