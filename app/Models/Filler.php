<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filler extends Model
{
    use HasFactory;

    protected $table = 'filler';
    protected $fillable = ['nama_filler', 'deskripsi', 'harga', 'gambar'];
}
