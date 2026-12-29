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

        Schema::create('ability_pokemon', function (Blueprint $table) {
            $table->unsignedInteger('pokemon_id');

            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->unsignedInteger('ability_id');
            $table->foreign('ability_id')->references('id')->on('abilities');
            $table->boolean('primary_ability')->default(true);
            $table->boolean('secondary_ability')->default(false);
            $table->boolean('special_ability')->default(false);
            $table->primary(['pokemon_id', 'ability_id']);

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
        Schema::dropIfExists('ability_pokemon');
        Schema::enableForeignKeyConstraints();
    }
};
