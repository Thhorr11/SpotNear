<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\SportPlace;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(SportPlace $place)
    {
        $reviews = $place->reviews()
            ->with('user')
            ->latest()
            ->get()
            ->map(fn (Review $review) => $this->format($review))
            ->values();

        return ApiResponse::success($reviews, 'Data review berhasil diambil');
    }

    public function store(Request $request, SportPlace $place)
    {
        $data = $request->validate([
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string'],
        ]);

        $review = Review::query()->create([
            'user_id' => $request->user()->id,
            'sport_place_id' => $place->id,
            'rating' => round((float) $data['rating'], 1),
            'comment' => $data['comment'] ?? null,
        ]);

        $place->update([
            'rating' => round((float) $place->reviews()->avg('rating'), 1),
            'review_count' => $place->reviews()->count(),
        ]);

        return ApiResponse::success($this->format($review->load('user')), 'Review berhasil ditambahkan', 201);
    }

    private function format(Review $review): array
    {
        return [
            'id' => $review->id,
            'place_id' => $review->sport_place_id,
            'user_name' => $review->user?->name ?? 'User',
            'rating' => (float) $review->rating,
            'comment' => $review->comment,
        ];
    }
}
