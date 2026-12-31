<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvoDetail extends Model
{

    protected $table = 'evo_details';

    public function evolution() {
        return $this->belongsTo(Evolution::class);
    }

    public function items() {
        return $this->belongsTo(Item::class);
    }

    public function gamesGroups() {
        return $this->belongsTo(GameGroup::class);
    }

}
