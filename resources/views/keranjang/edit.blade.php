@extends('layouts.app')

@section('title', 'Edit Quantity - Flowries Bouquets')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mt-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            <i class="fas fa-edit mr-3 text-flowries-pink"></i>Edit Quantity
        </h2>

        <div class="bg-gray-50 rounded-xl p-6 mb-6">
            <div class="w-full h-32 bg-pink-100 rounded-xl flex items-center justify-center mb-4">
                <i class="fas fa-flower text-flowries-pink text-4xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-lg mb-2">{{ $keranjang->produk->nama_buket }}</h3>
            <p class="text-gray-600 text-sm mb-2">{{ $keranjang->produk->kategori }}</p>
            <p class="text-flowries-pink font-bold text-xl">Rp {{ number_format($keranjang->produk->harga, 0, ',', '.') }}</p>
        </div>

        <form action="{{ route('keranjang.update', $keranjang->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-3 text-center">Quantity:</label>
                <input type="number" name="quantity" value="{{ $keranjang->quantity }}" 
                       min="1" max="{{ $keranjang->produk->stok }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl text-center text-lg font-bold focus:ring-2 focus:ring-flowries-pink focus:border-transparent">
                <p class="text-sm text-gray-500 mt-2 text-center">Stok tersedia: {{ $keranjang->produk->stok }}</p>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('keranjang.index') }}" 
                   class="flex-1 bg-gray-500 text-white py-3 px-4 rounded-xl hover:bg-gray-600 transition duration-300 font-semibold text-center">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-pink text-white py-3 px-4 rounded-xl hover:shadow-lg transition duration-300 font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection