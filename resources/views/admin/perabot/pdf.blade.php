<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Perabot dan Problematika</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            color: #0f766e;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: middle;
            word-wrap: break-word;
        }
        th {
            background-color: #f0fdfa;
            color: #0f766e;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .thumb {
            max-width: 58px;
            max-height: 44px;
        }
        .footer {
            margin-top: 18px;
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA PERABOT DAN PROBLEMATIKA</h2>
        <p>UAS Rekayasa Web — Program Studi Sistem Informasi • Universitas Pamulang (NIM: 251011700252)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">ID Perabot</th>
                <th width="11%" class="text-center">Gambar</th>
                <th width="25%">Nama Perabot</th>
                <th width="19%">Bahan</th>
                <th width="14%">Ukuran</th>
                <th width="14%" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($perabots as $i => $item)
                @php
                    $relativeGambar = $item->gambar
                        ? ltrim(\Illuminate\Support\Str::after($item->gambar, 'storage/'), '/')
                        : null;
                    $fullGambarPath = $relativeGambar ? storage_path('app/public/' . $relativeGambar) : null;
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->id_perabot }}</td>
                    <td class="text-center">
                        @if ($fullGambarPath && file_exists($fullGambarPath))
                            <img src="{{ $fullGambarPath }}" class="thumb" alt="{{ $item->nama_perabot }}">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->nama_perabot }}</td>
                    <td>{{ $item->bahan }}</td>
                    <td>{{ $item->ukuran }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data perabot.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>