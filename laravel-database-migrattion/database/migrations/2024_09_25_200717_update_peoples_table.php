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
        Schema::table('peoples', function (Blueprint $table) {
            // ye comand rename karne k liye istemaal hoti he lekin is k liye zaroori he k apka mariaDB version 10.4.32 se ziada ho

            // $table->renameColumn('city','cities');

            // ye command column ko drop karne k liye use hoti h
            $table->dropColumn('city');

            // ye command column ko change karne k liye hoti h
            $table->string('city',20)->default('No City')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peoples', function (Blueprint $table) {
            //
        });
    }
};
