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
        Schema::create('upcn_sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upcn_id');
            $table->date('tanggal')->nullable();
            $table->string('kode_produk', 50)->nullable();
            $table->string('nama_produk', 100)->nullable();
            $table->string('no_faktur', 50)->nullable();
            $table->integer('unit')->nullable();
            $table->decimal('harga_khusus', 15, 2)->nullable();
            $table->decimal('total_sales', 15, 2)->nullable();
            $table->decimal('cn_per_unit', 15, 2)->nullable();
            $table->decimal('total_cn', 15, 2)->nullable();
            $table->date('tanggal_lunas')->nullable();
            $table->string('status_approval')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upcn_sales');
    }
};
