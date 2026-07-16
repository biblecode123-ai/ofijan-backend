<?php

use App\Http\Controllers\Api\V1\Settings\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Settings Routes - V1
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/settings', [SettingsController::class, 'getSettings']);
    Route::put('/admin/settings', [SettingsController::class, 'updateSettings']);
});
