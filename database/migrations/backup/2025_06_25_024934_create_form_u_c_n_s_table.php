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
        Schema::create('form_ucn', function (Blueprint $table) {
            $table->id();
            $table->string('no'); // nomor_usulan
            $table->date('tanggal_pengajuan')->nullable();
            $table->string('nama_pelanggan')->nullable();
            $table->string('periode_awal')->nullable(); // using string for month-year (YYYY-MM)
            $table->string('periode_akhir')->nullable(); // using string for month-year (YYYY-MM)
            $table->string('penerima_nama')->nullable();
            $table->string('penerima_jabatan')->nullable();
            $table->string('penerima_nohp')->nullable();
            $table->text('alasan_pemberian_cn')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_ucn');
    }
};
