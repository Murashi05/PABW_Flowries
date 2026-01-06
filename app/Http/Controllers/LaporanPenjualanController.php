<?php

namespace App\Http\Controllers;

use App\Models\PesananKatalog;
use App\Models\PesananCustom;
use App\Models\Product;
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

    public function getLaporanKatalog(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pesanan = PesananKatalog::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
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
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'ProductTerlaris' => $ProductTerlaris,
            'pesanan' => $pesanan,
            'catatan' => $request->catatan
        ];

        return response()->json($data);
    }

    public function getLaporanCustom(Request $request)
    {
        $periode = $request->periode;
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
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'ProductTerlaris' => null,
            'pesanan' => $pesanan,
            'catatan' => $request->catatan
        ];

        return response()->json($data);
    }

    public function getLaporanKeseluruhan(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pesananKatalog = PesananKatalog::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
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
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'ProductTerlaris' => $ProductTerlaris,
            'pesananKatalog' => $pesananKatalog,
            'pesananCustom' => $pesananCustom,
            'catatan' => $request->catatan
        ];

        return response()->json($data);
    }

    public function cetakKatalog(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pesanan = PesananKatalog::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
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
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'ProductTerlaris' => $ProductTerlaris,
            'pesanan' => $pesanan,
            'catatan' => $request->catatan,
            'tanggalCetak' => now()->format('d-m-Y')
        ];

        $pdf = Pdf::loadView('laporan.pdf.katalog', $data);
        return $pdf->download('Laporan-Penjualan-Katalog-' . $periode . '.pdf');
    }

    public function cetakCustom(Request $request)
    {
        $periode = $request->periode;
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
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'pesanan' => $pesanan,
            'catatan' => $request->catatan,
            'tanggalCetak' => now()->format('d-m-Y')
        ];

        $pdf = Pdf::loadView('laporan.pdf.custom', $data);
        return $pdf->download('Laporan-Penjualan-Custom-' . $periode . '.pdf');
    }

    public function cetakKeseluruhan(Request $request)
    {
        $periode = $request->periode;
        list($tahun, $bulan) = explode('-', $periode);

        $pesananKatalog = PesananKatalog::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->where('status', 'Pesanan Selesai')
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
            'jumlahProduct' => $jumlahProduct,
            'totalPenghasilan' => $totalPenghasilan,
            'ProductTerlaris' => $ProductTerlaris,
            'pesananKatalog' => $pesananKatalog,
            'pesananCustom' => $pesananCustom,
            'catatan' => $request->catatan,
            'tanggalCetak' => now()->format('d-m-Y')
        ];

        $pdf = Pdf::loadView('laporan.pdf.keseluruhan', $data);
        return $pdf->download('Laporan-Penjualan-Keseluruhan-' . $periode . '.pdf');
    }
}