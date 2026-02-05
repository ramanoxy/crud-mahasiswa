@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Daftar Mahasiswa</h1>
        <a href="{{ route('mahasiswa.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah
        </a>
    </div>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">NIM</th>
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Prodi</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $mhs)
            <tr class="text-center">
                <td class="border px-4 py-2">{{ $mhs->nim }}</td>
                <td class="border px-4 py-2">{{ $mhs->nama }}</td>
                <td class="border px-4 py-2">{{ $mhs->prodi }}</td>
                <td class="border px-4 py-2 space-x-2">
                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded">
                        Edit
                    </a>

                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded"
                                onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
