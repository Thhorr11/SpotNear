<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_location_id',
        'user_id',
        'sport_place_id',
        'distance_meter',
        'distance_score',
        'rating_score',
        'recommendation_score',
        'searched_at',
    ];

    protected $casts = [
        'distance_meter' => 'float',
        'distance_score' => 'float',
        'rating_score' => 'float',
        'recommendation_score' => 'float',
        'searched_at' => 'datetime',
    ];

    public function place(): BelongsTo
    {
        return $this->belongsTo(SportPlace::class, 'sport_place_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userLocation(): BelongsTo
    {
        return $this->belongsTo(UserLocation::class);
    }
}
