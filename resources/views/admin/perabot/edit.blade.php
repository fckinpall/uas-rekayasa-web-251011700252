@extends('layouts.admin')

@section('title', 'Edit Data Perabot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Edit Data Perabot</h4>
        <p class="text-muted small mb-0">Perbarui informasi perabot <strong>{{ $perabot->nama_perabot }}</strong>.</p>
    </div>
    <a href="{{ route('perabot.index') }}" class="btn btn-outline-secondary rounded-3 px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali input Anda:</div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perabot.update', $perabot->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="id_perabot" class="form-label fw-semibold small">ID Perabot <span class="text-danger">*</span></label>
                    <input type="text"
                           name="id_perabot"
                           id="id_perabot"
                           value="{{ old('id_perabot', $perabot->id_perabot) }}"
                           class="form-control @error('id_perabot') is-invalid @enderror"
                           required>
                    @error('id_perabot') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="nama_perabot" class="form-label fw-semibold small">Nama Perabot <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_perabot"
                           id="nama_perabot"
                           value="{{ old('nama_perabot', $perabot->nama_perabot) }}"
                           class="form-control @error('nama_perabot') is-invalid @enderror"
                           required>
                    @error('nama_perabot') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="bahan" class="form-label fw-semibold small">Bahan <span class="text-danger">*</span></label>
                    <input type="text"
                           name="bahan"
                           id="bahan"
                           value="{{ old('bahan', $perabot->bahan) }}"
                           class="form-control @error('bahan') is-invalid @enderror"
                           required>
                    @error('bahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="ukuran" class="form-label fw-semibold small">Ukuran <span class="text-danger">*</span></label>
                    <input type="text"
                           name="ukuran"
                           id="ukuran"
                           value="{{ old('ukuran', $perabot->ukuran) }}"
                           class="form-control @error('ukuran') is-invalid @enderror"
                           required>
                    @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="harga" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number"
                           name="harga"
                           id="harga"
                           value="{{ old('harga', $perabot->harga) }}"
                           min="0"
                           class="form-control @error('harga') is-invalid @enderror"
                           required>
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="gambar" class="form-label fw-semibold small">Ganti Gambar (Opsional, maks 2MB)</label>
                    <input type="file"
                           name="gambar"
                           id="gambar"
                           accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    <div class="mt-2 d-flex align-items-center gap-3">
                        @if ($perabot->gambar)
                            @php
                                $trimmed = ltrim((string) $perabot->gambar, '/');
                                $currentMediaPath = \Illuminate\Support\Str::startsWith($trimmed, 'storage/')
                                    ? \Illuminate\Support\Str::after($trimmed, 'storage/')
                                    : $trimmed;
                            @endphp
                            @if ($currentMediaPath !== '')
                                <div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Gambar Saat Ini:</div>
                                    <img src="{{ route('media.show', ['path' => $currentMediaPath]) }}"
                                         alt="{{ $perabot->nama_perabot }}"
                                         class="rounded-3 border"
                                         style="height: 75px; object-fit: cover;">
                                </div>
                            @endif
                        @endif
                        <div id="previewWrap" style="display: none;">
                            <div class="text-muted" style="font-size: 0.75rem;">Gambar Baru:</div>
                            <img id="previewImg" src="#" alt="Preview" class="rounded-3 border" style="height: 75px; object-fit: cover;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-teal text-white px-4 rounded-3 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('perabot.index') }}" class="btn btn-light border px-4 rounded-3">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('gambar');
        const wrap = document.getElementById('previewWrap');
        const img = document.getElementById('previewImg');
        let currentObjectUrl = null;

        input?.addEventListener('change', function (e) {
            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
                currentObjectUrl = null;
            }

            const file = e.target.files[0];
            if (file) {
                currentObjectUrl = URL.createObjectURL(file);
                img.src = currentObjectUrl;
                wrap.style.display = 'block';
            } else {
                img.removeAttribute('src');
                wrap.style.display = 'none';
            }
        });
    })();
</script>
@endpush