<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Move extends Model
{
    
    public function gameMove() {
        return $this->hasMany(GameMovePivot::class);
    }

    public function pokemon() {
        return $this->belongsToMany(Pokemon::class);
    }

}
