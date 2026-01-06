<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesananKatalog;
use App\Models\PesananCustom;

class PesananController extends Controller
{
    public function katalog() {
        $pesanan = PesananKatalog::all();
        return view('pesanan.katalog', compact('pesanan'));
    }

    public function custom() {
        $pesanan = PesananCustom::all();
        return view('pesanan.custom', compact('pesanan'));
    }

    public function updateStatus(Request $request, $id) {
        if ($request->type == 'katalog') {
            $pesanan = PesananKatalog::find($id);
        } else {
            $pesanan = PesananCustom::find($id);
        }

        if ($pesanan->status == 'Pesanan Selesai') {
            return back()->with('error', 'Status tidak dapat diubah lagi!');
        }

        $pesanan->status = $request->status;
        $pesanan->save();
        return back()->with('success', 'Status berhasil diperbarui!');
    }
}