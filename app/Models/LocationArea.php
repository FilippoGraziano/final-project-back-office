<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationArea extends Model
{
    protected $table = 'location_areas';

    public function location() {
        return $this->belongsTo(Location::class);
    }

}
