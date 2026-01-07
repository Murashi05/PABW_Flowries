
Sorotan folder
Konfigurasi routing aplikasi web dan API mencakup alur otentikasi, produk, keranjang, pembayaran, ulasan, dan manajemen admin.

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\VoucherController;
use App\Http\Controllers\API\KeranjangApiController;
use App\Http\Controllers\API\PembayaranApiController;
use App\Http\Controllers\API\UlasanApiController;
use App\Http\Controllers\Api\BungaApiController;
use App\Http\Controllers\Api\FillerApiController;
use App\Http\Controllers\Api\DaunApiController;
use App\Http\Controllers\Api\KertasApiController;
use App\Http\Controllers\Api\PesananKatalogApiController;
use App\Http\Controllers\Api\PesananCustomApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\LaporanPenjualanApiController;
use App\Http\Middleware\CheckAdminProduk;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('products', ProductController::class);
    Route::apiResource('vouchers', VoucherController::class);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
Route::get('/health', function () {
    return response()->json(['status' => 'API Flowries Healthy']);
});

// Auth Routes (Public)
// Route::post('/register', [AuthApiController::class, 'register']);
// Route::post('/login', [AuthApiController::class, 'login']);

// Public Routes (Bisa diakses tanpa login)
Route::get('/Product', [ProductController::class, 'index']);
Route::get('/Product/{id}', [ProductController::class, 'show']);
Route::get('/Product/kategori/{kategori}', [ProductController::class, 'byKategori']);
Route::get('/Product-search/query/{query}', [ProductController::class, 'search']);
Route::get('/ulasan-Product/Product/{Product_id}', [UlasanApiController::class, 'byProduct']);

// Protected Routes (Hanya untuk authenticated users)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Product (Create, Update, Delete - Admin only)
    Route::middleware(CheckAdminProduk::class)->group(function () {
        Route::post('/Product', [ProductController::class, 'store']);
        Route::put('/Product/{Product}', [ProductController::class, 'update']);
        Route::delete('/Product/{Product}', [ProductController::class, 'destroy']);
    });

    // Keranjang
    Route::get('/keranjang', [KeranjangApiController::class, 'index']);
    Route::post('/keranjang/{Product_id}', [KeranjangApiController::class, 'store']);
    Route::get('/keranjang/{id}', [KeranjangApiController::class, 'show']);
    Route::put('/keranjang/{id}', [KeranjangApiController::class, 'update']);
    Route::delete('/keranjang/{id}', [KeranjangApiController::class, 'destroy']);
    Route::post('/keranjang-clear/all', [KeranjangApiController::class, 'clearAll']);

    // Pembayaran
    Route::apiResource('pembayaran', PembayaranApiController::class);
    Route::get('/pembayaran-riwayat/history', [PembayaranApiController::class, 'history']);
    Route::put('/pembayaran-status/{id}', [PembayaranApiController::class, 'updateStatus']);

    // Ulasan
    Route::post('/ulasan', [UlasanApiController::class, 'store']);
    Route::put('/ulasan/{ulasan}', [UlasanApiController::class, 'update']);
    Route::delete('/ulasan/{ulasan}', [UlasanApiController::class, 'destroy']);
    Route::get('/ulasan-saya/my-reviews', [UlasanApiController::class, 'myReviews']);
});

// Public Routes - untuk backward compatibility
Route::get('/ulasan', [UlasanApiController::class, 'index']);


// Health check endpoint
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'message' => 'API is running']);
});

// ==================== Product ====================
// Note: POST Product route dipindah ke dalam protected group (lihat atas)

// ==================== BUNGA ====================
Route::get('/bunga', [BungaApiController::class, 'index']);
Route::post('/bunga', [BungaApiController::class, 'store']);
Route::get('/bunga/{id}', [BungaApiController::class, 'show']);
Route::put('/bunga/{id}', [BungaApiController::class, 'update']);
Route::delete('/bunga/{id}', [BungaApiController::class, 'destroy']);

// ==================== FILLER ====================
Route::get('/filler', [FillerApiController::class, 'index']);
Route::post('/filler', [FillerApiController::class, 'store']);
Route::get('/filler/{id}', [FillerApiController::class, 'show']);
Route::put('/filler/{id}', [FillerApiController::class, 'update']);
Route::delete('/filler/{id}', [FillerApiController::class, 'destroy']);

// ==================== DAUN ====================
Route::get('/daun', [DaunApiController::class, 'index']);
Route::post('/daun', [DaunApiController::class, 'store']);
Route::get('/daun/{id}', [DaunApiController::class, 'show']);
Route::put('/daun/{id}', [DaunApiController::class, 'update']);
Route::delete('/daun/{id}', [DaunApiController::class, 'destroy']);

// ==================== KERTAS ====================
Route::get('/kertas', [KertasApiController::class, 'index']);
Route::post('/kertas', [KertasApiController::class, 'store']);
Route::get('/kertas/{id}', [KertasApiController::class, 'show']);
Route::put('/kertas/{id}', [KertasApiController::class, 'update']);
Route::delete('/kertas/{id}', [KertasApiController::class, 'destroy']);

// ==================== PESANAN KATALOG ====================
Route::get('/pesanan-katalog', [PesananKatalogApiController::class, 'index']);
Route::post('/pesanan-katalog', [PesananKatalogApiController::class, 'store']);
Route::get('/pesanan-katalog/{id}', [PesananKatalogApiController::class, 'show']);
Route::put('/pesanan-katalog/{id}', [PesananKatalogApiController::class, 'update']);
Route::delete('/pesanan-katalog/{id}', [PesananKatalogApiController::class, 'destroy']);

// ==================== PESANAN CUSTOM ====================
Route::get('/pesanan-custom', [PesananCustomApiController::class, 'index']);
Route::post('/pesanan-custom', [PesananCustomApiController::class, 'store']);
Route::get('/pesanan-custom/{id}', [PesananCustomApiController::class, 'show']);
Route::put('/pesanan-custom/{id}', [PesananCustomApiController::class, 'update']);
Route::delete('/pesanan-custom/{id}', [PesananCustomApiController::class, 'destroy']);

// ==================== USER ====================
Route::get('/user', [UserApiController::class, 'index']);
Route::post('/user', [UserApiController::class, 'store']);
Route::get('/user/{id}', [UserApiController::class, 'show']);
Route::put('/user/{id}', [UserApiController::class, 'update']);
Route::delete('/user/{id}', [UserApiController::class, 'destroy']);

// ==================== LAPORAN PENJUALAN ====================
Route::get('/laporan/katalog', [LaporanPenjualanApiController::class, 'getKatalog']);
Route::get('/laporan/custom', [LaporanPenjualanApiController::class, 'getCustom']);
Route::get('/laporan/keseluruhan', [LaporanPenjualanApiController::class, 'getKeseluruhan']);
Route::post('/laporan/cetak-katalog', [LaporanPenjualanApiController::class, 'cetakKatalog']);
Route::post('/laporan/cetak-custom', [LaporanPenjualanApiController::class, 'cetakCustom']);
Route::post('/laporan/cetak-keseluruhan', [LaporanPenjualanApiController::class, 'cetakKeseluruhan']);