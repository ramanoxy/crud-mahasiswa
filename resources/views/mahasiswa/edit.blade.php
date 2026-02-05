@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Edit Mahasiswa</h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
          method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="nim"
               value="{{ $mahasiswa->nim }}"
               class="w-full border px-3 py-2 rounded">

        <input type="text" name="nama"
               value="{{ $mahasiswa->nama }}"
               class="w-full border px-3 py-2 rounded">

        <input type="text" name="prodi"
               value="{{ $mahasiswa->prodi }}"
               class="w-full border px-3 py-2 rounded">

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>
@endsection
