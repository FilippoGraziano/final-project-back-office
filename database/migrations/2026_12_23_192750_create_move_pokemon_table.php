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

        Schema::create('move_pokemon', function (Blueprint $table) {
            $table->increments('id');
        
            $table->unsignedInteger('move_id');
            $table->foreign('move_id')->references('id')->on('moves');
            $table->unsignedInteger('pokemon_id');
            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->unsignedInteger('game_id');
            $table->foreign('game_id')->references('id')->on('games_groups');
            $table->unsignedTinyInteger('learning_level')->index()->nullable();
            $table->string('learning_method', 80);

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
        Schema::dropIfExists('move_pokemon');
        Schema::enableForeignKeyConstraints();
    }
};
