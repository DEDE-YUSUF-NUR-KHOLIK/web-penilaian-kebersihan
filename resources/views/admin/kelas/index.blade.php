@extends('admin.layouts.app')

@section('content')

<h2>Data Kelas</h2>

<a href="{{ route('admin.kelas.input') }}"
   style="display:inline-block;margin-bottom:15px;background:#16a34a;color:white;padding:8px 12px;border-radius:5px;text-decoration:none;">
   + Tambah Data
</a>

<div class="search-box" style="margin-bottom:15px;">
    <input type="text" id="search" placeholder="Cari kelas..."
           style="padding:8px 12px;width:250px;border-radius:8px;border:1px solid #ccc;">
</div>

<div style="background:transparent;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">

    <div style="max-height:440.5px;overflow-y:auto;scrollbar-width: none;">
        <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">
            <thead style="background:#16a34a;color:white;position: sticky;top: 0;">
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="table-body">
                @if(session('success'))
            <div style="background: #28a745; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                {{ session('success') }}
            </div>
            @endif
                @forelse($kelas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kelas }}</td>
                    <td>{{ $item->tingkat }}</td>
                    <td>{{ $item->jurusan }}</td>
                    <td style="text-align:center;">
                    @php
                    $hariIni = \Carbon\Carbon::today()->toDateString();

                    $sudah = \App\Models\Penilaian::where('kelas_id', $item->id)
                                ->whereDate('tanggal', $hariIni)
                                ->exists();
                    @endphp

                    @if($sudah)
                        <span style="background:green;color:white;padding:5px 10px;border-radius:5px;">
                            Sudah Dinilai
                        </span>
                    @else
                        <span style="background:orange;color:white;padding:5px 10px;border-radius:5px;">
                            Belum Dinilai
                        </span>
                    @endif
                    </td>
                    <td style="text-align: center; justify-content: center; align-items: center; gap: 10px; display: flex;">
                        <a href="{{ route('admin.kelas.edit', $item->id) }}"
                            style="background:blue;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">
                            Edit
                        </a>

                        <form action="{{ route('admin.kelas.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus data?')"
                                    style="background:red;color:white;padding:5px 10px;border-radius:5px;border:none; font-size: 15px;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" align="center">Data Tidak Ada</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
<!-- Fungsi Search Box -->
document.getElementById('search').addEventListener('keyup', function () {

    let keyword = this.value;

    fetch("{{ route('admin.kelas.index') }}?search=" + keyword)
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
