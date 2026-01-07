<?php

namespace App\Http\Controllers;

use App\Models\PesananKatalog;
use App\Models\PesananCustom;
use App\Models\Product;
use App\Models\Pembayaran;
use App\Models\PembayaranKeranjang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanPenjualanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function katalog()
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[$date->format('Y-m')] = $date->format('F Y');
        }
        
        return view('laporan.katalog', compact('months'));
    }

    public function custom()
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[$date->format('Y-m')] = $date->format('F Y');
        }
        
        return view('laporan.custom', compact('months'));
    }

    public function keseluruhan()
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[$date->format('Y-m')] = $date->format('F Y');
        }
        
        return view('laporan.keseluruhan', compact('months'));
    }

    /**
     * Laporan Penjualan Katalog (dari tabel pembayaran)
     */
    public function getLaporanKatalog(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        // Ambil data dari pembayaran yang sudah selesai
        $pembayaran = Pembayaran::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->with('user', 'pembayaranItems.produk')
            ->get();

        // Hitung jumlah produk terjual dan total
        $jumlahProduct = 0;
        $totalPenghasilan = 0;
        $pesananList = [];

        foreach ($pembayaran as $bayar) {
            foreach ($bayar->pembayaranItems as $item) {
                if ($item->produk) {
                    $jumlahProduct += $item->quantity;
                    $totalPenghasilan += $item->subtotal;
                    
                    $pesananList[] = (object)[
                        'id' => $item->id,
                        'nama_pelanggan' => $bayar->nama_pengguna ?? $bayar->user->name,
                        'produk' => $item->produk,
                        'jumlah' => $item->quantity,
                        'subtotal' => $item->subtotal,
                        'created_at' => $bayar->created_at
                    ];
                }
            }
        }

        // Cari produk terlaris
        $productTerlaris = Product::where('kategori', 'katalog')
            ->withCount(['pembayaranKeranjangs as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereHas('pembayaran', function($q) use ($tahun, $bulan) {
                    $q->whereYear('created_at', $tahun)
                        ->whereMonth('created_at', $bulan)
                        ->where('status', 'Pesanan Selesai');
                });
            }])
            ->orderByDesc('total_terjual')
            ->first();

        $data = [
            'tipe' => 'Katalog',
            'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'productTerlaris' => $productTerlaris,
            'pesanan' => $pesananList,
            'catatan' => $request->catatan ?? ''
        ];

        return response()->json($data);
    }

    /**
     * Laporan Penjualan Custom
     */
    public function getLaporanCustom(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pesananCustom = PesananCustom::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->get();

        $jumlahProduct = $pesananCustom->count();
        $totalPenghasilan = $pesananCustom->sum('harga');

        $data = [
            'tipe' => 'Custom',
            'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'productTerlaris' => null,
            'pesanan' => $pesananCustom,
            'catatan' => $request->catatan ?? ''
        ];

        return response()->json($data);
    }

    /**
     * Laporan Penjualan Keseluruhan (Katalog + Custom)
     */
    public function getLaporanKeseluruhan(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        // Ambil pembayaran katalog yang selesai
        $pembayaranKatalog = Pembayaran::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->with('user', 'pembayaranItems.produk')
            ->get();

        // Ambil pesanan custom yang selesai
        $pesananCustom = PesananCustom::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->get();

        // Hitung jumlah produk dan total dari katalog
        $jumlahProductKatalog = 0;
        $totalKatalog = 0;
        foreach ($pembayaranKatalog as $bayar) {
            foreach ($bayar->pembayaranItems as $item) {
                $jumlahProductKatalog += $item->quantity;
                $totalKatalog += $item->subtotal;
            }
        }

        // Hitung jumlah dan total custom
        $jumlahProductCustom = $pesananCustom->count();
        $totalCustom = $pesananCustom->sum('harga');

        // Total keseluruhan
        $jumlahProduct = $jumlahProductKatalog + $jumlahProductCustom;
        $totalPenghasilan = $totalKatalog + $totalCustom;

        // Produk terlaris dari katalog
        $productTerlaris = Product::where('kategori', 'katalog')
            ->withCount(['pembayaranKeranjangs as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereHas('pembayaran', function($q) use ($tahun, $bulan) {
                    $q->whereYear('created_at', $tahun)
                        ->whereMonth('created_at', $bulan)
                        ->where('status', 'Pesanan Selesai');
                });
            }])
            ->orderByDesc('total_terjual')
            ->first();

        $data = [
            'tipe' => 'Keseluruhan',
            'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'jumlahProductKatalog' => $jumlahProductKatalog,
            'totalKatalog' => $totalKatalog,
            'jumlahProductCustom' => $jumlahProductCustom,
            'totalCustom' => $totalCustom,
            'productTerlaris' => $productTerlaris,
            'pesananKatalog' => $pembayaranKatalog,
            'pesananCustom' => $pesananCustom,
            'catatan' => $request->catatan ?? ''
        ];

        return response()->json($data);
    }

    /**
     * Cetak PDF Laporan Katalog
     */
    public function cetakKatalog(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pembayaran = Pembayaran::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->with('user', 'pembayaranItems.produk')
            ->get();

        $jumlahProduct = 0;
        $totalPenghasilan = 0;
        $pesananList = [];

        foreach ($pembayaran as $bayar) {
            foreach ($bayar->pembayaranItems as $item) {
                if ($item->produk) {
                    $jumlahProduct += $item->quantity;
                    $totalPenghasilan += $item->subtotal;
                    
                    $pesananList[] = (object)[
                        'id' => $item->id,
                        'nama_pelanggan' => $bayar->nama_pengguna ?? $bayar->user->name,
                        'produk' => $item->produk,
                        'jumlah' => $item->quantity,
                        'subtotal' => $item->subtotal,
                        'created_at' => $bayar->created_at
                    ];
                }
            }
        }

        $productTerlaris = Product::where('kategori', 'katalog')
            ->withCount(['pembayaranKeranjangs as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereHas('pembayaran', function($q) use ($tahun, $bulan) {
                    $q->whereYear('created_at', $tahun)
                        ->whereMonth('created_at', $bulan)
                        ->where('status', 'Pesanan Selesai');
                });
            }])
            ->orderByDesc('total_terjual')
            ->first();

        $data = [
            'tipe' => 'Katalog',
            'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'productTerlaris' => $productTerlaris,
            'pesanan' => $pesananList,
            'catatan' => $request->catatan ?? '',
            'tanggalCetak' => now()->format('d-m-Y')
        ];

        // Return HTML view for printing
        return view('laporan.cetak-katalog', $data);
    }

    /**
     * Cetak PDF Laporan Custom
     */
    public function cetakCustom(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pesananCustom = PesananCustom::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->get();

        $jumlahProduct = $pesananCustom->count();
        $totalPenghasilan = $pesananCustom->sum('harga');

        $data = [
            'tipe' => 'Custom',
            'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'pesanan' => $pesananCustom,
            'catatan' => $request->catatan ?? '',
            'tanggalCetak' => now()->format('d-m-Y')
        ];

        $pdf = Pdf::loadView('laporan.pdf.custom', $data);
        return $pdf->download('Laporan-Penjualan-Custom-' . $periode . '.pdf');
    }

    /**
     * Cetak PDF Laporan Keseluruhan
     */
    public function cetakKeseluruhan(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pembayaranKatalog = Pembayaran::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->with('user', 'pembayaranItems.produk')
            ->get();

        $pesananCustom = PesananCustom::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
            ->get();

        $jumlahProductKatalog = 0;
        $totalKatalog = 0;
        foreach ($pembayaranKatalog as $bayar) {
            foreach ($bayar->pembayaranItems as $item) {
                $jumlahProductKatalog += $item->quantity;
                $totalKatalog += $item->subtotal;
            }
        }

        $jumlahProductCustom = $pesananCustom->count();
        $totalCustom = $pesananCustom->sum('harga');

        $jumlahProduct = $jumlahProductKatalog + $jumlahProductCustom;
        $totalPenghasilan = $totalKatalog + $totalCustom;

        $productTerlaris = Product::where('kategori', 'katalog')
            ->withCount(['pembayaranKeranjangs as total_terjual' => function($query) use ($tahun, $bulan) {
                $query->whereHas('pembayaran', function($q) use ($tahun, $bulan) {
                    $q->whereYear('created_at', $tahun)
                        ->whereMonth('created_at', $bulan)
                        ->where('status', 'Pesanan Selesai');
                });
            }])
            ->orderByDesc('total_terjual')
            ->first();

        $data = [
            'tipe' => 'Keseluruhan',
            'periode' => Carbon::createFromFormat('Y-m', $periode)->format('F Y'),
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'jumlahProductKatalog' => $jumlahProductKatalog,
            'totalKatalog' => $totalKatalog,
            'jumlahProductCustom' => $jumlahProductCustom,
            'totalCustom' => $totalCustom,
            'productTerlaris' => $productTerlaris,
            'pesananKatalog' => $pembayaranKatalog,
            'pesananCustom' => $pesananCustom,
            'catatan' => $request->catatan ?? '',
            'tanggalCetak' => now()->format('d-m-Y')
        ];

        // Return HTML view for printing
        return view('laporan.cetak-keseluruhan', $data);
    }
}