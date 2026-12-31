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
        return $this->belongsToMany(Ability::class, 'ability_pokemon')
            ->withPivot('primary_ability', 'secondary_ability', 'special_ability')
            ->withTimestamps();
    }

    public function moves() {
        return $this->belongsToMany(Move::class, 'move_pokemon')
            ->withPivot('id', 'game_id', 'learning_level', 'learning_method')
            ->withTimestamps();
    }

    public function gamesGroups() {
        return $this->belongsToMany(GameGroup::class);
    }

}
