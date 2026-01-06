<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Flowries</title>
    <!-- Font & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'flowries-pink': '#ec4899',   // Pink-500
                        'flowries-purple': '#9333ea', // Purple-600
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    @auth
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ Auth::user()->role == 'pembeli' ? route('user.home') : route('admin.dashboard') }}" class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-flowries-pink to-flowries-purple rounded-lg flex items-center justify-center text-white">
                            <i class="fas fa-flower"></i>
                        </div>
                        <span class="text-xl font-bold bg-gradient-to-r from-flowries-pink to-flowries-purple bg-clip-text text-transparent">Flowries</span>
                    </a>
                </div>

                <!-- Menu Admin -->
                @if(in_array(Auth::user()->role, ['admin_user', 'admin_produk']))
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium hover:text-flowries-pink transition">Dashboard</a>
                    <a href="{{ route('products.index') }}" class="text-sm font-medium hover:text-flowries-pink transition">Produk</a>
                    <a href="{{ route('vouchers.index') }}" class="text-sm font-medium hover:text-flowries-pink transition">Voucher</a>
                    @if(Auth::user()->role == 'admin_user')
                        <a href="{{ route('users.index') }}" class="text-sm font-medium hover:text-flowries-pink transition">Users</a>
                    @endif
                </div>
                @endif

                <!-- User Menu -->
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        
                        <div class="text-sm font-bold text-gray-700"><a href="{{ route('profile.show', Auth::user()->id) }}">{{ Auth::user()->name }}</a></div>
                        <div class="text-xs text-gray-400 uppercase">{{ str_replace('_', ' ', Auth::user()->role) }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-10 h-10 rounded-full bg-gray-100 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-xl border border-green-200 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

</body>
</html>