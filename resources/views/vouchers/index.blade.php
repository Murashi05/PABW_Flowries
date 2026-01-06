@extends('layouts.app')
@section('title', 'Kelola Voucher')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Voucher</h2>
        <a href="{{ route('vouchers.create') }}" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded">+ Voucher Baru</a>
    </div>

    <div class="bg-white shadow rounded overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Diskon</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kuota</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Berlaku Sampai</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($vouchers as $voucher)
                <tr>
                    <td class="px-6 py-4 font-mono font-bold">{{ $voucher->code }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($voucher->discount) }}</td>
                    <td class="px-6 py-4">{{ $voucher->quota }}</td>
                    <td class="px-6 py-4">{{ $voucher->valid_until->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('vouchers.edit', $voucher->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">Edit</a>
                        <form action="{{ route('vouchers.destroy', $voucher->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus voucher?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection