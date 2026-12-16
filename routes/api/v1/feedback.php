<?php

use App\Http\Controllers\Api\V1\FeedbackController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC FEEDBACK ROUTES ─────────────────────────────

// POST — submit feedback (requires auth)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/feedback', [FeedbackController::class, 'store']);
});

// GET — list published testimonials (public)
Route::get('/feedback', [FeedbackController::class, 'index']);
Route::get('/feedbacks', [FeedbackController::class, 'index']);

// ─── ADMIN FEEDBACK ROUTES ──────────────────────────────

// /feedbacks/all lists every review, including ones not yet approved, so it
// is admin-only. It used to be public.
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/feedbacks/all', [FeedbackController::class, 'all']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/feedback', [FeedbackController::class, 'all']);
    Route::get('/feedbacks', [FeedbackController::class, 'all']);
    Route::get('/feedbacks/pending', [FeedbackController::class, 'pending']);
    Route::get('/feedbacks/{id}', [FeedbackController::class, 'show']);
    Route::put('/feedbacks/{id}', [FeedbackController::class, 'update']);
    Route::post('/feedbacks/{id}/approve', [FeedbackController::class, 'approve']);
    Route::get('/feedback/statistics', [FeedbackController::class, 'statistics']);
});

// ─── ADMIN > STUDENT TESTIMONIALS (ofijan-cms) ──────────
// Moderation of the reviews shown in "What our students say".

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/student-testimonials')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'index']);
    Route::get('/stats', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'stats']);
    Route::get('/{id}', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'show'])->whereNumber('id');
    Route::patch('/{id}', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'destroy'])->whereNumber('id');
    Route::post('/{id}/approve', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'approve'])->whereNumber('id');
    Route::post('/{id}/reject', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'reject'])->whereNumber('id');
    Route::post('/{id}/feature', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'feature'])->whereNumber('id');
    Route::post('/{id}/unfeature', [\App\Http\Controllers\Api\V1\Admin\StudentTestimonialAdminController::class, 'unfeature'])->whereNumber('id');
});

// ─── ADMIN > EXAM FEEDBACK (ofijan-cms) ─────────────────
// Question reports students send from exams ("wrong answer", "typo", ...).

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/question-feedback')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\V1\Admin\QuestionFeedbackAdminController::class, 'index']);
    Route::get('/stats', [\App\Http\Controllers\Api\V1\Admin\QuestionFeedbackAdminController::class, 'stats']);
    Route::patch('/{id}', [\App\Http\Controllers\Api\V1\Admin\QuestionFeedbackAdminController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [\App\Http\Controllers\Api\V1\Admin\QuestionFeedbackAdminController::class, 'destroy'])->whereNumber('id');
});
