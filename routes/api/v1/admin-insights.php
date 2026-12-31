<?php

use App\Http\Controllers\Api\V1\Admin\AdminInsightController;
use App\Http\Controllers\Api\V1\StudentInsightController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/insights')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/attempt-quality', [AdminInsightController::class, 'attemptQuality']);
    Route::get('/weekly-reports', [AdminInsightController::class, 'weeklyReports']);
    Route::get('/weekly-reports/{id}/preview', [AdminInsightController::class, 'previewWeeklyReport']);
    Route::post('/weekly-reports/{id}/regenerate-pdf', [AdminInsightController::class, 'regenerateWeeklyReportPdf']);
    Route::put('/switches/{key}', [AdminInsightController::class, 'updateSwitch']);
    Route::get('/recommendation-rules', [AdminInsightController::class, 'recommendationRules']);
    Route::post('/recommendation-rules', [AdminInsightController::class, 'storeRecommendationRule']);
    Route::get('/recommendation-rules/{id}/preview', [AdminInsightController::class, 'previewRecommendationRule']);
    Route::put('/recommendation-rules/{id}', [AdminInsightController::class, 'updateRecommendationRule']);
    Route::delete('/recommendation-rules/{id}', [AdminInsightController::class, 'disableRecommendationRule']);
    Route::post('/weekly-reports/deliver', [AdminInsightController::class, 'deliverWeeklyReports']);
    Route::get('/exam-results', [AdminInsightController::class, 'examResults']);
    Route::get('/dashboard', [AdminInsightController::class, 'dashboard']);
    Route::post('/reminders/process', [StudentInsightController::class, 'engagementRemindersProcess']);
    Route::get('/switches', [AdminInsightController::class, 'switches']);
});
