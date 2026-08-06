<?php

use App\Http\Controllers\Api\UniversityController;
use App\Http\Controllers\Api\UniversityReviewController;
use Illuminate\Support\Facades\Route;

// ---------- PUBLIC ----------
Route::get('/universities', [UniversityController::class, 'index']);
Route::get('/universities/{id}', [UniversityController::class, 'show']);
Route::get('/universities/{id}/reviews', [UniversityReviewController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/universities/{id}/reviews', [UniversityReviewController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::put('/universities/{id}/reviews/{reviewId}', [UniversityReviewController::class, 'update']);
    Route::delete('/universities/{id}/reviews/{reviewId}', [UniversityReviewController::class, 'destroy']);
    Route::post('/universities/{id}/reviews/{reviewId}/helpful', [UniversityReviewController::class, 'markHelpful']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::post('/universities', [UniversityController::class, 'store']);
    Route::put('/universities/{id}', [UniversityController::class, 'update']);
    Route::delete('/universities/{id}', [UniversityController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'roles:admin'])->group(function () {
    Route::post('/universities/{id}/restore', [UniversityController::class, 'restore']);
});
