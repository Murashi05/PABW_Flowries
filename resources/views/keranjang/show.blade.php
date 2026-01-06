@extends('layouts.app')

@section('title', 'Detail Item Keranjang')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-info-circle mr-3 text-flowries-pink"></i>Detail Item Keranjang
            </h2>
            <a href="{{ route('keranjang.index') }}" class="text-gray-600 hover:text-flowries-pink transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Keranjang
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="w-full h-64 bg-gradient-to-br from-pink-100 to-purple-100 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-flower text-flowries-pink text-6xl"></i>
                </div>
                
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $keranjang->produk->nama_buket }}</h3>
                <p class="text-gray-600 mb-4">{{ $keranjang->produk->kategori }}</p>
                <p class="text-gray-700 leading-relaxed">{{ $keranjang->produk->deskripsi }}</p>
            </div>

            <div class="space-y-6">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Detail Pesanan</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga per Item:</span>
                            <span class="font-semibold">Rp {{ number_format($keranjang->produk->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Quantity:</span>
                            <span class="font-semibold">{{ $keranjang->quantity }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t border-gray-300 pt-3">
                            <span>Subtotal:</span>
                            <span class="text-flowries-pink">Rp {{ number_format($keranjang->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <a href="{{ route('keranjang.edit', $keranjang->id) }}" 
                       class="flex-1 bg-blue-500 text-white py-3 px-4 rounded-xl hover:bg-blue-600 transition duration-300 font-semibold text-center">
                        <i class="fas fa-edit mr-2"></i>Edit Quantity
                    </a>
                        <a href="{{ route('products.show', $keranjang->produk_id) }}" 
                       class="flex-1 bg-gray-500 text-white py-3 px-4 rounded-xl hover:bg-gray-600 transition duration-300 font-semibold text-center">
                        <i class="fas fa-eye mr-2"></i>Lihat Produk
                    </a>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <i class="fas fa-box text-green-500 mr-3"></i>
                        <div>
                            <p class="text-green-800 font-medium">Stok Tersedia: {{ $keranjang->produk->stok }}</p>
                            <p class="text-green-700 text-sm">Anda dapat menambah quantity hingga {{ $keranjang->produk->stok }} item</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection