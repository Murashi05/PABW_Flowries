<nav class="bg-white border-b border-pink-100 relative z-50 overflow-visible">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo & Brand -->
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/logo-flowries.jpeg') }}"
                         alt="Flowries Bouquets Logo"
                         class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Flowries Bouquets</h1>
                    <p class="text-xs text-gray-500">Admin Panel</p>
                </div>
            </div>

            <!-- Navigation Items -->
            <div class="flex items-center space-x-6">
                <!-- Home -->
                <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium flex items-center">
                    <i class="fas fa-home mr-2"></i>Home
                </a>

                <!-- Manajemen Dropdown -->
                <div class="relative group">
                    <button class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium flex items-center">
                        <i class="fas fa-cog mr-2"></i>Manajemen<i class="fas fa-chevron-down ml-2 text-sm"></i>
                    </button>
                    <div class="absolute left-0 mt-0 w-48 bg-white rounded-lg shadow-lg border border-pink-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="{{ route('admin.products.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-flowries-pink flex items-center first:rounded-t-lg">
                            <i class="fas fa-box mr-2"></i>Produk
                        </a>
                        <a href="{{ route('admin.pesanan.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-flowries-pink flex items-center">
                            <i class="fas fa-shopping-bag mr-2"></i>Pesanan
                        </a>
                        <a href="{{ route('admin.laporan.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-flowries-pink flex items-center last:rounded-b-lg">
                            <i class="fas fa-chart-bar mr-2"></i>Laporan
                        </a>
                    </div>
                </div>

                <!-- Pengaturan Dropdown (Admin User Only) -->
                @if(auth()->user()->role === 'admin_user')
                <div class="relative group">
                    <button class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium flex items-center">
                        <i class="fas fa-sliders-h mr-2"></i>Pengaturan<i class="fas fa-chevron-down ml-2 text-sm"></i>
                    </button>
                    <div class="absolute left-0 mt-0 w-48 bg-white rounded-lg shadow-lg border border-pink-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <a href="{{ route('admin.users.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-flowries-pink flex items-center first:rounded-t-lg">
                            <i class="fas fa-users mr-2"></i>Kelola Pengguna
                        </a>
                        <a href="{{ route('admin.vouchers.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-flowries-pink flex items-center last:rounded-b-lg">
                            <i class="fas fa-ticket-alt mr-2"></i>Kelola Voucher
                        </a>
                    </div>
                </div>
                @endif

                <!-- User Dropdown -->
                @if(auth()->check())
                <div class="relative">
                    <button class="dropdown-toggle text-gray-700 hover:text-flowries-pink transition duration-300 font-medium flex items-center" onclick="toggleDropdown('userMenu')">
                        <i class="fas fa-user-circle mr-2"></i>{{ auth()->user()->name }}
                    </button>
                    <div id="userMenu" class="dropdown-menu">
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="dropdown-item w-full text-left hover:text-red-500">
                                <i class="fas fa-sign-out-alt"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</nav>
