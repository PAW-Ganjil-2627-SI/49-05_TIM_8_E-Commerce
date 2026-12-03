<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Katalog Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <div class="container py-4">
        <div class="kotak-konten p-4 border rounded bg-white">
            <h2 class="judul-halaman mb-4">Katalog Produk</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <a href="{{ route('katalog.create') }}" class="btn btn-success mb-3">Tambah Produk</a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover tabel-katalog">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Warna</th>
                            <th>Berat</th>
                            <th>Merk</th>
                            <th class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($katalog as $item)
                            <tr>
                                <td>{{ $item->id_produk }}</td>
                                <td>{{ $item->Nama_produk }}</td>
                                <td>{{ $item->Warna_produk }}</td>
                                <td>{{ $item->Berat }} gram</td>
                                <td>{{ $item->Merk }}</td>
                                <td class="text-center">
                                    <a href="{{ route('katalog.edit', $item->id_produk) }}" class="btn btn-success btn-sm me-1">Edit</a>

                                    <form action="{{ route('katalog.destroy', $item->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @if ($katalog->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Belum ada data produk.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>