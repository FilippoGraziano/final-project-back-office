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
        Schema::create('pokemon', function (Blueprint $table) {
            $table->increments('id');

            $table->string('name', 50)->unique();
            $table->decimal('height', 6, 2);
            $table->decimal('weight', 6, 2);
            $table->unsignedSmallInteger('n_international')->unique();
            $table->unsignedTinyInteger('generation')->index();
            $table->text('description');
            $table->decimal('male', 5, 2)->nullable();
            $table->decimal('female', 5, 2)->nullable();
            $table->string('image', 50);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon');
    }
};
