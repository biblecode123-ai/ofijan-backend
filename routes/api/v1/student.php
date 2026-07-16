<?php

use App\Http\Controllers\Api\V1\Student\StudentExamPreferenceController;
use App\Http\Controllers\Api\V1\Student\StudentPerformanceController;
use App\Http\Controllers\Api\V1\Student\StudentTestimonialController;
use App\Http\Controllers\Api\V1\Student\UserController;
use App\Http\Controllers\Api\V1\Common\UserActivityLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Student Routes - V1
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    // Student dashboard
    Route::get('/student/dashboard', [UserController::class, 'studentDashboard']);

    // Student exam preferences
    Route::get('/student/exam-preferences', [StudentExamPreferenceController::class, 'getMyPreferences']);
    Route::get('/student/exam-preferences/summary', [StudentExamPreferenceController::class, 'getMySummary']);

    // Student performance
    Route::get('/student/performance', [StudentPerformanceController::class, 'getMyPerformance']);
    Route::get('/student/topic-performance', [StudentPerformanceController::class, 'searchMyTopicPerformance']);
    Route::get('/student/question-type-analysis', [StudentPerformanceController::class, 'getQuestionTypeAnalysis']);

    // Student testimonials
    Route::post('/student/testimonials', [StudentTestimonialController::class, 'store']);

    // Student activity logs
    Route::get('/student/activities', [UserActivityLogController::class, 'getMyLogs']);
    Route::get('/student/activities/summary', [UserActivityLogController::class, 'getMySummary']);
});

// ---------- PERFORMANCE (admin, student, teacher) ----------
Route::middleware(['auth:sanctum', 'roles:admin,student,teacher'])->group(function () {
    Route::get('/performance/me', [StudentPerformanceController::class, 'getMyPerformance']);
    Route::get('/performance/student/{studentId}', [StudentPerformanceController::class, 'getStudentPerformance']);
    Route::get('/performance/challenge', [StudentPerformanceController::class, 'getMyChallengeQuestions']);
    Route::get('/performance/topics/search', [StudentPerformanceController::class, 'searchMyTopicPerformance']);
    Route::get('/performance/question-types', [StudentPerformanceController::class, 'getQuestionTypeAnalysis']);
});

// ---------- TESTIMONIALS (Public) ----------
Route::get('/testimonials/published', [StudentTestimonialController::class, 'index']);
Route::get('/testimonials', [StudentTestimonialController::class, 'index']);
Route::get('/testimonials/featured', [StudentTestimonialController::class, 'featured']);
