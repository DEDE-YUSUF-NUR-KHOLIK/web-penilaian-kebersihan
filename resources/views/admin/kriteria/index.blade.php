@extends('admin.layouts.app')

@section('content')

<h2>Data Kriteria</h2>

<a href="{{ route('admin.kriteria.input') }}"
   style="display:inline-block;margin-bottom:15px;background:#16a34a;color:white;padding:8px 12px;border-radius:5px;text-decoration:none;">
   + Tambah Kriteria
</a>

<div style="background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">

<table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">

    <thead style="background:#16a34a;color:white;">
        <tr>
            <th>No</th>
            <th>Nama Kriteria</th>
            <th>Bobot</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($kriteria as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_kriteria }}</td>
            <td>{{ $item->bobot }}</td>
            <td style="text-align: center; justify-content: center; align-items: center; gap: 10px; display: flex;">

                <a href="{{ route('admin.kriteria.edit', $item->id) }}"
                   style="background:#2563eb;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;">
                   Edit
                </a>

                <form action="{{ route('admin.kriteria.destroy', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="background:red;color:white;padding:6px 12px;border-radius:6px;border:none; font-size:15px;">
                        Delete
                    </button>
                </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" align="center">Data tidak ada</td>
        </tr>
        @endforelse
    </tbody>

</table>
</div>

@endsection
