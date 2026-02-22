<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Aplikasi Kebersihan</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #1b5e20, #2e7d32, #66bb6a);
            min-height: 100vh;
        }

        .container { padding: 40px; }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            margin-bottom: 15px;
        }

        .header h2 { margin: 0; color: #1b5e20; }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card-box {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .card-box:hover { transform: translateY(-5px); }

        .card-box h4 { margin: 0; color: #2e7d32; }
        .card-box h2 { margin-top: 10px; font-size: 30px; color: #1b5e20; }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .btn-group {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-light { background: #66bb6a; }
        .btn-light:hover { background: #43a047; }

        /* SEARCH */
        .search-wrapper {
            position: relative;
            margin-bottom: 25px;
        }

        .search-wrapper input {
            width: 300px;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .result-box {
            position: absolute;
            background: white;
            width: 300px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            margin-top: 5px;
            max-height: 200px;
            overflow-y: auto;
            display: none;
            z-index: 10;
        }

        .result-item {
            padding: 10px;
            cursor: pointer;
        }

        .result-item:hover {
            background: #f1f5f9;
        }

        .laporan-table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        .laporan-table th {
            background: #14532d;
            color: white;
            padding: 10px;
        }

        .laporan-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Dashboard User</h2>
        <p>Sistem Penilaian Kebersihan SMKN 1 Maja</p>
    </div>

    <div class="cards">
        <div class="card-box">
            <h4>Total Penilaian</h4>
            <h2>{{ $totalPenilaian }}</h2>
        </div>

        <div class="card-box">
            <h4>Rata-rata Nilai (7 Hari)</h4>
            <h2>{{ $rataRata }}</h2>
        </div>

        <div class="card-box">
            <h4>Status Hari Ini</h4>
            <h2>{{ $statusHariIni }}</h2>
        </div>
    </div>

    <!-- ================= SEARCH ================= -->
    <div class="search-wrapper">
        <input type="text" id="searchKelas" placeholder="Cari kelas...">
        <div class="result-box" id="resultBox"></div>
    </div>
    <!-- ========================================= -->

    <div class="content">
        <h3 id="judulLaporan">Penilaian Terbaru</h3>
        <hr>

        <!-- hasil laporan akan muncul di sini -->
        <div id="hasilLaporan">
            <p>Pilih kelas dari pencarian untuk melihat laporan.</p>
        </div>

        <div class="btn-group">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light">Logout</button>
            </form>
        </div>
    </div>

    <div class="content" style="margin-bottom:30px; margin-top: 2rem;">
        <h3 style="color:#1b5e20;">Ranking Nilai Kelas (7 Hari Terakhir)</h3>
        <canvas id="rankingChart" style="max-height:250px;"></canvas>
    </div>

</div>

<!-- chart js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('rankingChart');

const chartData = @json($chartData);

const labels = chartData.map(item => item.nama_kelas);
const values = chartData.map(item => parseFloat(item.rata));

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Rata-rata Nilai',
            data: values,
            backgroundColor: '#2e7d32',
            borderRadius: 6,
            barThickness: 35
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#1b5e20'
                }
            },
            x: {
                ticks: {
                    color: '#1b5e20'
                }
            }
        }
    }
});
</script>

<script>
const searchInput = document.getElementById('searchKelas');
const resultBox = document.getElementById('resultBox');
const hasil = document.getElementById('hasilLaporan');

searchInput.addEventListener('keyup', function() {

    let keyword = this.value;

    if(keyword.length < 1){
        resultBox.style.display = "none";
        return;
    }

    fetch(`/dashboard/search-kelas?search=${keyword}`)
    .then(res => res.json())
    .then(data => {

        resultBox.innerHTML = '';

        if(data.length === 0){
            resultBox.style.display = "none";
            return;
        }

        data.forEach(k => {
            let div = document.createElement('div');
            div.className = 'result-item';
            div.innerText = k.nama_kelas;

            div.onclick = () => {
                document.getElementById('judulLaporan').innerText =
                    "Penilaian Terbaru Kelas: " + k.nama_kelas;
                loadLaporan(k.id);
            };

            resultBox.appendChild(div);
        });

        resultBox.style.display = 'block';
    });
});

function loadLaporan(id)
{
    fetch(`/dashboard/laporan-kelas/${id}`)
    .then(res => res.json())
    .then(data => {

        if(data.length === 0){
            hasil.innerHTML = `<p>Belum ada penilaian.</p>`;
            return;
        }

        let html = `
        <table class="laporan-table">
            <tr>
                <th>Tanggal</th>
                <th>Lantai</th>
                <th>Meja</th>
                <th>Dinding</th>
                <th>Jendela</th>
                <th>Rata-rata</th>
            </tr>`;

        data.forEach(d => {
            html += `
            <tr>
                <td>${d.tanggal}</td>
                <td>${d.lantai}</td>
                <td>${d.meja}</td>
                <td>${d.dinding}</td>
                <td>${d.jendela}</td>
                <td>${d.rata_rata}</td>
            </tr>`;
        });

        html += `</table>`;

        hasil.innerHTML = html;
        resultBox.style.display = 'none';
    });
}
</script>

</body>
</html>
