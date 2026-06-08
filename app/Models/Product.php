<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'produk_id');
    }
}
