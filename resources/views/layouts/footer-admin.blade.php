<footer class="bg-gray-900 text-gray-100 py-12 mt-16 border-t border-pink-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <!-- Brand Info -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="fas fa-flower text-pink-500 text-2xl"></i>
                    <h3 class="text-xl font-bold text-white">Flowries Admin</h3>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Platform manajemen toko bunga digital untuk memudahkan pengelolaan produk, pesanan, dan laporan penjualan.
                </p>
                
                <!-- Social Links -->
                <div class="flex space-x-3 mt-4">
                    <a href="#" class="w-9 h-9 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition duration-300">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition duration-300">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition duration-300">
                        <i class="fab fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-link text-pink-500 mr-2"></i>
                    Menu Admin
                </h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-pink-500 transition duration-300 flex items-center">
                            <i class="fas fa-home text-pink-500 mr-2 w-4"></i>
                            Dashboard
                        </a>
                    </li>
                    @if(auth()->user() && in_array(auth()->user()->role, ['admin_produk', 'admin_user']))
                    <li>
                        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-pink-500 transition duration-300 flex items-center">
                            <i class="fas fa-box text-pink-500 mr-2 w-4"></i>
                            Kelola Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pesanan.index') }}" class="text-gray-400 hover:text-pink-500 transition duration-300 flex items-center">
                            <i class="fas fa-receipt text-pink-500 mr-2 w-4"></i>
                            Pesanan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.laporan.index') }}" class="text-gray-400 hover:text-pink-500 transition duration-300 flex items-center">
                            <i class="fas fa-chart-line text-pink-500 mr-2 w-4"></i>
                            Laporan Penjualan
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user() && auth()->user()->role === 'admin_user')
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-pink-500 transition duration-300 flex items-center">
                            <i class="fas fa-users text-pink-500 mr-2 w-4"></i>
                            Kelola Pengguna
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-envelope text-pink-500 mr-2"></i>
                    Hubungi Kami
                </h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-phone text-pink-500 mt-1 w-4"></i>
                        <span class="text-gray-400">+62 822-1187-8020</span>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-envelope text-pink-500 mt-1 w-4"></i>
                        <span class="text-gray-400">flowriesbouquets@gmail.com</span>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-map-marker-alt text-pink-500 mt-1 w-4"></i>
                        <span class="text-gray-400">Bandung, Indonesia</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-800 pt-8">
            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-gray-800 p-4 rounded-lg text-center">
                    <div class="text-2xl font-bold text-pink-500">{{ \App\Models\Product::count() ?? 0 }}</div>
                    <div class="text-xs text-gray-400 mt-1">Produk</div>
                </div>
                <div class="bg-gray-800 p-4 rounded-lg text-center">
                    <div class="text-2xl font-bold text-pink-500">{{ \App\Models\Pembayaran::count() ?? 0 }}</div>
                    <div class="text-xs text-gray-400 mt-1">Pesanan</div>
                </div>
                <div class="bg-gray-800 p-4 rounded-lg text-center">
                    <div class="text-2xl font-bold text-pink-500">{{ \App\Models\User::where('role', 'pembeli')->count() ?? 0 }}</div>
                    <div class="text-xs text-gray-400 mt-1">Pelanggan</div>
                </div>
                <div class="bg-gray-800 p-4 rounded-lg text-center">
                    <div class="text-2xl font-bold text-pink-500">{{ \App\Models\Ulasan::count() ?? 0 }}</div>
                    <div class="text-xs text-gray-400 mt-1">Ulasan</div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="text-center text-gray-400 text-sm">
                <p>&copy; 2026 Flowries Bouquets. All rights reserved. Made with <i class="fas fa-heart text-pink-500 mx-1"></i> for beautiful moments.</p>
            </div>
        </div>
    </div>
</footer>
