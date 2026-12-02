
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>

    <h1>Ubah Data Jurusan</h1>

    <p>Silakan ubah data jurusan pada form berikut.</p>

    <form action="{{ route('jurusan.update', $jurusan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode"
                value="{{ old('kode', $jurusan->kode) }}">

            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama"
                value="{{ old('nama', $jurusan->nama) }}">

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Jenjang</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>

                @foreach (['S1', 'S2', 'S3'] as $jenjang)
                    <option value="{{ $jenjang }}"
                        {{ old('jenjang', $jurusan->jenjang) == $jenjang ? 'selected' : '' }}>
                        {{ $jenjang }}
                    </option>
                @endforeach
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

                @foreach (['Unggul', 'Terakreditasi'] as $akreditasi)
                    <option value="{{ $akreditasi }}"
                        {{ old('akreditasi', $jurusan->akreditasi) == $akreditasi ? 'selected' : '' }}>
                        {{ $akreditasi }}
                    </option>
                @endforeach
            </select>

            @error('akreditasi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label><br>
            <input type="text" name="keterangan"
                value="{{ old('keterangan', $jurusan->keterangan) }}">

            @error('keterangan')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('jurusan.index') }}">Batal</a>

    </form>

</body>
</html>
