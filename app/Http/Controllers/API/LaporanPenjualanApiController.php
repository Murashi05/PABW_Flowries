<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\PembayaranKeranjang;
use App\Models\Product;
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

            // Get pembayaran yang confirmed untuk periode tertentu
            $pembayaran = Pembayaran::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', '!=', 'pending')
                ->with(['pembayaranItems', 'pembayaranItems.produk'])
                ->get();

            // Calculate totals
            $totalPenghasilan = $pembayaran->sum('total_pembayaran');
            $jumlahProduct = 0;
            $productTerlaris = null;
            $maxQuantity = 0;

            // Count products and find best seller
            $productCount = [];
            foreach ($pembayaran as $pesanan) {
                foreach ($pesanan->pembayaranItems as $item) {
                    $jumlahProduct += $item->quantity;
                    
                    if (!isset($productCount[$item->produk_id])) {
                        $productCount[$item->produk_id] = [
                            'quantity' => 0,
                            'nama' => $item->produk?->nama_buket ?? 'Unknown'
                        ];
                    }
                    $productCount[$item->produk_id]['quantity'] += $item->quantity;
                    
                    if ($productCount[$item->produk_id]['quantity'] > $maxQuantity) {
                        $maxQuantity = $productCount[$item->produk_id]['quantity'];
                        $productTerlaris = [
                            'id' => $item->produk_id,
                            'nama' => $productCount[$item->produk_id]['nama'],
                            'total_terjual' => $productCount[$item->produk_id]['quantity']
                        ];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Data laporan penjualan katalog berhasil diambil',
                'data' => [
                    'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                    'tipe' => 'Katalog',
                    'jumlah_produk' => $jumlahProduct,
                    'total_penghasilan' => $totalPenghasilan,
                    'produk_terlaris' => $productTerlaris,
                    'detail_pesanan' => $pembayaran->map(function($pesanan) {
                        return [
                            'id' => $pesanan->id,
                            'nama_pelanggan' => $pesanan->nama_pengguna,
                            'nomor_telepon' => $pesanan->nomor_hp,
                            'jumlah' => $pesanan->pembayaranItems->sum('quantity'),
                            'subtotal' => $pesanan->total_pembayaran,
                            'status' => $pesanan->status,
                            'tanggal_pesanan' => $pesanan->created_at->format('Y-m-d H:i:s'),
                            'items' => $pesanan->pembayaranItems->map(function($item) {
                                return [
                                    'produk_id' => $item->produk_id,
                                    'nama_produk' => $item->produk?->nama_buket,
                                    'quantity' => $item->quantity,
                                    'subtotal' => $item->subtotal
                                ];
                            })->toArray()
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

            // Since custom orders are in pembayaran too (if implemented)
            // For now return empty or implement from PesananCustom if exists
            $jumlahPesanan = 0;
            $totalPenghasilan = 0;

            return response()->json([
                'success' => true,
                'message' => 'Data laporan penjualan custom berhasil diambil',
                'data' => [
                    'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                    'tipe' => 'Custom',
                    'jumlah_pesanan' => $jumlahPesanan,
                    'total_penghasilan' => $totalPenghasilan,
                    'detail_pesanan' => []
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

            // Get pembayaran yang confirmed untuk periode tertentu
            $pembayaran = Pembayaran::whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->where('status', '!=', 'pending')
                ->with(['pembayaranItems', 'pembayaranItems.produk'])
                ->get();

            // Calculate totals
            $totalPenghasilan = $pembayaran->sum('total_pembayaran');
            $jumlahProduct = 0;
            $totalPesanan = $pembayaran->count();
            $productTerlaris = null;
            $maxQuantity = 0;

            // Count products and find best seller
            $productCount = [];
            foreach ($pembayaran as $pesanan) {
                foreach ($pesanan->pembayaranItems as $item) {
                    $jumlahProduct += $item->quantity;
                    
                    if (!isset($productCount[$item->produk_id])) {
                        $productCount[$item->produk_id] = [
                            'quantity' => 0,
                            'nama' => $item->produk?->nama_buket ?? 'Unknown'
                        ];
                    }
                    $productCount[$item->produk_id]['quantity'] += $item->quantity;
                    
                    if ($productCount[$item->produk_id]['quantity'] > $maxQuantity) {
                        $maxQuantity = $productCount[$item->produk_id]['quantity'];
                        $productTerlaris = [
                            'id' => $item->produk_id,
                            'nama' => $productCount[$item->produk_id]['nama'],
                            'total_terjual' => $productCount[$item->produk_id]['quantity']
                        ];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Data laporan penjualan keseluruhan berhasil diambil',
                'data' => [
                    'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
                    'tipe' => 'Keseluruhan',
                    'jumlah_produk' => $jumlahProduct,
                    'total_pesanan' => $totalPesanan,
                    'total_penghasilan' => $totalPenghasilan,
                    'produk_terlaris' => $productTerlaris,
                    'detail_pesanan' => $pembayaran->map(function($pesanan) {
                        return [
                            'id' => $pesanan->id,
                            'nama_pelanggan' => $pesanan->nama_pengguna,
                            'nomor_telepon' => $pesanan->nomor_hp,
                            'jumlah' => $pesanan->pembayaranItems->sum('quantity'),
                            'subtotal' => $pesanan->total_pembayaran,
                            'status' => $pesanan->status,
                            'tanggal_pesanan' => $pesanan->created_at->format('Y-m-d H:i:s'),
                            'items' => $pesanan->pembayaranItems->map(function($item) {
                                return [
                                    'produk_id' => $item->produk_id,
                                    'nama_produk' => $item->produk?->nama_buket,
                                    'quantity' => $item->quantity,
                                    'subtotal' => $item->subtotal
                                ];
                            })->toArray()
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
     * Cetak laporan katalog (HTML)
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
