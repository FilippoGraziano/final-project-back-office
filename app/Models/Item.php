<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    
    public function games() {
        return $this->belongsToMany(Game::class);
    }

    public function evoDetail() {
        return $this->hasMany(Evolution::class);
    }

}
