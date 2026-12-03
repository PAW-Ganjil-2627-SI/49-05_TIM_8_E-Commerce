<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: darkslategray">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Toko Online UMKM</a>
        </div>
    </nav>

    <div class="container py-4">
        <div class="kotak-konten p-4 border rounded bg-white text-center">
            <h1 class="display-1 fw-bold judul-halaman">403</h1>
            <p class="lead">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses.' }}</p>
            <a href="{{ route('voucher.daftar') }}" class="btn btn-success">Kembali</a>
        </div>
    </div>
</body>
</html>