<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_voucher',
        'tipe',
        'nilai',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'nilai' => 'decimal:2',
    ];
}
