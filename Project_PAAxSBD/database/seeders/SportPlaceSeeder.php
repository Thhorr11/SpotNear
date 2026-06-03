<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use JsonException;

class SportPlaceSeeder extends Seeder
{
    /**
     * Seed sport places from tempat_olahraga_sumbersari.json.
     *
     * @throws JsonException
     */
    public function run(): void
    {
        $path = base_path('tempat_olahraga_sumbersari.json');

        if (! file_exists($path)) {
            $this->command?->warn('tempat_olahraga_sumbersari.json tidak ditemukan, seeder sport places dilewati.');

            return;
        }

        $places = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $now = now();
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@sportnear.test'],
            [
                'name' => 'Admin SportNear',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );
        $areaId = DB::table('sumbersari_areas')->where('name', 'Sumbersari')->value('id');
        $categoryIds = DB::table('sport_categories')->pluck('id', 'name');

        DB::transaction(function () use ($places, $now, $admin, $areaId, $categoryIds): void {
            DB::table('recommendation_logs')->delete();
            DB::table('favorites')->delete();
            DB::table('reviews')->delete();
            DB::table('sport_places')->delete();

            foreach ($places as $place) {
                $categoryName = Arr::get($place, 'category');
                $categoryId = $categoryIds[$categoryName] ?? null;
                $latitude = (float) Arr::get($place, 'latitude');
                $longitude = (float) Arr::get($place, 'longitude');
                $geometry = Arr::get($place, 'geom') ?: [
                    'type' => 'Point',
                    'coordinates' => [$longitude, $latitude],
                ];
                $roadId = $this->nearestRoadId($longitude, $latitude);

                DB::table('sport_places')->updateOrInsert(
                    ['name' => Arr::get($place, 'name')],
                    [
                        'sport_category_id' => $categoryId,
                        'sumbersari_area_id' => $areaId,
                        'road_id' => $roadId,
                        'created_by' => $admin->id,
                        'address' => Arr::get($place, 'address'),
                        'description' => Arr::get($place, 'description'),
                        'phone' => Arr::get($place, 'phone'),
                        'rating' => $this->normalizeRating(Arr::get($place, 'rating')),
                        'review_count' => (int) (Arr::get($place, 'review_count') ?? 0),
                        'opening_hours' => Arr::get($place, 'opening_hours'),
                        'price_range' => Arr::get($place, 'price_range'),
                        'google_maps_url' => Arr::get($place, 'google_maps_url'),
                        'image' => null,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                );

                DB::statement(
                    'UPDATE sport_places SET geom = ST_SetSRID(ST_GeomFromGeoJSON(?), 4326), updated_at = ? WHERE name = ?',
                    [
                        json_encode($geometry, JSON_THROW_ON_ERROR),
                        $now,
                        Arr::get($place, 'name'),
                    ],
                );
            }
        });
    }

    private function nearestRoadId(float $longitude, float $latitude): ?int
    {
        $road = DB::selectOne(<<<'SQL'
SELECT id
FROM roads
WHERE geom IS NOT NULL
ORDER BY ST_Distance(
    geom::geography,
    ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography
) ASC
LIMIT 1
SQL, [$longitude, $latitude]);

        return $road?->id;
    }

    private function normalizeRating(mixed $rating): float
    {
        if ($rating === null || $rating === '') {
            return 0.0;
        }

        $rating = (float) $rating;

        if ($rating > 5 && $rating <= 50) {
            $rating = $rating / 10;
        }

        return round(min(max($rating, 0), 5), 1);
    }
}
