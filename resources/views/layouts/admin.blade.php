<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - {{ config('app.name', 'Perabot dan Problematika') }}</title>

    @vite(['resources/css/app.css', 'resources/js/admin.js'])

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    @include('partials.admin-header')

    <div class="d-flex flex-grow-1">
        <aside class="admin-sidebar d-none d-lg-block p-3">
            <div class="text-uppercase fw-bold text-secondary px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                Menu Utama
            </div>
            @include('partials.admin-sidebar')
        </aside>

        <div class="offcanvas offcanvas-start bg-dark text-light" tabindex="-1" id="adminSidebar" style="width: 260px;">
            <div class="offcanvas-header border-bottom border-secondary">
                <h6 class="offcanvas-title fw-bold">Menu {{ config('app.name', 'Perabot dan Problematika') }}</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body p-3">
                @include('partials.admin-sidebar')
            </div>
        </div>

        <div class="flex-grow-1 d-flex flex-column">
            <main class="p-3 p-md-4 flex-grow-1 page-animate">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            @include('partials.admin-footer')
        </div>
    </div>

    @stack('scripts')
</body>
</html>