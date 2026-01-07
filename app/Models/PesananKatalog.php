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

    public function user()
    {
        // Relasi dummy untuk kompatibilitas - sebenarnya menggunakan nama_pelanggan
        // Jika di masa depan ada user_id, relasi ini akan bekerja
        return $this->belongsTo(User::class, 'user_id');
    }
}
