@extends('layouts.app')

@section('title', 'Riwayat Pembayaran - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8 pt-4">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-history mr-3 text-flowries-pink"></i>Riwayat Pembayaran
        </h1>
        <div class="text-sm text-gray-600 bg-gray-100 px-4 py-2 rounded-full">
            {{ $pembayaran_list->count() }} transaksi
        </div>
    </div>

    <div class="mb-8 flex flex-wrap gap-2 border-b border-gray-200 pb-4">
        <a href="{{ route('riwayat.pembayaran') }}" 
           class="px-4 py-2 rounded-lg font-medium transition duration-300 {{ !request('status') ? 'bg-pink-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            <i class="fas fa-list mr-2"></i>Semua ({{ $pembayaran_list->count() }})
        </a>
        <a href="{{ route('riwayat.pembayaran', ['status' => 'menunggu']) }}" 
           class="px-4 py-2 rounded-lg font-medium transition duration-300 {{ request('status') === 'menunggu' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' }}">
            <i class="fas fa-clock mr-2"></i>Menunggu ({{ $pembayaran_list->where('status', 'menunggu')->count() }})
        </a>
        <a href="{{ route('riwayat.pembayaran', ['status' => 'diproses']) }}" 
           class="px-4 py-2 rounded-lg font-medium transition duration-300 {{ request('status') === 'diproses' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
            <i class="fas fa-spinner mr-2"></i>Diproses ({{ $pembayaran_list->where('status', 'diproses')->count() }})
        </a>
        <a href="{{ route('riwayat.pembayaran', ['status' => 'selesai']) }}" 
           class="px-4 py-2 rounded-lg font-medium transition duration-300 {{ request('status') === 'selesai' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
            <i class="fas fa-check-circle mr-2"></i>Selesai ({{ $pembayaran_list->where('status', 'selesai')->count() }})
        </a>
        <a href="{{ route('riwayat.pembayaran', ['status' => 'dibatalkan']) }}" 
           class="px-4 py-2 rounded-lg font-medium transition duration-300 {{ request('status') === 'dibatalkan' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
            <i class="fas fa-times-circle mr-2"></i>Dibatalkan ({{ $pembayaran_list->where('status', 'dibatalkan')->count() }})
        </a>
    </div>

    @if($pembayaran_list->count() > 0)
    <div class="space-y-6">
        @foreach($pembayaran_list as $pembayaran)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-blue-600 text-white p-4 font-semibold">
                ID Transaksi: {{ $pembayaran->id }} | Metode: {{ $pembayaran->metode_pembayaran }} | Total: Rp {{ number_format($pembayaran->total_pembayaran, 0, ',', '.') }}
            </div>

            <div class="p-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Informasi Pelanggan</h4>
                        <div class="space-y-2 text-sm">
                            <div>
                                <span class="text-gray-600">Nama:</span>
                                <span class="font-medium block">{{ $pembayaran->nama_pengguna }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">No HP:</span>
                                <span class="font-medium block">{{ $pembayaran->nomor_hp ?? 'Tidak tersedia' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Status:</span>
                                <div class="mt-1">
                                    @if($pembayaran->status == 'Pesanan Selesai')
                                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>Pesanan Selesai
                                        </span>
                                    @elseif($pembayaran->status == 'Pesanan Diterima')
                                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <i class="fas fa-box mr-1"></i>Pesanan Diterima
                                        </span>
                                    @elseif($pembayaran->status == 'Pesanan Dikirim')
                                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <i class="fas fa-truck mr-1"></i>Pesanan Dikirim
                                        </span>
                                    @elseif($pembayaran->status == 'Pembayaran Dikonfirmasi')
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <i class="fas fa-check mr-1"></i>Pembayaran Dikonfirmasi
                                        </span>
                                    @elseif($pembayaran->status == 'Menunggu Pembayaran')
                                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <i class="fas fa-clock mr-1"></i>Menunggu Pembayaran
                                        </span>
                                    @elseif($pembayaran->status == 'Pesanan Dibatalkan')
                                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <i class="fas fa-times-circle mr-1"></i>Pesanan Dibatalkan
                                        </span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                                            {{ $pembayaran->status ?? 'Status Tidak Diketahui' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Bukti Pembayaran:</h4>
                        @if($pembayaran->bukti_pembayaran)
                            <img src="{{ asset('uploads/pembayaran/' . $pembayaran->bukti_pembayaran) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="w-64 h-64 rounded-lg border border-gray-300 object-cover"
                                 onerror="this.parentElement.innerHTML='<p class=\'text-gray-500 text-sm\'>Bukti tidak ditemukan</p>'">
                        @else
                            <p class="text-gray-500 text-sm italic">Belum ada bukti pembayaran</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6 border-b border-gray-200">
                <h4 class="font-semibold text-gray-800 mb-4">Detail Produk</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b-2 border-gray-200 bg-gray-50">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama Produk</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Jumlah</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Harga</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-700">Subtotal</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Warna</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Jenis Kertas</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Ukuran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $keranjangs = $pembayaran->getKeranjangsItems();
                            @endphp
                            @if($keranjangs && count($keranjangs) > 0)
                                @foreach($keranjangs as $keranjang)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $keranjang->produk->nama_buket ?? 'Produk' }}</td>
                                    <td class="text-center py-3 px-4">{{ $keranjang->quantity }}</td>
                                    <td class="text-right py-3 px-4">Rp {{ number_format($keranjang->produk->harga ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-right py-3 px-4">Rp {{ number_format($keranjang->subtotal, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4">{{ $keranjang->warna ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $keranjang->jenis_kertas ?? '-' }}</td>
                                    <td class="text-center py-3 px-4">{{ $keranjang->ukuran ?? '-' }}</td>
                                </tr>
                                @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center py-4 text-gray-500">Tidak ada produk</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="p-6">
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Aksi</h4>
                    <div class="space-y-2 flex flex-wrap gap-2">
                        <!-- Konfirmasi Terima - Hanya muncul jika Pesanan Dikirim -->
                        @if($pembayaran->status === 'Pesanan Dikirim')
                        <form action="{{ route('pembayaran.konfirmasi', $pembayaran->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" 
                                    onclick="return confirm('Apakah Anda yakin pesanan sudah diterima dengan baik?')"
                                    class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center justify-center">
                                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pesanan Diterima
                            </button>
                        </form>
                        @endif

                        <!-- Tambah Ulasan - Hanya muncul jika Pesanan Selesai dan belum ada ulasan -->
                        @if($pembayaran->status === 'Pesanan Selesai' && !$pembayaran->ulasan)
                        <a href="{{ route('ulasan.create', $pembayaran->id) }}" 
                           class="bg-flowries-pink text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition duration-300 inline-flex items-center justify-center">
                            <i class="fas fa-star mr-2"></i>Tambah Ulasan
                        </a>
                        @elseif($pembayaran->status !== 'Pesanan Selesai' && !$pembayaran->ulasan && $pembayaran->status !== 'Pesanan Dibatalkan')
                        <button type="button" 
                                disabled
                                title="Tersedia setelah pesanan selesai diterima"
                                class="bg-gray-300 text-gray-600 px-4 py-2 rounded-lg cursor-not-allowed flex items-center justify-center">
                            <i class="fas fa-star mr-2"></i>Tambah Ulasan
                        </button>
                        @endif
                    </div>
                    @if($pembayaran->status !== 'Pesanan Selesai' && $pembayaran->status !== 'Pesanan Dibatalkan' && !$pembayaran->ulasan)
                    <p class="text-xs text-gray-500 mt-2">Ulasan tersedia setelah pesanan dikirim dan diterima</p>
                    @endif
                </div>

                @if($pembayaran->ulasan)
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Ulasan Anda</h4>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star{{ $i <= $pembayaran->ulasan->rating ? '' : '-o' }}"></i>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-600">{{ $pembayaran->ulasan->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="text-gray-700">{{ $pembayaran->ulasan->komentar }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
        <i class="fas fa-receipt text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl text-gray-500 font-medium mb-4">Belum Ada Riwayat Pembayaran</h3>
        <p class="text-gray-400 mb-8">Mulai berbelanja dan lihat riwayat pembayaran Anda di sini.</p>
            <a href="{{ route('products.index') }}" 
           class="bg-flowries-pink text-white px-8 py-3 rounded-xl hover:shadow-lg transition duration-300 font-semibold text-lg">
            <i class="fas fa-store mr-3"></i>Mulai Belanja
        </a>
    </div>
    @endif
</div>
@endsection