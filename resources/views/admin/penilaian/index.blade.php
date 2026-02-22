@extends('admin.layouts.app')

@section('content')

<style>
    .card-box {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .search-box {
        margin-bottom: 20px;
    }

    .search-box input {
        padding: 8px 12px;
        width: 250px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .btn-green {
        background: #16a34a;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-green:hover {
        background: #15803d;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid black;
    }

    th {
        background: #14532d;
        color: white;
        padding: 10px;
        border: 1px solid black;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #eee;
        border: 1px solid black;
    }

</style>

<h2>Penilaian Kebersihan Kelas</h2>
<div class="card-box">

    <!-- SEARCH BAR -->
    <div class="search-box">
        <input type="text" id="search" placeholder="Cari kelas..." value="{{ $search ?? '' }}">
    </div>

    <div style="max-height:456.5px;overflow-y:auto;scrollbar-width: none;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="table-body">
                @forelse($kelas as $i => $k)
                    <tr>
                    @php
                        $isAdmin = auth()->user()->role === 'admin';

                        $detailRouteName  = $isAdmin ? 'admin.penilaian.detail'  : 'penilai.penilaian.detail';
                        $inputRouteName   = $isAdmin ? 'admin.penilaian.input'   : 'penilai.penilaian.input';
                        $destroyRouteName = $isAdmin ? 'admin.penilaian.destroy' : 'penilai.penilaian.destroy';
                    @endphp

                        <td>{{ $i + 1 }}</td>
                        <td>{{ $k->nama_kelas }}</td>
                        <td>{{ $k->tingkat }}</td>
                        <td>{{ $k->penilaian->last()->rata_rata ?? '-' }}</td>
                        <td style="display:flex;gap:8px;justify-content:center;">

                            <a href="{{ route($detailRouteName, $k->id) }}"
                               style="background:#2563eb;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;">
                                Detail
                            </a>

                            <a href="{{ route($inputRouteName, $k->id) }}"
                               class="btn-green">
                                Input Nilai
                            </a>

                            @if($k->penilaian->count())
                                <form action="{{ route('admin.penilaian.destroy', $k->penilaian->last()->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus penilaian terakhir?')"
                                      style="margin:0;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        style="background:red;color:white;padding:6px 12px;border-radius:6px;border:none;">
                                        Delete
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">Data tidak ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
<!-- Fungsi Search Box -->
document.getElementById('search').addEventListener('keyup', function() {

    let keyword = this.value;

    fetch("{{ route('admin.penilaian.index') }}?search=" + keyword)
        .then(response => response.text())
        .then(html => {

            let parser = new DOMParser();
            let doc = parser.parseFromString(html, 'text/html');

            let newBody = doc.querySelector('#table-body').innerHTML;
            document.querySelector('#table-body').innerHTML = newBody;
        });
});
</script>


@endsection
