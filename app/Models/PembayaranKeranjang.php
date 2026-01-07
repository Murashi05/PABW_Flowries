<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranKeranjang extends Model
{
    protected $table = 'pembayaran_keranjangs';

    protected $fillable = [
        'pembayaran_id',
        'produk_id',
        'quantity',
        'subtotal',
        'warna',
        'jenis_kertas',
        'ukuran',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }

    public function produk()
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }
}