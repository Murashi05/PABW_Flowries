@extends('layouts.app')

@section('title', 'Keranjang Belanja - Flowries Bouquets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-shopping-cart mr-3 text-pink-600"></i>Keranjang Belanja
        </h1>
        <div class="text-sm text-gray-600 bg-pink-100 px-4 py-2 rounded-full border border-pink-200">
            {{ $total_items }} item
        </div>
    </div>

    @if($keranjang_list->count() > 0)
    <div class="bg-white rounded-xl border border-pink-200 p-6 mb-6">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-4">
                <h2 class="text-xl font-semibold text-gray-800">Item Keranjang</h2>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" id="selectAll" class="w-5 h-5 text-pink-600 rounded">
                    <span class="ml-2 text-sm text-gray-600">Pilih Semua</span>
                </label>
            </div>

            <form action="{{ route('keranjang.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('Apakah Anda yakin ingin mengosongkan seluruh keranjang?')"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition border border-red-700">
                    <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                </button>
            </form>
        </div>

        <div class="space-y-4">
            @foreach($keranjang_list as $item)
            <div class="flex items-center justify-between p-4 border border-pink-100 rounded-lg bg-pink-50 keranjang-item" data-item-id="{{ $item->id }}" data-item-price="{{ $item->subtotal }}">
                <div class="flex items-center space-x-4 flex-1">
                    <input type="checkbox" class="item-checkbox w-5 h-5 text-pink-600 rounded cursor-pointer" data-item-id="{{ $item->id }}">
                    <img src="{{ asset('images/' . $item->produk->gambar) }}" 
                         alt="{{ $item->produk->nama_buket }}"
                         class="w-20 h-20 object-cover rounded-lg border border-pink-200 shadow-sm">

                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $item->produk->nama_buket }}</h3>
                        <p class="text-pink-600 font-medium">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">Stok tersedia: {{ $item->produk->stok }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="text-center">
                        <p class="text-sm text-gray-600">Qty</p>
                        <form action="{{ route('keranjang.update', $item->id) }}" method="POST" class="flex items-center">
                            @csrf
                            @method('PUT')
                            <input type="number" 
                                   name="quantity" 
                                   value="{{ $item->quantity }}"
                                   min="1" 
                                   max="{{ $item->produk->stok }}"
                                   class="w-14 text-center border border-pink-300 rounded-lg py-1 bg-white">
                            <button type="submit" class="ml-2 text-pink-600 hover:text-pink-800">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </form>
                    </div>

                    <div class="text-right min-w-max">
                        <p class="text-sm text-gray-600">Subtotal</p>
                        <p class="text-lg font-semibold text-pink-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>

                    <form action="{{ route('keranjang.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')"
                                class="text-red-600 hover:text-red-800 text-lg">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="border-t border-pink-200 mt-6 pt-6">
            <form action="{{ route('checkout.cart') }}" method="POST" id="checkoutForm">
                @csrf
                
                <div class="bg-pink-50 p-4 rounded-lg mb-6">
                    <p class="text-sm text-gray-600 mb-2">
                        <span id="selectedCount">0</span> item dipilih dari {{ $keranjang_list->count() }} item
                    </p>
                    <div class="w-full bg-pink-200 rounded-full h-2">
                        <div id="selectionProgress" class="bg-pink-600 h-2 rounded-full" style="width: 0%"></div>
                    </div>
                </div>

                <div id="selectedItemsContainer"></div>
                
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-600">Total Terpilih:</p>
                        <p class="text-3xl font-bold text-pink-600" id="selectedTotal">
                            Rp 0
                        </p>
                    </div>
                    <button type="submit"
                            id="checkoutBtn"
                            disabled
                            class="bg-gray-400 text-white px-8 py-3 rounded-lg cursor-not-allowed font-semibold border border-gray-500 transition"
                            data-enabled-class="bg-pink-600 hover:bg-pink-700 border-pink-700 cursor-pointer"
                            data-disabled-class="bg-gray-400 cursor-not-allowed border-gray-500">
                        <i class="fas fa-credit-card mr-2"></i>Checkout
                    </button>
                </div>
            </form>
        </div>
    </div>
    @else

    <div class="bg-white rounded-xl border border-pink-200 p-12 text-center">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-2xl text-gray-500 font-medium mb-4">Keranjang Belanja Kosong</h3>
        <p class="text-gray-400 mb-8">Yuk, tambahkan produk favorit Anda ke keranjang!</p>
        <a href="{{ route('products.index') }}" class="bg-pink-600 text-white px-8 py-3 rounded-lg hover:bg-pink-700 transition font-semibold text-lg border border-pink-700">
            <i class="fas fa-store mr-3"></i>Mulai Belanja
        </a>
    </div>
    @endif
</div>

<style>
    body {
        background-color: #fdf2f8;
    }
    
    .keranjang-item {
        transition: all 0.3s ease;
    }
    
    .keranjang-item:has(.item-checkbox:checked) {
        background-color: #fce4ec;
        border-color: #ec407a;
        box-shadow: 0 0 0 3px rgba(236, 64, 122, 0.1);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const checkoutForm = document.getElementById('checkoutForm');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const selectedItemsContainer = document.getElementById('selectedItemsContainer');
    const selectedTotal = document.getElementById('selectedTotal');
    const selectedCount = document.getElementById('selectedCount');
    const selectionProgress = document.getElementById('selectionProgress');
    const totalItems = itemCheckboxes.length;

    function updateCheckout() {
        selectedItemsContainer.innerHTML = '';
        let total = 0;
        let count = 0;

        itemCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const itemId = checkbox.dataset.itemId;
                const itemPrice = parseFloat(
                    checkbox.closest('.keranjang-item').dataset.itemPrice
                );

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selected_items[]';
                input.value = itemId;
                selectedItemsContainer.appendChild(input);
                
                total += itemPrice;
                count++;
            }
        });

        selectedCount.textContent = count;
        selectedTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');

        const progress = totalItems > 0 ? (count / totalItems) * 100 : 0;
        selectionProgress.style.width = progress + '%';

        if (count > 0) {
            checkoutBtn.disabled = false;
            checkoutBtn.classList.remove('bg-gray-400', 'border-gray-500', 'cursor-not-allowed');
            checkoutBtn.classList.add('bg-pink-600', 'hover:bg-pink-700', 'border-pink-700', 'cursor-pointer');
        } else {
            checkoutBtn.disabled = true;
            checkoutBtn.classList.add('bg-gray-400', 'border-gray-500', 'cursor-not-allowed');
            checkoutBtn.classList.remove('bg-pink-600', 'hover:bg-pink-700', 'border-pink-700', 'cursor-pointer');
        }

        const allChecked = totalItems > 0 && Array.from(itemCheckboxes).every(cb => cb.checked);
        selectAllCheckbox.checked = allChecked;
    }

    selectAllCheckbox.addEventListener('change', function() {
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateCheckout();
    });

    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateCheckout);
    });

    checkoutForm.addEventListener('submit', function(e) {
        const checkedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
        
        if (checkedItems.length === 0) {
            e.preventDefault();
            alert('Silakan pilih minimal 1 item untuk checkout');
            return false;
        }
    });
});
</script>
@endsection