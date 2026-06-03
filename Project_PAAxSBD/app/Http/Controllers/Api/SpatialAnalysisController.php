<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Api\Concerns\FormatsSportPlaces;
use App\Http\Controllers\Controller;
use App\Models\SportPlace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpatialAnalysisController extends Controller
{
    use FormatsSportPlaces;

    public function buffer(Request $request)
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'radius' => ['nullable', 'numeric', 'min:1'],
        ]);

        $radius = (float) ($data['radius'] ?? 1000);
        $latitude = (float) $data['latitude'];
        $longitude = (float) $data['longitude'];

        $places = SportPlace::query()
            ->with('category')
            ->select('sport_places.*')
            ->selectRaw(
                'ST_Distance(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography) AS distance_meter',
                [$longitude, $latitude],
            )
            ->whereRaw(
                'ST_Intersects(geom::geography, ST_Buffer(ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, ?))',
                [$longitude, $latitude, $radius],
            )
            ->orderBy('distance_meter')
            ->get()
            ->map(fn (SportPlace $place) => $this->formatPlace($place, null, round((float) $place->distance_meter, 2)))
            ->values();

        return ApiResponse::success([
            'radius_meter' => $radius,
            'places' => $places,
        ], 'Analisis buffer berhasil diambil');
    }

    public function metrics()
    {
        $area = DB::table('sumbersari_areas')
            ->where('name', 'Sumbersari')
            ->selectRaw('ROUND(ST_Area(geom::geography)::numeric, 2) AS area_meter_square')
            ->first();

        $roads = DB::table('roads')
            ->selectRaw('COUNT(*) AS total_roads')
            ->selectRaw('ROUND(COALESCE(SUM(ST_Length(geom::geography)), 0)::numeric, 2) AS total_road_length_meter')
            ->first();

        return ApiResponse::success([
            'sumbersari_area_meter_square' => (float) ($area->area_meter_square ?? 0),
            'total_roads' => (int) ($roads->total_roads ?? 0),
            'total_road_length_meter' => (float) ($roads->total_road_length_meter ?? 0),
        ], 'Metrik spatial berhasil diambil');
    }
}
