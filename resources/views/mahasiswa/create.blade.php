<h1>Tambah Mahasiswa</h1>

<form method="POST" action="{{ route('mahasiswa.store') }}">
    @csrf

    <div>
        <label>NIM</label>
        <input type="text" name="nim">
    </div>

    <div>
        <label>Nama</label>
        <input type="text" name="nama">
    </div>

    <div>
        <label>Prodi</label>
        <input type="text" name="prodi">
    </div>

    <button type="submit">Simpan</button>
</form>
