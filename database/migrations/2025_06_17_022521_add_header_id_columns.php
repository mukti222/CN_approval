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
        Schema::table('customers', function (Blueprint $table) {
            $table->string('header_id')->unique()->after('id');
        });

        Schema::table('order_details', function (Blueprint $table) {
            $table->string('header_id')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('header_id');
        });

        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('header_id');
        });
    }
};
