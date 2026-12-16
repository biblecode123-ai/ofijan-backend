<?php

use App\Http\Controllers\Api\V1\PastPaper\PastPaperController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Past Paper Routes - V1
|--------------------------------------------------------------------------
| Public reads (free questions are indexable). Premium images are served only
| through short-lived signed URLs handed out by GET /past-papers/{slug}.
*/

Route::middleware('throttle:exam-content')->group(function () {
    Route::get('/past-papers/departments', [PastPaperController::class, 'departments']);
    Route::get('/past-papers', [PastPaperController::class, 'index']);
    Route::get('/past-papers/image/{image}', [PastPaperController::class, 'image'])
        ->middleware('signed')
        ->name('past-papers.image');
    Route::get('/past-papers/{slug}', [PastPaperController::class, 'show'])
        ->where('slug', '[a-z0-9-]+');
});
