@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Kelola Bunga</h1>
        <a href="{{ route('bunga.create') }}" class="bg-pink-500 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded">
            + Tambah Bunga
        </a>
    </div>

    @if (session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-pink-200">
                    <th class="border px-6 py-3 text-left text-sm font-bold text-gray-800">No</th>
                    <th class="border px-6 py-3 text-left text-sm font-bold text-gray-800">Gambar</th> <!-- Kolom Baru -->
                    <th class="border px-6 py-3 text-left text-sm font-bold text-gray-800">Nama Bunga</th>
                    <th class="border px-6 py-3 text-left text-sm font-bold text-gray-800">Deskripsi</th>
                    <th class="border px-6 py-3 text-left text-sm font-bold text-gray-800">Harga</th>
                    <th class="border px-6 py-3 text-center text-sm font-bold text-gray-800">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bunga as $b)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="border px-6 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>

                    <td class="border px-6 py-3">
                        @if($b->gambar)
                            <img src="/storage/{{ $b->gambar }}" 
                                 alt="{{ $b->nama_bunga }}" 
                                 class="h-16 w-16 object-cover rounded-lg">
                        @else
                            <div class="h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-500">
                                Tidak ada gambar
                            </div>
                        @endif
                    </td>

                    <td class="border px-6 py-3 text-sm text-gray-700">{{ $b->nama_bunga }}</td>
                    <td class="border px-6 py-3 text-sm text-gray-700">{{ $b->deskripsi ?? '-' }}</td>
                    <td class="border px-6 py-3 text-sm text-gray-700">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>

                    <td class="border px-6 py-3 text-center text-sm">
                        <a href="{{ route('bunga.edit', $b->id) }}" 
                           class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded mr-2">
                            Edit
                        </a>

                        <form action="{{ route('bunga.destroy', $b->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-pink-500 hover:bg-pink-700 text-white font-bold py-1 px-3 rounded"
                                    onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-6 py-3 text-center text-gray-500">Tidak ada data bunga</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
