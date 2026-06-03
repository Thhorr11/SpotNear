<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Api\Concerns\FormatsSportPlaces;
use App\Http\Controllers\Api\Concerns\ResolvesApiUser;
use App\Http\Controllers\Controller;
use App\Models\RecommendationLog;
use App\Models\SportPlace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    use FormatsSportPlaces;
    use ResolvesApiUser;

    public function index(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:sport_categories,id'],
            'radius' => ['nullable', 'numeric', 'min:1'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $user = $this->apiUser($request);
        $radius = (float) ($data['radius'] ?? 3000);
        $limit = (int) ($data['limit'] ?? 20);
        $latitude = (float) $data['latitude'];
        $longitude = (float) $data['longitude'];

        $recommendations = SportPlace::query()
            ->with('category')
            ->select('sport_places.*')
            ->selectRaw(
                'ST_Distance(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography) AS distance_meter',
                [$longitude, $latitude],
            )
            ->where('is_active', true)
            ->when($data['category_id'] ?? null, fn ($query, $categoryId) => $query->where('sport_category_id', $categoryId))
            ->whereRaw(
                'ST_DWithin(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, ?)',
                [$longitude, $latitude, $radius],
            )
            ->orderBy('distance_meter')
            ->limit($limit)
            ->get()
            ->map(function (SportPlace $place) use ($radius, $user) {
                $distance = round((float) $place->distance_meter, 2);
                $score = $this->recommendationScore($distance, (float) $place->rating, $radius);

                return [
                    'place' => $place,
                    'distance' => $distance,
                    'score' => $score,
                    'payload' => $this->formatPlace($place, $user?->id, $distance, $score),
                ];
            })
            ->sortByDesc('score')
            ->values();

        foreach ($recommendations as $item) {
            RecommendationLog::query()->create([
                'user_id' => $user?->id,
                'sport_place_id' => $item['place']->id,
                'distance_meter' => $item['distance'],
                'distance_score' => max(0, 100 - (($item['distance'] / max($radius, 1)) * 100)),
                'rating_score' => (((float) $item['place']->rating) / 5) * 100,
                'recommendation_score' => $item['score'],
                'searched_at' => now(),
            ]);
        }

        return ApiResponse::success($recommendations->pluck('payload'), 'Data rekomendasi berhasil diambil');
    }
}
