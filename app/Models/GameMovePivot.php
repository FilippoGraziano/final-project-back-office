<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// model creato per gestire la relazione fra tre tabelle
class GameMovePivot extends Model
{

    protected $table = 'game_move';

    public function gameGroups() {
        return $this->belongsTo(GameGroup::class);
    }

    public function move() {
        return $this->belongsTo(Move::class);
    }

    public function type() {
        return $this->belongsTo(Type::class);
    }

}
