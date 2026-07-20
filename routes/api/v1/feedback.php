<?php

use App\Http\Controllers\Api\V1\FeedbackController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/feedback', [FeedbackController::class, 'store']);
});

Route::get('/feedbacks', [FeedbackController::class, 'index']);
Route::get('/feedbacks/all', [FeedbackController::class, 'all']);

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/feedbacks', [FeedbackController::class, 'all']);
    Route::get('/feedbacks/pending', [FeedbackController::class, 'pending']);
    Route::get('/feedbacks/{id}', [FeedbackController::class, 'show']);
    Route::put('/feedbacks/{id}', [FeedbackController::class, 'update']);
    Route::post('/feedbacks/{id}/approve', [FeedbackController::class, 'approve']);
    Route::get('/feedback/statistics', [FeedbackController::class, 'statistics']);
});
