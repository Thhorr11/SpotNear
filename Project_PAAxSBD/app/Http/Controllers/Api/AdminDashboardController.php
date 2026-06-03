<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\SportCategory;
use App\Models\SportPlace;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        return ApiResponse::success([
            'total_places' => SportPlace::query()->count(),
            'total_categories' => SportCategory::query()->count(),
            'total_reviews' => Review::query()->count(),
            'average_rating' => round((float) SportPlace::query()->avg('rating'), 1),
        ], 'Data dashboard berhasil diambil');
    }
}
