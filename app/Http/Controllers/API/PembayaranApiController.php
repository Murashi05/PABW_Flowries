<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Keranjang;
use App\Models\PembayaranKeranjang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PembayaranApiController extends Controller
{
    /**
     * Get all pembayaran
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $pembayaran = Pembayaran::where('user_id', $request->user()->id)
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran retrieved successfully',
                'data' => $pembayaran->items(),
                'pagination' => [
                    'total' => $pembayaran->total(),
                    'per_page' => $pembayaran->perPage(),
                    'current_page' => $pembayaran->currentPage(),
                    'last_page' => $pembayaran->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve pembayaran',
            ], 500);
        }
    }

    /**
     * Get single pembayaran detail
     */
    public function show(Request $request, $id)
    {
        try {
            $pembayaran = Pembayaran::where('id', $id)
                ->where('user_id', $request->user()->id)
                ->with('pembayaranKeranjangs.produk')
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran retrieved successfully',
                'data' => $pembayaran,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran not found',
            ], 404);
        }
    }

    /**
     * Create pembayaran from keranjang
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'metode_pembayaran' => 'required|string|in:transfer,cod,kartu_kredit',
                'nomor_hp' => 'required|string|max:20',
                'alamat' => 'required|string',
                'catatan' => 'sometimes|string',
            ]);

            // Get keranjang items with Product relationship
            $keranjang = Keranjang::where('user_id', $request->user()->id)
                ->with('produk')
                ->get();

            if ($keranjang->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang is empty',
                ], 400);
            }

            // Filter hanya item dengan produk yang masih ada
            $keranjangValid = $keranjang->filter(function ($item) {
                return $item->produk !== null;
            });

            if ($keranjangValid->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Semua Product di keranjang sudah tidak tersedia. Silakan hapus item dengan Product yang tidak ada.',
                ], 400);
            }

            // Calculate total hanya dari Product yang valid
            $total = $keranjangValid->sum(function ($item) {
                return $item->produk->harga * $item->quantity;
            });

            // Create pembayaran
            $pembayaran = Pembayaran::create([
                'user_id' => $request->user()->id,
                'nama_pengguna' => $request->user()->name,
                'total_pembayaran' => $total,
                'status' => 'pending',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'nomor_hp' => $validated['nomor_hp'],
                'alamat' => $validated['alamat'],
            ]);

            // Create pembayaran_keranjangs hanya dari item yang valid
            foreach ($keranjangValid as $item) {
                $subtotal = $item->quantity * $item->produk->harga;
                PembayaranKeranjang::create([
                    'pembayaran_id' => $pembayaran->id,
                    'produk_id' => $item->produk_id,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ]);
            }

            // Hapus hanya item yang berhasil dibayarkan (yang valid)
            foreach ($keranjangValid as $item) {
                $item->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran created successfully',
                'data' => $pembayaran->load('pembayaranItems.produk'),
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
                'message' => 'Failed to create pembayaran',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update pembayaran (admin only)
     */
    public function update(Request $request, $id)
    {
        // Check if user is admin
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $validated = $request->validate([
                'status' => 'required|string|in:pending,confirmed,shipped,completed,cancelled',
            ]);

            $pembayaran = Pembayaran::findOrFail($id);
            $pembayaran->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran updated successfully',
                'data' => $pembayaran,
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
                'message' => 'Pembayaran not found',
            ], 404);
        }
    }

    /**
     * Cancel pembayaran
     */
    public function destroy(Request $request, $id)
    {
        try {
            $pembayaran = Pembayaran::findOrFail($id);

            // Only pending pembayaran can be cancelled
            if ($pembayaran->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending pembayaran can be cancelled',
                ], 400);
            }

            $pembayaran->update(['status' => 'cancelled']);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran cancelled successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran not found',
            ], 404);
        }
    }

    /**
     * Get pembayaran history
     */
    public function history(Request $request)
    {
        try {
            $status = $request->get('status');
            $query = Pembayaran::where('user_id', $request->user()->id);

            if ($status) {
                $query->where('status', $status);
            }

            $pembayaran = $query->with('pembayaranKeranjangs.produk')
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return response()->json([
                'success' => true,
                'message' => 'History retrieved successfully',
                'data' => $pembayaran->items(),
                'pagination' => [
                    'total' => $pembayaran->total(),
                    'per_page' => $pembayaran->perPage(),
                    'current_page' => $pembayaran->currentPage(),
                    'last_page' => $pembayaran->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve history',
            ], 500);
        }
    }

    /**
     * Update pembayaran status
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|string|in:pending,confirmed,shipped,completed,selesai,cancelled',
            ]);

            $pembayaran = Pembayaran::findOrFail($id);
            
            // Pembeli hanya bisa ubah jadi "selesai" (confirm barang diterima)
            // Admin bisa ubah ke status apapun
            if ($request->user()->role === 'pembeli') {
                if ($validated['status'] !== 'selesai') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pembeli hanya bisa mengubah status jadi selesai',
                    ], 403);
                }
                
                // Pembeli hanya bisa ubah pembayaran mereka sendiri
                if ($pembayaran->user_id !== $request->user()->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized',
                    ], 403);
                }
            } elseif (!in_array($request->user()->role, ['admin', 'admin_produk', 'admin_user'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $pembayaran->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'data' => $pembayaran,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }
}