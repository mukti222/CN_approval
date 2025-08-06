<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiProdukHargadanCN extends Model
{
    use HasFactory;

    protected $table = 'informasi_produk_harga_dan_cn';

    protected $fillable = [
        'ucn_id',
        'lob',
        'kode_produk',
        'nama_produk',
        'het',
        'harga_khusus',
        'cn',
        'het_vs_hk',
        'het_vs_harga_akhir',
        'harga_akhir',
        'keterangan',
    ];
}
