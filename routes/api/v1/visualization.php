<?php

use App\Http\Controllers\Api\V1\Visualization\VisualizationController;
use Illuminate\Support\Facades\Route;

Route::prefix('visualization')->group(function () {
    Route::post('/question/{id}/generate', [VisualizationController::class, 'generateForQuestion']);
});

Route::middleware(['auth:sanctum'])->prefix('visualization')->group(function () {
    Route::get('/question/{id}', [VisualizationController::class, 'getByQuestion']);
    Route::post('/question/{id}/regenerate', [VisualizationController::class, 'regenerateForQuestion']);
    Route::delete('/question/{id}', [VisualizationController::class, 'deleteForQuestion']);

    Route::post('/batch-generate', [VisualizationController::class, 'batchGenerate']);

    Route::post('/exam/{examId}/generate', [VisualizationController::class, 'generateForExam']);
    Route::post('/chapter/{chapterId}/generate', [VisualizationController::class, 'generateForChapter']);
    Route::post('/subject/{courseId}/generate', [VisualizationController::class, 'generateForSubject']);

    Route::post('/import/{documentId}', [VisualizationController::class, 'generateForImport']);
});
