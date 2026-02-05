@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Tambah Mahasiswa</h1>

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="nim" placeholder="NIM"
               class="w-full border px-3 py-2 rounded">

        <input type="text" name="nama" placeholder="Nama"
               class="w-full border px-3 py-2 rounded">

        <input type="text" name="prodi" placeholder="Prodi"
               class="w-full border px-3 py-2 rounded">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
@endsection
