<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    
    public function pokemon() {
        return $this->belongsToMany(Pokemon::class);
    }

    public function gameMove() {
        return $this->hasMany(GameMovePivot::class);
    }

}
