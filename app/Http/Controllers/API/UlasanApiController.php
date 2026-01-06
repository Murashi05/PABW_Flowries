<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UlasanApiController extends Controller
{
    /**
     * Get all ulasan
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $ulasan = Ulasan::paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Ulasan retrieved successfully',
                'data' => $ulasan->items(),
                'pagination' => [
                    'total' => $ulasan->total(),
                    'per_page' => $ulasan->perPage(),
                    'current_page' => $ulasan->currentPage(),
                    'last_page' => $ulasan->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve ulasan',
            ], 500);
        }
    }

    /**
     * Get single ulasan
     */
    public function show($id)
    {
        try {
            $ulasan = Ulasan::with('user', 'produk')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Ulasan retrieved successfully',
                'data' => $ulasan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan not found',
            ], 404);
        }
    }

    /**
     * Create ulasan
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'produk_id' => 'required|integer|exists:products,id',
                'pembayaran_id' => 'sometimes|integer|exists:pembayarans,id',
                'rating' => 'required|integer|min:1|max:5',
                'komentar' => 'required|string|max:1000',
            ]);

            // Check if user already reviewed this product
            $existing = Ulasan::where('user_id', $request->user()->id)
                ->where('produk_id', $validated['produk_id'])
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already reviewed this product',
                ], 400);
            }

            $ulasan = Ulasan::create([
                'user_id' => $request->user()->id,
                'produk_id' => $validated['produk_id'],
                'pembayaran_id' => $validated['pembayaran_id'] ?? null,
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ulasan created successfully',
                'data' => $ulasan->load('user', 'produk'),
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ulasan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update ulasan
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'rating' => 'sometimes|integer|min:1|max:5',
                'komentar' => 'sometimes|string|max:1000',
            ]);

            $ulasan = Ulasan::findOrFail($id);

            // Check ownership
            if ($ulasan->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $ulasan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Ulasan updated successfully',
                'data' => $ulasan,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan not found',
            ], 404);
        }
    }

    /**
     * Delete ulasan
     */
    public function destroy(Request $request, $id)
    {
        try {
            $ulasan = Ulasan::findOrFail($id);

            // Check ownership
            if ($ulasan->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $ulasan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Ulasan deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan not found',
            ], 404);
        }
    }

    /**
     * Get user's ulasan
     */
    public function myReviews(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $ulasan = Ulasan::where('user_id', $request->user()->id)
                ->with('produk')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Your reviews retrieved successfully',
                'data' => $ulasan->items(),
                'pagination' => [
                    'total' => $ulasan->total(),
                    'per_page' => $ulasan->perPage(),
                    'current_page' => $ulasan->currentPage(),
                    'last_page' => $ulasan->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve reviews',
            ], 500);
        }
    }

    /**
     * Get ulasan by product
     */
    public function byProduct($produk_id)
    {
        try {
            $perPage = request()->get('per_page', 15);
            $ulasan = Ulasan::where('produk_id', $produk_id)
                ->with('user')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Product reviews retrieved successfully',
                'data' => $ulasan->items(),
                'pagination' => [
                    'total' => $ulasan->total(),
                    'per_page' => $ulasan->perPage(),
                    'current_page' => $ulasan->currentPage(),
                    'last_page' => $ulasan->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve product reviews',
            ], 500);
        }
    }
}