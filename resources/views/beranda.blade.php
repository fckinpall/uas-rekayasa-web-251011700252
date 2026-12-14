<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - {{ config('app.name', 'Perabot dan Problematika') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .landing-hero {
            background:
                radial-gradient(circle at 88% 15%, rgba(45, 212, 191, 0.22), transparent 42%),
                radial-gradient(circle at 12% 85%, rgba(15, 118, 110, 0.08), transparent 45%),
                linear-gradient(180deg, #f0fdfa 0%, #f8fafc 100%);
        }
        .highlight-panel {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(15, 118, 110, 0.14);
            box-shadow: 0 20px 40px -18px rgba(15, 23, 42, 0.14);
        }
        .showcase-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .showcase-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 32px -12px rgba(15, 118, 110, 0.16) !important;
        }
        .benefit-icon {
            width: 44px;
            height: 44px;
            background-color: #ccfbf1;
            color: #0f766e;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    @include('partials.header')

    <section class="landing-hero py-5 border-bottom">
        <div class="container py-3 py-lg-4">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7" data-aos="fade-right">
                    <span class="badge hero-badge px-3 py-2 rounded-pill mb-3 fw-semibold">
                        <i class="bi bi-sparkles me-1"></i> Ruang Hunian Lebih Tertata
                    </span>
                    <h1 class="display-5 fw-bold text-dark mb-3" style="line-height: 1.15;">
                        Hadirkan Kenyamanan &amp; Karakter di Setiap Sudut Rumah
                    </h1>
                    <p class="text-muted fs-6 mb-4" style="max-width: 580px;">
                        Rumah kosong itu rasanya seperti hidup tanpa tujuan. Saatnya isi setiap sudut dengan perabot pilihan! Jelajahi berbagai furnitur lengkap dengan informasi bahan, ukuran, dan harga yang transparan. Buat rumah makin nyaman dan estetik! Mau mempercantik ruang tamu atau sekadar punya kursi untuk merenungi nasib? Semuanya ada. Setidaknya rumah bisa tertata meskipun kehidupan masih berantakan.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="{{ route('koleksi.index') }}" class="btn btn-teal btn-lg text-white px-4 rounded-3 fw-semibold">
                            <i class="bi bi-grid-3x3-gap me-1"></i> Jelajahi Koleksi Perabot
                        </a>
                        <a href="{{ route('tentang') }}" class="btn btn-outline-secondary btn-lg px-4 rounded-3 fw-semibold bg-white">
                            Tentang Aplikasi
                        </a>
                    </div>

                    <div class="row g-3 pt-2" style="max-width: 520px;">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white border">
                                <div class="h4 fw-bold text-teal-dark mb-0">{{ $totalPerabot }}</div>
                                <div class="small text-muted">Item Perabot Terdaftar</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white border">
                                <div class="h4 fw-bold text-dark mb-0">100%</div>
                                <div class="small text-muted">Spesifikasi Transparan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5" data-aos="fade-left" data-aos-delay="100">
                    <div class="highlight-panel rounded-4 p-4 p-md-5 floating-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-teal-soft text-teal-dark rounded-pill px-3 py-2 fw-semibold">
                                Pilihan Unggulan
                            </span>
                            <a href="{{ route('koleksi.index') }}" class="small fw-semibold text-decoration-none" style="color: #0f766e;">
                                Lihat semua <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        @if ($featuredPerabots->isNotEmpty())
                            <div class="d-flex flex-column gap-3">
                                @foreach ($featuredPerabots as $featured)
                                    @php
                                        $featuredPath = $featured->gambar
                                            ? ltrim(\Illuminate\Support\Str::after($featured->gambar, 'storage/'), '/')
                                            : '';
                                    @endphp
                                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 bg-light border">
                                        @if ($featuredPath !== '')
                                            <img src="{{ route('media.show', ['path' => $featuredPath]) }}"
                                                 alt="{{ $featured->nama_perabot }}"
                                                 class="rounded-3 border flex-shrink-0"
                                                 style="width: 64px; height: 64px; object-fit: cover;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center rounded-3 bg-secondary-subtle text-muted flex-shrink-0" style="width: 64px; height: 64px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-grow-1">
                                            <div class="small text-muted fw-semibold">{{ $featured->id_perabot }}</div>
                                            <div class="fw-bold text-dark text-truncate">{{ $featured->nama_perabot }}</div>
                                            <div class="small fw-bold text-teal-dark">Rp {{ number_format($featured->harga, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 text-muted small">
                                Belum ada perabot unggulan. Kunjungi halaman koleksi untuk melihat daftar terbaru.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-2">
            <div class="text-center mx-auto mb-5" style="max-width: 620px;" data-aos="fade-up">
                <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill mb-2 fw-semibold">Keunggulan Katalog</span>
                <h2 class="h3 fw-bold text-dark mb-2">Dirancang Agar Memilih Perabot Lebih Mudah</h2>
                <p class="text-muted small mb-0">
                    Informasi inti setiap produk disajikan rapi supaya Anda bisa menyesuaikan ukuran, bahan, dan anggaran tanpa bingung.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4 showcase-card">
                        <div class="benefit-icon rounded-3 d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="bi bi-rulers fs-5"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark">Detail Bahan &amp; Dimensi</h3>
                        <p class="text-muted small mb-0">
                            Setiap item menampilkan informasi bahan serta ukuran agar mudah disesuaikan dengan luas ruangan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4 showcase-card">
                        <div class="benefit-icon rounded-3 d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="bi bi-search fs-5"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark">Pencarian Cepat &amp; Terarah</h3>
                        <p class="text-muted small mb-0">
                            Temukan perabot spesifik lewat kata kunci nama, bahan, ukuran, maupun kode ID di halaman koleksi.
                        </p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4 showcase-card">
                        <div class="benefit-icon rounded-3 d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="bi bi-window-plus fs-5"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark">Tampilan Detail Interaktif</h3>
                        <p class="text-muted small mb-0">
                            Buka modal detail produk kapan saja untuk melihat gambar lebih jelas beserta ringkasan spesifikasinya.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($featuredPerabots->isNotEmpty())
        <section class="py-5 bg-white border-top border-bottom">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4" data-aos="fade-up">
                    <div>
                        <h2 class="h4 fw-bold text-dark mb-1">Cuplikan Koleksi Terbaru</h2>
                        <p class="text-muted small mb-0">Beberapa item yang siap dilihat selengkapnya di halaman Koleksi Perabot.</p>
                    </div>
                    <a href="{{ route('koleksi.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                        Buka Halaman Koleksi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($featuredPerabots as $idx => $item)
                        @php
                            $itemPath = $item->gambar
                                ? ltrim(\Illuminate\Support\Str::after($item->gambar, 'storage/'), '/')
                                : '';
                        @endphp
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $idx * 100 }}">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden showcase-card">
                                @if ($itemPath !== '')
                                    <img src="{{ route('media.show', ['path' => $itemPath]) }}"
                                         alt="{{ $item->nama_perabot }}"
                                         class="card-img-top"
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-secondary-subtle text-muted" style="height: 200px;">
                                        <span class="small"><i class="bi bi-image me-1"></i> Tidak ada gambar</span>
                                    </div>
                                @endif
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-dark-subtle text-dark">{{ $item->id_perabot }}</span>
                                        <span class="fw-bold text-teal-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </div>
                                    <h3 class="h6 fw-bold text-dark mb-2">{{ $item->nama_perabot }}</h3>
                                    <div class="small text-muted mb-3">{{ $item->bahan }} &bull; {{ $item->ukuran }}</div>
                                    <a href="{{ route('koleksi.index', ['search' => $item->id_perabot]) }}" class="btn btn-sm btn-teal text-white rounded-3 mt-auto fw-semibold">
                                        Lihat di Koleksi
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.footer')

</body>
</html>