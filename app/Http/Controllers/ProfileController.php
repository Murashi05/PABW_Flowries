<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan ini
use Illuminate\Support\Facades\Hash; // Tambahkan ini

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna yang sedang login.
     */
    public function show()
    {
        // Ambil data user yang sedang login via Auth
        $user = Auth::user(); 
        return view('profile', ['user' => $user]);
    }

    /**
     * Memperbarui profil pengguna yang sedang login.
     */
    public function update(Request $request)
    {
        $user = Auth::user(); // Ambil instance user model

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6', // Validasi password
        ]);

        // Update data
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save; // Simpan ke database

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}