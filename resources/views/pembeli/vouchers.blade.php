@extends('layouts.app')
@section('title', 'Kelola Voucher Saya')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-12">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Voucher Saya</h1>
            <p class="text-gray-600">Klaim voucher dan gunakan saat membayar untuk mendapatkan diskon</p>
        </div>

        <!-- Voucher yang Sudah Diklaim -->
        @if($claimedVouchers->count() > 0)
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>Voucher yang Sudah Diklaim
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($claimedVouchers as $voucher)
                        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
                            <div class="mb-4">
                                <code class="text-2xl font-bold text-green-600">{{ $voucher->code }}</code>
                                <span class="ml-2 px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                    ✓ Diklaim
                                </span>
                            </div>
                            <div class="mb-4">
                                <p class="text-gray-600 text-sm">Diskon</p>
                                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($voucher->discount) }}</p>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-calendar mr-2"></i>
                                Berlaku sampai {{ $voucher->valid_until->format('d M Y') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Voucher Tersedia -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                <i class="fas fa-gift text-flowries-pink mr-2"></i>Voucher Tersedia
            </h2>

            @if($availableVouchers->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($availableVouchers as $voucher)
                        @php
                            $isAlreadyClaimed = auth()->user()->vouchers()->where('voucher_id', $voucher->id)->exists();
                        @endphp
                        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-flowries-pink hover:shadow-xl transition duration-300">
                            <div class="mb-4">
                                <code class="text-2xl font-bold text-flowries-pink">{{ $voucher->code }}</code>
                                <span class="ml-2 px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                                    Sisa {{ $voucher->quota }}
                                </span>
                            </div>

                            <div class="mb-4 pb-4 border-b border-gray-200">
                                <p class="text-gray-600 text-sm">Diskon</p>
                                <p class="text-3xl font-bold text-flowries-pink">Rp {{ number_format($voucher->discount) }}</p>
                            </div>

                            <div class="mb-6 text-sm text-gray-600">
                                <i class="fas fa-calendar mr-2"></i>
                                Berlaku sampai {{ $voucher->valid_until->format('d M Y') }}
                            </div>

                            @if($isAlreadyClaimed)
                                <button disabled class="w-full bg-gray-400 text-white font-semibold py-2 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-check mr-2"></i>Sudah Diklaim
                                </button>
                            @else
                                <form action="{{ route('voucher.claim', $voucher->id) }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-flowries-pink hover:bg-pink-600 text-white font-semibold py-2 rounded-lg transition duration-300 flex items-center justify-center">
                                        <i class="fas fa-plus mr-2"></i>Klaim Voucher
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <i class="fas fa-gift text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-600 text-lg mb-2">Tidak ada voucher tersedia saat ini</p>
                    <p class="text-gray-500">Cek kembali nanti untuk penawaran menarik</p>
                </div>
            @endif
        </div>
    </div>
@endsection
