<?php

/*
|--------------------------------------------------------------------------
| Legacy backward-compatible routes - points to original controllers
|--------------------------------------------------------------------------
|
| This file preserves ALL the original /api/ routes for backward compatibility.
| These routes point to the ORIGINAL controllers (not the V1 ones).
| The V1 routes are served from /api/v1/ via RouteServiceProvider.
|
*/

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])
    ->middleware('throttle:3,1');

Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::post('/forgot-password', [\App\Http\Controllers\AuthController::class, 'forgotPassword'])
    ->middleware('throttle:3,1');

Route::post('/reset-password', [\App\Http\Controllers\AuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1');

// Google OAuth
Route::get('/auth/google', [\App\Http\Controllers\GoogleAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [\App\Http\Controllers\GoogleAuthController::class, 'handleGoogleCallback']);
Route::post('/auth/google/mobile', [\App\Http\Controllers\GoogleAuthController::class, 'handleGoogleMobile']);

// Protected Auth
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile']);
    Route::get('/auth/me', [\App\Http\Controllers\AuthController::class, 'profile']);
    Route::put('/profile', [\App\Http\Controllers\AuthController::class, 'updateProfile']);
    Route::post('/change-password', [\App\Http\Controllers\AuthController::class, 'changePassword']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
    Route::post('/logout-all', [\App\Http\Controllers\AuthController::class, 'logoutAll']);

    // Google Account Linking
    Route::get('/auth/google/link', [\App\Http\Controllers\GoogleAuthController::class, 'linkGoogleAccount']);
    Route::get('/auth/google/link/callback', [\App\Http\Controllers\GoogleAuthController::class, 'handleLinkCallback']);
    Route::post('/auth/google/unlink', [\App\Http\Controllers\GoogleAuthController::class, 'unlinkGoogleAccount']);
    Route::post('/auth/google/check', [\App\Http\Controllers\GoogleAuthController::class, 'checkGoogleLink']);
});

/*
|--------------------------------------------------------------------------
| Common Routes
|--------------------------------------------------------------------------
*/

Route::get('/homepage', [\App\Http\Controllers\HomepageController::class, 'index']);
Route::get('/platform-stats', [\App\Http\Controllers\PlatformStatsController::class, 'index']);

Route::get('/dept-list', function () {
    return response()->json(\App\Models\Department::orderBy('name')->with(['college', 'exams.category'])->get());
});

Route::get('/departments/public', function () {
    try {
        $departments = \App\Models\Department::orderBy('name')
            ->withCount('exams')
            ->get();
        foreach ($departments as $dept) {
            try { $dept->load('college'); } catch (\Exception $e) { \Log::warning('Failed to load college for department ' . $dept->id); }
        }
        return response()->json(['success' => true, 'data' => $departments]);
    } catch (\Exception $e) {
        \Log::error('Failed to fetch departments: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Failed to load departments', 'error' => $e->getMessage()], 500);
    }
});

Route::get('/general/info', [\App\Http\Controllers\UserController::class, 'generalInfo']);

// Protected Common Routes
Route::middleware('auth:sanctum')->group(function () {
    // User Activity Logs
    Route::get('/user-activity-logs', [\App\Http\Controllers\UserActivityLogController::class, 'index']);
    Route::post('/user-activity-logs', [\App\Http\Controllers\UserActivityLogController::class, 'store']);
    Route::get('/user-activity-logs/recent', [\App\Http\Controllers\UserActivityLogController::class, 'getRecent']);
    Route::get('/user-activity-logs/{id}', [\App\Http\Controllers\UserActivityLogController::class, 'show']);
    Route::put('/user-activity-logs/{id}', [\App\Http\Controllers\UserActivityLogController::class, 'update']);
    Route::delete('/user-activity-logs/{id}', [\App\Http\Controllers\UserActivityLogController::class, 'destroy']);

    Route::get('/activities/recent', [\App\Http\Controllers\UserActivityLogController::class, 'getRecent']);
    Route::get('/activities/student/{studentId}', [\App\Http\Controllers\UserActivityLogController::class, 'getStudentLogs']);
    Route::get('/activities/type/{type}', [\App\Http\Controllers\UserActivityLogController::class, 'getByType']);

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount']);
    Route::put('/notifications/{id}/mark-as-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::put('/notifications/mark-all-as-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy']);

    // Milestones
    Route::get('/milestones', [\App\Http\Controllers\MilestoneController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| College Routes
|--------------------------------------------------------------------------
*/

Route::get('/colleges', [\App\Http\Controllers\CollegeController::class, 'index']);
Route::get('/colleges/{id}', [\App\Http\Controllers\CollegeController::class, 'show']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/colleges/list-all', [\App\Http\Controllers\CollegeController::class, 'listAll']);
    Route::post('/colleges', [\App\Http\Controllers\CollegeController::class, 'store']);
    Route::put('/colleges/{id}', [\App\Http\Controllers\CollegeController::class, 'update']);
    Route::delete('/colleges/{id}', [\App\Http\Controllers\CollegeController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::get('/colleges/list-all', [\App\Http\Controllers\CollegeController::class, 'listAll']);
});

/*
|--------------------------------------------------------------------------
| Department Routes
|--------------------------------------------------------------------------
*/

Route::get('/departments', [\App\Http\Controllers\DepartmentController::class, 'index']);
Route::get('/departments/{id}', [\App\Http\Controllers\DepartmentController::class, 'show']);
Route::get('/colleges/{id}/departments', [\App\Http\Controllers\DepartmentController::class, 'indexByCollege']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/departments/list-all', [\App\Http\Controllers\DepartmentController::class, 'listAll']);
    Route::post('/departments', [\App\Http\Controllers\DepartmentController::class, 'store']);
    Route::put('/departments/{id}', [\App\Http\Controllers\DepartmentController::class, 'update']);
    Route::delete('/departments/{id}', [\App\Http\Controllers\DepartmentController::class, 'destroy']);
    Route::get('/colleges/{collegeId}/departments', [\App\Http\Controllers\DepartmentController::class, 'indexByCollege']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::get('/departments/list-all', [\App\Http\Controllers\DepartmentController::class, 'listAll']);
    Route::get('/colleges/{collegeId}/departments', [\App\Http\Controllers\DepartmentController::class, 'indexByCollege']);
});

/*
|--------------------------------------------------------------------------
| Topic Routes
|--------------------------------------------------------------------------
*/

Route::get('/topics', [\App\Http\Controllers\TopicController::class, 'index']);
Route::get('/topics/{id}', [\App\Http\Controllers\TopicController::class, 'show']);
Route::get('/topics/grouped', [\App\Http\Controllers\TopicController::class, 'getGrouped']);

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/topics', [\App\Http\Controllers\TopicController::class, 'store']);
    Route::put('/admin/topics/{id}', [\App\Http\Controllers\TopicController::class, 'update']);
    Route::delete('/admin/topics/{id}', [\App\Http\Controllers\TopicController::class, 'destroy']);

    Route::get('/topics/with-many-questions', [\App\Http\Controllers\TopicController::class, 'getTopicsWithManyQuestions']);
    Route::get('/topics/{id}/questions', [\App\Http\Controllers\TopicController::class, 'getTopicWithQuestions']);
    Route::get('/topics/search', [\App\Http\Controllers\TopicController::class, 'search']);
    Route::get('/topics/active', [\App\Http\Controllers\TopicController::class, 'getActive']);
    Route::get('/topics/difficulty/{difficulty}', [\App\Http\Controllers\TopicController::class, 'getByDifficulty']);
    Route::get('/topics/has-questions', [\App\Http\Controllers\TopicController::class, 'getTopicsWithQuestions']);
    Route::get('/topics/dashboard', [\App\Http\Controllers\TopicController::class, 'getDashboardOverview']);
    Route::get('/topics/category/{categoryId}', [\App\Http\Controllers\TopicController::class, 'getByCategory']);
    Route::get('/topics/statistics', [\App\Http\Controllers\TopicController::class, 'getStatistics']);
});

/*
|--------------------------------------------------------------------------
| Exam Routes
|--------------------------------------------------------------------------
*/

// Public Exams
Route::get('/exams/public', [\App\Http\Controllers\PublicExamController::class, 'index']);
Route::get('/exams/public/categories', [\App\Http\Controllers\PublicExamController::class, 'getCategories']);
Route::get('/exams/public/category/{categoryId}', [\App\Http\Controllers\PublicExamController::class, 'getByCategory']);
Route::get('/exams/public/{id}', [\App\Http\Controllers\PublicExamController::class, 'show']);
Route::get('/exams/public/{id}/questions', [\App\Http\Controllers\PublicExamController::class, 'getQuestions']);
Route::get('/exams/daily-quizzes', [\App\Http\Controllers\ExamController::class, 'getDailyQuizzes']);
Route::get('/exams', [\App\Http\Controllers\ExamController::class, 'index']);
Route::get('/exams/{id}', [\App\Http\Controllers\ExamController::class, 'show']);
Route::get('/exams/{id}/questions', [\App\Http\Controllers\ExamController::class, 'getWithQuestions']);

Route::get('/exams/available', [\App\Http\Controllers\ExamController::class, 'getAvailableExams']);
Route::get('/exams/dashboard', [\App\Http\Controllers\ExamController::class, 'getDashboardOverview']);
Route::get('/exams/creator/{userId}', [\App\Http\Controllers\ExamController::class, 'getByCreator']);
Route::get('/exams/statistics', [\App\Http\Controllers\ExamController::class, 'getWithStatistics']);

// Protected Exam Endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/exams/public/{id}/start', [\App\Http\Controllers\PublicExamController::class, 'startAttempt']);
    Route::post('/exams/public/attempt/{id}/submit', [\App\Http\Controllers\PublicExamController::class, 'submitAttempt']);
});

// Quiz System (Premium)
Route::middleware(['auth:sanctum', 'premium'])->group(function () {
    Route::post('/quiz/exams/{id}/start', [\App\Http\Controllers\QuizAttemptController::class, 'startAttempt']);
    Route::post('/quiz/exams/{id}/submit', [\App\Http\Controllers\QuizAttemptController::class, 'submitAttempt']);
    Route::get('/quiz/exams/{id}/time-remaining', [\App\Http\Controllers\QuizAttemptController::class, 'getTimeRemaining']);
    Route::get('/quiz/history', [\App\Http\Controllers\QuizAttemptController::class, 'getUserHistory']);
    Route::get('/quiz/leaderboard', [\App\Http\Controllers\QuizLeaderboardController::class, 'index']);
    Route::get('/quiz/leaderboard/user/{userId}', [\App\Http\Controllers\QuizLeaderboardController::class, 'getUserDetails']);
});

// Quiz Analytics (Admin)
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/quiz/analytics/today', [\App\Http\Controllers\QuizAnalyticsController::class, 'getToday']);
    Route::get('/quiz/analytics/dashboard', [\App\Http\Controllers\QuizAnalyticsController::class, 'getDashboard']);
    Route::get('/quiz/analytics/7days', [\App\Http\Controllers\QuizAnalyticsController::class, 'getLast7Days']);
    Route::get('/quiz/analytics/30days', [\App\Http\Controllers\QuizAnalyticsController::class, 'getLast30Days']);
    Route::get('/quiz/analytics/range/{startDate}/{endDate}', [\App\Http\Controllers\QuizAnalyticsController::class, 'getRange']);
});

// Multi-Role Exam CRUD
Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/exams', [\App\Http\Controllers\ExamController::class, 'store']);
    Route::put('/exams/{id}', [\App\Http\Controllers\ExamController::class, 'update']);
    Route::patch('/exams/{id}/settings', [\App\Http\Controllers\ExamController::class, 'updateSettings']);
    Route::delete('/exams/{id}', [\App\Http\Controllers\ExamController::class, 'destroy']);
    Route::post('/exams/{id}/send-telegram', [\App\Http\Controllers\ExamController::class, 'sendViaTelegram']);
    Route::post('/exams/{id}/activate', [\App\Http\Controllers\ExamController::class, 'activate']);
    Route::post('/exams/{id}/deactivate', [\App\Http\Controllers\ExamController::class, 'deactivate']);
    Route::post('/exams/{id}/toggle-status', [\App\Http\Controllers\ExamController::class, 'toggleStatus']);
    Route::get('/exams/topics-with-counts', [\App\Http\Controllers\ExamController::class, 'getTopicsWithExamCounts']);

    Route::post('/exams/from-topic', [\App\Http\Controllers\ExamController::class, 'createFromTopic']);
    Route::post('/exams/from-questions', [\App\Http\Controllers\ExamController::class, 'createFromQuestions']);
    Route::get('/exams/search', [\App\Http\Controllers\ExamController::class, 'search']);
    Route::get('/exams/category/{categoryId}', [\App\Http\Controllers\ExamController::class, 'getByCategory']);
    Route::get('/exams/type/{type}', [\App\Http\Controllers\ExamController::class, 'getByType']);
    Route::get('/exams/topic/{topicId}/category/{categoryId}/questions', [\App\Http\Controllers\ExamController::class, 'getQuestionsByTopicAndCategory']);
    Route::get('/exams/questions/by-title/{title}', [\App\Http\Controllers\ExamController::class, 'getQuestionsByExamTitle']);
    Route::get('/exams/{examId}/questions/by-topic', [\App\Http\Controllers\ExamController::class, 'getQuestionsByTopicForExam']);
    Route::get('/exams/category/{categoryId}/top-topics', [\App\Http\Controllers\ExamController::class, 'getTopTopicsByCategory']);
    Route::get('/exams/questions-by-topic', [\App\Http\Controllers\ExamController::class, 'getQuestionsWithSameTopicAcrossExams']);
    Route::get('/exams/by-questions', [\App\Http\Controllers\ExamController::class, 'getByQuestionCount']);
    Route::get('/exams/{id}/statistics', [\App\Http\Controllers\ExamController::class, 'getPerformanceStatistics']);
    Route::get('/exams/{id}/question-analytics', [\App\Http\Controllers\ExamAttemptController::class, 'getQuestionAnalytics']);

    Route::get('/content/exams', [\App\Http\Controllers\ExamController::class, 'index']);
    Route::get('/content/exams/{id}/questions', [\App\Http\Controllers\ExamController::class, 'getWithQuestions']);

    Route::apiResource('exams', \App\Http\Controllers\ExamController::class)->only(['show']);
});

// Exam Attempts
Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('role:student')->group(function () {
        Route::post('/student/exams/{examId}/start', [\App\Http\Controllers\ExamAttemptController::class, 'startExam']);
        Route::post('/student/exams/attempts/{attemptId}/answer', [\App\Http\Controllers\StudentAnswerController::class, 'submitAnswer']);
        Route::post('/student/exams/attempts/{attemptId}/complete', [\App\Http\Controllers\ExamAttemptController::class, 'submitExam']);
        Route::post('/student/exams/attempts/{attemptId}/submit', [\App\Http\Controllers\ExamAttemptController::class, 'submitExam']);
        Route::get('/student/exam-attempts', [\App\Http\Controllers\ExamAttemptController::class, 'getMyAttempts']);
    });

    Route::middleware('roles:admin,student,teacher')->group(function () {
        Route::get('/exam-attempts/by-day-of-week', [\App\Http\Controllers\ExamAttemptController::class, 'getByDayOfWeek']);
        Route::get('/exam-attempts/exam/{examId}', [\App\Http\Controllers\ExamAttemptController::class, 'examAttempts']);
        Route::apiResource('exam-attempts', \App\Http\Controllers\ExamAttemptController::class)->only(['index', 'show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/exam-attempts', [\App\Http\Controllers\ExamAttemptController::class, 'index']);
    });
});

/*
|--------------------------------------------------------------------------
| Exam Category Routes
|--------------------------------------------------------------------------
*/

Route::get('/exam-categories', [\App\Http\Controllers\ExamCategoryController::class, 'index']);
Route::get('/exam-categories/popular', [\App\Http\Controllers\ExamCategoryController::class, 'getPopular']);
Route::get('/exam-categories/test', [\App\Http\Controllers\ExamCategoryController::class, 'testEndpoint']);
Route::get('/exam-categories/statistics', [\App\Http\Controllers\ExamCategoryController::class, 'getWithStatistics']);
Route::get('/exam-categories/distribution', [\App\Http\Controllers\ExamCategoryController::class, 'getCategoryDistribution']);
Route::get('/exam-categories/{id}', [\App\Http\Controllers\ExamCategoryController::class, 'show'])->middleware('exam.category.auth');
Route::get('/exam-categories/{id}/exams', [\App\Http\Controllers\ExamCategoryController::class, 'getExams'])->middleware('exam.category.auth');
Route::get('/categories/current', [\App\Http\Controllers\ExamCategoryController::class, 'current']);

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/exam-categories', [\App\Http\Controllers\ExamCategoryController::class, 'store']);
    Route::put('/exam-categories/{id}', [\App\Http\Controllers\ExamCategoryController::class, 'update']);
    Route::delete('/exam-categories/{id}', [\App\Http\Controllers\ExamCategoryController::class, 'destroy']);
    Route::put('/exam-categories/{id}/activate', [\App\Http\Controllers\ExamCategoryController::class, 'activate']);
    Route::put('/exam-categories/{id}/deactivate', [\App\Http\Controllers\ExamCategoryController::class, 'deactivate']);

    Route::get('/content/exam-categories', [\App\Http\Controllers\ExamCategoryController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder,student,teacher'])->group(function () {
    Route::get('/exam-categories/search', [\App\Http\Controllers\ExamCategoryController::class, 'search']);
    Route::get('/exam-categories/name/{name}', [\App\Http\Controllers\ExamCategoryController::class, 'getByName']);
    Route::get('/exam-categories/topics-questions', [\App\Http\Controllers\ExamCategoryController::class, 'getWithTopicsAndQuestions']);
    Route::get('/exam-categories/exams-questions', [\App\Http\Controllers\ExamCategoryController::class, 'getWithExamsAndQuestions']);
    Route::get('/exam-categories/available-exams', [\App\Http\Controllers\ExamCategoryController::class, 'getWithAvailableExams']);
    Route::get('/exam-categories/dashboard', [\App\Http\Controllers\ExamCategoryController::class, 'getDashboardOverview']);
    Route::get('/exam-categories/{id}/statistics', [\App\Http\Controllers\ExamCategoryController::class, 'getPerformanceStatistics']);
});

/*
|--------------------------------------------------------------------------
| Question Routes
|--------------------------------------------------------------------------
*/

Route::get('/questions/{id}/related', [\App\Http\Controllers\QuestionController::class, 'getWithRelated']);
Route::get('/questions', [\App\Http\Controllers\QuestionController::class, 'index']);
Route::get('/questions/top-five', [\App\Http\Controllers\QuestionController::class, 'getTopFive']);
Route::get('/questions/topic/{topicId}', [\App\Http\Controllers\QuestionController::class, 'getByTopic']);
Route::get('/questions/type/{type}', [\App\Http\Controllers\QuestionController::class, 'getByType']);
Route::get('/questions/approved', [\App\Http\Controllers\QuestionController::class, 'getApproved']);
Route::get('/questions/search', [\App\Http\Controllers\QuestionController::class, 'search']);
Route::get('/questions/random', [\App\Http\Controllers\QuestionController::class, 'getRandom']);
Route::get('/questions/pending', [\App\Http\Controllers\QuestionController::class, 'getPending']);
Route::post('/questions/{id}/submit-answer', [\App\Http\Controllers\QuestionController::class, 'submitAnswer']);
Route::get('/questions/creator/{creatorId}', [\App\Http\Controllers\QuestionController::class, 'getByCreator']);
Route::get('/questions/with-options', [\App\Http\Controllers\QuestionController::class, 'getWithOptions']);
Route::get('/questions/without-options', [\App\Http\Controllers\QuestionController::class, 'getWithoutOptions']);
Route::get('/questions/statistics', [\App\Http\Controllers\QuestionController::class, 'getStatistics']);
Route::get('/questions/exam-prep', [\App\Http\Controllers\QuestionController::class, 'getForExamPrep']);
Route::get('/questions/topic-analytics', [\App\Http\Controllers\QuestionController::class, 'getQuestionsByTopicAnalytics']);
Route::get('/questions/topic/{topicId}/all', [\App\Http\Controllers\QuestionController::class, 'getTopicQuestions']);

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/questions', [\App\Http\Controllers\QuestionController::class, 'store']);
    Route::post('/questions/multiple', [\App\Http\Controllers\QuestionController::class, 'storeMultiple']);
    Route::put('/questions/{id}', [\App\Http\Controllers\QuestionController::class, 'update']);
    Route::delete('/questions/{id}', [\App\Http\Controllers\QuestionController::class, 'destroy']);
    Route::put('/questions/{id}/approve', [\App\Http\Controllers\QuestionController::class, 'approve']);
    Route::put('/questions/{id}/reject', [\App\Http\Controllers\QuestionController::class, 'reject']);
    Route::post('/questions/{id}/improve', [\App\Http\Controllers\QuestionController::class, 'improve']);

    Route::get('/content/questions', [\App\Http\Controllers\QuestionController::class, 'index']);
    Route::apiResource('questions', \App\Http\Controllers\QuestionController::class)->only(['show']);

    Route::post('/questions/bulk-approve', [\App\Http\Controllers\QuestionController::class, 'bulkApprove']);
    Route::post('/questions/bulk-reject', [\App\Http\Controllers\QuestionController::class, 'bulkReject']);
});

// Question Options
Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/question-options', [\App\Http\Controllers\QuestionOptionController::class, 'store']);
    Route::put('/question-options/{id}', [\App\Http\Controllers\QuestionOptionController::class, 'update']);
    Route::delete('/question-options/{id}', [\App\Http\Controllers\QuestionOptionController::class, 'destroy']);

    Route::get('/content/question-options', [\App\Http\Controllers\QuestionOptionController::class, 'index']);
    Route::get('/question-options/question/{questionId}', [\App\Http\Controllers\QuestionOptionController::class, 'getByQuestion']);
    Route::get('/question-options/correct/{questionId}', [\App\Http\Controllers\QuestionOptionController::class, 'getCorrectOptions']);
    Route::get('/question-options/incorrect/{questionId}', [\App\Http\Controllers\QuestionOptionController::class, 'getIncorrectOptions']);
    Route::get('/question-options/exam/{questionId}', [\App\Http\Controllers\QuestionOptionController::class, 'getForExam']);
    Route::get('/question-options/search', [\App\Http\Controllers\QuestionOptionController::class, 'search']);
    Route::get('/question-options/statistics', [\App\Http\Controllers\QuestionOptionController::class, 'getStatistics']);
    Route::get('/question-options/validate/{questionId}', [\App\Http\Controllers\QuestionOptionController::class, 'validateQuestionOptions']);
    Route::apiResource('question-options', \App\Http\Controllers\QuestionOptionController::class)->only(['show']);
});

// Question Statistics (Teacher)
Route::middleware(['auth:sanctum', 'role:teacher'])->group(function () {
    Route::get('/teacher/questions/{questionId}/statistics', [\App\Http\Controllers\QuestionStatisticsController::class, 'getQuestionStats']);
    Route::get('/teacher/exams/{examId}/question-statistics', [\App\Http\Controllers\QuestionStatisticsController::class, 'getExamQuestionStats']);
    Route::get('/teacher/statistics/difficulty-overview', [\App\Http\Controllers\QuestionStatisticsController::class, 'getDifficultyOverview']);
    Route::get('/teacher/exams/{examId}/questions/{questionId}/student-answers', [\App\Http\Controllers\QuestionStatisticsController::class, 'getQuestionStudentAnswers']);
});

// Question Feedback (Student)
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::post('/student/questions/feedback', [\App\Http\Controllers\QuestionFeedbackController::class, 'store']);
    Route::get('/student/questions/feedback', [\App\Http\Controllers\QuestionFeedbackController::class, 'myFeedback']);
});

// Student Answers
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::get('/student/answers', [\App\Http\Controllers\StudentAnswerController::class, 'getMyAnswers']);
    Route::get('/student/answers/performance', [\App\Http\Controllers\StudentAnswerController::class, 'getMyPerformance']);
    Route::post('/student/answers/submit', [\App\Http\Controllers\StudentAnswerController::class, 'submitAnswer']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('student-answers', \App\Http\Controllers\StudentAnswerController::class)->only(['show']);
});

/*
|--------------------------------------------------------------------------
| Question Group Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::apiResource('question-groups', \App\Http\Controllers\QuestionGroupController::class);
});

/*
|--------------------------------------------------------------------------
| Passage Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::get('/passages/list-all', [\App\Http\Controllers\PassageController::class, 'listAll']);
    Route::get('/passages', [\App\Http\Controllers\PassageController::class, 'index']);
    Route::post('/passages', [\App\Http\Controllers\PassageController::class, 'store']);
    Route::get('/passages/{id}', [\App\Http\Controllers\PassageController::class, 'show']);
    Route::put('/passages/{id}', [\App\Http\Controllers\PassageController::class, 'update']);
    Route::delete('/passages/{id}', [\App\Http\Controllers\PassageController::class, 'destroy']);
    Route::get('/passages/{id}/questions', [\App\Http\Controllers\PassageController::class, 'getQuestions']);
});

/*
|--------------------------------------------------------------------------
| Instruction Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::apiResource('instructions', \App\Http\Controllers\InstructionController::class);
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [\App\Http\Controllers\UserController::class, 'studentDashboard']);

    Route::get('/student/exam-preferences', [\App\Http\Controllers\StudentExamPreferenceController::class, 'getMyPreferences']);
    Route::get('/student/exam-preferences/summary', [\App\Http\Controllers\StudentExamPreferenceController::class, 'getMySummary']);

    Route::get('/student/performance', [\App\Http\Controllers\StudentPerformanceController::class, 'getMyPerformance']);
    Route::get('/student/topic-performance', [\App\Http\Controllers\StudentPerformanceController::class, 'searchMyTopicPerformance']);
    Route::get('/student/question-type-analysis', [\App\Http\Controllers\StudentPerformanceController::class, 'getQuestionTypeAnalysis']);

    Route::post('/student/testimonials', [\App\Http\Controllers\StudentTestimonialController::class, 'store']);

    Route::get('/student/activities', [\App\Http\Controllers\UserActivityLogController::class, 'getMyLogs']);
    Route::get('/student/activities/summary', [\App\Http\Controllers\UserActivityLogController::class, 'getMySummary']);
});

// Performance (admin, student, teacher)
Route::middleware(['auth:sanctum', 'roles:admin,student,teacher'])->group(function () {
    Route::get('/performance/me', [\App\Http\Controllers\StudentPerformanceController::class, 'getMyPerformance']);
    Route::get('/performance/student/{studentId}', [\App\Http\Controllers\StudentPerformanceController::class, 'getStudentPerformance']);
    Route::get('/performance/challenge', [\App\Http\Controllers\StudentPerformanceController::class, 'getMyChallengeQuestions']);
    Route::get('/performance/topics/search', [\App\Http\Controllers\StudentPerformanceController::class, 'searchMyTopicPerformance']);
    Route::get('/performance/question-types', [\App\Http\Controllers\StudentPerformanceController::class, 'getQuestionTypeAnalysis']);
});

// Testimonials (Public)
Route::get('/testimonials/published', [\App\Http\Controllers\StudentTestimonialController::class, 'index']);
Route::get('/testimonials', [\App\Http\Controllers\StudentTestimonialController::class, 'index']);
Route::get('/testimonials/featured', [\App\Http\Controllers\StudentTestimonialController::class, 'featured']);

/*
|--------------------------------------------------------------------------
| Subscription Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/subscriptions/my', [\App\Http\Controllers\SubscriptionController::class, 'mySubscription']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'index']);
    Route::get('/admin/users/{id}/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'userSubscriptions']);
    Route::get('/admin/revenue', [\App\Http\Controllers\SubscriptionController::class, 'revenue']);

    Route::post('/admin/users/{id}/make-premium', [\App\Http\Controllers\SubscriptionController::class, 'makePremium']);
    Route::post('/admin/users/{id}/remove-premium', [\App\Http\Controllers\SubscriptionController::class, 'removePremium']);
    Route::post('/admin/users/{id}/giveaway', [\App\Http\Controllers\SubscriptionController::class, 'giveaway']);
});

/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
*/

Route::get('/payment-accounts', [\App\Http\Controllers\PaymentAccountController::class, 'index']);
Route::get('/payment-accounts/{id}', [\App\Http\Controllers\PaymentAccountController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/payments/initialize', [\App\Http\Controllers\PaymentController::class, 'initialize']);
    Route::get('/user/payments', [\App\Http\Controllers\PaymentController::class, 'userPayments']);
    Route::post('/payments/initiate', [\App\Http\Controllers\PaymentController::class, 'initiate']);
    Route::post('/payments/upload-proof', [\App\Http\Controllers\PaymentController::class, 'uploadProof']);
    Route::post('/payments/submit-proof', [\App\Http\Controllers\PaymentController::class, 'submitPaymentProof']);
    Route::get('/payments/my', [\App\Http\Controllers\PaymentController::class, 'myPayments']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/payments', [\App\Http\Controllers\PaymentController::class, 'index']);
    Route::get('/admin/payments/pending', [\App\Http\Controllers\PaymentController::class, 'pending']);
    Route::post('/admin/payments/{id}/approve', [\App\Http\Controllers\PaymentController::class, 'approve']);
    Route::post('/admin/payments/{id}/reject', [\App\Http\Controllers\PaymentController::class, 'reject']);

    Route::get('/admin/payment-accounts', [\App\Http\Controllers\PaymentAccountController::class, 'adminIndex']);
    Route::post('/admin/payment-accounts', [\App\Http\Controllers\PaymentAccountController::class, 'store']);
    Route::put('/admin/payment-accounts/{id}', [\App\Http\Controllers\PaymentAccountController::class, 'update']);
    Route::delete('/admin/payment-accounts/{id}', [\App\Http\Controllers\PaymentAccountController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Plan Routes
|--------------------------------------------------------------------------
*/

Route::get('/plans', [\App\Http\Controllers\PlanController::class, 'index']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/subscription-plans', [\App\Http\Controllers\PlanController::class, 'adminIndex']);
    Route::post('/admin/subscription-plans', [\App\Http\Controllers\PlanController::class, 'store']);
    Route::put('/admin/subscription-plans/{id}', [\App\Http\Controllers\PlanController::class, 'update']);
    Route::delete('/admin/subscription-plans/{id}', [\App\Http\Controllers\PlanController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard']);
    Route::get('/admin/stats', [\App\Http\Controllers\AdminController::class, 'getDashboardStats']);
    Route::get('/admin/detailed-analytics', [\App\Http\Controllers\AdminController::class, 'getDetailedAnalytics']);
    Route::get('/admin/premium-users', [\App\Http\Controllers\AdminController::class, 'getPremiumUsers']);

    Route::get('/admin/users', [\App\Http\Controllers\AdminController::class, 'getAllUsers']);
    Route::get('/admin/users/stats', [\App\Http\Controllers\AdminController::class, 'userStatistics']);

    Route::get('/admin/analytics/users', [\App\Http\Controllers\AnalyticsController::class, 'getUserAnalytics']);
    Route::get('/admin/analytics/exams', [\App\Http\Controllers\AnalyticsController::class, 'getExamAnalytics']);
    Route::get('/admin/analytics/topics', [\App\Http\Controllers\AnalyticsController::class, 'getTopicAnalytics']);
    Route::get('/admin/analytics/questions', [\App\Http\Controllers\AnalyticsController::class, 'getQuestionAnalytics']);
    Route::get('/admin/analytics/dashboard', [\App\Http\Controllers\AnalyticsController::class, 'getDashboard']);
    Route::get('/admin/analytics/revenue', [\App\Http\Controllers\AnalyticsController::class, 'getRevenueAnalytics']);

    Route::get('/admin/exam-categories/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'getCategoryAnalytics']);
    Route::get('/admin/exams/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'getExamAnalytics']);
    Route::get('/admin/dashboard/stats', [\App\Http\Controllers\Admin\AnalyticsController::class, 'getDashboardStats']);

    Route::get('/reports/performance', [\App\Http\Controllers\AdminController::class, 'getDashboardStats']);
});

// Encoder Dashboard
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::get('/encoder/dashboard', [\App\Http\Controllers\UserController::class, 'encoderDashboard']);
});

/*
|--------------------------------------------------------------------------
| Settings Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/settings', [\App\Http\Controllers\Api\V1\Settings\SettingsController::class, 'getSettings']);
    Route::put('/admin/settings', [\App\Http\Controllers\Api\V1\Settings\SettingsController::class, 'updateSettings']);
});

/*
|--------------------------------------------------------------------------
| Media Routes
|--------------------------------------------------------------------------
*/

Route::get('/study-materials', [\App\Http\Controllers\Api\StudyMaterialController::class, 'index']);
Route::get('/study-materials/{studyMaterial}', [\App\Http\Controllers\Api\StudyMaterialController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/study-materials/{studyMaterial}/download', [\App\Http\Controllers\Api\StudyMaterialController::class, 'download']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/study-materials', [\App\Http\Controllers\Api\StudyMaterialController::class, 'store']);
    Route::put('/study-materials/{studyMaterial}', [\App\Http\Controllers\Api\StudyMaterialController::class, 'update']);
    Route::delete('/study-materials/{studyMaterial}', [\App\Http\Controllers\Api\StudyMaterialController::class, 'destroy']);
});

// Templates (Public Read)
Route::get('/template-categories', [\App\Http\Controllers\TemplateCategoryController::class, 'index']);
Route::get('/template-categories/{id}', [\App\Http\Controllers\TemplateCategoryController::class, 'show']);
Route::get('/templates', [\App\Http\Controllers\TemplateController::class, 'index']);
Route::get('/templates/{id}', [\App\Http\Controllers\TemplateController::class, 'show']);
Route::get('/templates/category/{categoryId}', [\App\Http\Controllers\TemplateController::class, 'getByCategory']);

// Templates (Auth Download)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/templates/{id}/download', [\App\Http\Controllers\TemplateController::class, 'download']);
    Route::get('/templates/{id}/download-file', [\App\Http\Controllers\TemplateController::class, 'downloadFile'])->name('templates.download.file');
    Route::get('/my-template-downloads', [\App\Http\Controllers\TemplateController::class, 'getUserDownloads']);
});

/*
|--------------------------------------------------------------------------
| Leaderboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'roles:admin,encoder,student,teacher'])->group(function () {
    Route::get('/leaderboard', [\App\Http\Controllers\LeaderboardController::class, 'index']);
    Route::get('/leaderboard/daily', [\App\Http\Controllers\LeaderboardController::class, 'getDailyLeaderboard']);
    Route::get('/leaderboard/weekly', [\App\Http\Controllers\LeaderboardController::class, 'getWeeklyLeaderboard']);
    Route::get('/leaderboard/monthly', [\App\Http\Controllers\LeaderboardController::class, 'getMonthlyLeaderboard']);
    Route::get('/leaderboard/yearly', [\App\Http\Controllers\LeaderboardController::class, 'getYearlyLeaderboard']);
    Route::get('/leaderboard/all-time', [\App\Http\Controllers\LeaderboardController::class, 'getAllTimeLeaderboard']);
    Route::get('/leaderboard/lifetime', [\App\Http\Controllers\LeaderboardController::class, 'getAllTimeLeaderboard']);
    Route::get('/leaderboard/exam/{examId}', [\App\Http\Controllers\LeaderboardController::class, 'getExamLeaderboard']);
    Route::get('/leaderboard/user/{userId}', [\App\Http\Controllers\LeaderboardController::class, 'getUserPositions']);
    Route::get('/leaderboard/top', [\App\Http\Controllers\LeaderboardController::class, 'getTopPerformers']);
    Route::get('/leaderboard/{id}', [\App\Http\Controllers\LeaderboardController::class, 'show']);

    Route::get('/leaderboard/quiz/category/{categoryId}', [\App\Http\Controllers\LeaderboardController::class, 'getQuizCategoryLeaderboard']);
    Route::get('/leaderboard/quiz/slug/{slug}', [\App\Http\Controllers\LeaderboardController::class, 'getQuizLeaderboardBySlug']);
    Route::get('/leaderboard/quiz/category/{categoryId}/user/{userId}', [\App\Http\Controllers\LeaderboardController::class, 'getUserQuizRank']);
});

/*
|--------------------------------------------------------------------------
| Tutor Routes
|--------------------------------------------------------------------------
*/

Route::get('/tutors/marketplace', [\App\Http\Controllers\TutorController::class, 'getMarketplace']);
Route::get('/tutors', [\App\Http\Controllers\TutorController::class, 'getTutors']);

Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::post('/tutors/profile', [\App\Http\Controllers\TutorController::class, 'createProfile']);
    Route::get('/tutors/profile/{studentId}', [\App\Http\Controllers\TutorController::class, 'getProfile']);
    Route::get('/messages', [\App\Http\Controllers\TutorController::class, 'getMyMessages']);
    Route::post('/messages/send', [\App\Http\Controllers\TutorController::class, 'sendMessage']);
    Route::put('/messages/{id}/read', [\App\Http\Controllers\TutorController::class, 'markMessageAsRead']);
});

/*
|--------------------------------------------------------------------------
| AI Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/ai/explain-question', [\App\Http\Controllers\AIExplanationController::class, 'explainQuestion']);
});

/*
|--------------------------------------------------------------------------
| Delta Sync Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/exams/sync', [\App\Http\Controllers\DeltaSyncController::class, 'syncExams']);
    Route::post('/competitions/sync', [\App\Http\Controllers\DeltaSyncController::class, 'syncCompetitions']);
    Route::post('/submissions/sync', [\App\Http\Controllers\DeltaSyncController::class, 'syncSubmissions']);
    Route::get('/sync/status', [\App\Http\Controllers\DeltaSyncController::class, 'getSyncStatus']);
});

/*
|--------------------------------------------------------------------------
| Telegram Routes
|--------------------------------------------------------------------------
*/

Route::post('/telegram/webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'handleWebhook']);
Route::get('/telegram/set-webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'setWebhook']);

/*
|--------------------------------------------------------------------------
| Ad Routes
|--------------------------------------------------------------------------
*/

Route::get('/ads/active/{placement}', [\App\Http\Controllers\AdController::class, 'getActiveAds']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('ads', \App\Http\Controllers\AdController::class);
    Route::post('/ads/{id}/toggle-active', [\App\Http\Controllers\AdController::class, 'toggleActive']);
    Route::get('/ads/statistics', [\App\Http\Controllers\AdController::class, 'statistics']);
});

/*
|--------------------------------------------------------------------------
| Notification Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount']);
    Route::put('/notifications/{id}/mark-as-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::put('/notifications/mark-all-as-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [\App\Http\Controllers\UserController::class, 'user']);
    Route::post('/user/cv-data', [\App\Http\Controllers\UserController::class, 'saveCvData']);
    Route::get('/user/cv-data', [\App\Http\Controllers\UserController::class, 'getCvData']);
    Route::post('/user/job-preferences', [\App\Http\Controllers\UserController::class, 'saveJobPreferences']);
    Route::get('/user/job-preferences', [\App\Http\Controllers\UserController::class, 'getJobPreferences']);
    Route::post('/user/refine-cv-content', [\App\Http\Controllers\UserController::class, 'refineCvContent']);
    Route::post('/ai/generate-application-letter', [\App\Http\Controllers\UserController::class, 'generateApplicationLetter']);
    Route::get('/user/telegram-link-code', [\App\Http\Controllers\UserController::class, 'getTelegramLinkCode']);
});

// Admin User Management
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index']);
    Route::post('/users', [\App\Http\Controllers\UserController::class, 'store']);
    Route::get('/users/{id}', [\App\Http\Controllers\UserController::class, 'show']);
    Route::put('/users/{id}', [\App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/users/{id}', [\App\Http\Controllers\UserController::class, 'destroy']);
    Route::post('/users/{id}/activate', [\App\Http\Controllers\UserController::class, 'activate']);
    Route::post('/users/{id}/deactivate', [\App\Http\Controllers\UserController::class, 'deactivate']);
    Route::get('/daily-quizzes', [\App\Http\Controllers\ExamController::class, 'getDailyQuizzes']);
});
