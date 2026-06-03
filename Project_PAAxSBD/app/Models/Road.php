<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Road extends Model
{
    protected $fillable = [
        'full_id',
        'osm_id',
        'osm_type',
        'name',
        'type',
        'surface',
        'oneway',
        'description',
        'geom',
    ];
}
