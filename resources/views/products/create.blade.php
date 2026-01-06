@extends('layouts.app')

@section('content')
  <div class="flex-1 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-2xl p-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Produk Baru</h2>

      <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Nama Produk</label>
          <input type="text" name="nama_buket" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Deskripsi</label>
          <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none"></textarea>
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Harga (Rp)</label>
          <input type="number" name="harga" required min="0" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Stok</label>
          <input type="number" name="stok" required min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 mb-1">Kategori</label>
          <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            <option value="buket">Buket</option>
            <option value="bloom box">Bloom Box</option>
            <option value="vase">Vase</option>
          </select>
        </div>

        <div class="mb-6">
          <label class="block text-gray-700 mb-1">Gambar Produk</label>
          <input type="file" name="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
          <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, atau GIF (Max: 2MB)</p>
        </div>

        <div class="flex justify-between">
          <a href="{{ route('admin.products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
          <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg">Simpan Produk</button>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
