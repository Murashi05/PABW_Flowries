@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Bunga</h1>

    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form action="{{ route('bunga.update', $bunga->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_bunga">
                    Nama Bunga *
                </label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500"
                    id="nama_bunga" type="text" name="nama_bunga" value="{{ $bunga->nama_bunga }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="deskripsi">
                    Deskripsi
                </label>
                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500"
                    id="deskripsi" name="deskripsi" rows="4">{{ $bunga->deskripsi }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="harga">
                    Harga *
                </label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500"
                    id="harga" type="number" name="harga" value="{{ $bunga->harga }}" required min="0">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-1">Gambar Bunga</label>

                @if($bunga->gambar)
                    <div class="mb-3">
                        <p class="text-gray-600 text-sm">Gambar saat ini:</p>
                        <img src="/storage/{{ $bunga->gambar }}" 
                            alt="{{ $bunga->nama_bunga }}" 
                            class="h-32 w-32 object-cover rounded-lg mt-2">
                    </div>
                @endif

                <input type="file" name="gambar" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 
                        focus:ring-2 focus:ring-pink-400 focus:outline-none">

                <p class="text-gray-500 text-sm mt-1">
                    Format: JPG, PNG, GIF — Max 2MB.  
                    Kosongkan jika tidak ingin mengubah gambar.
                </p>
            </div>

            <div class="flex gap-4">
                <button class="bg-pink-500 hover:bg-pink-700 text-white font-bold py-2 px-6 rounded"
                    type="submit">
                    Update
                </button>
                <a href="{{ route('bunga.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
