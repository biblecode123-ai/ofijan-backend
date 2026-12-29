<?php

use App\Http\Controllers\Api\V1\Admin\AdminInsightController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/insights')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/attempt-quality', [AdminInsightController::class, 'attemptQuality']);
    Route::get('/weekly-reports', [AdminInsightController::class, 'weeklyReports']);
    Route::post('/weekly-reports/deliver', [AdminInsightController::class, 'deliverWeeklyReports']);
    Route::get('/exam-results', [AdminInsightController::class, 'examResults']);
    Route::get('/dashboard', [AdminInsightController::class, 'dashboard']);
    Route::get('/switches', [AdminInsightController::class, 'switches']);
    Route::post('/answer-keys/correct', [AdminInsightController::class, 'correctAnswerKey']);
});
