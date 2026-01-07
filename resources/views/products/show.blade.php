@extends('layouts.app')

@section('title', $produk->nama_buket . ' - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Product Details -->
    <div class="bg-white rounded-xl border border-pink-300 overflow-hidden mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-6 lg:p-8">
            <!-- Product Image -->
            <div class="flex justify-center">
                <div class="w-full max-w-md h-96 bg-pink-100 rounded-xl flex items-center justify-center relative overflow-hidden border border-pink-300">
                    @if($produk->gambar)
                    <img src="{{ (str_starts_with($produk->gambar, '/storage/') || str_starts_with($produk->gambar, 'storage/')) ? $produk->gambar : asset('images/' . $produk->gambar) }}" 
                         alt="{{ $produk->nama_buket }}"
                         class="w-full h-full object-cover">
                    @else
                    <i class="fas fa-flower text-pink-400 text-8xl"></i>
                    @endif
                    <div class="absolute top-4 right-4">
                        <span class="bg-white text-pink-600 text-sm px-3 py-1 rounded-full font-medium border border-pink-300">
                            {{ $produk->kategori }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $produk->nama_buket }}</h1>

                    <div class="flex items-center space-x-3 mb-4">
                        <div class="flex text-yellow-500 text-lg">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= ($rating_avg ?? 0) ? '' : '-o' }}"></i>
                            @endfor
                        </div>
                        <span class="text-gray-600">({{ number_format($rating_avg ?? 0, 1) }}) • {{ $total_ulasan ?? 0 }} ulasan</span>
                    </div>
                </div>

                <div>
                    <span class="text-4xl font-bold text-pink-600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    <p class="text-green-600 mt-2 flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>Stok: {{ $produk->stok }} tersedia
                    </p>
                </div>

                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed text-lg">{{ $produk->deskripsi }}</p>
                </div>

                <div class="space-y-4">
                    @if($produk->stok > 0)
                    <div class="flex items-center space-x-4">
                        <label class="text-gray-700 font-medium text-lg">Quantity:</label>
                        <div class="flex items-center space-x-2">
                            <input type="number" id="quantityInput" value="1" min="1" max="{{ $produk->stok }}" 
                                   class="w-20 px-3 py-2 border border-pink-300 rounded-lg text-center text-lg font-medium focus:ring-1 focus:ring-pink-500 bg-white">
                        </div>
                        <div class="text-lg font-semibold text-gray-800">
                            Total: <span id="totalPrice" class="text-pink-600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    @auth
                    <div class="flex space-x-4">
                        <form action="{{ route('keranjang.store', $produk->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="quantity" id="cartQuantity" value="1">
                            <button type="submit" 
                                    class="w-full bg-pink-600 text-white py-4 px-6 rounded-lg hover:bg-pink-700 transition font-semibold text-lg border border-pink-700">
                                <i class="fas fa-shopping-cart mr-3"></i>Tambah Keranjang
                            </button>
                        </form>

                        <form action="{{ route('checkout.direct') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                            <input type="hidden" name="quantity" id="checkoutQuantity" value="1">
                            <button type="submit" 
                                    class="w-full bg-green-600 text-white py-4 px-6 rounded-lg hover:bg-green-700 transition font-semibold text-lg border border-green-700">
                                <i class="fas fa-bolt mr-3"></i>Beli Sekarang
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="bg-yellow-50 border border-yellow-300 rounded-xl p-6">
                        <div class="text-center space-y-4">
                            <i class="fas fa-lock text-yellow-600 text-4xl"></i>
                            <div>
                                <p class="text-yellow-800 font-semibold text-lg mb-2">Silakan Login Terlebih Dahulu</p>
                                <p class="text-yellow-700 text-sm mb-4">Anda perlu login untuk membeli produk ini</p>
                            </div>
                            <div class="flex space-x-3">
                                <a href="{{ route('login') }}" class="flex-1 bg-yellow-600 text-white py-3 px-6 rounded-lg hover:bg-yellow-700 transition font-semibold border border-yellow-700">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                                </a>
                                <a href="{{ route('products.index') }}" class="flex-1 bg-gray-400 text-white py-3 px-6 rounded-lg hover:bg-gray-500 transition font-semibold border border-gray-500">
                                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    @endauth
                    @else
                    <div class="bg-red-100 border border-red-300 rounded-xl p-6">
                        <div class="flex items-center">
                            <i class="fas fa-times-circle text-red-600 text-xl mr-3"></i>
                            <div>
                                <p class="text-red-800 font-medium">Stok Habis</p>
                                <p class="text-red-700 text-sm mt-1">Maaf, produk ini sedang tidak tersedia. Coba lagi nanti atau lihat produk lain yang serupa.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-pink-300 p-6 lg:p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Ulasan Pelanggan</h2>
                <a href="{{ route('ulasan.produk', $produk->id) }}" class="text-pink-600 hover:text-pink-700 font-medium flex items-center">
                    Lihat Semua Ulasan <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            @if(isset($ulasan_list) && $ulasan_list->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($ulasan_list as $ulasan)
                <div class="bg-pink-50 rounded-xl p-6 border border-pink-200">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-12 h-12 bg-pink-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $ulasan->user->name ?? 'User' }}</h4>
                            <div class="flex text-yellow-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= ($ulasan->rating ?? 0) ? '' : '-o' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-3">{{ $ulasan->komentar ?? '' }}</p>
                    <p class="text-sm text-gray-500">{{ $ulasan->created_at->format('d M Y') ?? '' }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-comment-slash text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-xl text-gray-500 font-medium">Belum ada ulasan</h3>
                <p class="text-gray-500 mt-2">Jadilah yang pertama memberikan ulasan untuk produk ini.</p>
            </div>
            @endif
        </div>
    </div>

    @if(isset($produk_terkait) && $produk_terkait->count() > 0)
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Produk Lainnya</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($produk_terkait as $related)
            <a href="{{ route('products.show', $related->id) }}" class="bg-white rounded-xl border border-pink-300 overflow-hidden hover:shadow-md transition group">
                <div class="h-48 bg-pink-100 flex items-center justify-center border-b border-pink-300">
                    @if($related->gambar)
                    <img src="{{ (str_starts_with($related->gambar, '/storage/') || str_starts_with($related->gambar, 'storage/')) ? $related->gambar : asset('images/' . $related->gambar) }}" 
                         alt="{{ $related->nama_buket }}"
                         class="w-full h-full object-cover">
                    @else
                    <i class="fas fa-flower text-pink-400 text-4xl"></i>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 group-hover:text-pink-600 transition line-clamp-1">{{ $related->nama_buket }}</h3>
                    <p class="text-pink-600 font-bold text-lg">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantityInput');
    const cartQuantity = document.getElementById('cartQuantity');
    const checkoutQuantity = document.getElementById('checkoutQuantity');
    const totalPrice = document.getElementById('totalPrice');

    const basePrice = parseInt('{{ $produk->harga }}') || 0;
    const maxStockLimit = parseInt('{{ $produk->stok }}') || 0;
    
    function updatePrices() {
        const quantity = parseInt(quantityInput.value) || 1;
        const total = basePrice * quantity;

        if (cartQuantity) cartQuantity.value = quantity;
        if (checkoutQuantity) checkoutQuantity.value = quantity;

        if (totalPrice) {
            totalPrice.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }
    
    if (quantityInput) {
        quantityInput.addEventListener('change', function() {
            let value = parseInt(this.value) || 1;
            if (value < 1) value = 1;
            if (value > maxStockLimit) value = maxStockLimit;
            this.value = value;
            updatePrices();
        });
        
        quantityInput.addEventListener('input', function() {
            updatePrices();
        });
    }
    
    updatePrices();
});
</script>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
body {
    background-color: #fdf2f8;
}
</style>
@endsection