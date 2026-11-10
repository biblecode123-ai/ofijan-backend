<?php

use App\Http\Controllers\Api\Curriculum\CurriculumImportExportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Curriculum Import / Export Routes - V1
|--------------------------------------------------------------------------
|
| Admins only: the exported document contains the whole curriculum and the
| importer can create or update every level of it.
|
*/

Route::prefix('curriculum')
    ->middleware(['auth:sanctum', 'roles:admin'])
    ->group(function () {
        Route::get('/export', [CurriculumImportExportController::class, 'export']);
        Route::get('/export/{courseId}', [CurriculumImportExportController::class, 'exportCourse'])
            ->whereNumber('courseId');

        // Read-only validation used by the import preview.
        Route::post('/import/validate', [CurriculumImportExportController::class, 'validateImport']);

        Route::post('/import', [CurriculumImportExportController::class, 'import']);
    });
