<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Perabot - {{ $perabot->id_perabot }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 17px;
            color: #0f766e;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #475569;
        }
        .img-box {
            text-align: center;
            margin-bottom: 18px;
        }
        .img-box img {
            max-width: 260px;
            max-height: 180px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .img-placeholder {
            display: inline-block;
            padding: 16px 24px;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            color: #64748b;
            font-size: 11px;
        }
        table.detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.detail-table th,
        table.detail-table td {
            border: 1px solid #cbd5e1;
            padding: 9px 12px;
            text-align: left;
            word-wrap: break-word;
        }
        table.detail-table th {
            width: 32%;
            background-color: #f0fdfa;
            color: #0f766e;
        }
        .harga {
            font-weight: bold;
            color: #0f766e;
            font-size: 13px;
        }
        .footer {
            margin-top: 24px;
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>DETAIL DATA PERABOT DAN PROBLEMATIKA</h2>
        <p>UAS Rekayasa Web — Program Studi Sistem Informasi • Universitas Pamulang (NIM: 251011700252)</p>
    </div>

    @php
        $relativeGambar = $perabot->gambar
            ? ltrim(\Illuminate\Support\Str::after($perabot->gambar, 'storage/'), '/')
            : null;
        $fullGambarPath = $relativeGambar ? storage_path('app/public/' . $relativeGambar) : null;
    @endphp

    <div class="img-box">
        @if ($fullGambarPath && file_exists($fullGambarPath))
            <img src="{{ $fullGambarPath }}" alt="{{ $perabot->nama_perabot }}">
        @else
            <span class="img-placeholder">Tidak ada gambar perabot</span>
        @endif
    </div>

    <table class="detail-table">
        <tr>
            <th>ID Perabot</th>
            <td>{{ $perabot->id_perabot }}</td>
        </tr>
        <tr>
            <th>Nama Perabot</th>
            <td><strong>{{ $perabot->nama_perabot }}</strong></td>
        </tr>
        <tr>
            <th>Bahan</th>
            <td>{{ $perabot->bahan }}</td>
        </tr>
        <tr>
            <th>Ukuran</th>
            <td>{{ $perabot->ukuran }}</td>
        </tr>
        <tr>
            <th>Harga</th>
            <td class="harga">Rp {{ number_format($perabot->harga, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>