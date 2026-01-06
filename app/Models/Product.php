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
        return $this->hasMany(PembayaranKeranjang::class);
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function getTerjualAttribute()
    {
        return $this->pembayaranKeranjangs()->sum('quantity') ?: 0;
    }

    public function getTotalUlasanAttribute()
    {
        return $this->ulasans()->count();
    }
}