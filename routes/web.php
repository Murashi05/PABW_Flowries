
Sorotan folder
Konfigurasi routing aplikasi web dan API mencakup alur otentikasi, produk, keranjang, pembayaran, ulasan, dan manajemen admin.

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\VoucherClaimController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DashboardController; // Pastikan controller ini ada/dibuat
use App\Http\Controllers\DirectCheckoutController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\ProductCustomController;


// --- HALAMAN PUBLIC (Bisa diakses siapa saja) ---
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/katalog', [ProductController::class, 'katalog'])->name('katalog');
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');
Route::get('/products', [ProductController::class, 'katalog'])->name('products.index');
Route::get('/products/kategori/{kategori}', [ProductController::class, 'byKategori'])->name('products.category');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// --- AUTHENTICATION (Login/Register) ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// --- AREA MEMBER/ADMIN (Harus Login) ---
Route::middleware(['auth'])->group(function () {
    
    // Logout & Security
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profil (Bisa diakses Admin & User)
    Route::prefix('profile')->name('profile.')->controller(ProfileController::class)->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/update', 'update')->name('update');
    });

    // Ulasan - halaman "Ulasan Saya"
    Route::get('/ulasan-saya', [UlasanController::class, 'myReviews'])->name('ulasan.my-reviews');

    // --- VOUCHER ---
    Route::prefix('voucher')->name('voucher.')->controller(VoucherClaimController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/claim/{id}', 'claim')->name('claim');
    });

    // --- KERANJANG BELANJA ---
    Route::post('/keranjang/add/{produk_id}', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::resource('keranjang', KeranjangController::class, ['except' => ['store']]);
    Route::delete('/keranjang/clear/all', [KeranjangController::class, 'clear'])->name('keranjang.clear');
    
    // --- CHECKOUT & PEMBAYARAN ---
    // Checkout dari keranjang
    Route::post('/checkout/cart', [PaymentController::class, 'checkoutFromCart'])->name('checkout.cart');
    // Direct checkout dari halaman produk
    Route::post('/checkout/direct', [DirectCheckoutController::class, 'processDirectCheckout'])->name('checkout.direct');
    // Form pembayaran (dipakai baik dari keranjang maupun direct checkout)
    Route::get('/pembayaran', [PaymentController::class, 'index'])->name('form.pembayaran');
    // Simpan pembayaran
    Route::post('/pembayaran/simpan', [PaymentController::class, 'simpan'])->name('simpan.pembayaran');
    // Halaman sukses pembayaran
    Route::get('/pembayaran/sukses/{id}', [PaymentController::class, 'sukses'])->name('pembayaran.sukses');
    // Riwayat pembayaran user
    Route::get('/riwayat-pembayaran', [PaymentController::class, 'riwayat'])->name('riwayat.pembayaran');
    // Konfirmasi pesanan selesai oleh user (mengubah status pembayaran menjadi selesai)
    Route::put('/pembayaran/{id}/konfirmasi', [PaymentController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
    
    // --- ULASAN PRODUK ---
    Route::get('/ulasan/create/{pembayaran_id}', [UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

    // --- AREA ADMIN (Role: admin_user dan admin_produk) ---
    Route::middleware(['role:admin_user,admin_produk'])->prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Manajemen Produk (CRUD)
        Route::prefix('manage')->name('products.')->group(function () {
            Route::get('products', [ProductController::class, 'index'])->name('index');
            Route::get('products/create', [ProductController::class, 'create'])->name('create');
            Route::post('products', [ProductController::class, 'store'])->name('store');
            Route::get('products/{product}', [ProductController::class, 'show'])->name('show');
            Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('products/{product}', [ProductController::class, 'update'])->name('update');
            Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('destroy');
        });
        
        // Manajemen Pesanan
        Route::resource('pesanan', PesananController::class);
        Route::post('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');

        // Manajemen komponen custom buket (bunga, filler, daun, kertas)
        Route::prefix('custom')->group(function () {
            // Bunga
            Route::get('/bunga', [ProductCustomController::class, 'indexBunga'])->name('bunga.index');
            Route::get('/bunga/create', [ProductCustomController::class, 'createBunga'])->name('bunga.create');
            Route::post('/bunga', [ProductCustomController::class, 'storeBunga'])->name('bunga.store');
            Route::get('/bunga/{id}/edit', [ProductCustomController::class, 'editBunga'])->name('bunga.edit');
            Route::put('/bunga/{id}', [ProductCustomController::class, 'updateBunga'])->name('bunga.update');
            Route::delete('/bunga/{id}', [ProductCustomController::class, 'destroyBunga'])->name('bunga.destroy');

            // Filler
            Route::get('/filler', [ProductCustomController::class, 'indexFiller'])->name('filler.index');
            Route::get('/filler/create', [ProductCustomController::class, 'createFiller'])->name('filler.create');
            Route::post('/filler', [ProductCustomController::class, 'storeFiller'])->name('filler.store');
            Route::get('/filler/{id}/edit', [ProductCustomController::class, 'editFiller'])->name('filler.edit');
            Route::put('/filler/{id}', [ProductCustomController::class, 'updateFiller'])->name('filler.update');
            Route::delete('/filler/{id}', [ProductCustomController::class, 'destroyFiller'])->name('filler.destroy');

            // Daun
            Route::get('/daun', [ProductCustomController::class, 'indexDaun'])->name('daun.index');
            Route::get('/daun/create', [ProductCustomController::class, 'createDaun'])->name('daun.create');
            Route::post('/daun', [ProductCustomController::class, 'storeDaun'])->name('daun.store');
            Route::get('/daun/{id}/edit', [ProductCustomController::class, 'editDaun'])->name('daun.edit');
            Route::put('/daun/{id}', [ProductCustomController::class, 'updateDaun'])->name('daun.update');
            Route::delete('/daun/{id}', [ProductCustomController::class, 'destroyDaun'])->name('daun.destroy');

            // Kertas
            Route::get('/kertas', [ProductCustomController::class, 'indexKertas'])->name('kertas.index');
            Route::get('/kertas/create', [ProductCustomController::class, 'createKertas'])->name('kertas.create');
            Route::post('/kertas', [ProductCustomController::class, 'storeKertas'])->name('kertas.store');
            Route::get('/kertas/{id}/edit', [ProductCustomController::class, 'editKertas'])->name('kertas.edit');
            Route::put('/kertas/{id}', [ProductCustomController::class, 'updateKertas'])->name('kertas.update');
            Route::delete('/kertas/{id}', [ProductCustomController::class, 'destroyKertas'])->name('kertas.destroy');
        });

        // Laporan penjualan (hanya admin)
        Route::prefix('laporan')->name('laporan.')->controller(LaporanPenjualanController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/katalog', 'katalog')->name('katalog');
            Route::get('/keseluruhan', 'keseluruhan')->name('keseluruhan');

            Route::get('/data-katalog', 'getLaporanKatalog')->name('getLaporanKatalog');
            Route::get('/data-keseluruhan', 'getLaporanKeseluruhan')->name('getLaporanKeseluruhan');

            Route::post('/cetak-katalog', 'cetakKatalog')->name('cetakKatalog');
            Route::post('/cetak-keseluruhan', 'cetakKeseluruhan')->name('cetakKeseluruhan');
        });
    });

    // --- AREA ADMIN USER ONLY (Manajemen User & Voucher) ---
    Route::middleware(['role:admin_user'])->prefix('admin')->name('admin.')->group(function () {
        // Manajemen User
        Route::resource('users', UserController::class);
        
        // Manajemen Voucher
        Route::resource('vouchers', VoucherController::class);
    });

    // --- AREA PEMBELI (Role: Pembeli) ---
    Route::middleware(['role:pembeli'])->prefix('user')->name('user.')->group(function () {
        // Halaman utama pembeli (dashboard ringkas + rekomendasi barang)
        Route::get('/home', [DashboardController::class, 'userDashboard'])->name('home');
        // Riwayat pesanan khusus pembeli (bisa dibedakan dari riwayat pembayaran umum)
        Route::get('/riwayat-pesanan', [PesananController::class, 'riwayat'])->name('riwayat');
    });
});

// Public route to view all ulasan for a product
Route::get('/ulasan/produk/{produk}', [UlasanController::class, 'ProductUlasan'])->name('ulasan.produk');