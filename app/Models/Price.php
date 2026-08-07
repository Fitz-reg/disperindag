<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    use HasFactory;
    protected $fillable =[
        'market_id',
        'product_id',
        'harga',
        'harga_sebelumnya',
        'tanggal',
        'deskripsi',
    ];
}
