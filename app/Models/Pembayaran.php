<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'user_id',
        'nama_pengguna',
        'nomor_hp',
        'alamat',
        'metode_pembayaran',
        'total_pembayaran',
        'status',
        'bukti_pembayaran',
        'produk_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    public function pembayaranItems()
    {
        return $this->hasMany(PembayaranKeranjang::class);
    }

    public function getKeranjangsItems()
    {
        // Ambil item pembayaran dengan detail produk
        return $this->pembayaranItems()->with('produk')->get();
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'pembayaran_id');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'selesai' => 'green',
            'diproses' => 'blue',
            'dibatalkan' => 'red',
            default => 'yellow'
        };
    }
}