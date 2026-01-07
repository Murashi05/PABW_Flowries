<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesananKatalog;
use App\Models\PesananCustom;
use App\Models\Pembayaran;
use App\Models\PembayaranKeranjang;

class PesananController extends Controller
{
    // Admin view - menampilkan semua pesanan
    public function index() {
        // Ambil pesanan dari tabel pembayaran (pesanan katalog dan keranjang)
        $pesanan = Pembayaran::with('user', 'pembayaranItems')->latest()->get();
        
        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function katalog() {
        $pesanan = PesananKatalog::all();
        return view('pesanan.katalog', compact('pesanan'));
    }

    public function custom() {
        $pesanan = PesananCustom::all();
        return view('pesanan.custom', compact('pesanan'));
    }

    public function updateStatus(Request $request, $id) {
        $pembayaran = Pembayaran::findOrFail($id);
        
        // Jika pesanan sudah selesai, tidak bisa diubah
        if ($pembayaran->status === 'Pesanan Selesai') {
            return back()->with('error', 'Pesanan yang sudah selesai tidak dapat diubah!');
        }
        
        $pembayaran->status = $request->status;
        $pembayaran->save();
        
        // Jika status berubah ke "Pesanan Selesai", buat notifikasi untuk pembeli
        if ($request->status === 'Pesanan Selesai' && $pembayaran->user) {
            // TODO: Implement notification logic
            // Bisa menggunakan database notifications atau email
        }
        
        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function riwayat() {
        // Untuk pembeli, tampilkan riwayat pembayaran mereka
        return redirect()->route('riwayat.pembayaran');
    }
}