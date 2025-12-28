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
        Schema::create('peoples', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peoples');
    }
};
// agr ap chate ho k apne jo file sab se last me migrate ki he wo migrate na ho to ye command use karo

// php artisan:rollback//

// agr ap chate ho k apki jo sab file he wo migrate na ho to ye command use karo

// php artisan:reset//

// agr ap chate ho k apki jo sab file he wo fresh hojaye to ye command use karo

// php artisan:fresh//
// php artisan:refresh//
