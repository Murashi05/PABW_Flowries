<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DirectCheckoutController extends Controller
{
    public function processDirectCheckout(Request $request)
    {
        // Validate input
        $request->validate([
            'produk_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            $produk = Product::findOrFail($request->produk_id);
            
            // Validate stock
            if ($request->quantity > $produk->stok) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $produk->stok);
            }

            $total_harga = $request->quantity * $produk->harga;

            // Simpan data direct checkout ke session
            session([
                'direct_checkout' => true,
                'direct_checkout_produk_id' => $request->produk_id,
                'direct_checkout_quantity' => $request->quantity,
                'direct_checkout_total' => $total_harga,
                'direct_checkout_produk' => $produk
            ]);

            // Redirect ke form pembayaran
            return redirect()->route('form.pembayaran');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses checkout: ' . $e->getMessage());
        }
    }
}