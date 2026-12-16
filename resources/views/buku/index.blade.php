<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>

    <h2>Data Pengelolaan Buku</h2>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('buku.create') }}">
        <button>Tambah Buku</button>
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($buku as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_buku }}</td>
                    <td>{{ $item->judul_buku }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data buku</td>
                </tr>
            @endforelse
        </tbody>

    </table>

</body>
</html>
