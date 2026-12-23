<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ability extends Model
{
    
    public function pokemon() {
        return $this->belongsToMany(Pokemon::class);
    }

}
