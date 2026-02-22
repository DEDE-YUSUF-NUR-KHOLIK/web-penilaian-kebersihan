@extends('admin.layouts.app')

@section('content')

<style>
    .dashboard-title {
        color: #1b5e20;
        margin-bottom: 2.5rem;
    }

    .dashboard-description {
        background: white;
        padding: 18px 22px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        border-left: 5px solid #2e7d32;
        margin-bottom: 2.5rem;
        line-height: 1.7;
        color: #444;
        font-size: 1rem;
        text-align: justify;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        transition: 0.3s;
        border-left: 5px solid #2e7d32;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
    }

    .dashboard-card h4 {
        color: #2e7d32;
        margin-bottom: 10px;
    }

    .dashboard-card p {
        margin-bottom: 15px;
        color: #666;
        font-size: 14px;
    }

    .dashboard-card a {
        display: inline-block;
        padding: 8px 14px;
        background: #2e7d32;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .dashboard-card a:hover {
        background: #1b5e20;
    }

    .dashboard-table {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    }

    .dashboard-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-table th, .dashboard-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .dashboard-table th {
        color: #2e7d32;
    }
</style>

<h3 class="dashboard-title">Dashboard Admin</h3>
<p class="dashboard-description">
    Halaman ini menampilkan ringkasan informasi terkait pengelolaan data kelas,
    hasil penilaian kebersihan, serta aktivitas pengguna dalam Sistem Penilaian Kebersihan SMKN 1 Maja.
    Melalui dashboard ini, administrator dapat memantau perkembangan penilaian secara menyeluruh
     dan mengambil keputusan secara tepat berdasarkan data yang tersedia.
</p>

{{-- ===== RINGKASAN DATA ===== --}}
<div class="dashboard-cards">

    <div class="dashboard-card">
        <h4>Total Kelas</h4>
        <p style="font-size:22px;font-weight:bold;">
            {{ \App\Models\Kelas::count() }}
        </p>
        <a href="{{ route('admin.kelas.index') }}">Lihat Data</a>
    </div>

    <div class="dashboard-card">
        <h4>Total Penilaian</h4>
        <p style="font-size:22px;font-weight:bold;">
            {{ \App\Models\Penilaian::count() }}
        </p>
        <a href="{{ route('admin.penilaian.index') }}">Lihat Penilaian</a>
    </div>

    <div class="dashboard-card">
        <h4>Total Pengguna</h4>
        <p style="font-size:22px;font-weight:bold;">
            {{ \App\Models\User::count() }}
        </p>
        <a href="{{ route('admin.users.index') }}">Kelola User</a>
    </div>

    <div class="dashboard-card">
        <h4>Laporan Penilaian</h4>
        <p style="font-size:22px;font-weight:bold;">
            {{ \App\Models\Penilaian::whereDate('tanggal', now())->count() }}
        </p>
        <a href="{{ route('admin.laporan.index') }}">Lihat Laporan</a>
    </div>

</div>

{{-- ===== PENILAIAN TERBARU ===== --}}
<div class="dashboard-table">
    <h4 style="color:#2e7d32;margin-bottom:15px;">Penilaian Terbaru</h4>

    <div style="max-height: 120px; overflow-y: auto; scrollbar-width: none;">
        <table>
            <thead style="background-color: #f2f2f2; position: sticky; top: 0;">
                <tr>
                    <th>Nama Kelas</th>
                    <th>Tanggal</th>
                    <th>Rata-Rata</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Penilaian::with('kelas')->latest()->take(5)->get() as $item)
                    <tr>
                        <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->rata_rata }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
