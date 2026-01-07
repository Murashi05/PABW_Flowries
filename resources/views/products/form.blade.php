@extends('layouts.app')
@section('title', (isset($product) ? 'Edit' : 'Tambah') . ' Produk')

@section('content')
    <div class="max-w-2xl mx-auto animate-fade-in-down">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
                <p class="text-sm text-gray-500 mt-1">Informasi detail produk bunga.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-gray-500 hover:text-flowries-pink flex items-center gap-1 transition-colors">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @if(isset($product)) @method('PUT') @endif
                    
                    <!-- Nama Produk -->
                    <div>
                        <label for="nama_buket" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                        <input type="text" id="nama_buket" name="nama_buket" value="{{ old('nama_buket', $product->nama_buket ?? '') }}" required 
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="Contoh: Buket Mawar Merah">
                    </div>
                    
                    <!-- Harga -->
                    <div>
                        <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold">Rp</span>
                            </div>
                            <input type="number" id="harga" name="harga" value="{{ old('harga', $product->harga ?? '') }}" required 
                                   class="block w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="0">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Produk</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" 
                                  class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="Jelaskan detail keindahan bunga ini...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select id="kategori" name="kategori" required
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white">
                            <option value="">Pilih Kategori</option>
                            <option value="Romantis" {{ old('kategori', $product->kategori ?? '') === 'Romantis' ? 'selected' : '' }}>Romantis</option>
                            <option value="Ucapan" {{ old('kategori', $product->kategori ?? '') === 'Ucapan' ? 'selected' : '' }}>Ucapan</option>
                            <option value="Ulang Tahun" {{ old('kategori', $product->kategori ?? '') === 'Ulang Tahun' ? 'selected' : '' }}>Ulang Tahun</option>
                            <option value="Wisuda" {{ old('kategori', $product->kategori ?? '') === 'Wisuda' ? 'selected' : '' }}>Wisuda</option>
                            <option value="Pernikahan" {{ old('kategori', $product->kategori ?? '') === 'Pernikahan' ? 'selected' : '' }}>Pernikahan</option>
                        </select>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                        <input type="number" id="stok" name="stok" value="{{ old('stok', $product->stok ?? '') }}" required min="0"
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white placeholder-gray-400" placeholder="0">
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk</label>
                        @if(isset($product) && $product->gambar)
                            <div class="mb-3">
                                <img src="{{ $product->gambar }}" alt="{{ $product->nama_buket }}" class="h-32 w-32 object-cover rounded-lg border border-gray-200">
                                <p class="text-xs text-gray-500 mt-2">Gambar saat ini</p>
                            </div>
                        @endif
                        <input type="file" id="gambar" name="gambar" accept="image/*"
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP (Max 2MB)</p>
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