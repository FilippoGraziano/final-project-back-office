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

        Schema::create('game_move', function (Blueprint $table) {
            $table->unsignedInteger('game_id');

            $table->foreign('game_id')->references('id')->on('games_groups');
            $table->unsignedInteger('move_id');
            $table->foreign('move_id')->references('id')->on('moves');
            $table->unsignedInteger('type_id')->index();
            $table->foreign('type_id')->references('id')->on('types');
            $table->text('effect');
            $table->string('attack_type', 15);
            $table->unsignedTinyInteger('damage')->index()->nullable();
            $table->unsignedTinyInteger('accuracy');
            $table->unsignedTinyInteger('mt')->index()->nullable();
            $table->unsignedTinyInteger('mn')->index()->nullable();
            $table->primary(['game_id', 'move_id', 'type_id']);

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
        Schema::dropIfExists('game_move');
        Schema::enableForeignKeyConstraints();
    }
};
