<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Filler;
use Illuminate\Http\Request;

class FillerApiController extends Controller
{
    public function index()
    {
        try {
            $filler = Filler::all();
            return response()->json([
                'success' => true,
                'message' => 'Data filler berhasil diambil',
                'data' => $filler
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
                'nama_filler' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $filler = Filler::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Filler berhasil ditambahkan',
                'data' => $filler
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
            $filler = Filler::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data filler berhasil diambil',
                'data' => $filler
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
            $filler = Filler::findOrFail($id);

            $validated = $request->validate([
                'nama_filler' => 'sometimes|required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'sometimes|required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $filler->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Filler berhasil diperbarui',
                'data' => $filler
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
            $filler = Filler::findOrFail($id);
            $filler->delete();

            return response()->json([
                'success' => true,
                'message' => 'Filler berhasil dihapus',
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
