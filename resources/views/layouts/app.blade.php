<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Online UMKM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-tema">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Toko Online UMKM</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('katalog.index', 'katalog.create', 'katalog.edit')]) href="{{ route('katalog.index') }}">Katalog Produk</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('katalog.api-buku')]) href="{{ route('katalog.api-buku') }}">Katalog Buku</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->is('daftar-ekspedisi')]) href="{{ route('ekspedisi.daftar') }}">Daftar Ekspedisi</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->is('daftar-pelanggan')]) href="{{ route('pelanggan.daftar') }}">Daftar Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->is('wilayah-pengiriman')]) href="{{ route('wilayah.index') }}">Wilayah</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('voucher.daftar', 'voucher.create', 'voucher.edit')]) href="{{ route('voucher.daftar') }}">Daftar Voucher</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('kurs.index')]) href="{{ route('kurs.index') }}">Kurs</a>
                    </li>

                    @auth
                        @can('lihat-rekap')
                            <li class="nav-item">
                                <a @class(['nav-link', 'active' => request()->is('rekap-ekspedisi')]) href="{{ route('ekspedisi.rekap') }}">Rekap Ekspedisi</a>
                            </li>
                        @endcan
                        @can('lihat-rekap-voucher')
                            <li class="nav-item">
                                <a @class(['nav-link', 'active' => request()->routeIs('voucher.rekap')]) href="{{ route('voucher.rekap') }}">Rekap Voucher</a>
                            </li>
                        @endcan
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link text-decoration-none text-light">
                                    Logout ({{ Auth::user()->username }} - {{ Auth::user()->role }})
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs('login')]) href="{{ route('login') }}">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success mb-0">{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>