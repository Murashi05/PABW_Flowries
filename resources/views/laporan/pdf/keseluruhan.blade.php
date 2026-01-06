<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 30%;
            background-color: #f3e5f5;
        }
        .detail-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .detail-table th {
            background-color: #e8eaf6;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
        }
        .detail-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        .detail-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .section-title {
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .catatan {
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .catatan-label {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN {{ strtoupper($tipe) }}</h1>
        <p>FLOWRIES BOUQUET</p>
        <p>Periode: {{ $periode }}</p>
        <p>Tanggal Cetak: {{ $tanggalCetak }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td>Periode Laporan</td>
            <td>{{ $periode }}</td>
        </tr>
        <tr>
            <td>Total Produk Terjual</td>
            <td>{{ $jumlahProduk }} unit</td>
        </tr>
        <tr>
            <td>Penghasilan Total</td>
            <td>Rp {{ number_format($totalPenghasilan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Produk Terlaris</td>
            <td>{{ $produkTerlaris ? $produkTerlaris->nama_buket : 'Tidak ada' }}</td>
        </tr>
    </table>

    <div class="section-title">Detail Pesanan Katalog</div>
    <table class="detail-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Produk</th>
                <th style="width: 25%;">Pelanggan</th>
                <th style="width: 15%; text-align: center;">Jumlah</th>
                <th style="width: 30%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesananKatalog as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->produk->nama_buket }}</td>
                <td>{{ $item->nama_pelanggan }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data pesanan katalog untuk periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Detail Pesanan Custom</div>
    <table class="detail-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Pelanggan</th>
                <th style="width: 20%;">Ukuran Buket</th>
                <th style="width: 25%;">Harga</th>
                <th style="width: 25%;">Tanggal Pesanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesananCustom as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->nama_pelanggan }}</td>
                <td class="text-center">{{ $item->ukuran_buket }}</td>
                <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data pesanan custom untuk periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if (!empty($catatan))
    <div class="catatan">
        <div class="catatan-label">Catatan:</div>
        <p>{{ $catatan }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Laporan ini dicetak secara otomatis oleh sistem FLOWRIES</p>
        <p>&copy; 2024 FLOWRIES BOUQUET. Semua hak dilindungi.</p>
    </div>
</body>
</html>
