<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;
use App\Models\Product;

class KeranjangController extends Controller
{
    // READ - Menampilkan semua item keranjang user
    public function index()
    {
        $keranjang_list = Keranjang::with('produk')
            ->where('user_id', session('user_id'))
            ->get();
            
        $total_keranjang = $keranjang_list->sum('subtotal');
        $total_items = $keranjang_list->sum('quantity');
        
        return view('keranjang.index', compact('keranjang_list', 'total_keranjang', 'total_items'));
    }

    // READ - Menampilkan detail item keranjang
    public function show($id)
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', session('user_id'))
            ->findOrFail($id);
            
        return view('keranjang.show', compact('keranjang'));
    }

    // READ - Menampilkan form edit quantity
    public function edit($id)
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', session('user_id'))
            ->findOrFail($id);
            
        return view('keranjang.edit', compact('keranjang'));
    }

    // CREATE - Menambah item ke keranjang
    public function store(Request $request, $produk_id)
    {
        // Check if user is logged in
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk menambah produk ke keranjang');
        }

        $produk = Product::findOrFail($produk_id);
        
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $produk->stok
        ]);

        // Cek apakah item sudah ada di keranjang
        $existingItem = Keranjang::where('user_id', session('user_id'))
            ->where('produk_id', $produk_id)
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $request->quantity;
            $existingItem->subtotal = $existingItem->quantity * $produk->harga;
            $existingItem->save();
            
            return redirect()->route('keranjang.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        }

        Keranjang::create([
            'produk_id' => $produk_id,
            'user_id' => session('user_id'),
            'quantity' => $request->quantity,
            'subtotal' => $request->quantity * $produk->harga,
        ]);

        return redirect()->route('keranjang.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // UPDATE - Menyimpan perubahan quantity
    public function update(Request $request, $id)
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', session('user_id'))
            ->findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $keranjang->produk->stok
        ]);

        $keranjang->quantity = $request->quantity;
        $keranjang->subtotal = $request->quantity * $keranjang->produk->harga;
        $keranjang->save();

        return redirect()->route('keranjang.index')->with('success', 'Keranjang berhasil diupdate!');
    }

    // DELETE - Menghapus item dari keranjang
    public function destroy($id)
    {
        $keranjang = Keranjang::where('user_id', session('user_id'))
            ->findOrFail($id);
            
        $nama_produk = $keranjang->produk->nama_buket;
        $keranjang->delete();

        return redirect()->route('keranjang.index')->with('success', "Produk {$nama_produk} berhasil dihapus dari keranjang!");
    }

    // DELETE - Kosongkan seluruh keranjang
    public function clear()
    {
        $itemCount = Keranjang::where('user_id', session('user_id'))->count();
        Keranjang::where('user_id', session('user_id'))->delete();
        
        return redirect()->route('keranjang.index')->with('success', "{$itemCount} item berhasil dihapus dari keranjang!");
    }
}