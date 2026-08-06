<?php

use App\Http\Controllers\Api\UniversityController;
use App\Http\Controllers\Api\UniversityReviewController;
use Illuminate\Support\Facades\Route;

// ---------- PUBLIC ----------
Route::get('/universities', [UniversityController::class, 'index']);
Route::get('/universities/{university}', [UniversityController::class, 'show']);
Route::get('/universities/{university}/reviews', [UniversityReviewController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/universities/{university}/reviews', [UniversityReviewController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::put('/universities/{university}/reviews/{reviewId}', [UniversityReviewController::class, 'update']);
    Route::delete('/universities/{university}/reviews/{reviewId}', [UniversityReviewController::class, 'destroy']);
    Route::post('/universities/{university}/reviews/{reviewId}/helpful', [UniversityReviewController::class, 'markHelpful']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::post('/universities', [UniversityController::class, 'store']);
    Route::put('/universities/{university}', [UniversityController::class, 'update']);
    Route::delete('/universities/{university}', [UniversityController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'roles:admin'])->group(function () {
    Route::post('/universities/{university}/restore', [UniversityController::class, 'restore']);
});
