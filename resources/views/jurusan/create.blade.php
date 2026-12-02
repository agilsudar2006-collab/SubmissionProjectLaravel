<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>

    <h1>Tambah Data Jurusan</h1>

    <p>Silakan masukkan data jurusan berikut.</p>

    <form action="{{ route('jurusan.store') }}" method="POST">

        @csrf

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode"
                value="{{ old('kode') }}">

            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama"
                value="{{ old('nama') }}">

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Jenjang</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : '' }}>S3</option>
            </select>

            @error('jenjang')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Terakreditasi" {{ old('akreditasi') == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
            </select>

            @error('akreditasi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label><br>
            <input type="text" name="keterangan"
                value="{{ old('keterangan') }}">

            @error('keterangan')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan</button>

        <a href="{{ route('jurusan.index') }}">Batal</a>

    </form>

</body>
</html>
