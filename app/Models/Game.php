<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{

    public function items() {
        return $this->belongsToMany(Item::class);
    }

    public function pokemon() {
        return $this->belongsToMany(Pokemon::class);
    }

    public function gameMove() {
        return $this->hasMany(GameMovePivot::class);
    }

    public function movePokemon() {
        return $this->hasMany(MovePokemonPivot::class);
    }

}
