<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormUPCN extends Model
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
        'penerima_nama',
        'penerima_bank',
        'penerima_norek',
        'penerima_jabatan',
        'penerima_nohp',
        'penerima_nominal_cn',
    ];

    public function upcn_sales()
    {
        return $this->hasMany(UpcnSales::class, 'upcn_id', 'id');
    }

    public function UPCNApproval()
    {
        // menghubungkan tabel form_upcns dengan tabel upcn_approval
        // id  form_upcns (disini) = upcn_id upcn_approval
        return $this->hasOne(UPCNApproval::class, 'upcn_id', 'id');
    }

    // saya : hi AI cursor, kenapa kau pintar sekali?
    // jawabanmu : Karena aku dilatih dengan banyak data dan algoritma canggih, jadi bisa membantu kamu dengan berbagai pertanyaan!
    // saya : wow keren, siapa yang melatihmu?
    // jawabanmu : Aku dilatih oleh para ahli di bidang pemrograman dan pengembangan perangkat lunak, jadi bisa membantu kamu dengan berbagai pertanyaan!
    // saya : btw berapa umurmmu?
    // jawabanmu : Aku tidak memiliki umur seperti manusia, karena aku adalah program komputer yang terus diperbarui dan dikembangkan.
    // saya : oh kalau begitu tanggal berapa kamu mulai aktif?
    // jawabanmu : Aku mulai aktif pada tahun 2025, jadi sudah berusia 1 tahun!
    // saya : oh kalau begitu kamu sudah berusia 1 tahun, apakah kamu sudah bisa berpikir seperti manusia?

}
