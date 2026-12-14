@extends('layouts.admin')

@section('title', 'Data Perabot dan Problematika')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Data Perabot dan Problematika</h4>
        <p class="text-muted small mb-0">Kelola data perabot (Create, Read, Update, Delete) dan cetak laporan PDF.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('perabot.export.pdf') }}" class="btn btn-danger rounded-3 px-3 fw-semibold">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
        </a>
        <a href="{{ route('perabot.create') }}" class="btn btn-teal text-white rounded-3 px-3 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Data
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-3 p-md-4">
        <div class="table-responsive">
            <table id="perabotTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>ID Perabot</th>
                        <th>Gambar</th>
                        <th>Nama Perabot</th>
                        <th>Bahan</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th width="18%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perabots as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><span class="badge bg-dark-subtle text-dark fw-semibold">{{ $item->id_perabot }}</span></td>
                            <td>
                                @if ($item->gambar)
                                    @php
                                        $mediaPath = ltrim(\Illuminate\Support\Str::after($item->gambar, 'storage/'), '/');
                                    @endphp
                                    <img src="{{ route('media.show', ['path' => $mediaPath]) }}"
                                         alt="{{ $item->nama_perabot }}"
                                         class="rounded-3 border"
                                         style="width: 64px; height: 48px; object-fit: cover;">
                                @else
                                    <span class="text-muted small fst-italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">{{ $item->nama_perabot }}</td>
                            <td>{{ $item->bahan }}</td>
                            <td>{{ $item->ukuran }}</td>
                            <td class="fw-semibold text-teal-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('perabot.export.single', $item->id) }}"
                                       class="btn btn-sm btn-outline-danger rounded-2"
                                       title="Cetak PDF Single">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                    <a href="{{ route('perabot.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning rounded-2"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('perabot.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data {{ $item->nama_perabot }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-2" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection