<?php

use App\Http\Controllers\Api\V1\Admin\AutosaveSettingsController;
use Illuminate\Support\Facades\Route;

// Admin autosave settings management (admin only)
Route::middleware(['auth:sanctum', 'verified', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/autosave-settings', [AutosaveSettingsController::class, 'index']);
        Route::post('/autosave-settings', [AutosaveSettingsController::class, 'store']);
        Route::get('/autosave-settings/{id}', [AutosaveSettingsController::class, 'show']);
        Route::put('/autosave-settings/{id}', [AutosaveSettingsController::class, 'update']);
        Route::delete('/autosave-settings/{id}', [AutosaveSettingsController::class, 'destroy']);
    });

// Public endpoint for students to get active autosave settings
Route::get('/autosave-settings/active', [AutosaveSettingsController::class, 'getActive']);
