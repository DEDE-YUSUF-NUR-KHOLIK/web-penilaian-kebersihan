@extends('admin.layouts.app')

@section('content')

<style>
    .card-box {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        max-width: 600px;
    }

    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .btn-green {
        background: #16a34a;
        color: white;
        padding: 8px 15px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
    }
</style>

<h2>Input Nilai - {{ $kelas->nama_kelas }}</h2>

<div class="card-box">

    @php
        $isAdmin = auth()->user()->role === 'admin';

        $storeRoute = $isAdmin
            ? route('admin.penilaian.store')
            : route('penilai.penilaian.store');

        $backRoute = $isAdmin
            ? route('admin.penilaian.index')
            : route('penilai.penilaian.index');
    @endphp

    @if ($errors->any())
        <div style="background:red;color:white;padding:10px;margin-bottom:15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $storeRoute }}"
          enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

        <label>Tanggal Penilaian</label>
        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>

        <label>Kebersihan Lantai</label>
        <input type="number" name="lantai" id="n1" onkeyup="hitung()" required>

        <label>Kebersihan Meja</label>
        <input type="number" name="meja" id="n2" onkeyup="hitung()" required>

        <label>Kebersihan Dinding</label>
        <input type="number" name="dinding" id="n3" onkeyup="hitung()" required>

        <label>Kebersihan Jendela</label>
        <input type="number" name="jendela" id="n4" onkeyup="hitung()" required>

        <label>Rata-Rata</label>
        <input type="text" name="rata_rata" id="rata" readonly>

        <label>Upload Foto</label>
        <input type="file" name="foto" id="fotoInput" accept="image/*">

        <button type="submit" class="btn-green">
            Simpan
        </button>

        <a href="{{ $backRoute }}"
           class="btn-green"
           style="text-decoration:none; display:inline-block;">
            Kembali
        </a>
    </form>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const input = document.getElementById("fotoInput");
    const preview = document.getElementById("fotoPreview");
    const container = document.getElementById("previewContainer");

    input.addEventListener("change", function(e) {

        const file = e.target.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function(event) {
            preview.src = event.target.result;
            container.style.display = "block";
        };

        reader.readAsDataURL(file);
    });

});
</script>

<script>
function hitung() {
    let n1 = parseFloat(document.getElementById('n1').value) || 0;
    let n2 = parseFloat(document.getElementById('n2').value) || 0;
    let n3 = parseFloat(document.getElementById('n3').value) || 0;
    let n4 = parseFloat(document.getElementById('n4').value) || 0;

    let total = (n1 + n2 + n3 + n4) / 4;
    document.getElementById('rata').value = total.toFixed(2);
}
</script>

@endsection
