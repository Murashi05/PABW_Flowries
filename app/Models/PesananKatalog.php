<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class PesananKatalog extends Model
{
    use HasFactory;

    protected $table = 'pesanan_katalog';

    protected $fillable = [
        'produk_id',
        'nama_pelanggan',
        'nomor_telepon',
        'jumlah',
        'total',
        'bukti_pembayaran',
        'status'
    ];

    public function produk()
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }
}
