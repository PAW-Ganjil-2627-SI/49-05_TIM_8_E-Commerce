<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Katalog UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <div class="container mt-4 mb-4">
        <div class="kotak-konten">
            <h2 class="judul-halaman">Tambah Produk</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('katalog.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="Nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="Nama_produk" name="Nama_produk" value="{{ old('Nama_produk') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="Warna_produk" class="form-label">Warna Produk</label>
                        <input type="text" class="form-control" id="Warna_produk" name="Warna_produk" value="{{ old('Warna_produk') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="Berat" class="form-label">Berat</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="Berat" name="Berat" value="{{ old('Berat') }}" required>
                            <span class="input-group-text">gram</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="Merk" class="form-label">Merk / Nama UMKM</label>
                        <input type="text" class="form-control" id="Merk" name="Merk" value="{{ old('Merk') }}" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Simpan Produk</button>
                <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Kembali ke Katalog</a>
            </form>
        </div>
    </div>
</body>
</html>