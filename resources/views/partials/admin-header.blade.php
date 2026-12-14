<header class="navbar navbar-expand-lg bg-white border-bottom sticky-top px-3 px-lg-4 py-2 shadow-sm">
    <div class="container-fluid">
        <button class="btn btn-outline-secondary d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-label="Buka menu navigasi">
            <i class="bi bi-list fs-5"></i>
        </button>

        <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2" href="{{ route('perabot.index') }}">
            <span class="badge bg-teal-soft text-teal-dark p-2 rounded-3">
                <i class="bi bi-sliders"></i>
            </span>
            <span>Panel {{ config('app.name', 'Perabot') }}</span>
        </a>

        <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">
            <a href="{{ route('beranda') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-1">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Publik
            </a>

            <span class="small text-muted d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name ?? auth()->user()->username }}
            </span>

            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</header>