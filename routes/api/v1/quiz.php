<?php

use App\Http\Controllers\Api\V1\Quiz\AdminQuizController;
use App\Http\Controllers\Api\V1\Quiz\LeagueController;
use App\Http\Controllers\Api\V1\Quiz\QuizController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Quiz Routes - V1
|--------------------------------------------------------------------------
| Quiz is an Exam Category ('quiz'). These routes add the quiz-specific
| availability / attempt / XP / streak / league surface on top of the
| existing Exam system.
|
| Route order matters: literal segments (/my, /leaderboard, /attempts) must be
| registered BEFORE the parameterized /{id} routes.
*/

Route::middleware('auth:sanctum')->group(function () {
    // Quizzes
    Route::get('/quizzes', [QuizController::class, 'index']);
    Route::get('/quizzes/leaderboard/xp', [QuizController::class, 'xpLeaderboard']);
    Route::get('/quizzes/my/streak', [QuizController::class, 'myStreak']);
    Route::get('/quizzes/my/xp-history', [QuizController::class, 'xpHistory']);
    Route::get('/quizzes/my/xp-rank', [QuizController::class, 'myXpRank']);
    Route::get('/quizzes/attempts/{attemptId}', [QuizController::class, 'attempt']);
    Route::post('/quizzes/attempts/{attemptId}/submit', [QuizController::class, 'submit']);
    Route::get('/quizzes/attempts/{attemptId}/result', [QuizController::class, 'result']);
    Route::get('/quizzes/{id}', [QuizController::class, 'show']);
    Route::post('/quizzes/{id}/start', [QuizController::class, 'start']);

    // Leagues (student)
    Route::get('/leagues/me', [LeagueController::class, 'myLeagues']);
    Route::get('/leagues', [LeagueController::class, 'index']);
    Route::get('/leagues/{id}', [LeagueController::class, 'show']);
    Route::get('/leagues/{id}/leaderboard', [LeagueController::class, 'leaderboard']);
    Route::post('/leagues/{id}/join', [LeagueController::class, 'join']);
});

// Admin (CMS) — leagues + streak milestone configuration
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('admin')->group(function () {
    Route::get('/leagues', [AdminQuizController::class, 'leagues']);
    Route::post('/leagues', [AdminQuizController::class, 'storeLeague']);
    Route::put('/leagues/{id}', [AdminQuizController::class, 'updateLeague']);
    Route::delete('/leagues/{id}', [AdminQuizController::class, 'destroyLeague']);
    Route::get('/leagues/{id}/leaderboard', [AdminQuizController::class, 'leagueLeaderboard']);

    Route::get('/streak-milestones', [AdminQuizController::class, 'milestones']);
    Route::post('/streak-milestones', [AdminQuizController::class, 'storeMilestone']);
    Route::put('/streak-milestones/{id}', [AdminQuizController::class, 'updateMilestone']);
    Route::delete('/streak-milestones/{id}', [AdminQuizController::class, 'destroyMilestone']);
});
