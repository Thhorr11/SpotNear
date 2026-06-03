<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\SpatialAnalysisController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API SportNear berjalan',
        'data' => [
            'status' => 'ok',
            'service' => 'sportnear-api',
            'timestamp' => now()->toISOString(),
        ],
        'errors' => null,
        'meta' => null,
    ]);
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
Route::get('/areas/sumbersari', [AreaController::class, 'sumbersari']);
Route::get('/places', [PlaceController::class, 'index']);
Route::get('/places/{place}', [PlaceController::class, 'show']);
Route::get('/recommendations', [RecommendationController::class, 'index']);
Route::get('/spatial/buffer', [SpatialAnalysisController::class, 'buffer']);
Route::get('/spatial/metrics', [SpatialAnalysisController::class, 'metrics']);
Route::get('/places/{place}/reviews', [ReviewController::class, 'index']);

Route::middleware('jwt')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{place}', [FavoriteController::class, 'destroy']);
    Route::post('/places/{place}/reviews', [ReviewController::class, 'store']);

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class);
        Route::get('/places', [PlaceController::class, 'index']);
        Route::post('/places', [PlaceController::class, 'store']);
        Route::get('/places/{place}', [PlaceController::class, 'show']);
        Route::post('/places/{place}', [PlaceController::class, 'update']);
        Route::put('/places/{place}', [PlaceController::class, 'update']);
        Route::delete('/places/{place}', [PlaceController::class, 'destroy']);
        Route::apiResource('categories', CategoryController::class)->except(['create', 'edit']);
    });
});
