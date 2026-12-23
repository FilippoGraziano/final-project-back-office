<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{

    // proprietà che mi permette di collegare il model alla tabella pokemon
    protected $table = 'pokemon';

    public function evolutions() {
        return $this->hasMany(Evolution::class);
    }

    public function regionalForms() {
        return $this->hasMany(RegionalForm::class);
    }

    public function stats() {
        return $this->hasMany(Stat::class);
    }

    public function types() {
        return $this->belongsToMany(Type::class);
    }

    public function abilities() {
        return $this->belongsToMany(Ability::class);
    }

    public function moves() {
        return $this->belongsToMany(Move::class);
    }

    public function games() {
        return $this->belongsToMany(Game::class);
    }

}
