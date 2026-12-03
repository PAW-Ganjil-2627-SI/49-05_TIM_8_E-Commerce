<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Online UMKM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: darkslategray">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Toko Online UMKM</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a @class(['nav-link', 'active' => request()->routeIs('voucher.daftar', 'voucher.create', 'voucher.edit')])
                       href="{{ route('voucher.daftar') }}">Daftar Voucher</a>

                    <a @class(['nav-link', 'active' => request()->routeIs('kurs.index')])
                       href="{{ route('kurs.index') }}">Kurs</a>

                    {{-- Menu hanya tampil bagi yang berhak (Gate) --}}
                    @can('lihat-rekap-voucher')
                        <a @class(['nav-link', 'active' => request()->routeIs('voucher.rekap')])
                           href="{{ route('voucher.rekap') }}">Rekap Voucher</a>
                    @endcan

                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-decoration-none text-light" style="padding: 0.5rem;">Logout ({{ Auth::user()->username }})</button>
                        </form>
                    @else
                        <a @class(['nav-link', 'active' => request()->routeIs('login')])
                           href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>