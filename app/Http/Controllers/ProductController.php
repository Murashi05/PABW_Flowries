<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Ulasan;

class ProductController extends Controller
{
    // Helper untuk cek akses admin Product
    private function checkProductAdmin() {
        if (Auth::user()->role !== 'admin_produk') {
            abort(403, 'Akses Ditolak. Hanya Admin Produk yang boleh mengubah data ini.');
        }
    }


    public function create() {
        $this->checkProductAdmin();
        return view('products.form');
    }

    public function store(Request $request) {
        $this->checkProductAdmin();
        $data = $request->validate([
            'nama_buket' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads', $filename, 'public');
            $data['gambar'] = '/storage/' . $path;
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dibuat.');
    }

    public function edit(Product $product) {
        $this->checkProductAdmin();
        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product) {
        $this->checkProductAdmin();
        $data = $request->validate([
            'nama_buket' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($product->gambar) {
                $oldPath = str_replace('/storage/', '', $product->gambar);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads', $filename, 'public');
            $data['gambar'] = '/storage/' . $path;
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product) {
        $this->checkProductAdmin();
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }


    // READ - Menampilkan halaman home
    public function home()
    {
        // Ambil Product best seller (limit 4) dengan rating, diurutkan dari rating tertinggi
        $best_sellers = Product::select(
            'products.id',
            'products.nama_buket',
            'products.deskripsi',
            'products.harga',
            'products.kategori',
            'products.stok',
            'products.gambar',
            'products.created_at',
            'products.updated_at'
        )
            ->selectRaw('COALESCE(AVG(ulasan.rating), 0) as rating_avg')
            ->selectRaw('COALESCE(SUM(pembayaran_keranjangs.quantity), 0) as terjual_count')
            ->leftJoin('ulasan', 'products.id', '=', 'ulasan.produk_id')
            ->leftJoin('pembayaran_keranjangs', 'products.id', '=', 'pembayaran_keranjangs.produk_id')
            ->groupBy(
                'products.id',
                'products.nama_buket',
                'products.deskripsi',
                'products.harga',
                'products.kategori',
                'products.stok',
                'products.gambar',
                'products.created_at',
                'products.updated_at'
            )
            ->orderByDesc('rating_avg')
            ->limit(4)
            ->get();
        
        // Map product fields to view-friendly keys expected by the blade templates
        $products = $best_sellers->map(function ($p) {
            return (object) [
                'id' => $p->id,
                'name' => $p->nama_buket,
                'description' => $p->deskripsi,
                'price' => $p->harga,
                'kategori' => $p->kategori,
                'stok' => $p->stok,
                'gambar' => $p->gambar,
            ];
        });

        return view('home', compact('best_sellers', 'products'));
    }

    // READ - Menampilkan semua Product untuk Admin
    public function index()
    {
        $this->checkProductAdmin();
        $produk_list = Product::all();
        $kategori_list = Product::select('kategori')->distinct()->get();
        
        // Stats untuk admin products
        $totalProduk = Product::count();
        $totalPesanan = \App\Models\PesananKatalog::count();
        $totalStok = Product::sum('stok');

        return view('admin.products.index', compact('produk_list', 'kategori_list', 'totalProduk', 'totalPesanan', 'totalStok'));
    }

    // READ - Menampilkan semua Product untuk Pembeli (Katalog)
    public function katalog()
    {
        $produk_list = Product::all();
        $kategori_list = Product::select('kategori')->distinct()->get();

        return view('products.index', compact('produk_list', 'kategori_list'));
    }

    // READ - Menampilkan detail Product
    public function show($id)
    {
        $product = Product::findOrFail($id);

        // Ambil ulasan untuk produk
        $ulasan_list = Ulasan::with('user')
            ->where('produk_id', $id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $rating_avg = $ulasan_list->avg('rating');
        $total_ulasan = Ulasan::where('produk_id', $id)->count();

        // Produk terkait
        $produk_terkait = Product::where('kategori', $product->kategori)
            ->where('id', '!=', $id)
            ->take(4)
            ->get();

        $produk = $product;
        return view('products.show', compact(
            'produk', 
            'ulasan_list', 
            'rating_avg', 
            'total_ulasan',
            'produk_terkait'
        ));
    }

    // READ - Filter by kategori
    public function byKategori($kategori)
    {
        $produk_list = Product::where('kategori', $kategori)->get();
        $kategori_list = Product::select('kategori')->distinct()->get();

        return view('products.index', compact('produk_list', 'kategori_list'));
    }
}