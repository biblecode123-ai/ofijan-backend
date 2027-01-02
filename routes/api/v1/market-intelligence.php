<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Intelligence\CompetitorController;
use App\Http\Controllers\Api\V1\Intelligence\IntelligenceController;

/*
|--------------------------------------------------------------------------
| Market intelligence
|--------------------------------------------------------------------------
| This is an internal staff feature. Never expose competitor records,
| crawler controls, reports, or intelligence settings to public/student roles.
*/
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::prefix('market-intelligence')->group(function () {
        Route::get('/dashboard', [IntelligenceController::class, 'dashboard']);

        Route::apiResource('competitors', CompetitorController::class)->except(['destroy']);
        Route::delete('/competitors/{competitor}', [CompetitorController::class, 'destroy'])
            ->middleware('role:admin');

        Route::get('/social', [IntelligenceController::class, 'social']);
        Route::get('/social/{id}/metrics', [IntelligenceController::class, 'socialMetrics']);
        Route::get('/websites', [IntelligenceController::class, 'websites']);
        Route::get('/crawlers', [IntelligenceController::class, 'crawlers']);
        Route::post('/crawlers/trigger', [IntelligenceController::class, 'triggerCrawler'])
            ->middleware(['role:admin', 'throttle:ai']);
        Route::get('/insights', [IntelligenceController::class, 'insights']);
        Route::get('/reports', [IntelligenceController::class, 'reports']);
        Route::get('/alerts', [IntelligenceController::class, 'alerts']);
        Route::get('/settings', [IntelligenceController::class, 'settings']);
        Route::post('/settings', [IntelligenceController::class, 'updateSettings'])
            ->middleware('role:admin');
    });

    // Backward-compatible direct competitor routes used by the CMS.
    Route::apiResource('competitors', CompetitorController::class)->except(['destroy']);
    Route::delete('/competitors/{competitor}', [CompetitorController::class, 'destroy'])
        ->middleware('role:admin');
});
