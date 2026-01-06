<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kertas;
use Illuminate\Http\Request;

class KertasApiController extends Controller
{
    public function index()
    {
        try {
            $kertas = Kertas::all();
            return response()->json([
                'success' => true,
                'message' => 'Data kertas berhasil diambil',
                'data' => $kertas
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
                'nama_kertas' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $kertas = Kertas::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Kertas berhasil ditambahkan',
                'data' => $kertas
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
            $kertas = Kertas::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data kertas berhasil diambil',
                'data' => $kertas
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
            $kertas = Kertas::findOrFail($id);

            $validated = $request->validate([
                'nama_kertas' => 'sometimes|required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'sometimes|required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $kertas->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Kertas berhasil diperbarui',
                'data' => $kertas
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
            $kertas = Kertas::findOrFail($id);
            $kertas->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kertas berhasil dihapus',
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
