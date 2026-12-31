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

        Schema::create('game_item', function (Blueprint $table) {
            $table->unsignedInteger('item_id');

            $table->foreign('item_id')->references('id')->on('items');
            $table->unsignedInteger('game_id');
            $table->foreign('game_id')->references('id')->on('games_groups');
            $table->text('description');
            $table->primary(['item_id', 'game_id']);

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
        Schema::dropIfExists('game_item');
        Schema::enableForeignKeyConstraints();
    }
};
