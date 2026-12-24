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

        Schema::create('pokemon_move', function (Blueprint $table) {
            $table->unsignedInteger('move_id');

            $table->foreign('move_id')->references('id')->on('moves');
            $table->unsignedInteger('pokemon_id');
            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->unsignedTinyInteger('learning_gen');
            $table->unsignedTinyInteger('learning_level')->index()->nullable();
            $table->boolean('learning_egg');
            $table->boolean('learning_move_tutor')->default(false);
            $table->boolean('learning_mt')->default(false);
            $table->boolean('learning_mn')->default(false);
            $table->primary(['move_id', 'pokemon_id']);

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon_move');
    }
};
