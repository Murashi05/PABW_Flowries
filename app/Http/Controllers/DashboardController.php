<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // --- DASHBOARD ADMIN ---
    public function index()
    {
        // Mengambil data statistik untuk Admin
        $totalProduk = Product::count();
        $totalPesanan = Pembayaran::count();
        $totalUser = User::where('role', 'pembeli')->count();
        
        // Menghitung pendapatan dari pesanan yang selesai
        $pendapatan = Pembayaran::where('status', 'Pesanan Selesai')->sum('total_pembayaran');

        // Mengambil 5 Pembayaran terbaru
        $recentOrders = Pembayaran::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk', 
            'totalPesanan', 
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