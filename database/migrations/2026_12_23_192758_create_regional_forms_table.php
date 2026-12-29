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

        Schema::create('regional_forms', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('pokemon_id');
            $table->foreign('pokemon_id')->references('id')->on('pokemon');
            $table->unsignedInteger('regional_pokemon_id');
            $table->foreign('regional_pokemon_id')->references('id')->on('pokemon');
            $table->string('region')->index();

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
        Schema::dropIfExists('regional_forms');
        Schema::enableForeignKeyConstraints();
    }
};
