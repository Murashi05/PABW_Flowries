@extends('layouts.app')
@section('title', isset($voucher) ? 'Edit Voucher' : 'Buat Voucher')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-6">{{ isset($voucher) ? 'Edit Voucher' : 'Buat Voucher Baru' }}</h2>
        
        <form action="{{ isset($voucher) ? route('vouchers.update', $voucher->id) : route('vouchers.store') }}" method="POST">
            @csrf
            @if(isset($voucher)) @method('PUT') @endif

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Voucher</label>
                <input type="text" name="code" value="{{ old('code', $voucher->code ?? '') }}" class="border rounded w-full py-2 px-3 focus:ring focus:ring-pink-200" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nominal Diskon (Rp)</label>
                <input type="number" name="discount" value="{{ old('discount', $voucher->discount ?? '') }}" class="border rounded w-full py-2 px-3" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kuota</label>
                <input type="number" name="quota" value="{{ old('quota', $voucher->quota ?? 100) }}" class="border rounded w-full py-2 px-3" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Berlaku Sampai</label>
                <input type="date" name="valid_until" value="{{ old('valid_until', isset($voucher) ? $voucher->valid_until->format('Y-m-d') : '') }}" class="border rounded w-full py-2 px-3" required>
            </div>

            <button type="submit" class="w-full bg-pink-500 text-white font-bold py-2 rounded hover:bg-pink-600">Simpan Voucher</button>
        </form>
    </div>
@endsection