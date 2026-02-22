<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penilaian</title>
    <style>
        body { font-family: sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #16a34a;
            color: white;
        }
    </style>
</head>
<body>

<h2>Laporan Hasil Penilaian</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Kelas</th>
        <th>Tingkat</th>
        <th>Jurusan</th>
        <th>Nilai</th>
        <th>Status</th>
    </tr>

    @foreach($penilaian as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
        <td>{{ $item->kelas->tingkat ?? '-' }}</td>
        <td>{{ $item->kelas->jurusan ?? '-' }}</td>
        <td>{{ $item->rata_rata ?? '-' }}</td>
        <td>{{ $item->kelas->status ?? '-' }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>
