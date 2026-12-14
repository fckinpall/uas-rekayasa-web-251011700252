<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Perabot - {{ config('app.name', 'Perabot dan Problematika') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .koleksi-header {
            background: radial-gradient(circle at top right, rgba(20, 184, 166, 0.14), transparent 55%), #ffffff;
        }
        .koleksi-card {
            border: 1px solid rgba(15, 23, 42, 0.07);
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }
        .koleksi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 32px -12px rgba(15, 23, 42, 0.15) !important;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    @include('partials.header')

    <section class="py-5 koleksi-header border-bottom">
        <div class="container py-2">
            <div class="row align-items-end g-4">
                <div class="col-lg-7" data-aos="fade-right">
                    <span class="badge bg-teal-soft text-teal-dark px-3 py-2 rounded-pill mb-3 fw-semibold">
                        <i class="bi bi-collection me-1"></i> Halaman Koleksi Perabot
                    </span>
                    <h1 class="display-6 fw-bold text-dark mb-2">
                        Koleksi Perabot Rumah Tangga
                    </h1>
                    <p class="text-muted mb-0">
                        Telusuri seluruh daftar perabot berdasarkan nama produk, bahan, ukuran, atau kode ID perabot.
                    </p>
                </div>

                <div class="col-lg-5" data-aos="fade-left" data-aos-delay="100">
                    <form action="{{ route('koleksi.index') }}#daftar-koleksi" method="GET" class="p-3 rounded-4 bg-white border shadow-sm">
                        <label for="searchKoleksi" class="form-label small fw-semibold text-dark mb-2">Cari Perabot</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                   id="searchKoleksi"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Nama, bahan, ukuran, atau ID...">
                            <button type="submit" class="btn btn-teal text-white px-4 fw-semibold">
                                Cari
                            </button>
                        </div>
                        @if (request('search'))
                            <div class="mt-2 d-flex justify-content-between align-items-center small">
                                <span class="text-muted">Hasil untuk: <strong class="text-dark">"{{ request('search') }}"</strong></span>
                                <a href="{{ route('koleksi.index') }}#daftar-koleksi" class="text-decoration-none fw-semibold" style="color: #0f766e;">
                                    Reset
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </section>

    <main id="daftar-koleksi" class="py-5 flex-grow-1">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4" data-aos="fade-up">
                <div>
                    <h2 class="h5 fw-bold text-dark mb-0">Daftar Koleksi</h2>
                    <small class="text-muted">
                        Menampilkan <strong>{{ $perabots->count() }}</strong> dari <strong>{{ $perabots->total() }}</strong> item perabot
                    </small>
                </div>
                <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">
                    {{ $perabots->total() }} produk
                </span>
            </div>

            @if ($perabots->isEmpty())
                <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                    <div class="card-body p-5 text-center text-muted">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-inbox fs-2 text-secondary"></i>
                        </div>
                        <h3 class="h5 fw-semibold text-dark mb-1">Belum ada data perabot yang sesuai</h3>
                        <p class="small mb-3">
                            @if (request('search'))
                                Coba gunakan kata kunci lain atau reset pencarian.
                            @else
                                Koleksi perabot sedang disiapkan. Silakan kembali beberapa saat lagi.
                            @endif
                        </p>
                        @if (request('search'))
                            <a href="{{ route('koleksi.index') }}#daftar-koleksi" class="btn btn-teal text-white rounded-3 px-4 fw-semibold">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Pencarian
                            </a>
                        @else
                            <a href="{{ route('beranda') }}" class="btn btn-outline-secondary rounded-3 px-4">
                                <i class="bi bi-house me-1"></i> Kembali ke Beranda
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($perabots as $i => $item)
                        @php
                            $cleanPath = $item->gambar
                                ? ltrim(\Illuminate\Support\Str::after($item->gambar, 'storage/'), '/')
                                : '';
                            $imgUrl = $cleanPath !== '' ? route('media.show', ['path' => $cleanPath]) : '';
                        @endphp
                        <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ min($i * 80, 240) }}">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden koleksi-card">
                                @if ($imgUrl !== '')
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $item->nama_perabot }}"
                                         class="card-img-top"
                                         style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-secondary-subtle text-muted" style="height: 220px;">
                                        <span class="small"><i class="bi bi-image me-1"></i> Tidak ada gambar</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                        <span class="badge bg-dark-subtle text-dark fw-semibold">{{ $item->id_perabot }}</span>
                                        <span class="fw-bold text-teal-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    </div>
                                    <h3 class="h5 card-title fw-bold text-dark mb-3">{{ $item->nama_perabot }}</h3>
                                    <ul class="list-unstyled small text-muted mb-3 d-flex flex-column gap-1">
                                        <li><i class="bi bi-layers me-1 text-secondary"></i> <strong>Bahan:</strong> {{ $item->bahan }}</li>
                                        <li><i class="bi bi-rulers me-1 text-secondary"></i> <strong>Ukuran:</strong> {{ $item->ukuran }}</li>
                                    </ul>

                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold mt-auto btn-detail-perabot"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailPerabotModal"
                                            data-id-perabot="{{ $item->id_perabot }}"
                                            data-nama="{{ $item->nama_perabot }}"
                                            data-bahan="{{ $item->bahan }}"
                                            data-ukuran="{{ $item->ukuran }}"
                                            data-harga="Rp {{ number_format($item->harga, 0, ',', '.') }}"
                                            data-gambar="{{ $imgUrl }}">
                                        <i class="bi bi-eye me-1"></i> Detail Perabot
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($perabots->hasPages())
                    <div class="mt-5 d-flex justify-content-center" data-aos="fade-up">
                        {{ $perabots->fragment('daftar-koleksi')->links() }}
                    </div>
                @endif
            @endif
        </div>
    </main>

    <!-- Modal Detail Perabot -->
    <div class="modal fade" id="detailPerabotModal" tabindex="-1" aria-labelledby="detailPerabotModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark" id="detailPerabotModalLabel">Detail Perabot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5 text-center">
                            <img id="modalGambar" src="" alt="" class="img-fluid rounded-3 border d-none" style="max-height: 240px; object-fit: cover;">
                            <div id="modalNoGambar" class="d-flex align-items-center justify-content-center rounded-3 bg-secondary-subtle text-muted small" style="height: 180px;">
                                Tidak ada gambar
                            </div>
                        </div>
                        <div class="col-md-7">
                            <span id="modalIdPerabot" class="badge bg-dark-subtle text-dark mb-2"></span>
                            <h4 id="modalNama" class="fw-bold text-dark mb-2"></h4>
                            <div id="modalHarga" class="fs-5 fw-bold text-teal-dark mb-3"></div>
                            <table class="table table-sm table-bordered small mb-0">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 32%;">Bahan</th>
                                        <td id="modalBahan"></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Ukuran</th>
                                        <td id="modalUkuran"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('detailPerabotModal');
            modalEl?.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;

                const idPerabot = btn.getAttribute('data-id-perabot') || '-';
                const nama = btn.getAttribute('data-nama') || '-';
                const bahan = btn.getAttribute('data-bahan') || '-';
                const ukuran = btn.getAttribute('data-ukuran') || '-';
                const harga = btn.getAttribute('data-harga') || '-';
                const gambar = btn.getAttribute('data-gambar') || '';

                document.getElementById('modalIdPerabot').textContent = idPerabot;
                document.getElementById('modalNama').textContent = nama;
                document.getElementById('modalHarga').textContent = harga;
                document.getElementById('modalBahan').textContent = bahan;
                document.getElementById('modalUkuran').textContent = ukuran;

                const imgEl = document.getElementById('modalGambar');
                const noImgEl = document.getElementById('modalNoGambar');

                if (gambar) {
                    imgEl.src = gambar;
                    imgEl.alt = nama;
                    imgEl.classList.remove('d-none');
                    noImgEl.classList.remove('d-flex');
                    noImgEl.classList.add('d-none');
                } else {
                    imgEl.removeAttribute('src');
                    imgEl.classList.add('d-none');
                    noImgEl.classList.remove('d-none');
                    noImgEl.classList.add('d-flex');
                }
            });
        });
    </script>

</body>
</html>