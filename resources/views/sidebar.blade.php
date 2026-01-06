<div class="w-64 bg-pink-100 p-6">
    <h2 class="text-lg font-bold mb-4 text-pink-700">Menu</h2>
    <ul class="space-y-3">
        <li><a href="{{ route('dashboard') }}" class="block bg-pink-200 hover:bg-pink-300 rounded-lg p-2">Dashboard</a></li>
        <li><a href="{{ route('admin.products.index') }}" class="block bg-pink-200 hover:bg-pink-300 rounded-lg p-2">Kelola Produk Katalog</a></li>
        <li><a href="{{ route('pesanan.katalog') }}" class="block bg-pink-200 hover:bg-pink-300 rounded-lg p-2">Kelola Pesanan Katalog</a></li>
        <li><a href="{{ route('pesanan.custom') }}" class="block bg-pink-200 hover:bg-pink-300 rounded-lg p-2">Kelola Pesanan Custom</a></li>
        <li><a href="{{ route('laporan.index') }}" class="block bg-pink-200 hover:bg-pink-300 rounded-lg p-2">Laporan Penjualan</a></li>
        
        <li class="mt-4">
            <p class="text-sm font-bold text-pink-700 mb-2">Kelola Komponen Custom</p>
            <ul class="space-y-2 pl-2">
                <li><a href="{{ route('bunga.index') }}" class="block bg-pink-300 hover:bg-pink-400 rounded-lg p-2 text-sm">Bunga</a></li>
                <li><a href="{{ route('filler.index') }}" class="block bg-pink-300 hover:bg-pink-400 rounded-lg p-2 text-sm">Filler</a></li>
                <li><a href="{{ route('daun.index') }}" class="block bg-pink-300 hover:bg-pink-400 rounded-lg p-2 text-sm">Daun</a></li>
                <li><a href="{{ route('kertas.index') }}" class="block bg-pink-300 hover:bg-pink-400 rounded-lg p-2 text-sm">Kertas</a></li>
            </ul>
        </li>
    </ul>
</div>
