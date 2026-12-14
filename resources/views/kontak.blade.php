<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - {{ config('app.name', 'Perabot dan Problematika') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .kontak-hero {
            background: radial-gradient(circle at top right, rgba(20, 184, 166, 0.14), transparent 55%), #ffffff;
        }
        .kontak-icon-box {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            background-color: #ccfbf1;
            color: #0f766e;
        }
        .kontak-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    @include('partials.header')

    <section class="py-5 kontak-hero border-bottom">
        <div class="container py-2" data-aos="fade-up">
            <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill mb-3 fw-semibold">
                <i class="bi bi-envelope-paper me-1"></i> Hubungi Kami
            </span>
            <h1 class="display-6 fw-bold text-dark mb-2">
                Kontak {{ config('app.name', 'Perabot Rumah Tangga') }}
            </h1>
            <p class="text-muted mb-0" style="max-width: 680px;">
                Kirimkan pertanyaan, catatan evaluasi, atau informasi terkait koleksi dan pengelolaan data perabot rumah tangga.
            </p>
        </div>
    </section>

    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="card border-0 shadow-sm rounded-4 h-100 kontak-card">
                        <div class="card-body p-4 p-md-5 d-flex flex-column gap-4">
                            <div>
                                <h2 class="h5 fw-bold text-dark mb-1">Informasi Pengembang &amp; Akademik</h2>
                                <p class="text-muted small mb-0">Detail kontak proyek mata kuliah Rekayasa Web.</p>
                            </div>

                            <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                <div class="kontak-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                    <i class="bi bi-person-badge fs-5"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Pengembang / Mahasiswa</div>
                                    <div class="fw-bold text-dark">Naupal Tistiawan</div>
                                    <div class="small text-muted">NIM: 251011700252</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                <div class="kontak-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                    <i class="bi bi-mortarboard fs-5"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Program Studi &amp; Kampus</div>
                                    <div class="fw-semibold text-dark small">Sistem Informasi — Universitas Pamulang</div>
                                    <div class="small text-muted">Mata Kuliah: Rekayasa Web</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                <div class="kontak-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                    <i class="bi bi-envelope fs-5"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Email Sistem / Admin</div>
                                    <div class="fw-semibold text-dark small">admin252@unpam.ac.id</div>
                                </div>
                            </div>

                            <div class="pt-2 border-top mt-auto">
                                <a href="{{ route('koleksi.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Koleksi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
                    <div class="card border-0 shadow-sm rounded-4 h-100 kontak-card">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="h5 fw-bold text-dark mb-3">Kirim Pesan</h2>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger small">
                                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian form:</div>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('kontak.store') }}" method="POST" novalidate>
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nama" class="form-label fw-semibold small">Nama Lengkap</label>
                                        <input type="text"
                                               id="nama"
                                               name="nama"
                                               value="{{ old('nama') }}"
                                               class="form-control @error('nama') is-invalid @enderror"
                                               placeholder="Masukkan nama Anda"
                                               required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold small">Email</label>
                                        <input type="email"
                                               id="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="nama@contoh.com"
                                               required>
                                    </div>

                                    <div class="col-12">
                                        <label for="subjek" class="form-label fw-semibold small">Subjek</label>
                                        <input type="text"
                                               id="subjek"
                                               name="subjek"
                                               value="{{ old('subjek') }}"
                                               class="form-control @error('subjek') is-invalid @enderror"
                                               placeholder="Contoh: Pertanyaan koleksi atau evaluasi proyek"
                                               required>
                                    </div>

                                    <div class="col-12">
                                        <label for="pesan" class="form-label fw-semibold small">Pesan</label>
                                        <textarea id="pesan"
                                                  name="pesan"
                                                  rows="4"
                                                  class="form-control @error('pesan') is-invalid @enderror"
                                                  placeholder="Tuliskan pesan Anda di sini..."
                                                  required>{{ old('pesan') }}</textarea>
                                    </div>

                                    <div class="col-12 pt-2">
                                        <button type="submit" class="btn btn-teal text-white px-4 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-send me-1"></i> Kirim Pesan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

</body>
</html>