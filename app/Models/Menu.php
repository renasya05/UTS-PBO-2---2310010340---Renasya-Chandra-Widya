<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'nama_menu',
        'category_id',
        'harga',
        'deskripsi',
        'gambar'
    ];

 public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}

}
