<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body { font-family: Arial; margin:0; }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1b5e20;
            color: white;
            position: fixed;
        }
        .sidebar a {
            display: block;
            padding: 12px;
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #374151;
        }
        .content {
            margin-left: 220px;
            padding: 20px;
        }
        .card {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="sidebar">
   <ul>
       {{-- ================= ADMIN ================= --}}
       @if(auth()->user()->role === 'admin')
        <h3 style="padding:12px;">Admin Panel</h3>

           <a href="{{ route('admin.dashboard') }}">Dashboard</a>
           <a href="{{ route('admin.kelas.index') }}">Data Kelas</a>
           <a href="{{ route('admin.kriteria.index') }}">Kriteria</a>
           <a href="{{ route('admin.penilaian.index') }}">Penilaian</a>
           <a href="{{ route('admin.laporan.index') }}">Laporan</a>
           <a href="{{ route('admin.users.index') }}">Users</a>

       @endif


       {{-- ================= PENILAI ================= --}}
       @if(auth()->user()->role === 'penilai')
           <h3 style="padding:12px;">Panel Penilai</h3>

           <a href="{{ route('penilai.dashboard') }}">Dashboard</a>
           <a href="{{ route('penilai.penilaian.index') }}">Penilaian</a>
           <a href="{{ route('penilai.laporan.index') }}">Laporan</a>
       @endif
</ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="width:100%;padding:12px;border:none;background:#0FFFF;color:black;">
            Logout
        </button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
