@extends('admin.layouts.app')

@section('content')

<h2>Detail Penilaian - {{ $kelas->nama_kelas }}</h2>

<div style="background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">

    @php
    $backRoute = auth()->user()->role === 'admin'
        ? route('admin.penilaian.index')
        : route('penilai.penilaian.index');
    @endphp

    <a href="{{ $backRoute }}"
        style="display:inline-block;margin-bottom:15px;background:gray;color:white;padding:8px 12px;border-radius:5px;text-decoration:none;">
        Kembali
    </a>

    <div style="max-height:450px;overflow-y:auto;">
        <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">

            <thead style="background:#16a34a;color:white;">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Lantai</th>
                    <th>Meja</th>
                    <th>Dinding</th>
                    <th>Jendela</th>
                    <th>Rata-rata</th>
                    <th>Foto Kelas</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penilaian as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->lantai }}</td>
                    <td>{{ $item->meja }}</td>
                    <td>{{ $item->dinding }}</td>
                    <td>{{ $item->jendela }}</td>
                    <td>{{ $item->rata_rata }}</td>
                    <td style="text-align:center;">

                        @if($item->foto)

                            <!-- Tombol Lihat -->
                            <button type="button"
                                onclick="lihatFoto('{{ asset('storage/' . $item->foto) }}')"
                                style="background:#2563eb;color:white;padding:6px 12px;border:none;border-radius:6px;cursor:pointer;font-size: 15px;">
                                Lihat
                            </button>

                            <!-- Tombol Unduh -->
                            <a href="{{ asset('storage/' . $item->foto) }}"
                               download
                               style="background:#16a34a;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;margin-left:5px;">
                               Unduh
                            </a>

                        @else
                            -
                        @endif

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" align="center">Belum ada penilaian</td>
                </tr>
                @endforelse
            </tbody>

            <!-- Modal Preview -->
            <div id="fotoModal" style="
                display:none;
                position:fixed;
                inset:0;
                background:rgba(0,0,0,0.6);
                align-items:center;
                justify-content:center;
                z-index:9999;
            ">
                <div style="background:white;padding:20px;border-radius:10px;max-width:500px;">
                    <img id="modalImage" style="width:100%;border-radius:10px;">
                    <div style="text-align:right;margin-top:10px;">
                        <button onclick="tutupFoto()"
                            style="background:#dc2626;color:white;padding:6px 12px;border:none;border-radius:6px;">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

        </table>
    </div>

</div>

<script>
function lihatFoto(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('fotoModal').style.display = 'flex';
}

function tutupFoto() {
    document.getElementById('fotoModal').style.display = 'none';
}
</script>

@endsection
