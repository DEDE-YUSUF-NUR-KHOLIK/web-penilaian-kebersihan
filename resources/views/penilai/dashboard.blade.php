@extends('admin.layouts.app')

@section('content')

<style>
    .dashboard-title {
        margin-bottom: 25px;
        font-weight: 600;
        color: #1b5e20;
    }

    .penilai-cards {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .penilai-card {
        flex: 1;
        min-width: 250px;
        background: linear-gradient(135deg, #ffffff, #f1f8f4);
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        border-left: 6px solid #2e7d32;
    }

    .penilai-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }

    .penilai-card h4 {
        margin: 0;
        font-size: 16px;
        color: #2e7d32;
        letter-spacing: 0.5px;
    }

    .penilai-card h2 {
        margin-top: 12px;
        font-size: 36px;
        font-weight: bold;
        color: #1b5e20;
    }

    .quick-info {
        margin-top: 35px;
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .quick-info h5 {
        margin-bottom: 15px;
        color: #2e7d32;
    }

    .quick-info p {
        margin: 6px 0;
        color: #555;
    }
</style>

<h2 class="dashboard-title">Dashboard Penilai</h2>

<div class="penilai-cards">

    <div class="penilai-card">
        <h4>Total Penilaian</h4>
        <h2>{{ \App\Models\Penilaian::count() }}</h2>
    </div>

    <div class="penilai-card">
        <h4>Penilaian Hari Ini</h4>
        <h2>
            {{ \App\Models\Penilaian::whereDate('tanggal', \Carbon\Carbon::today())->count() }}
        </h2>
    </div>

    <div class="penilai-card">
        <h4>Jumlah Kelas</h4>
        <h2>{{ \App\Models\Kelas::count() }}</h2>
    </div>

</div>

<div class="quick-info">
    <h5>Informasi Sistem</h5>
    <p>📌 Role Anda: <strong>Penilai</strong></p>
    <p>🗓️ Tanggal Hari Ini: <strong>{{ \Carbon\Carbon::today()->format('d M Y') }}</strong></p>
    <p>📊 Gunakan menu Penilaian untuk menginput nilai kebersihan kelas.</p>
</div>

@endsection
