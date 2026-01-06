@extends('layouts.app')
@section('title', (isset($user) ? 'Edit' : 'Tambah') . ' Pengguna')

@section('content')
    <div class="max-w-2xl mx-auto animate-fade-in-down">
        <!-- Breadcrumb / Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ isset($user) ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}</h1>
                <p class="text-sm text-gray-500 mt-1">Lengkapi form di bawah ini.</p>
            </div>
            <a href="{{ route('users.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900 flex items-center gap-1 transition-colors">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}" method="POST" class="space-y-6">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif
                    
                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="Masukkan nama lengkap">
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="email@contoh.com">
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role Akses</label>
                        @if(isset($user) && $user->role === 'admin_user')
                            <div class="w-full px-4 py-3 bg-blue-50 border border-blue-100 rounded-xl text-blue-800 font-medium flex items-center gap-2">
                                <i class="fas fa-shield-alt"></i> Admin User (Super Admin) - Tidak dapat diubah
                            </div>
                            <input type="hidden" name="role" value="admin_user">
                        @else
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-id-badge text-gray-400"></i>
                                </div>
                                <select id="role" name="role" required class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white appearance-none">
                                    <option value="admin_produk" {{ (old('role', $user->role ?? '')) == 'admin_produk' ? 'selected' : '' }}>Admin Produk (Kelola Katalog)</option>
                                    <option value="pembeli" {{ (old('role', $user->role ?? '')) == 'pembeli' ? 'selected' : '' }}>Pembeli (User Biasa)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Password -->
                    <div class="pt-4 border-t border-gray-100">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password {{ isset($user) ? '(Opsional)' : '' }}</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }} 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="••••••••">
                        </div>
                        @if(isset($user))
                            <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah password.
                            </p>
                        @endif
                    </div>
                    
                    <div class="pt-6">
                        <button type="submit" class="w-full h-12 flex items-center justify-center gap-2 bg-gray-900 hover:bg-flowries-pink text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 active:scale-95">
                            {{ isset($user) ? 'Simpan Perubahan' : 'Buat User Baru' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection