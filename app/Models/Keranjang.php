<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Keranjang extends Model
{
    use HasFactory;

    protected $fillable = ['produk_id', 'user_id', 'quantity', 'subtotal'];

    public function produk()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->produk) {
                $model->subtotal = $model->quantity * $model->produk->harga;
            }
        });
    }
}