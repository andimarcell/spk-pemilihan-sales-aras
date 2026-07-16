<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulan',
        'tahun',
        'nama_sales',
        'nilai_totalpenjualan',
        'nilai_absensi',
        'nilai_pengetahuanproduk',
        'nilai_kedisiplinan'
    ];
}
