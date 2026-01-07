@extends('layouts.admin')
@section('title', 'Manajemen Produk')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Manajemen Produk</h2>
            <p class="text-gray-500">Kelola semua produk dalam katalog Anda</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-flowries-pink text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah Produk
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Produk -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-pink-100 text-flowries-pink w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-box text-xl"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Total Produk</h3>
            <p class="text-2xl font-bold text-gray-800">{{ $totalProduk }}</p>
        </div>

        <!-- Total Pesanan -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-purple-100 text-purple-500 w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-xl"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Total Pesanan</h3>
            <p class="text-2xl font-bold text-gray-800">{{ $totalPesanan }}</p>
        </div>

        <!-- Total Stok -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-green-100 text-green-500 w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-warehouse text-xl"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Total Stok</h3>
            <p class="text-2xl font-bold text-gray-800">{{ $totalStok }} item</p>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Products Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Gambar</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Produk</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Kategori</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Harga</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Stok</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($produk_list as $produk)
                    <tr class="hover:bg-gray-50 transition">
                        <!-- Gambar -->
                        <td class="px-6 py-4">
                            @if($produk->gambar)
                                <img src="{{ (str_starts_with($produk->gambar, '/storage/') || str_starts_with($produk->gambar, 'storage/')) ? $produk->gambar : asset('images/' . $produk->gambar) }}" alt="{{ $produk->nama_buket }}" class="h-16 w-16 object-cover rounded-lg border border-gray-200">
                            @else
                                <div class="h-16 w-16 bg-pink-100 rounded-lg flex items-center justify-center border border-pink-200">
                                    <i class="fas fa-image text-pink-400"></i>
                                </div>
                            @endif
                        </td>
                        
                        <!-- Nama -->
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $produk->nama_buket }}</p>
                            <p class="text-xs text-gray-500 mt-1">ID: #{{ $produk->id }}</p>
                        </td>
                        
                        <!-- Kategori -->
                        <td class="px-6 py-4">
                            <span class="inline-block bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm font-medium border border-blue-200">
                                {{ $produk->kategori }}
                            </span>
                        </td>
                        
                        <!-- Harga -->
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-900">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                        </td>
                        
                        <!-- Stok -->
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $produk->stok > 0 ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                {{ $produk->stok }} item
                            </span>
                        </td>
                        
                        <!-- Aksi -->
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <!-- Edit -->
                                <a href="{{ route('admin.products.edit', $produk->id) }}" class="text-blue-600 hover:text-blue-700 hover:bg-blue-50 p-2 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete -->
                                <form action="{{ route('admin.products.destroy', $produk->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <i class="fas fa-box text-gray-300 text-4xl mb-3 block"></i>
                            <p class="text-gray-500 text-lg">Belum ada produk</p>
                            <a href="{{ route('admin.products.create') }}" class="text-flowries-pink hover:underline font-medium mt-2 inline-block">
                                Tambah produk sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stats -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $produk_list->count() }}</p>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
                    <i class="fas fa-box text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Kategori Unik</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $kategori_list->count() }}</p>
                </div>
                <div class="bg-purple-100 text-purple-600 p-3 rounded-lg">
                    <i class="fas fa-tag text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Stok</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $produk_list->sum('stok') }}</p>
                </div>
                <div class="bg-green-100 text-green-600 p-3 rounded-lg">
                    <i class="fas fa-cubes text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
