<?php

use App\Http\Controllers\Api\V1\Ad\AdController;
use App\Http\Middleware\BumpAdCacheVersion;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Legacy ads admin CRUD (/ads)
|--------------------------------------------------------------------------
| Shared by routes/api/v1/ad.php (/api/v1/ads) and routes/api/legacy.php
| (/api/ads) so both behave the same. Static paths are registered before
| the {ad} wildcard routes, otherwise /ads/statistics is read as an id.
*/

Route::middleware(['auth:sanctum', 'role:admin', BumpAdCacheVersion::class])->group(function () {
    Route::get('/ads/statistics', [AdController::class, 'statistics']);
    Route::get('/ads', [AdController::class, 'index']);
    Route::post('/ads', [AdController::class, 'store']);
    Route::get('/ads/{ad}', [AdController::class, 'show'])->whereNumber('ad');
    Route::match(['put', 'patch'], '/ads/{ad}', [AdController::class, 'update'])->whereNumber('ad');
    // Multipart updates: POST + _method=PUT (also accepted without _method).
    Route::post('/ads/{ad}', [AdController::class, 'update'])->whereNumber('ad');
    Route::delete('/ads/{ad}', [AdController::class, 'destroy'])->whereNumber('ad');
    Route::post('/ads/{ad}/toggle-active', [AdController::class, 'toggleActive'])->whereNumber('ad');
    Route::post('/ads/{ad}/toggle', [AdController::class, 'toggleActive'])->whereNumber('ad');
    Route::delete('/ads/{ad}/media/{media}', [AdController::class, 'destroyMedia'])->whereNumber('ad')->whereNumber('media');
});
