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
        Schema::create('types_strengths', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('strength_type_id');
            $table->foreign('strength_type_id')->references('id')->on('types');
            $table->unsignedInteger('type_id');
            $table->foreign('type_id')->references('id')->on('types');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('types_strengths');
        Schema::enableForeignKeyConstraints();
    }
};
