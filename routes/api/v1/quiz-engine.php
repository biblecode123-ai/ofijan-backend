<?php

use App\Http\Controllers\Api\V1\QuizEngine\AdminLeagueController;
use App\Http\Controllers\Api\V1\QuizEngine\AdminQuizController;
use App\Http\Controllers\Api\V1\QuizEngine\GamificationController;
use App\Http\Controllers\Api\V1\QuizEngine\QuizEngineController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Quiz Engine Routes - V1
|--------------------------------------------------------------------------
| Dedicated time-bound quiz engine (24h publish window + per-attempt timer).
| This engine is independent from StudyQuiz / legacy exam attempts.
*/

// Public: list currently available quizzes (lightweight, no authorization).
Route::get('/quiz-engine/quizzes', [QuizEngineController::class, 'index']);

// Admin: full quiz lifecycle.
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('quiz-engine/admin')->group(function () {
    Route::get('/quizzes', [AdminQuizController::class, 'index']);
    Route::get('/quizzes/{quiz}', [AdminQuizController::class, 'show']);
    Route::post('/quizzes', [AdminQuizController::class, 'store']);
    Route::put('/quizzes/{quiz}', [AdminQuizController::class, 'update']);
    Route::post('/quizzes/{quiz}/publish', [AdminQuizController::class, 'publish']);
    // Reopens an EXPIRED quiz with a fresh availability window; history preserved.
    Route::post('/quizzes/{quiz}/reactivate', [AdminQuizController::class, 'reactivate']);
    Route::post('/quizzes/{quiz}/archive', [AdminQuizController::class, 'archive']);
    Route::delete('/quizzes/{quiz}', [AdminQuizController::class, 'destroy']);

    // League tiers are open-ended: any admin may create arbitrary leagues
    // (Science, Social Science, Haramaya University, Football Fan, ...).
    Route::get('/leagues', [AdminLeagueController::class, 'index']);
    Route::post('/leagues', [AdminLeagueController::class, 'store']);
    Route::put('/leagues/{league}', [AdminLeagueController::class, 'update']);
    Route::delete('/leagues/{league}', [AdminLeagueController::class, 'destroy']);
    Route::get('/leagues/{league}/participants', [AdminLeagueController::class, 'participants']);
    Route::post('/leagues/{league}/participants', [AdminLeagueController::class, 'addParticipant']);
    Route::delete('/leagues/{league}/participants/{student}', [AdminLeagueController::class, 'removeParticipant']);
});

// Student: start / resume / answer / submit / result. Ownership is enforced server-side.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/quiz-engine/quizzes/{quiz}/start', [QuizEngineController::class, 'start']);
    Route::post('/quiz-engine/quizzes/{quiz}/resume', [QuizEngineController::class, 'resume']);
    Route::get('/quiz-engine/attempts/{attempt}', [QuizEngineController::class, 'attempt']);
    // Rate-limited: the answer autosave endpoint is the only write-heavy student
    // route (fires on every option selection). 60/min per client comfortably
    // covers a full attempt while capping scripted hammering.
    Route::post('/quiz-engine/attempts/{attempt}/answers', [QuizEngineController::class, 'answer'])
        ->middleware('throttle:60,1');
    Route::post('/quiz-engine/attempts/{attempt}/submit', [QuizEngineController::class, 'submit']);
    Route::get('/quiz-engine/attempts/{attempt}/result', [QuizEngineController::class, 'result']);

    // Student history + aggregate statistics (own data only).
    Route::get('/quiz-engine/history', [QuizEngineController::class, 'history']);
    Route::get('/quiz-engine/stats', [QuizEngineController::class, 'stats']);

    // Gamification read endpoints: league tiers, leaderboard, profile.
    Route::get('/quiz-engine/leagues', [GamificationController::class, 'leagues']);
    // Students can join MANY leagues at once and compete on each league's
    // XP + speed boards. Join/leave are idempotent and rate-limited.
    Route::post('/quiz-engine/leagues/{league}/join', [GamificationController::class, 'join'])
        ->middleware('throttle:20,1');
    Route::delete('/quiz-engine/leagues/{league}/leave', [GamificationController::class, 'leave'])
        ->middleware('throttle:20,1');
    Route::get('/quiz-engine/leaderboard', [GamificationController::class, 'leaderboard']);
    Route::get('/quiz-engine/leaderboard/speed', [GamificationController::class, 'speedLeaderboard']);
    Route::get('/quiz-engine/leaderboard/streak', [GamificationController::class, 'streakLeaderboard']);
    Route::get('/quiz-engine/me', [GamificationController::class, 'me']);
});