@extends('layouts.app')

@section('title', 'Katalog Buket Bunga')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-8 pt-8">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Beautiful Bouquets for 
            <span class="text-pink-600">Special Moments</span>
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Temukan buket impianmu untuk setiap momen spesial dalam hidupmu. 
        </p>
    </div>

    <div class="bg-white rounded-xl p-6 mb-8 border border-pink-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Filter by Category</h2>
        <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" 
               class="flex items-center px-4 py-2 bg-pink-600 text-white rounded-full text-sm font-medium">
                <i class="fas fa-th-large mr-2"></i>All Categories
            </a>
            @foreach($kategori_list as $kategori)
                <a href="{{ route('products.category', $kategori->kategori) }}" 
               class="flex items-center px-4 py-2 bg-white text-gray-700 rounded-full text-sm font-medium border border-pink-200 hover:bg-pink-100 transition">
                @if($kategori->kategori == 'Romance')
                <i class="fas fa-heart mr-2 text-red-400"></i>
                @elseif($kategori->kategori == 'Anniversary')
                <i class="fas fa-calendar-heart mr-2 text-pink-400"></i>
                @elseif($kategori->kategori == 'Birthday')
                <i class="fas fa-birthday-cake mr-2 text-yellow-400"></i>
                @elseif($kategori->kategori == 'Wedding')
                <i class="fas fa-ring mr-2 text-purple-400"></i>
                @elseif($kategori->kategori == 'Friendship')
                <i class="fas fa-handshake mr-2 text-blue-400"></i>
                @elseif($kategori->kategori == 'Congratulations')
                <i class="fas fa-trophy mr-2 text-green-400"></i>
                @elseif($kategori->kategori == 'General')
                <i class="fas fa-gift mr-2 text-gray-400"></i>
                @else
                <i class="fas fa-flower mr-2 text-pink-400"></i>
                @endif
                {{ $kategori->kategori }}
            </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
        @forelse($produk_list as $produk)
        <div class="bg-white rounded-xl border border-pink-200 overflow-hidden flex flex-col h-full hover:shadow-md transition">
            <div class="h-48 bg-pink-50 flex items-center justify-center relative overflow-hidden">
                @if($produk->gambar)
                <img src="{{ (str_starts_with($produk->gambar, '/storage/') || str_starts_with($produk->gambar, 'storage/')) ? $produk->gambar : asset('images/' . $produk->gambar) }}" 
                     alt="{{ $produk->nama_buket }}"
                     class="w-full h-full object-cover">
                @else
                <div class="text-center">
                    <i class="fas fa-flower text-pink-300 text-5xl mb-2"></i>
                    <p class="text-pink-400 text-sm">No Image</p>
                </div>
                @endif
                <div class="absolute top-3 right-3">
                    <span class="bg-white text-pink-600 text-xs px-3 py-1 rounded-full font-medium border border-pink-200">
                        {{ $produk->kategori }}
                    </span>
                </div>
            </div>

            <div class="p-5 flex-grow flex flex-col">
                <h3 class="font-semibold text-gray-800 text-lg mb-2 line-clamp-1">
                    {{ $produk->nama_buket }}
                </h3>
                
                <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed flex-grow">
                    {{ $produk->deskripsi }}
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <span class="text-2xl font-bold text-pink-600">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </span>
                    <span class="text-sm text-gray-500 bg-pink-50 px-2 py-1 rounded">
                        Stok: {{ $produk->stok }}
                    </span>
                </div>

                <div class="flex space-x-2 mt-auto">
                    <a href="{{ route('produk.show', $produk->id) }}" 
                       class="flex-1 bg-gray-100 text-gray-700 py-2 px-3 rounded-lg text-center text-sm font-medium border border-gray-300 hover:bg-gray-200 transition flex items-center justify-center">
                        <i class="fas fa-eye mr-2"></i> Detail
                    </a>
                    
                    @if(auth()->check())
                    <form action="{{ route('keranjang.store', $produk->id) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" 
                                class="w-full bg-pink-600 text-white py-2 px-3 rounded-lg text-sm font-medium border border-pink-700 hover:bg-pink-700 transition flex items-center justify-center">
                            <i class="fas fa-cart-plus mr-2"></i> Add
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" 
                       class="flex-1 bg-pink-600 text-white py-2 px-3 rounded-lg text-center text-sm font-medium border border-pink-700 hover:bg-pink-700 transition flex items-center justify-center">
                        <i class="fas fa-cart-plus mr-2"></i> Add
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-flower text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl text-gray-500 font-medium">Produk tidak ditemukan</h3>
            <p class="text-gray-400 mt-2">Silakan cek kembali nanti.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    body {
        background-color: #fdf2f8;
    }
    
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .grid > div {
        display: flex;
        flex-direction: column;
    }
</style>
@endsection