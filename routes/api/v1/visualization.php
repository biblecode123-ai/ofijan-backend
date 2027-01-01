<?php

use App\\Http\\Controllers\\Api\\V1\\Visualization\\VisualizationController;
use Illuminate\\Support\\Facades\\Route;

// Read-only visualization access is available to authenticated learners and staff.
Route::middleware(['auth:sanctum'])->prefix('visualization')->group(function () {
    Route::get('/question/{id}', [VisualizationController::class, 'getByQuestion']);
});

// AI generation mutates shared question content and can incur provider costs.
// It is restricted to staff; controller checks teacher ownership for question
// and exam scoped operations. Expensive calls use the shared AI throttle.
Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])
    ->prefix('visualization')
    ->group(function () {
        Route::post('/question/{id}/generate', [VisualizationController::class, 'generateForQuestion'])
            ->middleware('throttle:ai');
        Route::post('/question/{id}/regenerate', [VisualizationController::class, 'regenerateForQuestion'])
            ->middleware('throttle:ai');
        Route::delete('/question/{id}', [VisualizationController::class, 'deleteForQuestion'])
            ->middleware('throttle:ai');

        Route::post('/batch-generate', [VisualizationController::class, 'batchGenerate'])
            ->middleware('throttle:ai');
        Route::post('/exam/{examId}/generate', [VisualizationController::class, 'generateForExam'])
            ->middleware('throttle:ai');
        Route::post('/chapter/{chapterId}/generate', [VisualizationController::class, 'generateForChapter'])
            ->middleware('throttle:ai');
        Route::post('/subject/{courseId}/generate', [VisualizationController::class, 'generateForSubject'])
            ->middleware('throttle:ai');
        Route::post('/import/{documentId}', [VisualizationController::class, 'generateForImport'])
            ->middleware(['roles:admin,encoder', 'throttle:ai']);
    });
