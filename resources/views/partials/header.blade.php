<nav class="navbar navbar-expand-lg sticky-top navbar-glass py-3" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('beranda') }}">
            <span class="brand-badge d-inline-flex align-items-center justify-content-center rounded-3 text-white">
                <i class="bi bi-house-heart-fill fs-5"></i>
            </span>
            <span>{{ config('app.name', 'Perabot Rumah Tangga') }}</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarKatalog"
                aria-controls="navbarKatalog"
                aria-expanded="false"
                aria-label="Toggle navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarKatalog">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 {{ request()->routeIs('beranda') ? 'active fw-semibold text-teal-dark' : '' }}"
                       href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 {{ request()->routeIs('koleksi.*') ? 'active fw-semibold text-teal-dark' : '' }}"
                       href="{{ route('koleksi.index') }}">Koleksi Perabot</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 {{ request()->routeIs('tentang') ? 'active fw-semibold text-teal-dark' : '' }}"
                       href="{{ route('tentang') }}">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 {{ request()->routeIs('kontak') ? 'active fw-semibold text-teal-dark' : '' }}"
                       href="{{ route('kontak') }}">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>