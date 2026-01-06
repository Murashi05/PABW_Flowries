@extends('layouts.app')

@section('title', 'Ulasan Saya - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-star mr-3 text-yellow-400"></i>Ulasan Saya
        </h1>
        <div class="text-sm text-gray-600 bg-gray-100 px-4 py-2 rounded-full">
            {{ $reviews->where('rating', '>=', 4)->count() }} ulasan
        </div>
    </div>

    @php
        $filteredReviews = $reviews->where('rating', '>=', 4);
    @endphp

    @if($filteredReviews->count() > 0)
    <div class="space-y-6">
        @foreach($filteredReviews as $review)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center space-x-4">
                    <div>
                        @if($review->produk && $review->produk->gambar)
                        <img src="{{ asset('images/' . $review->produk->gambar) }}" 
                             alt="{{ $review->produk->nama_buket }}"
                             class="w-16 h-16 object-cover rounded-xl">
                        @else
                        <div class="w-16 h-16 bg-gray-200 rounded-xl flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-xl"></i>
                        </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $review->produk->nama_buket ?? 'Produk' }}</h3>
                        <p class="text-gray-600 text-sm">Order #{{ $review->pembayaran_id }}</p>
                    </div>
                    </div>
                    <div class="text-right">
                        <span class="text-gray-500 text-sm">{{ $review->created_at->format('d M Y H:i') }}</span>
                        <form action="{{ route('ulasan.destroy', $review->id) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Hapus ulasan ini?')"
                                    class="text-red-500 hover:text-red-700 text-sm font-semibold">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="flex items-center space-x-3 mb-3">
                    <div class="flex text-yellow-400 text-lg">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                        @endfor
                    </div>
                    <span class="text-gray-600 font-semibold">{{ $review->rating }}/5</span>
                    @if($review->rating >= 4)
                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                        <i class="fas fa-thumbs-up mr-1"></i>Bagus
                    </span>
                    @endif
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-gray-700 leading-relaxed">{{ $review->komentar }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <i class="fas fa-star text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl text-gray-500 font-medium mb-4">Belum Ada Ulasan dengan Rating Tinggi</h3>
        <p class="text-gray-400 mb-6">Anda belum memberikan ulasan dengan rating 4 atau 5 bintang.</p>
        <a href="{{ route('riwayat.pembayaran') }}" 
           class="bg-gradient-to-r from-flowries-pink to-flowries-purple text-white px-8 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold text-lg">
            <i class="fas fa-history mr-3"></i>Lihat Riwayat Pembayaran
        </a>
    </div>
    @endif
</div>
@endsection