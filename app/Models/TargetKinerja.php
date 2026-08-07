<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetKinerja extends Model
{
    use HasFactory;
    protected $table ='realisasi_kinerja';
    protected $fillable =['tahun','bulan','target','realisasi'];
}
