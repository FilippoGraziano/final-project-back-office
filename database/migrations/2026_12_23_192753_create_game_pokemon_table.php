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

        Schema::create('game_pokemon', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('pokemon_id');
            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->unsignedInteger('game_id');
            $table->foreign('game_id')->references('id')->on('games');
            $table->unsignedSmallInteger('pokemon_n_regional');
            $table->string('pokedex_zone', 50)->nullable();
            $table->unique(['pokemon_id', 'game_id', 'pokedex_zone']);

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
        Schema::dropIfExists('game_pokemon');
        Schema::enableForeignKeyConstraints();
    }
};
