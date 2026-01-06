<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananCustom extends Model
{
    use HasFactory;

    protected $table = 'pesanan_custom';

    protected $fillable = [
        'nama_pelanggan',
        'nomor_telepon',
        'ukuran_buket',
        'bunga',
        'filler',
        'daun',
        'kertas',
        'kartu_ucapan',
        'harga',
        'bukti_pembayaran',
        'status'
    ];
}
