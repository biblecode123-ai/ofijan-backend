<?php

use App\Http\Controllers\Api\V1\Admin\StudentManagement\AcademicStructureController;
use App\Http\Controllers\Api\V1\Admin\StudentManagement\StudentImportController;
use App\Http\Controllers\Api\V1\Admin\StudentManagement\StudentProgressionController;
use App\Http\Controllers\Api\V1\Admin\StudentManagement\StudentSectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 — Admin bulk student management
|--------------------------------------------------------------------------
| Registration (CSV/manual staging + commit), section assignment, promotion
| and the academic structure they depend on. Admin-only: the bulk operations
| create accounts and rewrite enrollments.
*/

Route::middleware(['auth:sanctum', 'roles:admin'])
    ->prefix('admin/student-management')
    ->group(function () {
        // Structure the import/promotion screens pick from.
        Route::get('/structure', [AcademicStructureController::class, 'index']);

        Route::post('/programs', [AcademicStructureController::class, 'storeProgram']);
        Route::post('/levels', [AcademicStructureController::class, 'storeLevel']);
        Route::post('/sections', [AcademicStructureController::class, 'storeSection']);
        Route::post('/batches', [AcademicStructureController::class, 'storeBatch']);

        // Bulk registration: preview first, commit a reviewed batch.
        Route::post('/imports/preview', [StudentImportController::class, 'preview']);
        Route::post('/imports/{batch}/commit', [StudentImportController::class, 'commit'])->whereNumber('batch');
        Route::get('/imports/{batch}', [StudentImportController::class, 'show'])->whereNumber('batch');

        // Section rosters and bulk assignment.
        Route::get('/sections/{section}/roster', [StudentSectionController::class, 'roster'])->whereNumber('section');
        Route::post('/sections/{section}/assignments', [StudentSectionController::class, 'assign'])->whereNumber('section');

        // Progression.
        Route::post('/progression/promote', [StudentProgressionController::class, 'promote']);
    });
