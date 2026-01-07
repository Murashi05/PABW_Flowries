@extends('layouts.admin')
@section('title', (isset($user) ? 'Edit' : 'Tambah') . ' Pengguna')

@section('content')
    <div class="min-h-screen flex items-center justify-center py-12 px-6">
        <div class="max-w-2xl w-full bg-white rounded-lg shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                {{ isset($user) ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}
            </h1>
            <p class="text-gray-600 mb-8">
                {{ isset($user) ? 'Perbarui informasi pengguna' : 'Buat akun pengguna baru untuk sistem' }}
            </p>

            <form action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
                @csrf
                @if(isset($user)) @method('PUT') @endif

                <!-- Nama -->
                <div class="mb-6">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('name') border-red-500 @enderror" 
                        placeholder="Masukkan nama lengkap" required>
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('email') border-red-500 @enderror" 
                        placeholder="email@contoh.com" required>
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Telepon -->
                <div class="mb-6">
                    <label for="phone" class="block text-gray-700 font-semibold mb-2">Nomor Telepon</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('phone') border-red-500 @enderror" 
                        placeholder="0812345678">
                    @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Role Selection -->
                <div class="mb-6">
                    <label for="role" class="block text-gray-700 font-semibold mb-2">Role Akses</label>
                    @if(isset($user) && $user->role === 'admin_user')
                        <div class="w-full px-4 py-3 bg-blue-100 border-l-4 border-blue-500 text-blue-800 font-semibold rounded flex items-center gap-2">
                            <i class="fas fa-shield-alt"></i> Admin User (Super Admin) - Tidak dapat diubah
                        </div>
                        <input type="hidden" name="role" value="admin_user">
                    @else
                        <select id="role" name="role" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('role') border-red-500 @enderror">
                            <option value="">-- Pilih Role --</option>
                            <option value="admin_produk" {{ (old('role', $user->role ?? '')) == 'admin_produk' ? 'selected' : '' }}>
                                <i class="fas fa-box"></i> Admin Produk (Kelola Katalog)
                            </option>
                            <option value="pembeli" {{ (old('role', $user->role ?? '')) == 'pembeli' ? 'selected' : '' }}>
                                <i class="fas fa-shopping-cart"></i> Pembeli (User Biasa)
                            </option>
                        </select>
                        @error('role') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    @endif
                </div>

                <!-- Password -->
                <div class="mb-8 pt-6 border-t border-gray-200">
                    <label for="password" class="block text-gray-700 font-semibold mb-2">
                        Password {{ isset($user) ? '(Opsional - Biarkan kosong jika tidak ingin mengubah)' : '' }}
                    </label>
                    <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }} 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-flowries-pink @error('password') border-red-500 @enderror" 
                        placeholder="••••••••">
                    @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-flowries-pink hover:bg-pink-600 text-white font-semibold py-3 rounded-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i>{{ isset($user) ? 'Simpan Perubahan' : 'Buat User Baru' }}
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition duration-300 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection