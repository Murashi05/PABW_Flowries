<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Pembayaran;
use App\Models\Product;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function create($pembayaran_id)
    {
        // Ambil pembayaran yang sudah selesai
        $pembayaran = Pembayaran::with('produk')
            ->where('id', $pembayaran_id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['Pesanan Selesai', 'selesai'])
            ->first();

        if (!$pembayaran) {
            return redirect()->route('riwayat.pembayaran')
                ->with('error', 'Pembayaran tidak ditemukan atau belum selesai.');
        }

        // Cek apakah pembayaran memiliki Product_id
        if (!$pembayaran->produk_id) {
            return redirect()->route('riwayat.pembayaran')
                ->with('error', 'Pembayaran ini tidak memiliki produk. Tidak dapat memberikan ulasan.');
        }
            
        // Cek apakah user sudah memberi ulasan untuk pembayaran INI (transaksi ini)
        if (Ulasan::where('pembayaran_id', $pembayaran_id)->exists()) {
            return redirect()->route('user.riwayat')
                ->with('error', 'Anda sudah memberikan ulasan untuk transaksi pembelian ini.');
        }

        return view('ulasan.create', compact('pembayaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pembayaran_id' => 'required|exists:pembayarans,id',
            'produk_id' => 'required|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'required|string|max:1000'
        ]);

        // Verifikasi pembayaran milik user
        $pembayaran = Pembayaran::where('id', $request->pembayaran_id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['Pesanan Selesai', 'selesai'])
            ->first();

        if (!$pembayaran) {
            return back()->with('error', 'Pembayaran tidak ditemukan atau belum selesai.');
        }

        // Verifikasi Product sesuai dengan pembayaran
        if ($pembayaran->produk_id != $request->produk_id) {
            return back()->with('error', 'Produk tidak sesuai dengan pembayaran ini.');
        }

        // Cegah duplikasi ulasan untuk pembayaran yang SAMA
        // User BISA memberi ulasan berbeda untuk Product yang sama jika membeli lagi
        if (Ulasan::where('pembayaran_id', $request->pembayaran_id)->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk transaksi pembelian ini.');
        }

        Ulasan::create([
            'pembayaran_id' => $request->pembayaran_id,
            'produk_id' => $request->produk_id,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return redirect()->route('user.riwayat')
            ->with('success', 'Terima kasih! Ulasan kamu berhasil ditambahkan.');
    }

    public function myReviews()
    {
        $reviews = Ulasan::where('user_id', auth()->id())
            ->with('produk')
            ->latest()
            ->get();

        return view('ulasan.my-reviews', compact('reviews'));
    }

    public function ProductUlasan($produk_id)
    {
        $product = Product::findOrFail($produk_id);
        $produk = $product;
        $ulasan_list = Ulasan::where('produk_id', $produk_id)
            ->with('user')
            ->latest()
            ->paginate(10);

        $rating_avg = Ulasan::where('produk_id', $produk_id)->avg('rating') ?? 0;
        $total_ulasan = Ulasan::where('produk_id', $produk_id)->count();

        return view('ulasan.produk', compact('produk', 'ulasan_list', 'rating_avg', 'total_ulasan'));
    }

    public function destroy($ulasanId)
    {
        $ulasan = Ulasan::findOrFail($ulasanId);
        $currentUser = auth()->user();

        // Check ownership - only owner or admin can delete
        if ($ulasan->user_id !== $currentUser->id && $currentUser->role !== 'admin') {
            return back()->with('error', 'Unauthorized');
        }

        $ulasan->delete();
        return back()->with('success', 'Ulasan berhasil dihapus');
    }
}