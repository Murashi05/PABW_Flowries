<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $Product = Product::all();
            return response()->json([
                'success' => true,
                'message' => 'Data Product berhasil diambil',
                'data' => $Product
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
                'nama_buket' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'required|numeric',
                'stok' => 'required|integer',
                'kategori' => 'nullable|string',
                'gambar' => 'nullable|string'
            ]);

            $Product = Product::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Product berhasil ditambahkan',
                'data' => $Product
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
            $Product = Product::findOrFail($id);
            return response()->json([
                'success' => true,
                'message' => 'Data Product berhasil diambil',
                'data' => $Product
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
            $Product = Product::findOrFail($id);

            $validated = $request->validate([
                'nama_buket' => 'sometimes|required|string|max:255',
                'deskripsi' => 'nullable|string',
                'harga' => 'sometimes|required|numeric',
                'stok' => 'sometimes|required|integer',
                'kategori' => 'nullable|string',
                'gambar' => 'nullable|string'
            ]);

            $Product->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Product berhasil diperbarui',
                'data' => $Product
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
            $Product = Product::findOrFail($id);
            $Product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product berhasil dihapus',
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

    public function search($query)
    {
        try {
            $products = Product::where('nama_buket', 'LIKE', '%' . $query . '%')
                ->orWhere('deskripsi', 'LIKE', '%' . $query . '%')
                ->orWhere('kategori', 'LIKE', '%' . $query . '%')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Hasil pencarian produk',
                'data' => $products
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    public function byKategori($kategori)
    {
        try {
            $products = Product::where('kategori', $kategori)->get();

            return response()->json([
                'success' => true,
                'message' => 'Produk kategori ' . $kategori,
                'data' => $products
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
