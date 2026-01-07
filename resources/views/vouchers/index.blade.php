@extends('layouts.admin')
@section('title', 'Kelola Voucher')

@section('content')
    <div class="max-w-6xl mx-auto px-6">
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Kelola Voucher</h1>
                    <p class="text-gray-600 mt-2">Kelola kode diskon dan voucher untuk pelanggan</p>
                </div>
                <a href="{{ route('admin.vouchers.create') }}" class="bg-flowries-pink hover:bg-pink-600 text-white px-6 py-2 rounded-lg shadow hover:shadow-lg transition duration-300 flex items-center whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i>Tambah Voucher
                </a>
            </div>

            @if($vouchers->count() > 0)
                <div class="grid grid-cols-1 gap-6">
                @foreach($vouchers as $voucher)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition duration-300 p-6 border-l-4 border-flowries-pink">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-flowries-pink bg-opacity-10 px-4 py-2 rounded-lg">
                                        <code class="font-mono font-bold text-flowries-pink text-lg">{{ $voucher->code }}</code>
                                    </div>
                                    @php
                                        $now = \Carbon\Carbon::now();
                                        $isActive = $voucher->valid_until > $now;
                                    @endphp
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $isActive ? '✓ Aktif' : '✗ Expired' }}
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-3 gap-4 mb-4">
                                    <div>
                                        <p class="text-gray-600 text-sm">Jumlah Diskon</p>
                                        <p class="font-bold text-lg text-gray-900">Rp {{ number_format($voucher->discount) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600 text-sm">Kuota Tersisa</p>
                                        <p class="font-bold text-lg text-gray-900">{{ $voucher->quota }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600 text-sm">Berlaku Sampai</p>
                                        <p class="font-bold text-lg text-gray-900">{{ $voucher->valid_until->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-2 ml-4">
                                <a href="{{ route('admin.vouchers.edit', $voucher->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                </a>
                                <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
                                        <i class="fas fa-trash mr-2"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <i class="fas fa-gift text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-600 text-lg mb-6">Belum ada voucher yang tersedia</p>
                    <a href="{{ route('admin.vouchers.create') }}" class="bg-flowries-pink hover:bg-pink-600 text-white px-6 py-2 rounded-lg inline-flex items-center transition duration-300">
                        <i class="fas fa-plus mr-2"></i>Buat Voucher Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection