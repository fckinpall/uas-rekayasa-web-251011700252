<footer id="footerUtama" class="footer-modern text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 fw-bold fs-5 text-white mb-2">
                    <i class="bi bi-house-heart-fill text-teal-light"></i>
                    <span>{{ config('app.name', 'Perabot Rumah Tangga') }}</span>
                </div>
                <p class="text-white-50 small mb-0" style="max-width: 380px;">
                    Tempat berkumpulnya segala perabot, dari yang bisa diduduki sampai yang cuma bisa dipandangi sambil membayangkan isi dompet. Temukan barang impianmu, pilih perabot yang cocok untuk rumahmu, dan biarkan setiap sudut punya cerita baru. Karena menata rumah jauh lebih mudah daripada menata kehidupan, apalagi kalau urusan furnitur sudah ada yang menyediakan.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('beranda') }}" class="footer-link">Beranda</a></li>
                    <li><a href="{{ route('koleksi.index') }}" class="footer-link">Koleksi Perabot</a></li>
                    <li><a href="{{ route('tentang') }}" class="footer-link">Tentang Aplikasi</a></li>
                    <li><a href="{{ route('kontak') }}" class="footer-link">Kontak</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h6 class="text-white fw-semibold mb-3">Informasi Akademik</h6>
                <ul class="list-unstyled small text-white-50 d-flex flex-column gap-1 mb-0">
                    <li>Nama: <strong class="text-white">Naupal Tistiawan</strong></li>
                    <li>NIM: 251011700252</li>
                    <li>Mata Kuliah: Rekayasa Web</li>
                    <li>Prodi Sistem Informasi — Universitas Pamulang</li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small text-white-50 gap-2">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Perabot Rumah Tangga') }}. All rights reserved.</span>
            <span>Laravel &bull; Bootstrap 5 &bull; Vite</span>
        </div>
    </div>
</footer>