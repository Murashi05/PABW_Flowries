<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;       // Pastikan Model Product ada
use App\Models\PesananKatalog;       // Pastikan Model PesananKatalog ada
use App\Models\User;          // Pastikan Model User ada
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // --- DASHBOARD ADMIN ---
    public function index()
    {
        // Mengambil data statistik untuk Admin
        $totalProduk = Product::count();
        $totalPesananKatalog = PesananKatalog::count();
        $totalUser = User::where('role', 'pembeli')->count();
        
        // Menghitung pendapatan (asumsi ada kolom 'total_harga' dan status 'selesai')
        // Sesuaikan 'total_harga' dengan nama kolom di tabel PesananKatalog Anda (misal: 'grand_total' atau 'jumlah')
        $pendapatan = PesananKatalog::where('status', 'selesai')->sum('total_harga'); 

        // Mengambil 5 PesananKatalog terbaru
        $recentOrders = PesananKatalog::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk', 
            'totalPesananKatalog', 
            'totalUser', 
            'pendapatan', 
            'recentOrders'
        ));
    }

    // --- DASHBOARD USER (PEMBELI) ---
    public function userDashboard()
    {
        $user = Auth::user();
        
        // Ambil PesananKatalog milik user yang sedang login
        $myOrders = PesananKatalog::where('user_id', $user->id)
                           ->latest()
                           ->take(5)
                           ->get();

        return view('user.dashboard', compact('myOrders'));
    }
}