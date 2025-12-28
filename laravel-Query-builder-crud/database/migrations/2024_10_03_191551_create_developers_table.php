<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDevelopersTable extends Migration
{
    public function up()
    {
        Schema::create('developers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('age');
            $table->string('city');

            $table->timestamps(); // Agar timestamps chahiye, agar nahi chahiye to is line ko remove karein
        });
    }

    public function down()
    {
        Schema::dropIfExists('developers');
    }
}
