<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bunga;
use Illuminate\Http\Request;

class BungaApiController extends Controller
{
    public function index()
    {
        try {
            $bunga = Bunga::all();
            return response()->json([
                'success' => true,
                'message' => 'Data bunga berhasil diambil',
                'data' => $bunga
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
                'nama_bunga' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $bunga = Bunga::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Bunga berhasil ditambahkan',
                'data' => $bunga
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
            $bunga = Bunga::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data bunga berhasil diambil',
                'data' => $bunga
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
            $bunga = Bunga::findOrFail($id);

            $validated = $request->validate([
                'nama_bunga' => 'sometimes|required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'sometimes|required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $bunga->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Bunga berhasil diperbarui',
                'data' => $bunga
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
            $bunga = Bunga::findOrFail($id);
            $bunga->delete();

            return response()->json([
                'success' => true,
                'message' => 'Bunga berhasil dihapus',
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
