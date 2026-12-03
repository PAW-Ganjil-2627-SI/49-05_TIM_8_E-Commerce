<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Open Library API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('partials.navbar')

    <div class="container py-4">
        <div class="kotak-konten p-4 border rounded bg-white">
            <h2 class="judul-halaman mb-4">Katalog Buku (Open Library API)</h2>

            <form action="{{ route('katalog.api-buku') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control" value="{{ $query }}" placeholder="Cari judul buku...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">Cari</button>
                </div>
            </form>

            <div class="row g-3">
                @forelse(array_slice($books, 0, 12) as $book)
                    <div class="col-md-4">
                        <div class="card h-100">
                            @if(!empty($book['cover_i']))
                                <img src="https://covers.openlibrary.org/b/id/{{ $book['cover_i'] }}-M.jpg"
                                     class="card-img-top p-2"
                                     alt="{{ $book['title'] ?? 'Cover Buku' }}"
                                     style="height: 220px; object-fit: contain;">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title judul-halaman">{{ $book['title'] ?? 'Tanpa Judul' }}</h5>
                                <p class="card-text mb-1">
                                    <strong>Penulis:</strong> {{ implode(', ', $book['author_name'] ?? ['-']) }}
                                </p>
                                <p class="card-text text-muted mb-0">
                                    <strong>Terbit pertama:</strong> {{ $book['first_publish_year'] ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning mb-0">Data buku tidak ditemukan.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>