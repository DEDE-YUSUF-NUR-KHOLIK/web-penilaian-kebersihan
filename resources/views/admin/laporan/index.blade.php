@extends('admin.layouts.app')

@section('content')

<h2>Laporan Hasil Penilaian</h2>

<div class="search-box" style="margin-bottom:15px;">
    <input type="text" id="search" placeholder="Cari laporan..."
           value="{{ $search ?? '' }}"
           style="padding:8px 12px;width:250px;border-radius:8px;border:1px solid #ccc;">
</div>

<div style="background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">

    <div style="max-height:450px; overflow-y:auto;">
        <div style="margin:15px;">

        @php
            $exportRoute = auth()->user()->role === 'admin'
                ? route('admin.laporan.export.pdf')
                : route('penilai.laporan.export.pdf');
        @endphp

        <a href="{{ $exportRoute }}"
           style="display:inline-block;margin-bottom:15px;background:red;color:white;padding:8px 12px;border-radius:5px;text-decoration:none;">
            Export PDF
        </a>

        </div>

        <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">

            <thead style="background:#16a34a;color:white; position:sticky; top:0;">
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Total Nilai</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="table-body">
                @forelse($penilaian as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $item->kelas->tingkat ?? '-' }}</td>
                    <td>{{ $item->kelas->jurusan ?? '-' }}</td>
                    <td>{{ $item->rata_rata ?? '-' }}</td>

                    <td style="text-align:center;">
                    @php
                        $hariIni = \Carbon\Carbon::today()->toDateString();

                        $sudah = \App\Models\Penilaian::where('kelas_id', $item->kelas->id)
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
                </tr>
                @empty
                <tr>
                    <td colspan="6" align="center">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

<script>
document.getElementById('search').addEventListener('keyup', function () {

    let keyword = this.value;

    fetch("{{ route('admin.laporan.index') }}?search=" + keyword)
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
