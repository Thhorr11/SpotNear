<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoInteractionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $customer = User::query()->where('email', 'customer@sportnear.test')->first();
        $rani = User::query()->where('email', 'rani@sportnear.test')->first();

        if (! $customer || ! $rani) {
            return;
        }

        $placeIds = DB::table('sport_places')->pluck('id', 'name');
        $favoriteNames = [
            'DMG Badminton Club',
            'GOR DJOEANG 45',
            'Elpashindo Futsal',
            'AMM Gym',
        ];

        foreach ($favoriteNames as $name) {
            if (! isset($placeIds[$name])) {
                continue;
            }

            DB::table('favorites')->updateOrInsert(
                [
                    'user_id' => $customer->id,
                    'sport_place_id' => $placeIds[$name],
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }

        $reviews = [
            ['user_id' => $customer->id, 'place' => 'DMG Badminton Club', 'rating' => 5.0, 'comment' => 'Lapangan nyaman dan lokasinya mudah dijangkau.'],
            ['user_id' => $rani->id, 'place' => 'GOR DJOEANG 45', 'rating' => 4.0, 'comment' => 'Fasilitas lengkap untuk latihan rutin.'],
            ['user_id' => $customer->id, 'place' => 'Elpashindo Futsal', 'rating' => 4.0, 'comment' => 'Cocok untuk main sore dan malam.'],
            ['user_id' => $rani->id, 'place' => 'AMM Gym', 'rating' => 5.0, 'comment' => 'Alat cukup lengkap dan tempat bersih.'],
        ];

        foreach ($reviews as $review) {
            if (! isset($placeIds[$review['place']])) {
                continue;
            }

            DB::table('reviews')->updateOrInsert(
                [
                    'user_id' => $review['user_id'],
                    'sport_place_id' => $placeIds[$review['place']],
                ],
                [
                    'rating' => $review['rating'],
                    'comment' => $review['comment'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }

        foreach (DB::table('sport_places')->select('id')->get() as $place) {
            $avgRating = DB::table('reviews')->where('sport_place_id', $place->id)->avg('rating');
            $reviewCount = DB::table('reviews')->where('sport_place_id', $place->id)->count();

            if ($reviewCount > 0) {
                DB::table('sport_places')->where('id', $place->id)->update([
                    'rating' => round((float) $avgRating, 1),
                    'review_count' => $reviewCount,
                    'updated_at' => $now,
                ]);
            }
        }

        DB::table('user_locations')->updateOrInsert(
            [
                'user_id' => $customer->id,
                'name' => 'Kampus UNEJ',
            ],
            [
                'description' => 'Titik contoh lokasi customer di sekitar Sumbersari.',
                'latitude' => -8.1647000,
                'longitude' => 113.7156000,
                'geom' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );
    }
}
