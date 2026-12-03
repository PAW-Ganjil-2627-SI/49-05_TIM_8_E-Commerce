<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: darkslategray">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Toko Online UMKM</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link {{ request()->routeIs('katalog.index', 'katalog.create', 'katalog.edit') ? 'active' : '' }}"
               href="{{ route('katalog.index') }}">Katalog Produk</a>
            <a class="nav-link {{ request()->routeIs('katalog.api-buku') ? 'active' : '' }}"
               href="{{ route('katalog.api-buku') }}">Katalog Buku</a>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link text-decoration-none text-light" style="padding: 0.5rem;">Logout ({{ Auth::user()->username }})</button>
                </form>
            @else
                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>