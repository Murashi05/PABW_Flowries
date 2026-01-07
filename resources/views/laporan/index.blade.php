@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Laporan Penjualan</h1>
            <p class="text-gray-500">Kelola dan lihat detail laporan penjualan produk Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Card Laporan Katalog -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow border border-pink-100">
                <div class="flex items-center mb-4">
                    <div class="bg-pink-100 rounded-full p-3 mr-4">
                        <i class="fas fa-shopping-bag text-pink-600 text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Laporan Katalog</h2>
                </div>
                <p class="text-gray-600 mb-4">Laporan penjualan dari pesanan katalog</p>
                <a href="{{ route('admin.laporan.katalog') }}" class="inline-block bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Lihat Laporan
                </a>
            </div>

            <!-- Card Laporan Keseluruhan -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow border border-purple-100">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 rounded-full p-3 mr-4">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Laporan Keseluruhan</h2>
                </div>
                <p class="text-gray-600 mb-4">Laporan penjualan dari semua pesanan</p>
                <a href="{{ route('admin.laporan.keseluruhan') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>
@endsection
