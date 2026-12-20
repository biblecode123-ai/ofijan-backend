<?php

use App\Http\Controllers\Api\V1\Quiz\AdminQuizController;
use App\Http\Controllers\Api\V1\Quiz\LeagueController;
use App\Http\Controllers\Api\V1\Quiz\QuizController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Quiz gamification Routes - V1
|--------------------------------------------------------------------------
| Quizzes themselves are standalone quizzes (routes/api/v1/standalone-quiz.php).
| These routes are the shared gamification around them: leagues and their
| boards, XP, streaks, the quiz rules and streak milestones.
*/

/*
| Public league + ranking surface. Readable without an account so the
| leagues pages can be shared and the live view can run on a stream.
| Signed-in students (Bearer token) still get their own memberships and
| "me" rows — the controllers resolve the optional sanctum user.
*/
Route::middleware('throttle:120,1')->group(function () {
    Route::get('/leagues', [LeagueController::class, 'index']);
    Route::get('/leagues/{id}', [LeagueController::class, 'show'])->whereNumber('id');
    Route::get('/leagues/{id}/leaderboard', [LeagueController::class, 'leaderboard'])->whereNumber('id');
    Route::get('/leagues/{id}/live', [LeagueController::class, 'live'])->whereNumber('id');
});

Route::middleware('auth:sanctum')->group(function () {
    // XP, streak and rank (shared by every quiz)
    Route::get('/quizzes/leaderboard/xp', [QuizController::class, 'xpLeaderboard']);
    Route::get('/quizzes/my/streak', [QuizController::class, 'myStreak']);
    Route::get('/quizzes/my/xp-history', [QuizController::class, 'xpHistory']);
    Route::get('/quizzes/my/xp-rank', [QuizController::class, 'myXpRank']);
    Route::get('/quizzes/my/profile', [QuizController::class, 'myProfile']);

    // Leagues (student)
    Route::get('/leagues/me', [LeagueController::class, 'myLeagues']);
    Route::post('/leagues/{id}/join', [LeagueController::class, 'join']);
    Route::post('/leagues/{id}/leave', [LeagueController::class, 'leave']);
});

// Admin (CMS) — leagues + quiz rules + streak milestones
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('admin')->group(function () {
    Route::get('/quiz-settings', [AdminQuizController::class, 'quizSettings']);
    Route::put('/quiz-settings', [AdminQuizController::class, 'updateQuizSettings']);
    Route::get('/leagues', [AdminQuizController::class, 'leagues']);
    Route::post('/leagues', [AdminQuizController::class, 'storeLeague']);
    Route::put('/leagues/{id}', [AdminQuizController::class, 'updateLeague']);
    Route::delete('/leagues/{id}', [AdminQuizController::class, 'destroyLeague']);
    Route::get('/leagues/{id}/leaderboard', [AdminQuizController::class, 'leagueLeaderboard']);
    Route::get('/leagues/{id}/participants', [AdminQuizController::class, 'leagueParticipants']);
    Route::post('/leagues/{id}/participants', [AdminQuizController::class, 'addLeagueParticipant']);
    Route::delete('/leagues/{id}/participants/{studentId}', [AdminQuizController::class, 'removeLeagueParticipant']);

    Route::get('/streak-milestones', [AdminQuizController::class, 'milestones']);
    Route::post('/streak-milestones', [AdminQuizController::class, 'storeMilestone']);
    Route::put('/streak-milestones/{id}', [AdminQuizController::class, 'updateMilestone']);
    Route::delete('/streak-milestones/{id}', [AdminQuizController::class, 'destroyMilestone']);
});

// quiz-engine/* aliases — the CMS calls /api/v1/quiz-engine/admin/leagues; the
// canonical backend route is /api/v1/admin/leagues. These aliases keep the
// deployed CMS working without a second deploy.
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('quiz-engine/admin')->group(function () {
    Route::get('/quiz-settings', [AdminQuizController::class, 'quizSettings']);
    Route::put('/quiz-settings', [AdminQuizController::class, 'updateQuizSettings']);
    Route::get('/leagues', [AdminQuizController::class, 'leagues']);
    Route::post('/leagues', [AdminQuizController::class, 'storeLeague']);
    Route::put('/leagues/{id}', [AdminQuizController::class, 'updateLeague']);
    Route::delete('/leagues/{id}', [AdminQuizController::class, 'destroyLeague']);
    Route::get('/leagues/{id}/leaderboard', [AdminQuizController::class, 'leagueLeaderboard']);
    Route::get('/leagues/{id}/participants', [AdminQuizController::class, 'leagueParticipants']);
    Route::post('/leagues/{id}/participants', [AdminQuizController::class, 'addLeagueParticipant']);
    Route::delete('/leagues/{id}/participants/{studentId}', [AdminQuizController::class, 'removeLeagueParticipant']);

    Route::get('/streak-milestones', [AdminQuizController::class, 'milestones']);
    Route::post('/streak-milestones', [AdminQuizController::class, 'storeMilestone']);
    Route::put('/streak-milestones/{id}', [AdminQuizController::class, 'updateMilestone']);
    Route::delete('/streak-milestones/{id}', [AdminQuizController::class, 'destroyMilestone']);
});
