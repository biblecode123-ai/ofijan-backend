<?php

use App\Http\Controllers\Api\V1\AIImport\AIImportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AI Import Routes - V1
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('ai-import')->group(function () {
    Route::post('/upload', [AIImportController::class, 'upload']);
    Route::get('/', [AIImportController::class, 'index']);
    Route::get('/documents', [AIImportController::class, 'index']);
    Route::get('/history', [AIImportController::class, 'history']);
    Route::get('/{id}', [AIImportController::class, 'show']);
    Route::post('/{id}/process', [AIImportController::class, 'process']);
    Route::get('/{id}/preview', [AIImportController::class, 'preview']);
    Route::post('/{id}/import', [AIImportController::class, 'import']);
    Route::post('/{id}/retry', [AIImportController::class, 'retry']);
    Route::delete('/{id}', [AIImportController::class, 'destroy']);
});
