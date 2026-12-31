<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameGroup extends Model
{

    public function items() {
        return $this->belongsToMany(Item::class);
    }

    public function pokemon() {
        return $this->belongsToMany(Pokemon::class);
    }

    public function regions() {
        return $this->belongsToMany(Region::class);
    }

    public function evoDetails() {
        return $this->hasMany(EvoDetail::class);
    }

    public function gameMove() {
        return $this->hasMany(GameMovePivot::class);
    }

}
