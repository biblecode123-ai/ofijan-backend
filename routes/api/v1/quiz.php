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

/*
| Public, read-only browse surface. Lets logged-out visitors see which
| quizzes are live without an account. QuizController::index is null-user
| safe: my_attempt stays null and the audience filter limits results to
| public quizzes only — no attempt/XP data is ever exposed here.
| Registered BEFORE the auth group so /quizzes/public isn't captured by
| the parameterized /quizzes/{id} route.
*/
Route::get('/quizzes/public', [QuizController::class, 'index']);

// Public single-quiz detail for logged-out visitors — show() is null-user safe
// (my_attempt stays null, is_member false). Registered BEFORE the auth group
// so the parameterized /quizzes/{id} route can't shadow it.
Route::get('/quizzes/public/{id}', [QuizController::class, 'show']);

/*
| Public league + ranking surface. Readable without an account so the
| leagues pages can be shared and the live view can run on a stream.
| Signed-in students (Bearer token) still get their own memberships and
| "me" rows — the controllers resolve the optional sanctum user.
*/
Route::middleware('throttle:120,1')->group(function () {
    Route::get('/quizzes/{id}/leaderboard', [QuizController::class, 'quizLeaderboard'])->whereNumber('id');
    Route::get('/leagues', [LeagueController::class, 'index']);
    Route::get('/leagues/{id}', [LeagueController::class, 'show'])->whereNumber('id');
    Route::get('/leagues/{id}/leaderboard', [LeagueController::class, 'leaderboard'])->whereNumber('id');
    Route::get('/leagues/{id}/live', [LeagueController::class, 'live'])->whereNumber('id');
});

Route::middleware('auth:sanctum')->group(function () {
    // Quizzes
    Route::get('/quizzes', [QuizController::class, 'index']);
    Route::get('/quizzes/leaderboard/xp', [QuizController::class, 'xpLeaderboard']);
    Route::get('/quizzes/my/streak', [QuizController::class, 'myStreak']);
    Route::get('/quizzes/my/xp-history', [QuizController::class, 'xpHistory']);
    Route::get('/quizzes/my/xp-rank', [QuizController::class, 'myXpRank']);
    Route::get('/quizzes/my/profile', [QuizController::class, 'myProfile']);
    Route::get('/quizzes/attempts/{attemptId}', [QuizController::class, 'attempt']);
    Route::post('/quizzes/attempts/{attemptId}/submit', [QuizController::class, 'submit']);
    Route::get('/quizzes/attempts/{attemptId}/result', [QuizController::class, 'result']);
    Route::get('/quizzes/{id}', [QuizController::class, 'show']);
    Route::post('/quizzes/{id}/start', [QuizController::class, 'start'])->middleware('department');

    // Leagues (student)
    Route::get('/leagues/me', [LeagueController::class, 'myLeagues']);
    Route::post('/leagues/{id}/join', [LeagueController::class, 'join']);
    Route::post('/leagues/{id}/leave', [LeagueController::class, 'leave']);
});

// Admin (CMS) — leagues + streak milestone configuration + standalone quizzes
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('admin')->group(function () {
    Route::get('/quiz-settings', [AdminQuizController::class, 'quizSettings']);
    Route::put('/quiz-settings', [AdminQuizController::class, 'updateQuizSettings']);
    Route::get('/quizzes/{id}/leaderboard', [AdminQuizController::class, 'quizLeaderboard']);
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

    Route::get('/standalone-quizzes', [AdminQuizController::class, 'standaloneQuizzes']);
    Route::post('/standalone-quizzes', [AdminQuizController::class, 'storeStandaloneQuiz']);
    Route::get('/standalone-quizzes/{id}', [AdminQuizController::class, 'showStandaloneQuiz']);
    Route::put('/standalone-quizzes/{id}', [AdminQuizController::class, 'updateStandaloneQuiz']);
    Route::delete('/standalone-quizzes/{id}', [AdminQuizController::class, 'destroyStandaloneQuiz']);
});

// quiz-engine/* aliases — the CMS calls /api/v1/quiz-engine/admin/leagues; the
// canonical backend route is /api/v1/admin/leagues. These aliases keep the
// deployed CMS working without a second deploy.
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->prefix('quiz-engine/admin')->group(function () {
    Route::get('/quiz-settings', [AdminQuizController::class, 'quizSettings']);
    Route::put('/quiz-settings', [AdminQuizController::class, 'updateQuizSettings']);
    Route::get('/quizzes/{id}/leaderboard', [AdminQuizController::class, 'quizLeaderboard']);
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

    Route::get('/standalone-quizzes', [AdminQuizController::class, 'standaloneQuizzes']);
    Route::post('/standalone-quizzes', [AdminQuizController::class, 'storeStandaloneQuiz']);
    Route::get('/standalone-quizzes/{id}', [AdminQuizController::class, 'showStandaloneQuiz']);
    Route::put('/standalone-quizzes/{id}', [AdminQuizController::class, 'updateStandaloneQuiz']);
    Route::delete('/standalone-quizzes/{id}', [AdminQuizController::class, 'destroyStandaloneQuiz']);
});
