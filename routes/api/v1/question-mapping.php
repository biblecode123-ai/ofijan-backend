<?php

use App\Http\Controllers\Api\V1\Admin\QuestionCurriculumMappingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin: Question → Curriculum Mapping - V1
|--------------------------------------------------------------------------
| Export a department's curriculum + questions, check a mapped file (dry
| run), apply it (only course/chapter/topic/sub-topic IDs change), list
| batches and undo a batch.
*/

Route::prefix('admin/question-mapping')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/departments/{department}/export', [QuestionCurriculumMappingController::class, 'export']);
    Route::post('/departments/{department}/validate', [QuestionCurriculumMappingController::class, 'validateMapping']);
    Route::post('/departments/{department}/apply', [QuestionCurriculumMappingController::class, 'apply']);
    Route::get('/batches', [QuestionCurriculumMappingController::class, 'batches']);
    Route::post('/batches/{batch}/revert', [QuestionCurriculumMappingController::class, 'revert'])->whereNumber('batch');
});
