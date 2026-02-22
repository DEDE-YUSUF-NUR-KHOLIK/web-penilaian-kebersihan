@extends('admin.layouts.app')

@section('content')

<h2>Data Users</h2>

<div class="search-box" style="margin-bottom:15px;">
    <input type="text" id="search" placeholder="Cari user..."
           value="{{ $search ?? '' }}"
           style="padding:8px 12px;width:250px;border-radius:8px;border:1px solid #ccc;">
</div>

<div style="background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">

    @if(session('success'))
        <div style="background:#16a34a;color:white;padding:10px;margin-bottom:15px;border-radius:5px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.users.input') }}"
        style="background:green;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;color:white;">
        Tambah Pengguna
    </a>

    <div style="max-height:450px; overflow-y:auto; margin-top:2rem;">
        <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">

            <thead style="background:#16a34a;color:white; position:sticky; top:0;">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="table-body">
                @forelse($users as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->role }}</td>
                    <td>{{ $item->created_at }}</td>

                    <td style="text-align: center; justify-content: center; align-items: center; gap: 10px; display: flex;">
                        <a href="{{ route('admin.users.edit', $item->id) }}"
                           style="background:blue;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">
                           Edit
                        </a>

                        <form action="{{ route('admin.users.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus user ini?')"
                              style="margin:0;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                style="background:red;color:white;padding:5px 10px;border-radius:5px;border:none;">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" align="center">Belum ada user</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

<script>
document.getElementById('search').addEventListener('keyup', function () {

    let keyword = this.value;

    fetch("{{ route('admin.users.index') }}?search=" + keyword)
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
