<?php

use App\Http\Controllers\Api\V1\StandaloneQuiz\AdminStandaloneQuizController;
use App\Http\Controllers\Api\V1\StandaloneQuiz\StandaloneQuizQuestionBankController;
use App\Http\Controllers\Api\V1\StandaloneQuiz\StudentStandaloneQuizController;
use Illuminate\Support\Facades\Route;

// Isolated Quiz module: all persistence uses standalone_quiz_* tables.
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('admin/standalone-quizzes')->group(function () {
    Route::get('/', [AdminStandaloneQuizController::class, 'index']);
    Route::post('/', [AdminStandaloneQuizController::class, 'store']);
    Route::get('/{id}', [AdminStandaloneQuizController::class, 'show'])->whereNumber('id');
    Route::put('/{id}', [AdminStandaloneQuizController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [AdminStandaloneQuizController::class, 'destroy'])->whereNumber('id');
    Route::post('/{id}/publish', [AdminStandaloneQuizController::class, 'publish'])->whereNumber('id');
    Route::get('/{id}/report', [AdminStandaloneQuizController::class, 'report'])->whereNumber('id');
    Route::post('/{id}/duplicate', [AdminStandaloneQuizController::class, 'duplicate'])->whereNumber('id');
    // Reuse questions from the question bank (read-only; real exams excluded).
    Route::get('/question-bank/exams', [StandaloneQuizQuestionBankController::class, 'exams']);
    Route::get('/question-bank/exams/{examId}/questions', [StandaloneQuizQuestionBankController::class, 'questions'])->whereNumber('examId');
    Route::post('/question-bank/drafts', [StandaloneQuizQuestionBankController::class, 'drafts']);
});

// Public list (league pages, live board): titles and windows only, no questions.
Route::middleware(['throttle:60,1'])->get('standalone-quizzes/public', [StudentStandaloneQuizController::class, 'publicIndex']);

Route::middleware(['auth:sanctum', 'role:student'])->prefix('standalone-quizzes')->group(function () {
    Route::get('/', [StudentStandaloneQuizController::class, 'index']);
    Route::get('/history', [StudentStandaloneQuizController::class, 'history']);
    Route::get('/leaderboard', [StudentStandaloneQuizController::class, 'leaderboard']);
    Route::get('/my/streak', [StudentStandaloneQuizController::class, 'myStreak']);
    Route::get('/{id}/leaderboard', [StudentStandaloneQuizController::class, 'quizLeaderboard'])->whereNumber('id');
    Route::get('/{id}', [StudentStandaloneQuizController::class, 'show'])->whereNumber('id');
    Route::post('/{id}/start', [StudentStandaloneQuizController::class, 'start'])->whereNumber('id');
    Route::get('/attempts/{attemptId}', [StudentStandaloneQuizController::class, 'attempt'])->whereNumber('attemptId');
    Route::post('/attempts/{attemptId}/answers', [StudentStandaloneQuizController::class, 'saveAnswer'])->whereNumber('attemptId');
    Route::post('/attempts/{attemptId}/submit', [StudentStandaloneQuizController::class, 'submit'])->whereNumber('attemptId');
});
