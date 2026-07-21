<?php

use App\Http\Controllers\Api\V1\Visualization\VisualizationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('visualization')->group(function () {
    Route::get('/question/{id}', [VisualizationController::class, 'getByQuestion']);
    Route::post('/question/{id}/generate', [VisualizationController::class, 'generateForQuestion']);
    Route::post('/batch-generate', [VisualizationController::class, 'batchGenerate']);
    Route::post('/import/{documentId}', [VisualizationController::class, 'generateForImport']);
});
