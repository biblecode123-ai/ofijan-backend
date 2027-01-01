<?php

use App\Http\Controllers\Api\V1\Visualization\VisualizationController;
use Illuminate\Support\Facades\Route;

// Students may read an existing visualization for a question they can access.
// Creating, replacing, deleting, or bulk-generating shared question-bank
// visualizations is a staff-only content-management operation.
Route::middleware(['auth:sanctum'])->prefix('visualization')->group(function () {
    Route::get('/question/{id}', [VisualizationController::class, 'getByQuestion']);

    Route::middleware(['roles:admin,encoder'])->group(function () {
        Route::post('/question/{id}/generate', [VisualizationController::class, 'generateForQuestion'])
            ->middleware('throttle:ai');
        Route::post('/question/{id}/regenerate', [VisualizationController::class, 'regenerateForQuestion'])
            ->middleware('throttle:ai');
        Route::delete('/question/{id}', [VisualizationController::class, 'deleteForQuestion']);

        Route::post('/batch-generate', [VisualizationController::class, 'batchGenerate'])
            ->middleware('throttle:ai');
        Route::post('/exam/{examId}/generate', [VisualizationController::class, 'generateForExam'])
            ->middleware('throttle:ai');
        Route::post('/chapter/{chapterId}/generate', [VisualizationController::class, 'generateForChapter'])
            ->middleware('throttle:ai');
        Route::post('/subject/{courseId}/generate', [VisualizationController::class, 'generateForSubject'])
            ->middleware('throttle:ai');
        Route::post('/import/{documentId}', [VisualizationController::class, 'generateForImport'])
            ->middleware('throttle:ai');
    });
});
