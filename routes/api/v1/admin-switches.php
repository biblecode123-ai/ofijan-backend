<?php

use App\Http\Controllers\Api\V1\Admin\FeatureSwitchController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/feature-switches')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [FeatureSwitchController::class, 'index']);
    Route::patch('/{key}', [FeatureSwitchController::class, 'update'])->where('key', '[a-z_]+');
});
