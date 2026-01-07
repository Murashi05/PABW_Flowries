@extends('layouts.app')

@section('title', 'Flowries Bouquet - Toko Bunga Online')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<div class="w-full">
    <div class="relative h-96 overflow-visible rounded-lg mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" style="z-index: 1;">
        <div class="swiper heroSwiper w-full h-full rounded-lg overflow-hidden">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="relative h-full bg-gradient-to-r from-pink-300 to-pink-400 flex items-center justify-center text-white text-center">
                        <img src="{{ asset('images/valentine.jpg') }}" alt="Bunga 1" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/30"></div>
                        <div class="relative z-10 px-4">
                            <h1 class="text-5xl md:text-6xl font-bold mb-4">Setiap tangkai berbicara tentang kasih sayangmu.</h1>
                            <p class="text-xl md:text-2xl font-script italic">Flowries Bouquet</p>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="relative h-full bg-gradient-to-r from-red-300 to-red-400 flex items-center justify-center text-white text-center">
                        <img src="{{ asset('images/hariibu.jpg') }}" alt="Bunga 2" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/30"></div>
                        <div class="relative z-10 px-4">
                            <h1 class="text-5xl md:text-6xl font-bold mb-4">Bunga Ungkapan Sejuta Perasaan</h1>
                            <p class="text-xl md:text-2xl font-script italic">Flowries Bouquet</p>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="relative h-full bg-gradient-to-r from-purple-300 to-purple-400 flex items-center justify-center text-white text-center">
                        <img src="{{ asset('images/bunganikah.jpg') }}" alt="Bunga 3" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/30"></div>
                        <div class="relative z-10 px-4">
                            <h1 class="text-5xl md:text-6xl font-bold mb-4">Buat Setiap Momen Lebih Berkesan</h1>
                            <p class="text-xl md:text-2xl font-script italic">Flowries Bouquet</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-button-prev !left-4 !text-white !w-12 !h-12 bg-black/40 rounded-full flex items-center justify-center hover:bg-black/60 transition" style="z-index: 5;"></div>
            <div class="swiper-button-next !right-4 !text-white !w-12 !h-12 bg-black/40 rounded-full flex items-center justify-center hover:bg-black/60 transition" style="z-index: 5;"></div>

            <div class="swiper-pagination !bottom-4" style="z-index: 5;"></div>
        </div>
    </div>

    <script>
        const swiper = new Swiper('.heroSwiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            speed: 1000,
        });
    </script>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center mb-16">
            <div class="h-80 bg-pink-200 rounded-lg overflow-hidden">
                <img src="{{ asset('images/buketlayout1.jpg') }}" alt="Welcome" class="w-full h-full object-cover" onerror="this.style.display='none'">
            </div>
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Welcome To</h2>
                <h3 class="text-5xl font-script text-pink-600 mb-6">Flowries Bouquet</h3>
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    Flowries adalah toko bunga online serta offline yang menawarkan beragam pilihan buket bunga berkualitas tinggi. Hidupkan setiap momen spesial Anda dengan buket bunga custom dari Flowries. Mulai dari Rp 50.000 anda bisa mendapatkan buket bunga berkualitas dengan desain yang dapat menghiasi harimu. Bunga segar, senyuman merekah.
                </p>
                <a href="{{ route('products.index') }}" class="inline-block bg-pink-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-pink-700 transition">
                    Belanja Sekarang
                </a>
            </div>
        </div>

        <div class="mb-16">
            <h2 class="text-4xl font-bold text-gray-800 text-center mb-12">Why Choose Us?</h2>
            <p class="text-gray-600 text-lg text-center mb-12 max-w-3xl mx-auto">
                Melalui tangan-tangan terampil para florist kami, setiap rangkaian bunga menjadi sebuah karya seni yang penuh makna. Dari buket sederhana hingga rangkaian bunga yang megah, kami menyaikan keindahan alam dalam bentuk yang paling memukau. Setiap warna, setiap tekstur, dan setiap aroma bunga dipilih dengan cermat untuk menciptakan takkan emosi yang mendalam.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="border-2 border-gray-800 rounded-3xl p-8 text-center hover:bg-pink-50 transition">
                    <div class="text-5xl mb-4">🚚</div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Free shipping order</h4>
                    <p class="text-gray-600">On orders over IDR 200</p>
                </div>
                <div class="border-2 border-gray-800 rounded-3xl p-8 text-center hover:bg-pink-50 transition">
                    <div class="text-5xl mb-4">🎁</div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Special gift card</h4>
                    <p class="text-gray-600">The perfect gift idea</p>
                </div>
                <div class="border-2 border-gray-800 rounded-3xl p-8 text-center hover:bg-pink-50 transition">
                    <div class="text-5xl mb-4">🔄</div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Return & exchange</h4>
                    <p class="text-gray-600">Free return within 3 days</p>
                </div>
                <div class="border-2 border-gray-800 rounded-3xl p-8 text-center hover:bg-pink-50 transition">
                    <div class="text-5xl mb-4">📞</div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Support 24 / 7</h4>
                    <p class="text-gray-600">Customer support</p>
                </div>
            </div>
        </div>

        <div class="relative h-80 rounded-lg mb-16 overflow-hidden flex items-center justify-center bg-gradient-to-r from-pink-400 to-pink-500">
            <img src="{{ asset('images/flowers-banner.jpg') }}" alt="Special Offer" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="relative z-10 text-center text-white">
                <h3 class="text-4xl font-bold mb-4">Special Offer</h3>
                <p class="text-2xl mb-6">Dapatkan diskon 20% untuk beberapa produk spesial kami!</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-white text-pink-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Shop Now
                </a>
            </div>
        </div>

        <!-- Voucher Section for Logged In Users -->
        @auth
        <div class="mb-16 bg-gradient-to-r from-pink-50 to-rose-50 rounded-lg p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        <i class="fas fa-gift text-flowries-pink mr-2"></i>Dapatkan Voucher Diskon Eksklusif
                    </h2>
                    <p class="text-gray-600">Klaim voucher spesial dan hemat lebih banyak saat berbelanja</p>
                </div>
                <a href="{{ route('voucher.index') }}" class="bg-flowries-pink hover:bg-pink-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                    Lihat Semua Voucher
                </a>
            </div>

            @php
                $availableVouchers = \App\Models\Voucher::where('valid_until', '>=', now())
                                                        ->where('quota', '>', 0)
                                                        ->orderBy('discount', 'desc')
                                                        ->limit(3)
                                                        ->get();
                $userVoucherIds = auth()->user()->vouchers->pluck('id')->toArray();
            @endphp

            @if($availableVouchers->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($availableVouchers as $voucher)
                        @php
                            $isAlreadyClaimed = in_array($voucher->id, $userVoucherIds);
                        @endphp
                        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-flowries-pink">
                            <div class="flex justify-between items-start mb-4">
                                <code class="text-2xl font-bold text-flowries-pink">{{ $voucher->code }}</code>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded">
                                    Sisa {{ $voucher->quota }}
                                </span>
                            </div>
                            <div class="mb-4">
                                <p class="text-gray-600 text-sm mb-1">Diskon Rp</p>
                                <p class="text-3xl font-bold text-flowries-pink">{{ number_format($voucher->discount) }}</p>
                            </div>
                            <div class="mb-4 text-sm text-gray-600">
                                <i class="fas fa-calendar mr-1"></i>
                                Berlaku s/d {{ $voucher->valid_until->format('d M Y') }}
                            </div>
                            @if($isAlreadyClaimed)
                                <button disabled class="w-full bg-gray-400 text-white font-semibold py-2 rounded-lg cursor-not-allowed text-sm">
                                    <i class="fas fa-check mr-1"></i>Sudah Diklaim
                                </button>
                            @else
                                <form action="{{ route('voucher.claim', $voucher->id) }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-flowries-pink hover:bg-pink-600 text-white font-semibold py-2 rounded-lg transition duration-300 text-sm">
                                        <i class="fas fa-plus mr-1"></i>Klaim Sekarang
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center p-8 text-gray-600">
                    <i class="fas fa-gift text-gray-300 text-4xl mb-2"></i>
                    <p>Voucher sedang tidak tersedia</p>
                </div>
            @endif
        </div>
        @endauth

        <div class="mb-16">
            <h2 class="text-4xl font-bold text-gray-800 text-center mb-4">Best Seller</h2>
            <p class="text-gray-600 text-lg text-center mb-12">Beberapa Produk Terlaris Kami</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($best_sellers as $produk)
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-lg transition flex flex-col h-full">
                    <div class="h-56 bg-gray-100 flex items-center justify-center overflow-hidden">
                        @if($produk->gambar)
                        <img src="{{ asset('images/' . $produk->gambar) }}" 
                             alt="{{ $produk->nama_buket }}"
                             class="w-full h-full object-cover">
                        @else
                        <div class="text-center">
                            <i class="fas fa-flower text-gray-300 text-4xl mb-2"></i>
                            <p class="text-gray-400 text-sm">Gambar Produk</p>
                        </div>
                        @endif
                    </div>

                    <div class="p-5 flex-grow flex flex-col">
                        <h3 class="font-bold text-gray-800 text-lg mb-2 line-clamp-1">
                            {{ $produk->nama_buket }}
                        </h3>
                        
                        <div class="text-sm text-gray-600 mb-4">
                            <p class="mb-1">Terjual: {{ $produk->terjual_count ?? 0 }}x</p>
                            <p>Rating: {{ number_format($produk->rating_avg ?? 0, 1) }}/5</p>
                        </div>

                        <div class="text-2xl font-bold text-pink-600 mb-4">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </div>

                        <div class="flex gap-2 mt-auto">
                            <a href="{{ route('produk.show', $produk->id) }}" 
                               class="flex-1 bg-white border-2 border-gray-800 text-gray-800 py-2 px-3 rounded-lg text-center text-sm font-semibold hover:bg-gray-800 hover:text-white transition">
                                Detail Produk
                            </a>
                            <button class="px-3 py-2 rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                                <i class="fas fa-heart text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Produk tidak tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .font-script {
        font-family: 'Brush Script MT', 'Lucida Calligraphy', cursive;
    }
</style>
@endsection