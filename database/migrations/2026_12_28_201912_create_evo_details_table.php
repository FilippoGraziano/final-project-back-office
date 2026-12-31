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
        Schema::create('evo_details', function (Blueprint $table) {

            $table->increments('id');

            $table->unsignedInteger('game_id')->nullable();
            $table->foreign('game_id')->references('id')->on('games_groups');
            $table->unsignedInteger('evolution_id')->nullable();
            $table->foreign('evolution_id')->references('id')->on('evolutions');

            $table->boolean('is_default')->default(false);

            $table->unsignedInteger('item')->nullable();
            $table->foreign('item')->references('id')->on('items');

            $table->string('trigger')->default('level-up');
            $table->string('gender', 10)->nullable();

            $table->unsignedInteger('held_item')->nullable();
            $table->foreign('held_item')->references('id')->on('items');

            $table->string('known_move')->nullable();
            $table->string('known_move_type')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('min_level')->nullable();
            $table->unsignedInteger('min_happiness')->nullable();
            $table->unsignedInteger('min_beauty')->nullable();
            $table->unsignedInteger('min_affection')->nullable();
            $table->boolean('near_special_rock')->default(false);
            $table->boolean('needs_multiplayer')->default(false);
            $table->boolean('needs_overworld_rain')->default(false);
            $table->string('party_species')->nullable();
            $table->string('party_type')->nullable();
            $table->unsignedInteger('relative_physical_stats')->nullable();
            $table->string('time_of_day')->nullable();
            $table->string('trade_species')->nullable();
            $table->boolean('turn_upside_down')->default(false);
            $table->string('region')->nullable();
            $table->string('required_pokemon_form')->nullable();
            $table->string('evolved_pokemon_form')->nullable();
            $table->string('used_move')->nullable();
            $table->unsignedInteger('min_move_count')->nullable();
            $table->unsignedInteger('min_steps')->nullable();
            $table->unsignedInteger('min_damage_taken')->nullable();
            $table->text('allowed_natures')->nullable();
            $table->decimal('evolution_chance', 5, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('evo_details');
        Schema::enableForeignKeyConstraints();
    }
};
