<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Flowries Bouquets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'flowries-pink': '#ec4899',
                        'flowries-purple': '#a855f7',
                    }
                }
            }
        }
    </script>
    <style>
        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
            padding: 12px 16px;
            z-index: 9999;
            border-radius: 8px;
            top: 100%;
            margin-top: 8px;
            border: 1px solid #f3e8ff;
            right: 0;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-toggle::after {
            content: '';
            display: inline-block;
            width: 0;
            height: 0;
            margin-left: 5px;
            vertical-align: 0.255em;
            border-top: 0.3em solid currentColor;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
            transition: transform 0.2s;
        }

        .dropdown-toggle.active::after {
            transform: rotate(180deg);
        }

        .dropdown-item {
            padding: 8px 0;
            display: block;
            text-decoration: none;
            color: #374151;
        }

        .dropdown-item:hover {
            color: #ec4899;
        }

        .dropdown-item i {
            margin-right: 8px;
            min-width: 16px;
        }

        .dropdown-divider {
            border-top: 1px solid #e5e7eb;
            margin: 8px 0;
        }
    </style>
    <script>
        function toggleDropdown(id) {
            const menu = document.getElementById(id);
            const toggle = event.target.closest('.dropdown-toggle');

            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m.id !== id) {
                    m.classList.remove('show');
                }
            });

            document.querySelectorAll('.dropdown-toggle').forEach(t => {
                if (t !== toggle) {
                    t.classList.remove('active');
                }
            });

            menu.classList.toggle('show');
            toggle.classList.toggle('active');
        }

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.relative')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('show');
                });
                document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                    toggle.classList.remove('active');
                });
            }
        });
    </script>
</head>

<body class="bg-gradient-to-br from-pink-50 to-purple-50 min-h-screen overflow-x-hidden">
    <nav class="bg-white border-b border-pink-100 relative z-50 overflow-visible">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden">
                       <img src="{{ asset('images/logo-flowries.jpeg') }}"
                                alt="Flowries Bouquets Logo"
                                class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Flowries Bouquets</h1>
                        <p class="text-xs text-gray-500">Beautiful Flowers for Special Moments</p>
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>

                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium">
                        <i class="fas fa-flower mr-2"></i>Katalog
                    </a>

                    @if(auth()->check() && in_array(auth()->user()->role, ['admin_user','admin_product']))
                    <div class="relative">
                        <button class="dropdown-toggle text-gray-700 hover:text-flowries-pink transition duration-300 font-medium flex items-center" onclick="toggleDropdown('adminMenu')">
                            <i class="fas fa-cog mr-2"></i>Admin
                        </button>
                        <div id="adminMenu" class="dropdown-menu">
                            @if(Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
                            @endif
                            @if(Route::has('admin.products.index'))
                            <a href="{{ route('admin.products.index') }}" class="dropdown-item"><i class="fas fa-flower"></i>Manajemen Produk</a>
                            @endif
                            @if(Route::has('admin.pesanan.index'))
                            <a href="{{ route('admin.pesanan.index') }}" class="dropdown-item"><i class="fas fa-box"></i>Manajemen Pesanan</a>
                            @endif
                            @if(Route::has('admin.users.index'))
                            <a href="{{ route('admin.users.index') }}" class="dropdown-item"><i class="fas fa-users"></i>Manajemen User</a>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if(auth()->check())
                    <a href="{{ route('keranjang.index') }}" class="text-gray-700 hover:text-flowries-pink transition duration-300 font-medium relative">
                        <i class="fas fa-shopping-cart mr-2"></i>Keranjang
                    </a>

                    <div class="relative">
                        <button class="dropdown-toggle text-gray-700 hover:text-flowries-pink transition duration-300 font-medium flex items-center" onclick="toggleDropdown('userMenu')">
                            <i class="fas fa-user-circle mr-2"></i>{{ auth()->user()->name }}
                        </button>
                        <div id="userMenu" class="dropdown-menu">
                            @if(Route::has('profile.show'))
                            <a href="{{ route('profile.show') }}" class="dropdown-item">
                                <i class="fas fa-user"></i>Profil Saya
                            </a>
                            @endif
                            @if(Route::has('ulasan.my-reviews'))
                            <a href="{{ route('ulasan.my-reviews') }}" class="dropdown-item">
                                <i class="fas fa-star"></i>Ulasan Saya
                            </a>
                            @endif
                            @if(auth()->user()->role === 'pembeli' && Route::has('user.riwayat'))
                            <a href="{{ route('user.riwayat') }}" class="dropdown-item">
                                <i class="fas fa-history"></i>Riwayat Transaksi
                            </a>
                            @endif
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="dropdown-item w-full text-left hover:text-red-500">
                                    <i class="fas fa-sign-out-alt"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>

                    @else
                    <a href="{{ route('login') }}" class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition duration-300 font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
        <div class="fixed top-4 right-4 bg-white border-l-4 border-green-500 text-gray-700 px-4 py-3 rounded shadow-lg flex items-center gap-2 animate-fade-in z-50" style="animation: slideIn 0.3s ease-out;">
            <i class="fas fa-check text-green-500"></i>
            <span class="text-sm">{{ session('success') }}</span>
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.animate-fade-in')?.remove();
            }, 3000);
        </script>
        @endif

        @if(session('error'))
        <div class="fixed top-4 right-4 bg-white border-l-4 border-red-500 text-gray-700 px-4 py-3 rounded shadow-lg flex items-center gap-2 animate-fade-in z-50" style="animation: slideIn 0.3s ease-out;">
            <i class="fas fa-times text-red-500"></i>
            <span class="text-sm">{{ session('error') }}</span>
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.animate-fade-in')?.remove();
            }, 3000);
        </script>
        @endif

        @if(session('info'))
        <div class="fixed top-4 right-4 bg-white border-l-4 border-blue-500 text-gray-700 px-4 py-3 rounded shadow-lg flex items-center gap-2 animate-fade-in z-50" style="animation: slideIn 0.3s ease-out;">
            <i class="fas fa-info text-blue-500"></i>
            <span class="text-sm">{{ session('info') }}</span>
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.animate-fade-in')?.remove();
            }, 3000);
        </script>
        @endif

        <style>
            @keyframes slideIn {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        </style>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/logo-flowries.jpeg') }}"
                                alt="Flowries Bouquets Logo"
                                class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-2xl font-bold">Flowries Bouquets</h3>
                    </div>
                    <p class="text-gray-300 mb-4 leading-relaxed">
                        Menghadirkan keindahan bunga terbaik untuk setiap momen spesial dalam hidup Anda.
                        Dengan kualitas premium dan pelayanan terbaik.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-flowries-pink transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-flowries-pink transition duration-300">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-flowries-pink transition duration-300">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition duration-300">Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white transition duration-300">Katalog Produk</a></li>
                        @if(auth()->check())
                        @if(Route::has('keranjang.index'))
                        <li><a href="{{ route('keranjang.index') }}" class="text-gray-300 hover:text-white transition duration-300">Keranjang</a></li>
                        @endif
                        @if(auth()->user()->role === 'pembeli' && Route::has('user.riwayat'))
                        <li><a href="{{ route('user.riwayat') }}" class="text-gray-300 hover:text-white transition duration-300">Riwayat</a></li>
                        @endif
                        @if(Route::has('ulasan.my-reviews'))
                        <li><a href="{{ route('ulasan.my-reviews') }}" class="text-gray-300 hover:text-white transition duration-300">Ulasan Saya</a></li>
                        @endif
                        @endif
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak Kami</h4>
                    <div class="space-y-3 text-gray-300">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-flowries-pink"></i>
                            <span>+62 822-1187-8020</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-flowries-pink"></i>
                            <span>flowriesbouquets@gmail.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-flowries-pink"></i>
                            <span>Bandung, Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Flowries Bouquets. All rights reserved. Made with <i class="fas fa-heart text-flowries-pink mx-1"></i> for beautiful moments.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ratingStars = document.querySelectorAll('.rating-star');

            ratingStars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = this.dataset.rating;
                    const container = this.closest('.rating-container');

                    container.querySelectorAll('.rating-star').forEach(s => {
                        const starRating = s.dataset.rating;
                        if (starRating <= rating) {
                            s.classList.remove('text-gray-300');
                            s.classList.add('text-yellow-400');
                        } else {
                            s.classList.remove('text-yellow-400');
                            s.classList.add('text-gray-300');
                        }
                    });

                    const ratingInput = container.querySelector('input[name="rating"]');
                    if (ratingInput) {
                        ratingInput.value = rating;
                    }
                });
            });
        });
    </script>
</body>

</html>