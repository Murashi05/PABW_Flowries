<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KeranjangApiController extends Controller
{
    /**
     * Get user's keranjang
     */
    public function index(Request $request)
    {
        try {
            $keranjang = Keranjang::where('user_id', $request->user()->id)
                ->with('produk')
                ->get();

            $total = $keranjang->sum(function ($item) {
                // Check if product exists before accessing harga
                if (!$item->produk) {
                    return 0;
                }
                return $item->produk->harga * $item->quantity;
            });

            return response()->json([
                'success' => true,
                'message' => 'Keranjang retrieved successfully',
                'data' => $keranjang,
                'total' => $total,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve keranjang',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single keranjang item
     */
    public function show(Request $request, $id)
    {
        try {
            $keranjang = Keranjang::where('id', $id)
                ->where('user_id', $request->user()->id)
                ->with('produk')
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Keranjang item retrieved successfully',
                'data' => $keranjang,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang item not found',
            ], 404);
        }
    }

    /**
     * Add Product to keranjang
     */
    public function store(Request $request, $produk_id)
    {
        try {
            $validated = $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);

            // Check if product exists
            $Product = \App\Models\Product::findOrFail($produk_id);

            // Check if already in keranjang
            $existing = Keranjang::where('user_id', $request->user()->id)
                ->where('produk_id', $produk_id)
                ->first();

            if ($existing) {
                $existing->quantity += $validated['quantity'];
                $existing->save();
                $keranjang = $existing;
            } else {
                $keranjang = Keranjang::create([
                    'user_id' => $request->user()->id,
                    'produk_id' => $produk_id,
                    'quantity' => $validated['quantity'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to keranjang',
                'data' => $keranjang->load('produk'),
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
                'message' => 'Product not found',
            ], 404);
        }
    }

    /**
     * Update keranjang item quantity
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'quantity' => 'required|integer|min:1',
            ]);

            $keranjang = Keranjang::where('id', $id)
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $keranjang->update(['quantity' => $validated['quantity']]);

            return response()->json([
                'success' => true,
                'message' => 'Keranjang updated successfully',
                'data' => $keranjang->load('produk'),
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
                'message' => 'Keranjang item not found',
            ], 404);
        }
    }

    /**
     * Remove item from keranjang
     */
    public function destroy(Request $request, $id)
    {
        try {
            $keranjang = Keranjang::where('id', $id)
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $keranjang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Item removed from keranjang',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang item not found',
            ], 404);
        }
    }

    /**
     * Clear all keranjang items
     */
    public function clearAll(Request $request)
    {
        try {
            Keranjang::where('user_id', $request->user()->id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Keranjang cleared successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear keranjang',
            ], 500);
        }
    }
}