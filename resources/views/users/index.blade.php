@extends('layouts.admin')
@section('title', 'Kelola Pengguna')

@section('content')
    <div class="max-w-6xl mx-auto px-6">
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Kelola Pengguna</h1>
                    <p class="text-gray-600 mt-2">Manajemen akses sistem Flowries</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="bg-flowries-pink hover:bg-pink-600 text-white px-6 py-2 rounded-lg shadow hover:shadow-lg transition duration-300 flex items-center whitespace-nowrap">
                    <i class="fas fa-plus mr-2"></i>Tambah Pengguna
                </a>
            </div>

            @if($users->count() > 0)
                <div class="grid grid-cols-1 gap-6">
                @foreach($users as $user)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition duration-300 p-6">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-flowries-pink to-pink-600 flex items-center justify-center text-white font-bold text-lg shadow">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
                                        <p class="text-gray-600 text-sm">{{ $user->email }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <p class="text-gray-600 text-sm">Role</p>
                                        @php
                                            $roleInfo = [
                                                'admin_user' => ['label' => 'Admin User', 'color' => 'blue', 'icon' => 'fa-shield-alt'],
                                                'admin_produk' => ['label' => 'Admin Produk', 'color' => 'purple', 'icon' => 'fa-box'],
                                                'pembeli' => ['label' => 'Pembeli', 'color' => 'green', 'icon' => 'fa-shopping-cart']
                                            ];
                                            $info = $roleInfo[$user->role] ?? ['label' => $user->role, 'color' => 'gray', 'icon' => 'fa-user'];
                                        @endphp
                                        <div class="mt-1 inline-flex items-center gap-2">
                                            <i class="fas {{ $info['icon'] }} text-{{ $info['color'] }}-500"></i>
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold bg-{{ $info['color'] }}-100 text-{{ $info['color'] }}-800">
                                                {{ $info['label'] }}
                                            </span>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-gray-600 text-sm">Telepon</p>
                                        <p class="font-semibold text-gray-900">{{ $user->phone ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-600 text-sm">Bergabung Sejak</p>
                                        <p class="font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-2 ml-4">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                </a>
                                {{-- Proteksi: Jangan biarkan hapus diri sendiri --}}
                                @if(Auth::id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
                                        <i class="fas fa-trash mr-2"></i>Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <i class="fas fa-users text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-600 text-lg mb-6">Belum ada pengguna yang terdaftar</p>
                    <a href="{{ route('admin.users.create') }}" class="bg-flowries-pink hover:bg-pink-600 text-white px-6 py-2 rounded-lg inline-flex items-center transition duration-300">
                        <i class="fas fa-plus mr-2"></i>Tambah Pengguna Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection