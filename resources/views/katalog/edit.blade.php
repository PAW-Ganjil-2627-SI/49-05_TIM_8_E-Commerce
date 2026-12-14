<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Katalog UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <div class="container mt-4">
        <div class="kotak-konten p-4 border rounded bg-white">
            <h2 class="judul-halaman mb-3">Edit Produk</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('katalog.update', $katalog->id_produk) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="Nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="Nama_produk" name="Nama_produk" value="{{ old('Nama_produk', $katalog->Nama_produk) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="Warna_produk" class="form-label">Warna Produk</label>
                        <input type="text" class="form-control" id="Warna_produk" name="Warna_produk" value="{{ old('Warna_produk', $katalog->Warna_produk) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="Berat" class="form-label">Berat</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="Berat" name="Berat" value="{{ old('Berat', $katalog->Berat) }}" required>
                            <span class="input-group-text">gram</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="Merk" class="form-label">Merk / Nama UMKM</label>
                        <input type="text" class="form-control" id="Merk" name="Merk" value="{{ old('Merk', $katalog->Merk) }}" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 mt-2">Simpan Perubahan</button>
                <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary w-100 py-2 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>