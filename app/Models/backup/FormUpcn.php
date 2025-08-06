<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormUpcn extends Model
{
    use HasFactory;

    protected $table = 'form_upcns';

    protected $fillable = [
        'tanggal_dibuat',
        'sektor',
        'nomeroutlet',
        'namaoutlet',
        'alamat',
        'kota',
        'telp',
        'cabang',
        'namaas',
        'namaae',
        'rencanatransfer',
    ];
}
