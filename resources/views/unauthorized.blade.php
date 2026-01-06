@extends('layouts.app')
@section('title', 'Akses Ditolak')

@section('content')
<div class="min-h-[60vh] flex flex-col items-center justify-center text-center">
    <div class="max-w-md w-full bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-lg border border-gray-100">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
        </div>

        <h1 class="text-4xl font-extrabold text-gray-800 mb-2">403</h1>
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Akses Ditolak</h2>
        <p class="text-gray-500 mb-8">
            Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
            Silakan kembali ke halaman yang sesuai dengan hak akses Anda.
        </p>

        @php
            $homeRoute = 'home';
            if (auth()->check() && in_array(auth()->user()->role, ['admin_user', 'admin_product'])) {
                $homeRoute = 'admin.dashboard';
            }
        @endphp

        <a href="{{ route($homeRoute) }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-900 text-white font-medium rounded-lg hover:bg-flowries-pink transition-colors duration-200">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Halaman Utama
        </a>
    </div>
</div>
@endsection