@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
    <div class="max-w-2xl mx-auto animate-fade-in-down">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header Profil -->
            <div class="bg-gradient-to-r from-flowries-pink to-flowries-purple px-8 py-8 text-white">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center text-2xl font-bold backdrop-blur-sm border-2 border-white/30">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                        <p class="text-white/80 text-sm">{{ $user->email }}</p>
                        <span class="inline-block mt-2 px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase tracking-wider backdrop-blur-sm border border-white/10">
                            {{ str_replace('_', ' ', $user->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white">
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white">
                        </div>
                    </div>

                    <!-- Password Baru -->
                    <div class="pt-4 border-t border-gray-100">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru <span class="text-gray-400 font-normal">(Opsional)</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="••••••••">
                        </div>
                        <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                            <i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah password.
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-4 flex gap-3 justify-end">
                        {{-- Tombol Batal --}}
                        <a href="{{ url()->previous() }}" class="w-full sm:w-auto h-12 px-6 flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl shadow-sm hover:shadow-md transition-all duration-300 active:scale-95 text-sm">
                            <i class="fas fa-times"></i> Batal
                        </a>

                        {{-- Tombol Simpan --}}
                        <button type="submit" class="w-full sm:w-auto h-12 px-6 flex items-center justify-center gap-2 bg-gray-900 hover:bg-flowries-pink text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 active:scale-95 text-sm">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection