<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use JsonException;

class SportCategorySeeder extends Seeder
{
    /**
     * Seed sport categories from tempat_olahraga_sumbersari.json.
     *
     * @throws JsonException
     */
    public function run(): void
    {
        $path = base_path('tempat_olahraga_sumbersari.json');

        if (! file_exists($path)) {
            $this->command?->warn('tempat_olahraga_sumbersari.json tidak ditemukan, seeder kategori dilewati.');

            return;
        }

        $places = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $categories = collect($places)
            ->pluck('category')
            ->filter()
            ->unique()
            ->values();
        $now = now();

        foreach ($categories as $category) {
            DB::table('sport_categories')->updateOrInsert(
                ['slug' => Str::slug($category)],
                [
                    'name' => $category,
                    'description' => 'Kategori tempat olahraga '.$category.' di Sumbersari, Jember.',
                    'icon' => Str::slug($category).'.png',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }
    }
}
