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
        Schema::create('budgetrayon', function (Blueprint $table) {
            $table->id();
            $table->string('cabang');
            $table->string('rayon');
            $table->string('lob');
            $table->dateTime('period');
            $table->integer('budget');
            $table->timestamps();
        });
    }

// hasil di databse : 
// akan ada HANYA 5 jenis LOB yaitu ANAKONDA, BANTENG, CENDRAWASIH, RAJAWALI, SERIGALA
// dalam 1 LOB, terdapat 12 data karena ada 12 period
//     cabang | rayon | lob        | period          | budget
// -------|-------|------------|------------------|--------
// CBG01  | RAY01 | ANAKONDA    | 2025-01-01 00:00  | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-02-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-03-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-04-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-05-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-06-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-07-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-08-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-09-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-10-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-11-01 00:00 | 99
// CBG01  | RAY01 | ANAKONDA    | 2025-12-01 00:00 | 99
// CBG01  | RAY01 | BANTENG     | 2025-01-01 00:00 | 43
// ..
// CBG01  | RAY01 | BANTENG    | 2025-12-01 00:00 | 54
// CBG01  | RAY01 | BANTENG    | 2025-01-01 00:00 | 43
// .. 
// CBG01  | RAY01 | BANTENG    | 2025-12-01 00:00 | 78
// DAN SETERUSNYA

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgetrayon');
    }
};
