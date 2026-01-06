<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PesananKatalog;
use Illuminate\Http\Request;

class PesananKatalogApiController extends Controller
{
    public function index()
    {
        try {
            $pesanan = PesananKatalog::with('produk')->get();
            return response()->json([
                'success' => true,
                'message' => 'Data pesanan katalog berhasil diambil',
                'data' => $pesanan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'produk_id' => 'required|integer',
                'nama_pelanggan' => 'required|string|max:255',
                'nomor_telepon' => 'required|string|max:20',
                'jumlah' => 'required|integer|min:1',
                'total' => 'required|numeric',
                'bukti_pembayaran' => 'nullable|string',
                'status' => 'nullable|string|max:50'
            ]);

            $pesanan = PesananKatalog::create($validated);
            $pesanan->load('produk');

            return response()->json([
                'success' => true,
                'message' => 'Pesanan katalog berhasil ditambahkan',
                'data' => $pesanan
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $pesanan = PesananKatalog::with('produk')->findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data pesanan katalog berhasil diambil',
                'data' => $pesanan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $pesanan = PesananKatalog::findOrFail($id);

            $validated = $request->validate([
                'produk_id' => 'sometimes|required|integer',
                'nama_pelanggan' => 'sometimes|required|string|max:255',
                'nomor_telepon' => 'sometimes|required|string|max:20',
                'jumlah' => 'sometimes|required|integer|min:1',
                'total' => 'sometimes|required|numeric',
                'bukti_pembayaran' => 'nullable|string',
                'status' => 'nullable|string|max:50'
            ]);

            $pesanan->update($validated);
            $pesanan->load('produk');

            return response()->json([
                'success' => true,
                'message' => 'Pesanan katalog berhasil diperbarui',
                'data' => $pesanan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $pesanan = PesananKatalog::findOrFail($id);
            $pesanan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan katalog berhasil dihapus',
                'data' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}
