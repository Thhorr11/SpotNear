<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportPlace extends Model
{
    protected $fillable = [
        'sport_category_id',
        'sumbersari_area_id',
        'road_id',
        'created_by',
        'name',
        'address',
        'description',
        'phone',
        'rating',
        'review_count',
        'opening_hours',
        'price_range',
        'google_maps_url',
        'image',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'float',
        'review_count' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class, 'sport_category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }
}
