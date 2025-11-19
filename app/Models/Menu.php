<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nama_menu',
        'deskripsi',
        'harga',
        'kategori_id',
        'gambar',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }
}