<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    
    public function gamesGroups() {
        return $this->belongsToMany(GameGroup::class);
    }

    public function locations() {
        return $this->hasMany(Location::class);
    }

}
