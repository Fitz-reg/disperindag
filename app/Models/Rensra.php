<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rensra extends Model
{
    use HasFactory;
    protected $table ='rensra';
    protected $fillable =['text','dokumen','deskripsi'];
}
