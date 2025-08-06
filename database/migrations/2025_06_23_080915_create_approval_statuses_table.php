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
        Schema::create('approval_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('upcn_id'); // Foreign key untuk UPCN
            $table->integer('approval_level')->default(1); // Level approval saat ini
            $table->enum('RAM_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('AS_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('AE_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('AR_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('SSO_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('MS_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('SM_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('PE_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('FAM_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('CGM_approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_statuses');
    }
};
