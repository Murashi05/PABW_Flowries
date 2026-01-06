@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-2xl border border-gray-100 relative overflow-hidden">
        
        <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-pink-100 blur-xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 -ml-4 -mb-4 w-32 h-32 rounded-full bg-purple-100 blur-xl opacity-50"></div>

        <div class="text-center relative z-10">
            <h2 class="text-3xl font-extrabold text-gray-900">Create Account</h2>
            <p class="mt-2 text-sm text-gray-500 font-medium">Join Flowries today</p>
        </div>

        <form class="mt-8 space-y-6 relative z-10" action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-user"></i></div>
                        <input name="name" type="text" required class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="Your Name">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-envelope"></i></div>
                        <input name="email" type="email" required class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="email@example.com">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-lock"></i></div>
                        <input name="password" type="password" required class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="••••••••">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fas fa-check-circle"></i></div>
                        <input name="password_confirmation" type="password" required class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-flowries-pink focus:border-transparent transition bg-gray-50 focus:bg-white" placeholder="Repeat Password">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full h-12 flex items-center justify-center gap-2 bg-gray-900 hover:bg-flowries-pink text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 active:scale-95">
                Register
            </button>
        </form>

        <div class="text-center mt-6 relative z-10">
            <p class="text-sm text-gray-600">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-bold text-flowries-pink hover:underline">Login here</a>
            </p>
        </div>
    </div>
</div>
@endsection