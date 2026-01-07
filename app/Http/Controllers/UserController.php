<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        // Tampilkan semua user
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create() { return view('users.form'); }

    public function store(Request $request) {
        // Admin User bisa membuat admin_produk atau pembeli baru
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin_produk,pembeli' // Admin User tidak bisa buat Admin User lain (opsional, untuk keamanan)
        ]);
        
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        
        return redirect()->route('admin.users.index')->with('success', 'User baru berhasil ditambahkan.');
    }

    public function edit(User $user) { return view('users.form', compact('user')); }

    public function update(Request $request, User $user) {
        // Proteksi: Jangan biarkan role admin_user diubah menjadi yang lain sembarangan
        if ($user->role === 'admin_user' && $request->role !== 'admin_user') {
             return back()->with('error', 'Role User Utama tidak boleh diubah.');
        }

        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required',
            'password' => 'nullable|min:6'
        ]);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'Data user diperbarui.');
    }

    public function destroy(User $user) {
        // Proteksi Keras: Admin User tidak boleh dihapus
        if ($user->role === 'admin_user') {
            return back()->with('error', 'FATAL: User Utama (Admin User) tidak boleh dihapus!');
        }

        // Proteksi: Tidak bisa hapus diri sendiri
        if (auth()->user()->id == $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}