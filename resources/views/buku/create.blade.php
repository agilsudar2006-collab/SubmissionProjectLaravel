<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

    <h2>Form Tambah Buku</h2>

    <form action="{{ route('buku.store') }}" method="POST">

        @csrf

        <label>Kode Buku</label><br>
        <input type="text" name="kode_buku" placeholder="BK-001">
        <br><br>

        <label>Judul Buku</label><br>
        <input type="text" name="judul_buku">
        <br><br>

        <label>Kategori</label><br>
        <select name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Non Fiksi">Non Fiksi</option>
            <option value="Pendidikan">Pendidikan</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Sejarah">Sejarah</option>
        </select>

        <br><br>

        <button type="submit">Simpan</button>

    </form>

</body>
</html>
