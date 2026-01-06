@extends('layouts.app')

@section('title', 'Ulasan - ' . $produk->nama_buket . ' - Flowries Bouquets')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('products.show', $produk->id) }}" class="text-pink-600 hover:text-pink-700 flex items-center mb-4">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Produk
        </a>
        
        <div class="bg-white rounded-xl border border-pink-200 p-6 flex items-center gap-6">
            <div class="w-24 h-24 bg-gray-100 rounded-xl flex-shrink-0 overflow-hidden">
                @if($produk->gambar)
                <img src="{{ asset('images/' . $produk->gambar) }}" 
                     alt="{{ $produk->nama_buket }}"
                     class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-flower text-gray-300 text-4xl"></i>
                </div>
                @endif
            </div>
            
            <div class="flex-grow">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $produk->nama_buket }}</h1>
                <div class="flex items-center gap-4">
                    <div class="flex text-yellow-400 text-lg">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star{{ $i <= $rating_avg ? '' : '-o' }}"></i>
                        @endfor
                    </div>
                    <span class="text-gray-600">
                        <strong>{{ number_format($rating_avg, 1) }}</strong> dari 5 
                        ({{ $total_ulasan }} ulasan)
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6 mb-8">
        @forelse($ulasan_list as $ulasan)
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                    {{ strtoupper(substr($ulasan->user->name ?? 'U', 0, 1)) }}
                </div>
                
                <div class="flex-grow">
                    <h3 class="font-semibold text-gray-800">{{ $ulasan->user->name ?? 'User' }}</h3>
                    <p class="text-sm text-gray-500">{{ $ulasan->created_at->diffForHumans() }}</p>
                </div>

                <div class="text-yellow-400 flex gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star{{ $i <= $ulasan->rating ? '' : '-o' }} text-lg"></i>
                    @endfor
                </div>
            </div>

            <div class="mb-3">
                <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $ulasan->rating }}/5 Bintang
                </span>
            </div>

            <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $ulasan->komentar }}</p>

            @if(auth()->id() == $ulasan->user_id)
            <div class="mt-4 flex justify-end gap-2">
                <form action="{{ route('ulasan.destroy', $ulasan->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Hapus ulasan ini?')"
                            class="text-red-600 hover:text-red-700 text-sm flex items-center gap-1">
                        <i class="fas fa-trash-alt"></i>Hapus
                    </button>
                </form>
            </div>
            @endif
        </div>
        @empty
        <div class="bg-gray-50 rounded-xl border border-gray-200 p-12 text-center">
            <i class="fas fa-comment text-gray-300 text-5xl mb-4 block"></i>
            <p class="text-gray-500 text-lg">Belum ada ulasan untuk produk ini.</p>
            <p class="text-gray-400 text-sm mt-2">Jadilah yang pertama memberikan ulasan!</p>
        </div>
        @endforelse
    </div>

    @if($ulasan_list->hasPages())
    <div class="flex justify-center mt-12">
        {{ $ulasan_list->links() }}
    </div>
    @endif
</div>

<style>
.pagination {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.pagination a,
.pagination span {
    padding: 0.5rem 0.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.pagination a:hover {
    background-color: #fdf2f8;
    color: #be185d;
    border-color: #fbcfe8;
}

.pagination .active span {
    background-color: #ec4899;
    color: white;
    border-color: #ec4899;
}

.pagination .disabled span {
    color: #d1d5db;
    cursor: not-allowed;
}
</style>
@endsection