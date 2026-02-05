<h1>Daftar Mahasiswa</h1>

<a href="/mahasiswa/create">Tambah Mahasiswa</a>

<ul>
   @foreach ($mahasiswa as $mhs)
    <li>
        {{ $mhs->nim }} - {{ $mhs->nama }} ({{ $mhs->prodi }})

        <a href="/mahasiswa/{{ $mhs->id }}/edit">Edit</a>

        <form action="/mahasiswa/{{ $mhs->id }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </li>
@endforeach

</ul>
