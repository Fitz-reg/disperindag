<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sejarah_singkat extends Model
{
    use HasFactory;
    protected $table ='sejarah_singkat';
    protected $fillable =['body'];
}
