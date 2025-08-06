<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcnSales extends Model
{
    use HasFactory;

    protected $fillable = [
        'upcn_id',
        'tanggal',
        'kode_produk',
        'nama_produk',
        'no_faktur',
        'unit',
        'harga_khusus',
        'total_sales',
        'cn_per_unit',
        'total_cn',
        'tanggal_lunas',
        'status_approval',
    ];
}
