<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\SumbersariArea;
use Illuminate\Support\Facades\DB;

class AreaController extends Controller
{
    public function sumbersari()
    {
        $area = SumbersariArea::query()
            ->select([
                'id',
                'name',
                'type',
                'city',
                'province',
                DB::raw('ST_AsGeoJSON(geom)::json as geometry'),
            ])
            ->where('name', 'Sumbersari')
            ->first();

        if (! $area || ! $area->geometry) {
            return ApiResponse::error('Polygon wilayah Sumbersari tidak ditemukan', null, 404);
        }

        $geometry = is_string($area->geometry)
            ? json_decode($area->geometry, true, 512, JSON_THROW_ON_ERROR)
            : $area->geometry;

        return ApiResponse::success([
            'type' => 'Feature',
            'geometry' => $geometry,
            'properties' => [
                'id' => $area->id,
                'name' => $area->name,
                'type' => $area->type,
                'city' => $area->city,
                'province' => $area->province,
            ],
        ], 'Polygon wilayah Sumbersari berhasil diambil');
    }
}
