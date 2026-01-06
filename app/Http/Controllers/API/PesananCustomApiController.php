<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PesananCustom;
use Illuminate\Http\Request;

class PesananCustomApiController extends Controller
{
    public function index()
    {
        try {
            $pesanan = PesananCustom::all();
            return response()->json([
                'success' => true,
                'message' => 'Data pesanan custom berhasil diambil',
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
                'nama_pelanggan' => 'required|string|max:255',
                'nomor_telepon' => 'required|string|max:20',
                'ukuran_buket' => 'required|string|max:100',
                'bunga' => 'nullable|string',
                'filler' => 'nullable|string',
                'daun' => 'nullable|string',
                'kertas' => 'nullable|string',
                'kartu_ucapan' => 'nullable|string',
                'harga' => 'required|numeric',
                'bukti_pembayaran' => 'nullable|string',
                'status' => 'nullable|string|max:50'
            ]);

            $pesanan = PesananCustom::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan custom berhasil ditambahkan',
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
            $pesanan = PesananCustom::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data pesanan custom berhasil diambil',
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
            $pesanan = PesananCustom::findOrFail($id);

            $validated = $request->validate([
                'nama_pelanggan' => 'sometimes|required|string|max:255',
                'nomor_telepon' => 'sometimes|required|string|max:20',
                'ukuran_buket' => 'sometimes|required|string|max:100',
                'bunga' => 'nullable|string',
                'filler' => 'nullable|string',
                'daun' => 'nullable|string',
                'kertas' => 'nullable|string',
                'kartu_ucapan' => 'nullable|string',
                'harga' => 'sometimes|required|numeric',
                'bukti_pembayaran' => 'nullable|string',
                'status' => 'nullable|string|max:50'
            ]);

            $pesanan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan custom berhasil diperbarui',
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
            $pesanan = PesananCustom::findOrFail($id);
            $pesanan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan custom berhasil dihapus',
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
