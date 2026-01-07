@extends('layouts.admin')
@section('title', isset($voucher) ? 'Edit Voucher' : 'Buat Voucher')

@section('content')
    <div class="min-h-screen flex items-center justify-center py-12 px-6">
        <div class="max-w-2xl w-full bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                {{ isset($voucher) ? 'Edit Voucher' : 'Buat Voucher Baru' }}
            </h1>
            <p class="text-gray-600 mb-8">
                {{ isset($voucher) ? 'Perbarui informasi voucher' : 'Buat kode diskon dan voucher baru untuk pelanggan' }}
            </p>

            <form action="{{ isset($voucher) ? route('admin.vouchers.update', $voucher->id) : route('admin.vouchers.store') }}" method="POST">
                @csrf
                @if(isset($voucher)) @method('PUT') @endif

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Kode Voucher</label>
                    <input type="text" name="code" value="{{ old('code', $voucher->code ?? '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('code') border-red-500 @enderror" 
                        placeholder="cth: DISKON10" required>
                    @error('code') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nominal Diskon (Rp)</label>
                        <input type="number" name="discount" value="{{ old('discount', $voucher->discount ?? '') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('discount') border-red-500 @enderror" 
                            placeholder="50000" required>
                        @error('discount') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Kuota</label>
                        <input type="number" name="quota" value="{{ old('quota', $voucher->quota ?? 100) }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('quota') border-red-500 @enderror" 
                            placeholder="100" required>
                        @error('quota') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-semibold mb-2">Berlaku Sampai</label>
                    <input type="date" name="valid_until" value="{{ old('valid_until', isset($voucher) ? $voucher->valid_until->format('Y-m-d') : '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('valid_until') border-red-500 @enderror" 
                        required>
                    @error('valid_until') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-flowries-pink hover:bg-pink-600 text-white font-semibold py-3 rounded-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i>Simpan Voucher
                    </button>
                    <a href="{{ route('admin.vouchers.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection