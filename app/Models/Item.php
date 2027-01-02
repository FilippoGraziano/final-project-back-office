<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    
    public function gamesGroups() {
        return $this->belongsToMany(GameGroup::class);
    }

    public function evoDetails() {
        return $this->hasMany(Evolution::class);
    }

}
