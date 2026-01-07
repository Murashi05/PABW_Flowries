<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Katalog - {{ $periode }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #ec4899;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #ec4899;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            margin: 3px 0;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ec4899;
        }
        
        .stat-card.pink { background-color: #fce7f3; border-left-color: #ec4899; }
        .stat-card.blue { background-color: #dbeafe; border-left-color: #3b82f6; }
        .stat-card.green { background-color: #dcfce7; border-left-color: #22c55e; }
        .stat-card.orange { background-color: #fed7aa; border-left-color: #f97316; }
        
        .stat-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #ec4899;
            margin-top: 8px;
        }
        
        .stat-card.blue .stat-value { color: #3b82f6; }
        .stat-card.green .stat-value { color: #22c55e; }
        .stat-card.orange .stat-value { color: #f97316; }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #ec4899;
            margin-top: 25px;
            margin-bottom: 12px;
            border-bottom: 2px solid #fce7f3;
            padding-bottom: 8px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        thead {
            background-color: #fce7f3;
        }
        
        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #ec4899;
            border: 1px solid #fbcfe8;
        }
        
        td {
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
        }
        
        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        
        tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .catatan-section {
            margin-top: 20px;
            padding: 15px;
            background-color: #fafafa;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        
        .catatan-section h3 {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .catatan-section p {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: right;
            color: #666;
            font-size: 12px;
        }
        
        .no-data {
            padding: 20px;
            text-align: center;
            color: #999;
            font-style: italic;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            div[style*="margin-bottom: 15px"] {
                display: none !important;
            }
            
            .container {
                max-width: 100%;
                padding: 0;
            }
            
            .stats {
                page-break-inside: avoid;
            }
            
            table {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Back Button -->
        <div style="margin-bottom: 15px;">
            <a href="{{ route('admin.laporan.index') }}" style="display: inline-block; padding: 10px 20px; background-color: #ec4899; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px;" onmouseover="this.style.backgroundColor='#db2777'" onmouseout="this.style.backgroundColor='#ec4899'">← Kembali ke Laporan</a>
        </div>
        
        <!-- Header -->
        <div class="header">
            <h1>📊 Laporan Penjualan Katalog</h1>
            <p><strong>Periode:</strong> {{ $periode }}</p>
            <p>Tanggal Cetak: {{ $tanggalCetak }}</p>
        </div>

        <!-- Statistics -->
        <div class="stats">
            <div class="stat-card pink">
                <div class="stat-label">Total Produk Terjual</div>
                <div class="stat-value">{{ $jumlahProduct }}</div>
            </div>
            <div class="stat-card blue">
                <div class="stat-label">Total Penghasilan</div>
                <div class="stat-value">Rp {{ number_format($totalPenghasilan, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card green">
                <div class="stat-label">Produk Terlaris</div>
                <div class="stat-value">{{ $productTerlaris ? $productTerlaris->nama_buket : 'Tidak ada' }}</div>
            </div>
            <div class="stat-card orange">
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value">{{ count($pesanan) }}</div>
            </div>
        </div>

        <!-- Detail Pesanan -->
        <div class="section-title">📋 Detail Pesanan</div>
        @if(count($pesanan) > 0)
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama Produk</th>
                        <th width="20%">Pelanggan</th>
                        <th width="10%" class="text-center">Jumlah</th>
                        <th width="20%" class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan as $key => $item)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $item->produk->nama_buket }}</td>
                            <td>{{ $item->nama_pelanggan }}</td>
                            <td class="text-center">{{ $item->jumlah }}</td>
                            <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                Tidak ada data pesanan untuk periode ini
            </div>
        @endif

        <!-- Catatan -->
        @if($catatan)
            <div class="catatan-section">
                <h3>📝 Catatan</h3>
                <p>{{ $catatan }}</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Floweries Management System</p>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
