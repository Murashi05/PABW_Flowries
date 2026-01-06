@extends('layouts.app')
@section('title', (isset($product) ? 'Edit' : 'Tambah') . ' Produk')

@section('content')
    <div class="max-w-2xl mx-auto animate-fade-in-down">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
                <p class="text-sm text-gray-500 mt-1">Informasi detail produk bunga.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-500 hover:text-flowries-pink flex items-center gap-1 transition-colors">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}" method="POST" class="space-y-6">
                    @csrf
                    @if(isset($product)) @method('PUT') @endif
                    
                    <!-- Nama Produk -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required 
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="Contoh: Buket Mawar Merah">
                    </div>
                    
                    <!-- Harga -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold">Rp</span>
                            </div>
                            <input type="number" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" required 
                                   class="block w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="0">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Produk</label>
                        <textarea id="description" name="description" rows="4" 
                                  class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="Jelaskan detail keindahan bunga ini...">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                    
                    <div class="pt-6">
                        <button type="submit" class="w-full h-12 flex items-center justify-center gap-2 bg-gray-900 hover:bg-flowries-pink text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 active:scale-95">
                            {{ isset($product) ? 'Simpan Perubahan' : 'Terbitkan Produk' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection