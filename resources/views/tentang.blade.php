<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - {{ config('app.name', 'Perabot dan Problematika') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tentang-hero {
            background: radial-gradient(circle at top right, rgba(20, 184, 166, 0.14), transparent 55%), #ffffff;
        }
        .feature-icon-box {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            background-color: #ccfbf1;
            color: #0f766e;
        }
        .tentang-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    @include('partials.header')

    <section class="py-5 tentang-hero border-bottom">
        <div class="container py-2" data-aos="fade-up">
            <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill mb-3 fw-semibold">
                <i class="bi bi-info-circle me-1"></i> Profil Proyek
            </span>
            <h1 class="display-6 fw-bold text-dark mb-2">
                Tentang {{ config('app.name', 'Perabot Rumah Tangga') }}
            </h1>
            <p class="text-muted mb-0" style="max-width: 680px;">
                Sebuah platform katalog perabot rumah tangga berbasis web yang mempertemukan manusia dengan perabot impiannya. Mulai dari kursi untuk mengistirahatkan badan, meja untuk menaruh beban pekerjaan, hingga lemari untuk menyimpan barang-barang yang katanya masih akan dipakai suatu hari nanti. Dilengkapi tampilan responsif, akses cepat, dan navigasi yang mudah digunakan. Karena mencari perabot baru jauh lebih masuk akal daripada mencari orang baru untuk mengisi kekosongan hidup.
            </p>
        </div>
    </section>

    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="card border-0 shadow-sm rounded-4 h-100 tentang-card">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="h5 fw-bold text-dark mb-3">Deskripsi &amp; Fitur Utama</h2>
                            <p class="text-muted small mb-4">
                                Aplikasi ini dibangun untuk memenuhi tugas Ujian Akhir Semester (UAS) mata kuliah Rekayasa Web. Pengguna publik dapat menelusuri halaman koleksi perabot beserta detail spesifikasinya, lengkap dengan pencarian, paginasi, dan pop-up detail produk.
                            </p>

                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                    <div class="feature-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                        <i class="bi bi-search fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark small">Koleksi Publik, Pencarian &amp; Paginasi</div>
                                        <div class="text-muted small">Pencarian berdasarkan ID, nama perabot, bahan, maupun ukuran dengan tampilan 3 item per halaman.</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                    <div class="feature-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                        <i class="bi bi-window-stack fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark small">Pop-up Detail Perabot</div>
                                        <div class="text-muted small">Menampilkan pratinjau gambar ukuran besar beserta rincian harga, bahan, dan dimensi produk.</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                    <div class="feature-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                        <i class="bi bi-house-heart fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark small">Navigasi Terstruktur</div>
                                        <div class="text-muted small">Pemisahan jelas antara halaman Beranda, Koleksi Perabot, Tentang, dan Kontak dengan animasi scroll yang halus.</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light border">
                                    <div class="feature-icon-box rounded-3 d-inline-flex align-items-center justify-content-center">
                                        <i class="bi bi-file-earmark-pdf fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark small">Dukungan Laporan PDF</div>
                                        <div class="text-muted small">Tersedia fitur pembuatan dokumen laporan rekap maupun lembar detail perabot berbasis DomPDF.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5" data-aos="fade-left" data-aos-delay="100">
                    <div class="card border-0 shadow-sm rounded-4 h-100 tentang-card">
                        <div class="card-body p-4 p-md-5 d-flex flex-column">
                            <h2 class="h5 fw-bold text-dark mb-3">Informasi Akademik</h2>
                            <div class="p-3 rounded-3 bg-light border mb-4">
                                <dl class="row small mb-0 gy-2">
                                    <dt class="col-sm-4 text-muted">Nama</dt>
                                    <dd class="col-sm-8 fw-bold text-dark mb-0">Naupal Tistiawan</dd>

                                    <dt class="col-sm-4 text-muted">NIM</dt>
                                    <dd class="col-sm-8 fw-semibold text-dark mb-0">251011700252</dd>

                                    <dt class="col-sm-4 text-muted">Mata Kuliah</dt>
                                    <dd class="col-sm-8 text-dark mb-0">Rekayasa Web</dd>

                                    <dt class="col-sm-4 text-muted">Program Studi</dt>
                                    <dd class="col-sm-8 text-dark mb-0">Sistem Informasi</dd>

                                    <dt class="col-sm-4 text-muted">Institusi</dt>
                                    <dd class="col-sm-8 text-dark mb-0">Universitas Pamulang</dd>
                                </dl>
                            </div>

                            <h3 class="h6 fw-bold text-dark mb-2">Teknologi yang Digunakan</h3>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill">Laravel 12</span>
                                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill">Bootstrap 5</span>
                                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill">DataTables</span>
                                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill">DomPDF</span>
                                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill">Vite</span>
                                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill">AOS</span>
                            </div>

                            <div class="mt-auto d-flex flex-wrap gap-2">
                                <a href="{{ route('koleksi.index') }}" class="btn btn-teal text-white rounded-3 px-4 fw-semibold">
                                    <i class="bi bi-collection me-1"></i> Lihat Koleksi Perabot
                                </a>
                                <a href="{{ route('kontak') }}" class="btn btn-outline-secondary rounded-3 px-4">
                                    <i class="bi bi-envelope me-1"></i> Hubungi Kami
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

</body>
</html>