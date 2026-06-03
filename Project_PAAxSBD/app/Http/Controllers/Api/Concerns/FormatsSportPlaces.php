<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\SportPlace;
use Illuminate\Support\Str;

trait FormatsSportPlaces
{
    protected function formatPlace(
        SportPlace $place,
        ?int $userId = null,
        ?float $distance = null,
        ?float $recommendationScore = null
    ): array {
        $place->loadMissing('category');

        $isFavorite = false;

        if ($userId) {
            if ($place->relationLoaded('favorites')) {
                $isFavorite = $place->favorites->contains('user_id', $userId);
            } else {
                $isFavorite = $place->favorites()->where('user_id', $userId)->exists();
            }
        }

        return [
            'id' => $place->id,
            'category_id' => $place->sport_category_id,
            'category' => $place->category ? [
                'id' => $place->category->id,
                'name' => $place->category->name,
                'slug' => $place->category->slug,
                'description' => $place->category->description,
                'icon' => $place->category->icon,
            ] : null,
            'name' => $place->name,
            'address' => $place->address,
            'description' => $place->description,
            'image_url' => $this->formatImageUrl($place->image),
            'phone' => $place->phone,
            'rating' => (float) $place->rating,
            'review_count' => (int) $place->review_count,
            'opening_hours' => $place->opening_hours,
            'price_range' => $place->price_range,
            'google_maps_url' => $place->google_maps_url,
            'latitude' => (float) $place->latitude,
            'longitude' => (float) $place->longitude,
            'distance' => $distance,
            'recommendation_score' => $recommendationScore,
            'is_favorite' => $isFavorite,
        ];
    }

    protected function distanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    protected function recommendationScore(?float $distance, float $rating, float $radius): float
    {
        $distanceScore = $distance === null
            ? 50
            : max(0, 100 - (($distance / max($radius, 1)) * 100));
        $ratingScore = ($rating / 5) * 100;

        return round(($distanceScore * 0.7) + ($ratingScore * 0.3), 4);
    }

    private function formatImageUrl(?string $image): ?string
    {
        if (! $image) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        return url('/storage/'.$image);
    }
}
