@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto px-4">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Dashboard Admin</h2>
            <p class="text-gray-500">Ringkasan aktivitas toko Flowries Bouquets</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-flowries-pink text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah Produk
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-pink-100 text-flowries-pink w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-green-500 bg-green-50 px-2 py-1 rounded-full">+ Update</span>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Total Produk</h3>
            <p class="text-2xl font-bold text-gray-800">{{ $totalProduk }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-purple-100 text-purple-500 w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-xl"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Total Pesanan</h3>
            <p class="text-2xl font-bold text-gray-800">{{ $totalPesanan }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-blue-100 text-blue-500 w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Total Pelanggan</h3>
            <p class="text-2xl font-bold text-gray-800">{{ $totalUser }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-pink-100">
            <div class="flex justify-between items-center mb-4">
                <div class="bg-green-100 text-green-500 w-12 h-12 rounded-full flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-xl"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium">Pendapatan</h3>
            <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Pesanan Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                    <tr>
                        <th class="px-6 py-4">ID Pesanan</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentOrders as $order)
                    <tr class="hover:bg-pink-50 transition">
                        <td class="px-6 py-4 font-medium">#{{ $order->id }}</td>
                        <td class="px-6 py-4">{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $order->status == 'selesai' ? 'bg-green-100 text-green-600' : 
                                   ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-red-100 text-red-600') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="#" class="text-flowries-pink hover:underline text-sm">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada pesanan terbaru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection