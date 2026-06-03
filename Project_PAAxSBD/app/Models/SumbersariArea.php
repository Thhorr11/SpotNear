<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SumbersariArea extends Model
{
    protected $fillable = [
        'name',
        'type',
        'city',
        'province',
        'geom',
    ];
}
