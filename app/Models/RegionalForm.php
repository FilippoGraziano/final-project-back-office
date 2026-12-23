<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionalForm extends Model
{
    // proprietà che mi permette di collegare il model alla tabella regional_forms
    protected $table = 'regional_forms';

    public function pokemon() {
        return $this->belongsTo(Pokemon::class);
    }

}
