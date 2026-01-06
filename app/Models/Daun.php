<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daun extends Model
{
    use HasFactory;

    protected $table = 'daun';
    protected $fillable = ['nama_daun', 'deskripsi', 'harga', 'gambar'];
}
