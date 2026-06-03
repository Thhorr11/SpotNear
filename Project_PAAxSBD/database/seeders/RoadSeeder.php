<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use JsonException;

class RoadSeeder extends Seeder
{
    /**
     * Seed roads from roads_sumbersari.geojson.
     *
     * @throws JsonException
     */
    public function run(): void
    {
        $path = base_path('roads_sumbersari.geojson');

        if (! file_exists($path)) {
            $this->command?->warn('roads_sumbersari.geojson tidak ditemukan, seeder roads dilewati.');

            return;
        }

        $geojson = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $features = $geojson['features'] ?? [];
        $now = now();

        DB::transaction(function () use ($features, $now): void {
            foreach ($features as $index => $feature) {
                $properties = $feature['properties'] ?? [];
                $geometry = $feature['geometry'] ?? null;
                $fullId = Arr::get($properties, 'full_id') ?: 'geojson-road-'.$index;

                DB::table('roads')->updateOrInsert(
                    ['full_id' => $fullId],
                    [
                        'osm_id' => Arr::get($properties, 'osm_id'),
                        'osm_type' => Arr::get($properties, 'osm_type'),
                        'name' => Arr::get($properties, 'name'),
                        'type' => Arr::get($properties, 'highway'),
                        'surface' => Arr::get($properties, 'surface'),
                        'oneway' => Arr::get($properties, 'oneway'),
                        'description' => json_encode($properties, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                );

                if ($geometry) {
                    DB::statement(
                        'UPDATE roads SET geom = ST_Multi(ST_SetSRID(ST_GeomFromGeoJSON(?), 4326)), updated_at = ? WHERE full_id = ?',
                        [
                            json_encode($geometry, JSON_THROW_ON_ERROR),
                            $now,
                            $fullId,
                        ],
                    );
                }
            }
        });
    }
}
