<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'nama_produk',
        'kategori_id',
        'harga',
        'stok',
    ];

    
    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'product_id');
    }
}
