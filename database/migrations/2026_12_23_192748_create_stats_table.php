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
        Schema::disableForeignKeyConstraints();

        Schema::create('stats', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pokemon_id')->unique();
            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->unsignedSmallInteger('tot_stats')->index();
            $table->unsignedSmallInteger('hp');
            $table->unsignedSmallInteger('attack');
            $table->unsignedSmallInteger('defense');
            $table->unsignedSmallInteger('sp_attack');
            $table->unsignedSmallInteger('sp_defense');
            $table->unsignedSmallInteger('speed');

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('stats');
        Schema::enableForeignKeyConstraints();
    }
};
