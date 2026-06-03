<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Api\Concerns\FormatsSportPlaces;
use App\Http\Controllers\Api\Concerns\ResolvesApiUser;
use App\Http\Controllers\Controller;
use App\Models\SportPlace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    use FormatsSportPlaces;
    use ResolvesApiUser;

    public function index(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:sport_categories,id'],
            'radius' => ['nullable', 'numeric', 'min:1'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $user = $this->apiUser($request);
        $latitude = isset($data['latitude']) ? (float) $data['latitude'] : null;
        $longitude = isset($data['longitude']) ? (float) $data['longitude'] : null;
        $radius = isset($data['radius']) ? (float) $data['radius'] : null;

        $places = SportPlace::query()
            ->with('category')
            ->select('sport_places.*')
            ->where('is_active', true)
            ->when($data['category_id'] ?? null, fn ($query, $categoryId) => $query->where('sport_category_id', $categoryId))
            ->when($latitude && $longitude, function ($query) use ($latitude, $longitude, $radius) {
                $query->selectRaw(
                    'ST_Distance(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography) AS distance_meter',
                    [$longitude, $latitude],
                );

                if ($radius) {
                    $query->whereRaw(
                        'ST_DWithin(geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, ?)',
                        [$longitude, $latitude, $radius],
                    );
                }

                $query->orderBy('distance_meter');
            }, fn ($query) => $query->latest())
            ->get()
            ->map(fn (SportPlace $place) => $this->formatPlace(
                $place,
                $user?->id,
                isset($place->distance_meter) ? round((float) $place->distance_meter, 2) : null,
            ))
            ->values();

        return ApiResponse::success($places, 'Data tempat berhasil diambil');
    }

    public function show(Request $request, SportPlace $place)
    {
        $user = $this->apiUser($request);

        return ApiResponse::success($this->formatPlace($place->load('category'), $user?->id), 'Detail tempat berhasil diambil');
    }

    public function store(Request $request)
    {
        $place = SportPlace::query()->create($this->validatedPlaceData($request) + [
            'created_by' => $request->user()?->id,
            'is_active' => true,
        ]);

        $this->syncPointGeometry($place);

        return ApiResponse::success($this->formatPlace($place->refresh()->load('category'), $request->user()?->id), 'Tempat berhasil ditambahkan', 201);
    }

    public function update(Request $request, SportPlace $place)
    {
        $place->update($this->validatedPlaceData($request, $place));
        $this->syncPointGeometry($place->refresh());

        return ApiResponse::success($this->formatPlace($place->refresh()->load('category'), $request->user()?->id), 'Tempat berhasil diperbarui');
    }

    public function destroy(SportPlace $place)
    {
        if ($place->image && ! str_starts_with($place->image, 'http://') && ! str_starts_with($place->image, 'https://')) {
            Storage::disk('public')->delete($place->image);
        }

        $place->delete();

        return ApiResponse::success(null, 'Tempat berhasil dihapus');
    }

    private function validatedPlaceData(Request $request, ?SportPlace $place = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:sport_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:50'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'review_count' => ['nullable', 'integer', 'min:0'],
            'opening_hours' => ['nullable', 'string'],
            'price_range' => ['nullable', 'string', 'max:100'],
            'google_maps_url' => ['nullable', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $isWithinSumbersari = DB::table('sumbersari_areas')
            ->where('name', 'Sumbersari')
            ->whereRaw(
                'ST_Contains(geom, ST_SetSRID(ST_MakePoint(?, ?), 4326))',
                [$data['longitude'], $data['latitude']],
            )
            ->exists();

        $image = $place?->image;

        if ($request->hasFile('image_file')) {
            if ($image && ! str_starts_with($image, 'http://') && ! str_starts_with($image, 'https://')) {
                Storage::disk('public')->delete($image);
            }

            $image = $request->file('image_file')->store('places', 'public');
        }

        return [
            'sport_category_id' => $data['category_id'],
            'name' => $data['name'],
            'address' => $data['address'],
            'description' => $data['description'] ?? null,
            'image' => $image,
            'phone' => $data['phone'] ?? null,
            'rating' => round((float) ($data['rating'] ?? 0), 1),
            'review_count' => (int) ($data['review_count'] ?? 0),
            'opening_hours' => $data['opening_hours'] ?? null,
            'price_range' => $data['price_range'] ?? null,
            'google_maps_url' => $data['google_maps_url'] ?? null,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'sumbersari_area_id' => $isWithinSumbersari
                ? DB::table('sumbersari_areas')->where('name', 'Sumbersari')->value('id')
                : null,
        ];
    }

    private function syncPointGeometry(SportPlace $place): void
    {
        DB::statement(
            'UPDATE sport_places SET geom = ST_SetSRID(ST_MakePoint(?, ?), 4326), updated_at = ? WHERE id = ?',
            [$place->longitude, $place->latitude, now(), $place->id],
        );
    }
}
