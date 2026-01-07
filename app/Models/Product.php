<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama_buket', 
        'deskripsi', 
        'harga',
        'kategori',
        'stok',
        'gambar',
        'terjual',
    ];

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class);
    }

    public function pembayaranKeranjangs()
    {
        return $this->hasMany(PembayaranKeranjang::class, 'produk_id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function getTotalUlasanAttribute()
    {
        return $this->ulasans()->count();
    }
}