<?php

// =============================  MIGRASI LAMA  ============================= //
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_upcns', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_dibuat')->nullable();
            $table->string('sektor')->nullable();
            $table->string('nomeroutlet')->nullable();
            $table->string('namaoutlet')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('telp')->nullable();
            $table->string('cabang')->nullable();
            $table->string('namaas')->nullable();
            $table->string('namaae')->nullable();
            $table->string('rencanatransfer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_upcns');
    }
};
// =============================  MIGRASI LAMA  ============================= //




// // =============================  MIGRASI BARU  ============================= //
// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::create('form_upcnss', function (Blueprint $table) {
//             $table->id();
//             $table->date('tanggal_dibuat')->nullable();
//             $table->string('sektor')->nullable();
//             $table->string('nomeroutlet')->nullable();
//             $table->string('namaoutlet')->nullable();
//             $table->string('alamat')->nullable();
//             $table->string('kota')->nullable();
//             $table->string('telp')->nullable();
//             $table->string('cabang')->nullable();
//             $table->string('namaas')->nullable();
//             $table->string('namaae')->nullable();
//             $table->string('rencanatransfer')->nullable();
//             $table->string('penerima_nama')->nullable();
//             $table->string('penerima_bank')->nullable();
//             $table->string('penerima_norek')->nullable();
//             $table->string('penerima_jabatan')->nullable();
//             $table->string('penerima_nohp')->nullable();
//             $table->string('penerima_nominal_cn')->nullable();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('form_upcnss');
//     }
// };

