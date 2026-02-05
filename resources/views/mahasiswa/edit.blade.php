<h1>Edit Mahasiswa</h1>

<form method="POST" action="{{ route('mahasiswa.update', $mahasiswa->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label>NIM</label>
        <input type="text" name="nim" value="{{ $mahasiswa->nim }}">
    </div>

    <div>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $mahasiswa->nama }}">
    </div>

    <div>
        <label>Prodi</label>
        <input type="text" name="prodi" value="{{ $mahasiswa->prodi }}">
    </div>

    <button type="submit">Update</button>
</form>
