@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-pink-200 overflow-hidden mb-8">
        <div class="bg-pink-600 p-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Form Pembayaran</h1>
            <p class="text-pink-100">Lengkapi informasi pembayaran Anda</p>
        </div>

        <div class="p-8">
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Item Pesanan</h3>
                @foreach($items as $item)
                <div class="bg-white rounded-lg p-4 mb-3 border border-gray-200 hover:shadow-md transition">
                    <div class="flex items-center space-x-4">
                        <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0 border border-gray-300">
                            @if($item->produk->gambar)
                                <img src="{{ asset('images/' . $item->produk->gambar) }}" 
                                     alt="{{ $item->produk->nama_buket }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="text-center">
                                    <i class="fas fa-flower text-gray-300 text-2xl"></i>
                                </div>
                            @endif
                        </div>

                        <div class="flex-grow">
                            <h4 class="font-semibold text-gray-800 text-lg">{{ $item->produk->nama_buket }}</h4>
                            <p class="text-gray-600 text-sm">Kategori: {{ $item->produk->kategori }}</p>
                            <p class="text-gray-600 text-sm">Quantity: <span class="font-bold text-pink-600">{{ $item->quantity }}</span></p>
                            <p class="text-gray-700 font-semibold mt-2">Rp {{ number_format($item->produk->harga, 0, ',', '.') }} x {{ $item->quantity }}</p>
                        </div>

                        <div class="text-right flex-shrink-0">
                            <p class="text-gray-600 text-sm mb-1">Subtotal</p>
                            <p class="text-xl font-bold text-pink-600">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <form action="{{ route('simpan.pembayaran') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <h3 class="text-red-800 font-semibold mb-2">Terjadi Kesalahan:</h3>
                    <ul class="list-disc list-inside text-red-700 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800">Informasi Pelanggan</h3>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna', session('user_name')) }}" required
                                class="w-full px-4 py-2 border @error('nama_pengguna') border-red-500 @else border-pink-300 @enderror rounded-lg focus:ring-1 focus:ring-pink-500 focus:border-pink-500 bg-white">
                            @error('nama_pengguna')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">No. HP</label>
                            <input type="tel" name="nomor_hp" value="{{ old('nomor_hp', session('user_phone')) }}" placeholder="Contoh: 08123456789" required
                                class="w-full px-4 py-2 border @error('nomor_hp') border-red-500 @else border-pink-300 @enderror rounded-lg focus:ring-1 focus:ring-pink-500 focus:border-pink-500 bg-white">
                            @error('nomor_hp')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Alamat Pengiriman</label>
                            <textarea name="alamat" placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan, Kota" rows="3" required
                                class="w-full px-4 py-2 border @error('alamat') border-red-500 @else border-pink-300 @enderror rounded-lg focus:ring-1 focus:ring-pink-500 focus:border-pink-500 bg-white">{{ old('alamat', session('user_address')) }}</textarea>
                            @error('alamat')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Metode Pembayaran</label>
                            <select name="metode_pembayaran" required
                                class="w-full px-4 py-2 border @error('metode_pembayaran') border-red-500 @else border-pink-300 @enderror rounded-lg focus:ring-1 focus:ring-pink-500 focus:border-pink-500 bg-white">
                                <option value="">Pilih Metode Pembayaran</option>
                                @foreach($metode_list as $metode)
                                <option value="{{ $metode }}" @selected(old('metode_pembayaran') == $metode)>{{ $metode }}</option>
                                @endforeach
                            </select>
                            @error('metode_pembayaran')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800">Detail Pembayaran</h3>

                        <!-- Voucher Selection -->
                        @if($userVouchers->count() > 0)
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">
                                <i class="fas fa-gift text-flowries-pink mr-1"></i>Pilih Voucher (Opsional)
                            </label>
                            <select name="voucher_id" id="voucher_id" class="w-full px-4 py-2 border border-pink-300 rounded-lg focus:ring-1 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                onchange="updateTotal()">
                                <option value="">-- Tidak Pakai Voucher --</option>
                                @foreach($userVouchers as $voucher)
                                <option value="{{ $voucher->id }}" data-discount="{{ $voucher->discount }}">
                                    {{ $voucher->code }} - Diskon Rp {{ number_format($voucher->discount) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Subtotal</label>
                            <input type="number" id="subtotal" value="{{ $total_keranjang }}" readonly
                                class="w-full px-4 py-2 border border-pink-300 bg-gray-50 rounded-lg font-semibold text-gray-600">
                        </div>

                        <div id="discount-section" style="display: none;">
                            <label class="block text-gray-700 font-medium mb-2">Diskon Voucher</label>
                            <input type="number" id="discount_amount" value="0" readonly
                                class="w-full px-4 py-2 border border-green-300 bg-green-50 rounded-lg font-semibold text-green-600">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Total Pembayaran</label>
                            <input type="number" name="total_pembayaran" id="total_pembayaran" value="{{ $total_keranjang }}" readonly
                                class="w-full px-4 py-2 border border-pink-300 bg-pink-50 rounded-lg font-bold text-pink-600 text-lg">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Bukti Pembayaran <span class="text-red-500">*</span></label>
                            <input type="file" name="bukti_pembayaran" required
                                class="w-full px-4 py-2 border @error('bukti_pembayaran') border-red-500 @else border-pink-300 @enderror rounded-lg focus:ring-1 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                accept="image/*">
                            <p class="text-sm text-gray-500 mt-1">Wajib upload bukti transfer/pembayaran</p>
                            @error('bukti_pembayaran')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 mt-6 border-t border-pink-200">
                    <a href="{{ route('products.index') }}"
                        class="w-full sm:w-auto bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition text-center font-medium border border-gray-600">
                        <i class="mr-2"></i>Kembali
                    </a>

                    <button type="submit"
                        class="w-full sm:w-auto bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition font-medium border border-pink-700">
                        <i class="fas fa-credit-card mr-2"></i>Proses Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-pink-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Instruksi Pembayaran</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-blue-50 rounded-lg border border-blue-200">
                <i class="fas fa-university text-blue-600 text-2xl mb-3"></i>
                <h4 class="font-semibold text-gray-800 mb-2">Transfer Bank</h4>
                <p class="text-gray-600 text-sm">BCA: 123-456-7890<br>a.n. Flowries Bouquets</p>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg border border-green-200">
                <i class="fas fa-mobile-alt text-green-600 text-2xl mb-3"></i>
                <h4 class="font-semibold text-gray-800 mb-2">E-Wallet</h4>
                <p class="text-gray-600 text-sm">Gopay, OVO, Dana<br>0822-1187-8020</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg border border-purple-200">
                <i class="fas fa-credit-card text-purple-600 text-2xl mb-3"></i>
                <h4 class="font-semibold text-gray-800 mb-2">Kartu Kredit</h4>
                <p class="text-gray-600 text-sm">Visa, MasterCard<br>Pay with security</p>
            </div>
        </div>
    </div>
</div>

<script>
function updateTotal() {
    const subtotal = parseInt(document.getElementById('subtotal').value);
    const voucherSelect = document.getElementById('voucher_id');
    const selectedOption = voucherSelect.options[voucherSelect.selectedIndex];
    const discount = selectedOption.getAttribute('data-discount') ? parseInt(selectedOption.getAttribute('data-discount')) : 0;
    
    const discountSection = document.getElementById('discount-section');
    const discountAmount = document.getElementById('discount_amount');
    const totalInput = document.getElementById('total_pembayaran');
    
    if (discount > 0) {
        discountSection.style.display = 'block';
        discountAmount.value = discount;
        totalInput.value = subtotal - discount;
    } else {
        discountSection.style.display = 'none';
        discountAmount.value = 0;
        totalInput.value = subtotal;
    }
}
</script>

<style>
    body {
        background-color: #fdf2f8;
    }
</style>
@endsection