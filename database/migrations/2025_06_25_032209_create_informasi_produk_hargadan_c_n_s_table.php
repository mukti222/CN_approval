<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('informasi_produk_harga_dan_cn', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ucn_id');
            $table->string('lob')->nullable();
            $table->string('kode_produk')->nullable();
            $table->string('nama_produk')->nullable();
            $table->string('het')->nullable();
            $table->string('harga_khusus')->nullable();
            $table->string('cn')->nullable();
            $table->decimal('het_vs_hk', 20, 2)->nullable();
            $table->decimal('het_vs_harga_akhir', 20, 2)->nullable();
            $table->string('harga_akhir')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informasi_produk_harga_dan_cn');
    }
};
