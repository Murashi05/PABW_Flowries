@extends('layouts.app')

@section('title', 'Dashboard Saya')

@section('content')
<div class="container mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-lg border border-pink-100 p-8 mb-8">
        <div class="flex items-center space-x-4 mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-purple-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}!</h2>
                <p class="text-gray-500">Selamat datang kembali di Flowries Bouquets.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('keranjang.index') }}" class="group bg-pink-50 p-6 rounded-xl border border-pink-100 hover:shadow-md transition">
                <i class="fas fa-shopping-cart text-3xl text-flowries-pink mb-4 group-hover:scale-110 transition duration-300"></i>
                <h3 class="font-bold text-gray-800">Keranjang Belanja</h3>
                <p class="text-sm text-gray-500 mt-1">Cek barang yang ingin dibeli</p>
            </a>

            <a href="{{ route('riwayat.pembayaran') }}" class="group bg-purple-50 p-6 rounded-xl border border-purple-100 hover:shadow-md transition">
                <i class="fas fa-history text-3xl text-purple-500 mb-4 group-hover:scale-110 transition duration-300"></i>
                <h3 class="font-bold text-gray-800">Riwayat Pesanan</h3>
                <p class="text-sm text-gray-500 mt-1">Lacak status pesanan Anda</p>
            </a>

            <a href="{{ route('profile.show') }}" class="group bg-blue-50 p-6 rounded-xl border border-blue-100 hover:shadow-md transition">
                <i class="fas fa-user-cog text-3xl text-blue-500 mb-4 group-hover:scale-110 transition duration-300"></i>
                <h3 class="font-bold text-gray-800">Pengaturan Akun</h3>
                <p class="text-sm text-gray-500 mt-1">Update profil dan alamat</p>
            </a>
        </div>
    </div>
</div>
@endsection