<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function showRegister() {
        return view('register');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect langsung berdasarkan role
            if (Auth::user()->role == 'pembeli') {
                return redirect()->route('products.index')->with('success', 'Login berhasil! Selamat datang kembali, ' . Auth::user()->name );
            }
            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang kembali, ' . Auth::user()->name );
        }

        return back()->withErrors(['loginError' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pembeli',
        ]);

        Auth::login($user);
        
        return redirect()->route('user.home')->with('success', 'Registrasi berhasil!');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}