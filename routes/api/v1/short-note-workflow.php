<?php

use App\Http\Controllers\Api\V1\Admin\ShortNoteWorkflowController;
use App\Http\Controllers\Api\V1\Admin\ShortNoteStructuredController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin: Short Notes review workflow - V1
|--------------------------------------------------------------------------
| Staff can see the queue, a note's places and history, set places on notes
| that aren't published, send drafts for review and export a department's
| notes. Only an admin publishes, sends back, archives, applies or turns
| down a revision, or imports a file. Importing never publishes.
*/

Route::prefix('admin/short-notes')->middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::get('/queue', [ShortNoteWorkflowController::class, 'queue']);
    Route::get('/departments/{department}/export', [ShortNoteWorkflowController::class, 'export'])->whereNumber('department');
    Route::get('/{note}/workflow', [ShortNoteWorkflowController::class, 'show'])->whereNumber('note');
    Route::get('/{note}/revisions/{revision}', [ShortNoteWorkflowController::class, 'revision'])->whereNumber('note')->whereNumber('revision');
    Route::get('/{note}/related-questions', [ShortNoteWorkflowController::class, 'relatedQuestions'])->whereNumber('note');
    Route::put('/{note}/places', [ShortNoteWorkflowController::class, 'setPlaces'])->whereNumber('note');
    Route::post('/{note}/submit', [ShortNoteWorkflowController::class, 'submit'])->whereNumber('note');

    Route::middleware('role:admin')->group(function () {
        Route::post('/{note}/publish', [ShortNoteWorkflowController::class, 'publish'])->whereNumber('note');
        Route::post('/{note}/return', [ShortNoteWorkflowController::class, 'returnForChanges'])->whereNumber('note');
        Route::post('/{note}/archive', [ShortNoteWorkflowController::class, 'archive'])->whereNumber('note');
        Route::post('/{note}/revisions/{revision}/apply', [ShortNoteWorkflowController::class, 'applyRevision'])->whereNumber('note')->whereNumber('revision');
        Route::post('/{note}/revisions/{revision}/reject', [ShortNoteWorkflowController::class, 'rejectRevision'])->whereNumber('note')->whereNumber('revision');
        Route::post('/departments/{department}/import/preview', [ShortNoteWorkflowController::class, 'preview'])->whereNumber('department');
        Route::post('/departments/{department}/import', [ShortNoteWorkflowController::class, 'import'])->whereNumber('department');

        // Structured short-note (template) endpoints
        Route::post('/structured/validate', [ShortNoteStructuredController::class, 'validatePayload']);
        Route::post('/structured/import', [ShortNoteStructuredController::class, 'import']);
        Route::post('/structured/import-zip', [ShortNoteStructuredController::class, 'importZip']);
        Route::get('/structured/curriculum/{course}', [ShortNoteStructuredController::class, 'exportCurriculum'])->whereNumber('course');
        Route::post('/structured/sections/{section}/publish', [ShortNoteStructuredController::class, 'publishSection'])->whereNumber('section');
        Route::post('/structured/materials/{material}/publish-all', [ShortNoteStructuredController::class, 'publishAll'])->whereNumber('material');
        Route::post('/structured/materials/{material}/restore-version', [ShortNoteStructuredController::class, 'restoreVersion'])->whereNumber('material');
    });
});
