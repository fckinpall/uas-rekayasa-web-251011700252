<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - {{ config('app.name', 'Perabot dan Problematika') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .login-page-bg {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f766e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .bg-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.45;
            z-index: 0;
            animation: floatOrb 8s ease-in-out infinite alternate;
        }
        .orb-1 { width: 320px; height: 320px; background: #14b8a6; top: -60px; left: -60px; }
        .orb-2 { width: 280px; height: 280px; background: #38bdf8; bottom: -50px; right: -40px; animation-delay: 2s; }
        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(25px, 20px) scale(1.08); }
        }
        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 1.25rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            animation: slideUpFade 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(28px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="login-page-bg overflow-x-hidden">
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>

    <div class="container px-3 py-4">
        <div class="login-card mx-auto p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3" style="width: 58px; height: 58px; background-color: #ccfbf1;">
                    <i class="bi bi-house-heart-fill fs-3" style="color: #0f766e;"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Login Admin {{ config('app.name', 'Perabot dan Problematika') }}</h4>
                <p class="text-muted small mb-0">Rekayasa Web • Sistem Informasi UNPAM</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small py-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">Username atau Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text"
                               class="form-control @error('username') is-invalid @enderror"
                               id="username"
                               name="username"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username atau email"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('koleksi.index') }}" class="small text-decoration-none" style="color: #0f766e;">
                        <i class="bi bi-arrow-left"></i> Kembali ke Koleksi
                    </a>
                </div>

                <button type="submit" class="btn btn-teal text-white w-100 py-2 fw-semibold rounded-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-4 pt-3 border-top small">
                <div class="fw-semibold text-dark mb-2">
                    <i class="bi bi-info-circle me-1" style="color: #0f766e;"></i> Informasi Login Akun
                </div>
                <div class="p-3 rounded-3 bg-light border text-secondary d-flex flex-column gap-1">
                    <div>Username: <strong class="text-dark">admin252</strong></div>
                    <div>Email: <strong class="text-dark">admin252@unpam.ac.id</strong></div>
                    <div>Password: <strong class="text-dark">Admin12345</strong></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>