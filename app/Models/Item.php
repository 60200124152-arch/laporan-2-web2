<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Pastikan namespace ini benar
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory; // Memanggil trait HasFactory (bukan Factory)

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'stock'
    ];

    // Relasi ke tabel Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}