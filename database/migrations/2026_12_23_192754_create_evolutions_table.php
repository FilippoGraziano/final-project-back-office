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

        Schema::create('evolutions', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('pokemon_id');
            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->string('evo_method', 50)->index();
            $table->unsignedInteger('item_id')->nullable();
            $table->foreign('item_id')->references('id')->on('items');
            $table->string('condition', 30)->nullable();
            $table->string('condition_2', 30)->nullable();
            $table->unsignedInteger('evo_pokemon_id');
            $table->foreign('evo_pokemon_id')->references('id')->on('pokemon');

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evolutions');
    }
};
