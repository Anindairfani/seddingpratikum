<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perpustakaan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_perpustakaan',
        'alamat',
        'kota',
    ];

    public function bukus()
    {
        return $this->hasMany(Buku::class);
    }
}
