<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Api\Concerns\FormatsSportPlaces;
use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\SportPlace;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    use FormatsSportPlaces;

    public function index(Request $request)
    {
        $places = SportPlace::query()
            ->with('category')
            ->whereHas('favorites', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->get()
            ->map(fn (SportPlace $place) => $this->formatPlace($place, $request->user()->id))
            ->values();

        return ApiResponse::success($places, 'Data favorit berhasil diambil');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'place_id' => ['required', 'integer', 'exists:sport_places,id'],
        ]);

        Favorite::query()->firstOrCreate([
            'user_id' => $request->user()->id,
            'sport_place_id' => $data['place_id'],
        ]);

        $place = SportPlace::query()->with('category')->findOrFail($data['place_id']);

        return ApiResponse::success($this->formatPlace($place, $request->user()->id), 'Tempat ditambahkan ke favorit');
    }

    public function destroy(Request $request, SportPlace $place)
    {
        Favorite::query()
            ->where('user_id', $request->user()->id)
            ->where('sport_place_id', $place->id)
            ->delete();

        return ApiResponse::success(null, 'Tempat dihapus dari favorit');
    }
}
