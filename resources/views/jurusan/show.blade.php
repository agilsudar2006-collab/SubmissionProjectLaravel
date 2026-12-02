<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>
<body>

    <h1>Detail Data Jurusan</h1>

    <table border="1" cellpadding="10">

        <tr>
            <th>Kode Jurusan</th>
            <td>{{ $jurusan->kode }}</td>
        </tr>

        <tr>
            <th>Nama Jurusan</th>
            <td>{{ $jurusan->nama }}</td>
        </tr>

        <tr>
            <th>Jenjang</th>
            <td>{{ $jurusan->jenjang }}</td>
        </tr>

        <tr>
            <th>Akreditasi</th>
            <td>{{ $jurusan->akreditasi }}</td>
        </tr>

        <tr>
            <th>Keterangan</th>
            <td>{{ $jurusan->keterangan }}</td>
        </tr>

        <tr>
            <th>Waktu Dibuat</th>
            <td>{{ $jurusan->created_at?->format('d-m-Y H:i:s') }}</td>
        </tr>

        <tr>
            <th>Terakhir Diubah</th>
            <td>{{ $jurusan->updated_at?->format('d-m-Y H:i:s') }}</td>
        </tr>

    </table>

    <br>

    <a href="{{ route('jurusan.index') }}">Kembali</a>

</body>
</html>
