<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PesananKatalog;
use App\Models\PesananCustom;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanPenjualanApiController extends Controller
{
    /**
     * Get laporan penjualan katalog
     * Query param: periode (Y-m format, contoh: 2026-01)
     */
    public function getKatalog(Request $request)
    {
        try {
            $periode = $request->query('periode');
            
            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter periode (Y-m) diperlukan. Contoh: 2026-01',
                    'data' => null
                ], 400);
            }

            list($tahun, $bulan) = explode('-', $periode);

            $pesanan = PesananKatalog::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->with('produk')
                ->get();

            $jumlahProduct = $pesanan->sum('jumlah');
            $totalPenghasilan = $pesanan->sum('total');
            
            $ProductTerlaris = Product::whereHas('pesananKatalog', function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            })
            ->withCount(['pesananKatalog as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            }])
            ->orderByDesc('total_terjual')
            ->first();

            return response()->json([
                'success' => true,
                'message' => 'Data laporan penjualan katalog berhasil diambil',
                'data' => [
                    'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                    'tipe' => 'Katalog',
                    'jumlah_produk' => $jumlahProduct,
                    'total_penghasilan' => $totalPenghasilan,
                    'produk_terlaris' => $ProductTerlaris ? [
                        'id' => $ProductTerlaris->id,
                        'nama' => $ProductTerlaris->nama_buket,
                        'total_terjual' => $ProductTerlaris->total_terjual
                    ] : null,
                    'detail_pesanan' => $pesanan->map(function($item) {
                        return [
                            'id' => $item->id,
                            'produk_id' => $item->produk_id,
                            'nama_produk' => ($item->produk ? $item->produk->nama_buket : null),
                            'nama_pelanggan' => $item->nama_pelanggan,
                            'nomor_telepon' => $item->nomor_telepon,
                            'jumlah' => $item->jumlah,
                            'total' => $item->total,
                            'status' => $item->status,
                            'tanggal_pesanan' => $item->created_at->format('Y-m-d H:i:s')
                        ];
                    })->toArray()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get laporan penjualan custom
     * Query param: periode (Y-m format, contoh: 2026-01)
     */
    public function getCustom(Request $request)
    {
        try {
            $periode = $request->query('periode');
            
            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter periode (Y-m) diperlukan. Contoh: 2026-01',
                    'data' => null
                ], 400);
            }

            list($tahun, $bulan) = explode('-', $periode);

            $pesanan = PesananCustom::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->get();

            $jumlahPesanan = $pesanan->count();
            $totalPenghasilan = $pesanan->sum('harga');

            return response()->json([
                'success' => true,
                'message' => 'Data laporan penjualan custom berhasil diambil',
                'data' => [
                    'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                    'tipe' => 'Custom',
                    'jumlah_pesanan' => $jumlahPesanan,
                    'total_penghasilan' => $totalPenghasilan,
                    'detail_pesanan' => $pesanan->map(function($item) {
                        return [
                            'id' => $item->id,
                            'nama_pelanggan' => $item->nama_pelanggan,
                            'nomor_telepon' => $item->nomor_telepon,
                            'ukuran_buket' => $item->ukuran_buket,
                            'harga' => $item->harga,
                            'status' => $item->status,
                            'tanggal_pesanan' => $item->created_at->format('Y-m-d H:i:s')
                        ];
                    })->toArray()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Get laporan penjualan keseluruhan
     * Query param: periode (Y-m format, contoh: 2026-01)
     */
    public function getKeseluruhan(Request $request)
    {
        try {
            $periode = $request->query('periode');
            
            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter periode (Y-m) diperlukan. Contoh: 2026-01',
                    'data' => null
                ], 400);
            }

            list($tahun, $bulan) = explode('-', $periode);

            $pesananKatalog = PesananKatalog::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->with('produk')
                ->get();

            $pesananCustom = PesananCustom::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->get();

            $jumlahProduct = $pesananKatalog->sum('jumlah') + $pesananCustom->count();
            $totalPenghasilan = $pesananKatalog->sum('total') + $pesananCustom->sum('harga');

            $ProductTerlaris = Product::whereHas('pesananKatalog', function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            })
            ->withCount(['pesananKatalog as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            }])
            ->orderByDesc('total_terjual')
            ->first();

            return response()->json([
                'success' => true,
                'message' => 'Data laporan penjualan keseluruhan berhasil diambil',
                'data' => [
                    'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                    'tipe' => 'Keseluruhan',
                    'total_produk' => $jumlahProduct,
                    'total_penghasilan' => $totalPenghasilan,
                    'produk_terlaris' => $ProductTerlaris ? [
                        'id' => $ProductTerlaris->id,
                        'nama' => $ProductTerlaris->nama_buket,
                        'total_terjual' => $ProductTerlaris->total_terjual
                    ] : null,
                    'ringkasan' => [
                        'total_pesanan_katalog' => $pesananKatalog->count(),
                        'penghasilan_katalog' => $pesananKatalog->sum('total'),
                        'total_pesanan_custom' => $pesananCustom->count(),
                        'penghasilan_custom' => $pesananCustom->sum('harga')
                    ],
                    'detail_katalog' => $pesananKatalog->map(function($item) {
                        return [
                            'id' => $item->id,
                            'nama_produk' => ($item->produk ? $item->produk->nama_buket : null),
                            'nama_pelanggan' => $item->nama_pelanggan,
                            'jumlah' => $item->jumlah,
                            'total' => $item->total,
                            'tanggal_pesanan' => $item->created_at->format('Y-m-d H:i:s')
                        ];
                    })->toArray(),
                    'detail_custom' => $pesananCustom->map(function($item) {
                        return [
                            'id' => $item->id,
                            'nama_pelanggan' => $item->nama_pelanggan,
                            'ukuran_buket' => $item->ukuran_buket,
                            'harga' => $item->harga,
                            'tanggal_pesanan' => $item->created_at->format('Y-m-d H:i:s')
                        ];
                    })->toArray()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Cetak laporan katalog ke PDF
     * Body: periode, catatan (optional)
     */
    public function cetakKatalog(Request $request)
    {
        try {
            $periode = $request->input('periode');
            $catatan = $request->input('catatan', '');

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter periode diperlukan',
                    'data' => null
                ], 400);
            }

            list($tahun, $bulan) = explode('-', $periode);

            $pesanan = PesananKatalog::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->with('produk')
                ->get();

            $jumlahProduct = $pesanan->sum('jumlah');
            $totalPenghasilan = $pesanan->sum('total');
            
            $ProductTerlaris = Product::whereHas('pesananKatalog', function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            })
            ->withCount(['pesananKatalog as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            }])
            ->orderByDesc('total_terjual')
            ->first();

            $data = [
                'tipe' => 'Katalog',
                'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                'jumlah_produk' => $jumlahProduct,
                'total_penghasilan' => $totalPenghasilan,
                'produk_terlaris' => $ProductTerlaris,
                'pesanan' => $pesanan,
                'catatan' => $catatan,
                'tanggalCetak' => now()->format('d-m-Y')
            ];

            $pdf = Pdf::loadView('laporan.pdf.katalog', $data);
            return $pdf->download('Laporan-Penjualan-Katalog-' . $periode . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Cetak laporan custom ke PDF
     * Body: periode, catatan (optional)
     */
    public function cetakCustom(Request $request)
    {
        try {
            $periode = $request->input('periode');
            $catatan = $request->input('catatan', '');

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter periode diperlukan',
                    'data' => null
                ], 400);
            }

            list($tahun, $bulan) = explode('-', $periode);

            $pesanan = PesananCustom::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->get();

            $jumlahProduct = $pesanan->count();
            $totalPenghasilan = $pesanan->sum('harga');

            $data = [
                'tipe' => 'Custom',
                'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                'jumlah_produk' => $jumlahProduct,
                'total_penghasilan' => $totalPenghasilan,
                'pesanan' => $pesanan,
                'catatan' => $catatan,
                'tanggalCetak' => now()->format('d-m-Y')
            ];

            $pdf = Pdf::loadView('laporan.pdf.custom', $data);
            return $pdf->download('Laporan-Penjualan-Custom-' . $periode . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Cetak laporan keseluruhan ke PDF
     * Body: periode, catatan (optional)
     */
    public function cetakKeseluruhan(Request $request)
    {
        try {
            $periode = $request->input('periode');
            $catatan = $request->input('catatan', '');

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter periode diperlukan',
                    'data' => null
                ], 400);
            }

            list($tahun, $bulan) = explode('-', $periode);

            $pesananKatalog = PesananKatalog::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->with('produk')
                ->get();

            $pesananCustom = PesananCustom::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', 'Pesanan Selesai')
                ->get();

            $jumlahProduct = $pesananKatalog->sum('jumlah') + $pesananCustom->count();
            $totalPenghasilan = $pesananKatalog->sum('total') + $pesananCustom->sum('harga');

            $ProductTerlaris = Product::whereHas('pesananKatalog', function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            })
            ->withCount(['pesananKatalog as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan)
                    ->where('status', 'Pesanan Selesai');
            }])
            ->orderByDesc('total_terjual')
            ->first();

            $data = [
                'tipe' => 'Keseluruhan',
                'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                'jumlah_produk' => $jumlahProduct,
                'total_penghasilan' => $totalPenghasilan,
                'produk_terlaris' => $ProductTerlaris,
                'pesananKatalog' => $pesananKatalog,
                'pesananCustom' => $pesananCustom,
                'catatan' => $catatan,
                'tanggalCetak' => now()->format('d-m-Y')
            ];

            $pdf = Pdf::loadView('laporan.pdf.keseluruhan', $data);
            return $pdf->download('Laporan-Penjualan-Keseluruhan-' . $periode . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}
