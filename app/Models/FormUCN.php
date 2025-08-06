<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormUCN extends Model
{
    use HasFactory;
    protected $table = 'form_ucn';
    protected $fillable = [
        // id (autogenerate database)
        'no',
        'tanggal_pengajuan',
        'nama_pelanggan',
        'periode_awal',
        'periode_akhir',
        'penerima_nama',
        'penerima_jabatan',
        'penerima_nohp',
        'alasan_pemberian_cn',
    ];
    public function informasiprodukhargadancn(){return $this->hasMany(InformasiProdukHargadanCN::class, 'ucn_id', 'id');}
    public function UCNApproval(){return $this->hasOne(UCNApproval::class, 'ucn_id', 'id');}}