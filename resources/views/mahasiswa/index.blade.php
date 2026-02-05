<h1>Daftar Mahasiswa</h1>

<a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>

<ul>
   @foreach ($mahasiswa as $mhs)
    <li>
        {{ $mhs->nim }} - {{ $mhs->nama }} ({{ $mhs->prodi }})

        <a href="{{ route('mahasiswa.edit', $mhs->id) }}">Edit</a>

        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </li>
@endforeach

</ul>
