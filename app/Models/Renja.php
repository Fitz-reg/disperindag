<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Renja extends Model
{
    use HasFactory;
    protected $table ='renja';
    protected $fillable =['text','dokumen','deskripsi'];
}
