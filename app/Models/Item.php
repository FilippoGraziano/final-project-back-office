<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    
    public function games() {
        return $this->belongsToMany(Game::class);
    }

    public function evolutions() {
        return $this->hasMany(Evolution::class);
    }

}
