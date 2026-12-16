<?php

use App\Http\Controllers\Api\V1\Admin\QuestionReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin: department question review (AI processing batches) - V1
|--------------------------------------------------------------------------
| Export a review package (manifest, curriculum, questions, instructions),
| check and upload the filled package, then approve, reject, skip or flag
| each suggestion. Nothing changes a question without an admin's approval.
*/

Route::prefix('admin/question-review')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/departments/{department}/export/summary', [QuestionReviewController::class, 'exportSummary'])->whereNumber('department');
    Route::get('/departments/{department}/export', [QuestionReviewController::class, 'export'])->whereNumber('department');
    Route::post('/departments/{department}/preview', [QuestionReviewController::class, 'preview'])->whereNumber('department');
    Route::post('/departments/{department}/import', [QuestionReviewController::class, 'import'])->whereNumber('department');
    Route::get('/batches', [QuestionReviewController::class, 'batches']);
    Route::get('/batches/{batch}', [QuestionReviewController::class, 'show'])->whereNumber('batch');
    Route::get('/batches/{batch}/items', [QuestionReviewController::class, 'items'])->whereNumber('batch');
    Route::get('/batches/{batch}/items/{item}', [QuestionReviewController::class, 'item'])->whereNumber('batch')->whereNumber('item');
    Route::post('/batches/{batch}/decide', [QuestionReviewController::class, 'decide'])->whereNumber('batch');
    Route::post('/batches/{batch}/approve-all', [QuestionReviewController::class, 'approveAll'])->whereNumber('batch');
    Route::post('/batches/{batch}/cancel', [QuestionReviewController::class, 'cancel'])->whereNumber('batch');
});
