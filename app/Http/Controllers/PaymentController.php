<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Keranjang;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Tampilkan form pembayaran
    public function index()
    {
        $metode_list = ['Transfer Bank', 'E-Wallet', 'Kartu Kredit'];

        // Cek jenis checkout
        if (session('direct_checkout')) {
            // Direct checkout dari detail produk
            $produk = session('direct_checkout_produk');
            $quantity = session('direct_checkout_quantity', 1);
            $total_keranjang = session('direct_checkout_total', $produk->harga);

            $items = collect([
                (object)[
                    'produk' => $produk,
                    'quantity' => $quantity,
                    'subtotal' => $total_keranjang
                ]
            ]);

            $checkout_type = 'direct';
        } else {
            // Checkout dari keranjang
            $selectedItems = session('selected_checkout_items', []);

            if (empty($selectedItems)) {
                return redirect()->route('keranjang.index')->with('error', 'Tidak ada item yang dipilih untuk checkout.');
            }

            $items = Keranjang::with('produk')
                ->whereIn('id', $selectedItems)
                ->where('user_id', Auth::id())
                ->get();

            if ($items->isEmpty()) {
                return redirect()->route('keranjang.index')->with('error', 'Item yang dipilih tidak ditemukan.');
            }

            $total_keranjang = $items->sum('subtotal');
            $checkout_type = 'cart';
        }

        // Get user's claimed vouchers
        $userVouchers = Auth::user()->vouchers()->where('valid_until', '>=', now())->get();

        return view('pembayaran', [
            'metode_list' => $metode_list,
            'total_keranjang' => $total_keranjang,
            'items' => $items,
            'checkout_type' => $checkout_type,
            'userVouchers' => $userVouchers
        ]);
    }

    // Checkout dari keranjang
    public function checkoutFromCart(Request $request)
    {
        $request->validate([
            'selected_items' => 'required|array|min:1',
            'selected_items.*' => 'exists:keranjangs,id'
        ]);

        // Hapus session direct checkout jika ada
        session()->forget([
            'direct_checkout',
            'direct_checkout_produk_id',
            'direct_checkout_quantity',
            'direct_checkout_total',
            'direct_checkout_produk'
        ]);

        session(['selected_checkout_items' => $request->selected_items]);

        return redirect()->route('form.pembayaran');
    }

    // Simpan pembayaran
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|string|max:255',
            'nomor_hp' => 'required|string|min:10|max:13',
            'alamat' => 'required|string|min:10|max:500',
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,Kartu Kredit',
            'total_pembayaran' => 'required|numeric|min:1',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'nama_pengguna.required' => 'Nama lengkap wajib diisi',
            'nomor_hp.required' => 'Nomor HP wajib diisi',
            'nomor_hp.min' => 'Nomor HP minimal 10 digit',
            'nomor_hp.max' => 'Nomor HP maksimal 13 digit',
            'alamat.required' => 'Alamat pengiriman wajib diisi',
            'alamat.min' => 'Alamat minimal 10 karakter',
            'metode_pembayaran.required' => 'Pilih metode pembayaran',
            'total_pembayaran.required' => 'Total pembayaran tidak valid',
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diupload',
            'bukti_pembayaran.image' => 'File harus berupa gambar (jpeg, png, jpg, gif)',
            'bukti_pembayaran.max' => 'Ukuran file maksimal 2MB'
        ]);

        try {
            // Upload file bukti pembayaran
            $bukti_pembayaran = null;
            if ($request->file('bukti_pembayaran')) {
                $file = $request->file('bukti_pembayaran');
                
                // Cek apakah direktori ada, jika tidak buat
                $uploadPath = public_path('uploads/pembayaran');
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $filename = 'bukti_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $filename);
                $bukti_pembayaran = $filename;
            }

            // Tentukan produk_id berdasarkan jenis checkout
            $produk_id = null;
            if (session('direct_checkout')) {
                $produk_id = session('direct_checkout_produk_id');
            } else {
                // Dari keranjang, ambil produk_id dari item pertama
                $selectedItems = session('selected_checkout_items', []);
                if (!empty($selectedItems)) {
                    $firstItem = Keranjang::with('produk')
                        ->whereIn('id', $selectedItems)
                        ->where('user_id', Auth::id())
                        ->first();
                    if ($firstItem) {
                        $produk_id = $firstItem->produk_id;
                    }
                }
            }

            // Buat record pembayaran
            $pembayaran = Pembayaran::create([
                'user_id' => Auth::id(),
                'nama_pengguna' => $request->nama_pengguna,
                'nomor_hp' => $request->nomor_hp,
                'alamat' => $request->alamat,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_pembayaran' => $request->total_pembayaran,
                'produk_id' => $produk_id,
                'status' => 'menunggu',
                'bukti_pembayaran' => $bukti_pembayaran,
            ]);

            // Proses berdasarkan jenis checkout
            if (session('direct_checkout')) {
                $produk = Product::find(session('direct_checkout_produk_id'));
                if ($produk) {
                    $quantity = session('direct_checkout_quantity', 1);
                    
                    // Simpan detail item ke tabel pembayaran_keranjangs
                    $pembayaran->pembayaranItems()->create([
                        'produk_id' => $produk->id,
                        'quantity' => $quantity,
                        'subtotal' => session('direct_checkout_total', $produk->harga),
                        'warna' => session('direct_checkout_warna') ?? null,
                        'jenis_kertas' => session('direct_checkout_jenis_kertas') ?? null,
                        'ukuran' => session('direct_checkout_ukuran') ?? null,
                    ]);
                    
                    $produk->stok -= $quantity;
                    $produk->save();
                }

                // Hapus session direct checkout
                session()->forget([
                    'direct_checkout',
                    'direct_checkout_produk_id',
                    'direct_checkout_quantity',
                    'direct_checkout_total',
                    'direct_checkout_produk',
                    'direct_checkout_warna',
                    'direct_checkout_jenis_kertas',
                    'direct_checkout_ukuran'
                ]);
            } else {
                // Checkout dari keranjang 
                $selectedItems = session('selected_checkout_items', []);
                $keranjangItems = Keranjang::with('produk')
                    ->whereIn('id', $selectedItems)
                    ->where('user_id', Auth::id())
                    ->get();

                // Simpan detail item ke tabel pembayaran_keranjangs sebelum menghapus
                foreach ($keranjangItems as $item) {
                    $pembayaran->pembayaranItems()->create([
                        'produk_id' => $item->produk_id,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                        'warna' => $item->warna ?? null,
                        'jenis_kertas' => $item->jenis_kertas ?? null,
                        'ukuran' => $item->ukuran ?? null,
                    ]);
                    
                    $item->produk->stok -= $item->quantity;
                    $item->produk->save();
                }

                // Hapus dari keranjang
                Keranjang::whereIn('id', $selectedItems)
                    ->where('user_id', session('user_id'))
                    ->delete();

                session()->forget('selected_checkout_items');
            }

            return redirect()->route('pembayaran.sukses', $pembayaran->id)
                ->with('success', 'Pembayaran berhasil diproses! Tunggu konfirmasi dari admin.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Halaman sukses pembayaran
    public function sukses($id)
    {
        $pembayaran = Pembayaran::with('pembayaranItems.produk')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('pembayaran_berhasil', compact('pembayaran'));
    }

    // Riwayat pembayaran
    public function riwayat(Request $request)
    {
        $query = Pembayaran::where('user_id', Auth::id());

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $pembayaran_list = $query->orderBy('created_at', 'desc')->get();

        return view('riwayat_pembayaran', ['pembayaran_list' => $pembayaran_list]);
    }

    public function ubahStatus(Request $request, $id)
    {
        if (session('user_role') !== 'admin_user') {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya admin user yang dapat mengubah status.');
        }

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,dibatalkan'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->status = $request->status;
        $pembayaran->save();

        return redirect()->route('riwayat.pembayaran')->with('success', 'Status pembayaran berhasil diubah.');
    }

    // Konfirmasi pesanan selesai diterima
    public function konfirmasi($id)
    {
        $pembayaran = Pembayaran::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $pembayaran->status = 'Pesanan Selesai';
        $pembayaran->save();

        // Redirect ke riwayat pembayaran
        return redirect()->route('riwayat.pembayaran')
            ->with('success', 'Pesanan Anda telah dikonfirmasi selesai! Sekarang Anda bisa memberikan ulasan.');
    }
}