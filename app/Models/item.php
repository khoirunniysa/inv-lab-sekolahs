<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'category_id',
        'kode_barang',
        'nama_barang',
        'stok',
        'kondisi',
        'deskripsi',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
