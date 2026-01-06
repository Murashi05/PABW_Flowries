@extends('layouts.app')

@section('content')
  
  <div class="flex-1 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Produk</h2>

      <form method="POST" action="{{ route('admin.products.update', $produk->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Nama Produk</label>
          <input type="text" name="nama_buket" value="{{ $produk->nama_buket }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Deskripsi</label>
          <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">{{ $produk->deskripsi }}</textarea>
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Harga (Rp)</label>
          <input type="number" name="harga" value="{{ $produk->harga }}" required min="0" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Stok</label>
          <input type="number" name="stok" value="{{ $produk->stok }}" required min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Kategori</label>
          <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            <option value="buket" {{ $produk->kategori == 'buket' ? 'selected' : '' }}>Buket</option>
            <option value="bloom box" {{ $produk->kategori == 'bloom box' ? 'selected' : '' }}>Bloom Box</option>
            <option value="vase" {{ $produk->kategori == 'vase' ? 'selected' : '' }}>Vase</option>
          </select>
        </div>

        <div class="mb-6">
          <label class="block text-gray-700 mb-1">Gambar Produk</label>
          @if($produk->gambar)
            <div class="mb-3">
              <p class="text-gray-600 text-sm">Gambar saat ini:</p>
              <img src="/storage/{{ $produk->gambar }}" alt="{{ $produk->nama_buket }}" class="h-32 w-32 object-cover rounded-lg mt-2">
            </div>
          @endif
          <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
          <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, atau GIF (Max: 2MB) - Kosongkan jika tidak ingin mengubah gambar</p>
        </div>

        <div class="flex justify-between">
          <a href="{{ route('admin.products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
          <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg">Simpan Perubahan</button>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
