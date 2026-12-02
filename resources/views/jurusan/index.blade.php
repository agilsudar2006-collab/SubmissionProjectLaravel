<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>


    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 13px;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        p {
            font-size: 13px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 8px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            margin-bottom: 12px;
            width: 48%;
        }

        a {
            color: blue;
        }

        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
            font-size: 12px;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>

</head>

<body>

    <h1>Data Jurusan</h1>

    <p>Daftar data jurusan yang tersimpan.</p>

    @if (session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
    @endif

    <a href="{{ route('jurusan.create') }}"> Tambah Jurusan</a>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Jurusan</th>
            <th>Nama Jurusan</th>
            <th>Jenjang</th>
            <th>Akreditasi</th>
            <th>Keterangan</th>
            <th>Waktu Dibuat</th>
            <th>Aksi</th>
        </tr>

        @foreach ($jurusans as $jurusan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $jurusan->kode }}</td>
            <td>{{ $jurusan->nama }}</td>
            <td>{{ $jurusan->jenjang }}</td>
            <td>{{ $jurusan->akreditasi }}</td>
            <td>{{ $jurusan->keterangan }}</td>

            <td>
                {{ $jurusan->created_at?->format('d-m-Y H:i') }}
            </td>

            <td>
                <a href="{{ route('jurusan.show', $jurusan->id) }}">Detail</a> |
                <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a>
            </td>
        </tr>
        @endforeach
    </table>

    <p>Jumlah data jurusan: {{ $jurusans->count() }}</p>

</body>

</html>