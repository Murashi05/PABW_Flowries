<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Daun;
use Illuminate\Http\Request;

class DaunApiController extends Controller
{
    public function index()
    {
        try {
            $daun = Daun::all();
            return response()->json([
                'success' => true,
                'message' => 'Data daun berhasil diambil',
                'data' => $daun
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
                'nama_daun' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $daun = Daun::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Daun berhasil ditambahkan',
                'data' => $daun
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
            $daun = Daun::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data daun berhasil diambil',
                'data' => $daun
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
            $daun = Daun::findOrFail($id);

            $validated = $request->validate([
                'nama_daun' => 'sometimes|required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'sometimes|required|numeric',
                'gambar' => 'nullable|string'
            ]);

            $daun->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Daun berhasil diperbarui',
                'data' => $daun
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
            $daun = Daun::findOrFail($id);
            $daun->delete();

            return response()->json([
                'success' => true,
                'message' => 'Daun berhasil dihapus',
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
