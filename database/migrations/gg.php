<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upcn_id');
            $table->integer('approval_level')->nullable(); 
            $table->string('RAM_approval_status', 50)->nullable();
            $table->string('AS_approval_status', 50)->nullable();
            $table->string('AE_approval_status', 50)->nullable();
            $table->string('AR_approval_status', 50)->nullable();
            $table->string('SSO_approval_status', 50)->nullable();
            $table->string('MS_approval_status', 50)->nullable();
            $table->string('SM_approval_status', 50)->nullable();
            $table->string('PE_approval_status', 50)->nullable();
            $table->string('IJI_approval_status', 50)->nullable();
            $table->string('ESA_approval_status', 50)->nullable(); 
            $table->timestamps();
        });
    }
    public function down(): void

    {
        Schema::dropIfExists('approval_status');
    }
};
