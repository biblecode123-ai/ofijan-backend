<?php
/**
 * API Test Script
 * Tests all GET endpoints to identify issues
 */
$baseUrl = 'http://127.0.0.1:8000/api';
$token = env('API_TEST_TOKEN', '');

// All GET endpoints to test
$endpoints = [
    // Content APIs
    'content/daily-quiz-questions',
    'content/daily-quizzes',
    'content/exam-questions',
    'content/exams',
    'content/question-options',
    'content/questions',

    // Main resources
    'ads',
    'answers',
    'categories',
    'daily-quiz-answers',
    'daily-quiz-questions',
    'daily-quizzes',
    'exam-attempts',
    'exam-categories',
    'exam-questions',
    'exams',
    'exams/available',
    'exams/by-questions',
    'exams/dashboard',
    'exams/public',
    'exams/statistics',
    'feedback',
    'leaderboard',
    'leaderboard/all-time',
    'leaderboard/daily',
    'leaderboard/monthly',
    'leaderboard/weekly',
    'posts',
    'question-options',
    'questions',
    'questions/approved',
    'questions/pending',
    'questions/with-options',
    'questions/without-options',
    'scholarship-types',
    'scholarships',
    'student-activity-logs',
    'student-answers',
    'student-exam-preferences',
    'student-scholarship-preferences',
    'tags',
    'telegram-campaigns',
    'telegram-scholarship-notifications',
    'topics',
    'topics/active',
    'topics/statistics',
    'topics/with-questions-count',
    'tutors',
    'users',

    // Public exam endpoints
    'exams/public/categories',
    'exams/public/1',
    'exams/public/1/questions',

    // Leaderboard by exam
    'leaderboard/exam/1',
    'leaderboard/top',

    // Question options
    'question-options/with-images',

    // Features
    'features/active',

    // Categories
    'exam-categories/available-exams',
    'exam-categories/dashboard',
    'exam-categories/exams-questions',
    'exam-categories/statistics',
    'exam-categories/topics-questions',

    // Users
    'user',
    'user/payments',

    // Profile
    'profile',

    // General
    'general/info',

    // Admin
    'admin/dashboard',
    'admin/stats',
    'admin/feature-settings',
    'admin/payment-settings',
    'admin/showcased-students',
];

// Additional endpoints with parameters (will test with ID=1)
$paramEndpoints = [
    // Show endpoints
    'ads/1',
    'categories/1',
    'daily-quiz-answers/1',
    'daily-quiz-questions/1',
    'daily-quizzes/1',
    'exam-categories/1',
    'exam-questions/1',
    'exams/1',
    'exams/1/questions',
    'exams/1/statistics',
    'feedback/1',
    'leaderboard/1',
    'posts/1',
    'question-options/1',
    'questions/1',
    'scholarship-types/1',
    'scholarships/1',
    'student-activity-logs/1',
    'student-answers/1',
    'student-exam-preferences/1',
    'student-scholarship-preferences/1',
    'tags/1',
    'telegram-campaigns/1',
    'telegram-scholarship-notifications/1',
    'topics/1',
    'topics/1/analytics',
    'topics/1/questions',
    'topics/1/questions/approved',
    'users/1',

    // Get by endpoints
    'exams/category/1',
    'exams/type/normal',
    'exams/creator/1',
    'exams/search?query=test',
    'exams/questions/by-title/test',
    'exams/topic/1/category/1/questions',
    'exams/1/questions/by-topic',
    'exams/1/question-analytics',
    'exams/2/top-topics',

    'questions/creator/1',
    'questions/topic/1',
    'questions/type/multiple_choice',
    'questions/search?query=test',
    'questions/random',
    'questions/statistics',
    'questions/exam-prep',

    'daily-quizzes/1/leaderboard',
    'daily-quizzes/today',
    'daily-quizzes/statistics',
    'daily-quizzes/topic/1',
    'daily-quizzes/category/1',
    'daily-quizzes/available-questions',
    'daily-quizzes/by-date-range?start=2024-01-01&end=2024-12-31',

    'exam-attempts/1',
    'exam-attempts/exam/1',
    'exam-attempts/student/1',
    'exam-attempts/ongoing',
    'exam-attempts/performance/1',
    'exam-attempts/1/result',
    'exam-attempts/1/question-analytics',
    'exam-attempts/statistics/1',

    'student-answers/student/1',
    'student-answers/question/1',
    'student-answers/exam-attempt/1',
    'student-answers/correct',
    'student-answers/incorrect',
    'student-answers/confidence/high',
    'student-answers/statistics',
    'student-answers/dashboard',
    'student-answers/search?query=test',
    'student-answers/date-range?start=2024-01-01&end=2024-12-31',
    'student-answers/student/1/performance',

    'student-exam-preferences/student/1',
    'student-exam-preferences/category/1',
    'student-exam-preferences/topic/1',
    'student-exam-preferences/difficulty/easy',
    'student-exam-preferences/exam-type/normal',
    'student-exam-preferences/amount/5',
    'student-exam-preferences/statistics',
    'student-exam-preferences/dashboard',
    'student-exam-preferences/search?query=test',
    'student-exam-preferences/student/1/summary',

    'student-scholarship-preferences/student/1',
    'student-scholarship-preferences/type/1',
    'student-scholarship-preferences/amount/5000',
    'student-scholarship-preferences/education-level/bachelor',
    'student-scholarship-preferences/statistics',
    'student-scholarship-preferences/dashboard',
    'student-scholarship-preferences/search?query=test',
    'student-scholarship-preferences/student/1/summary',
    'student-scholarship-preferences/1/matching-scholarships',

    'topics/1',
    'topics/difficulty/beginner',
    'topics/search?query=test',
    'topics/dashboard',
    'topics/category/1',
    'topics/by-tags?tags[]=test',

    'telegram-campaigns/active',
    'telegram-campaigns/scheduled',
    'telegram-campaigns/sent',
    'telegram-campaigns/statistics',
    'telegram-campaigns/dashboard',
    'telegram-campaigns/search?query=test',
    'telegram-campaigns/creator/1',
    'telegram-campaigns/type/promotional',
    'telegram-campaigns/audience/students',

    'telegram-scholarship-notifications/scheduled',
    'telegram-scholarship-notifications/sent',
    'telegram-scholarship-notifications/failed',
    'telegram-scholarship-notifications/statistics',
    'telegram-scholarship-notifications/dashboard',
    'telegram-scholarship-notifications/search?query=test',
    'telegram-scholarship-notifications/sender/1',
    'telegram-scholarship-notifications/scholarship/1',
    'telegram-scholarship-notifications/type/1',
    'telegram-scholarship-notifications/priority/high',
    'telegram-scholarship-notifications/notification-type/reminder',

    'scholarship-types/active',
    'scholarship-types/statistics',
    'scholarship-types/dashboard',
    'scholarship-types/search?query=test',
    'scholarship-types/status/active',
    'scholarship-types/with-scholarships',

    'student-activity-logs/recent',
    'student-activity-logs/student/1',
    'student-activity-logs/type/login',
    'student-activity-logs/statistics',
    'student-activity-logs/dashboard',
    'student-activity-logs/search?query=test',
    'student-activity-logs/date-range?start=2024-01-01&end=2024-12-31',
    'student-activity-logs/session/test-session',
    'student-activity-logs/student/1/summary',

    'posts/1/comments',
    'posts/1/likes',
    'posts/1/media',
    'posts/1/like/check',
    'posts/featured',
    'posts/1/related',

    'leaderboard/user/1',
    'leaderboard/date-range?start=2024-01-01&end=2024-12-31',

    'question-options/question/1',
    'question-options/exam/1',
    'question-options/correct/1',
    'question-options/incorrect/1',
    'question-options/statistics',
    'question-options/validate/1',
    'question-options/search?query=test',

    'feedback/exam/1',
    'feedback/question/1',
    'feedback/user/1',

    'exam-category/1/statistics',
    'exam-category/1',

    'questions/by-tags?tags[]=test',

    'tutors/marketplace',
    'tutors/profile/1',

    'payments/public-key',
    'payments/verify/test-reference',

    'messages/1',

    'encoder/dashboard',

    'reports/performance',
];

$allEndpoints = array_merge($endpoints, $paramEndpoints);

$headers = [
    "Authorization: Bearer $token",
    'Accept: application/json',
];

$successCount = 0;
$failCount = 0;
$failedEndpoints = [];

echo "===========================================\n";
echo 'Testing '.count($allEndpoints)." API Endpoints\n";
echo "===========================================\n\n";

foreach ($allEndpoints as $endpoint) {
    $url = "$baseUrl/$endpoint";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    // Consider 2xx and 404 as "working" (404 means endpoint exists, just no data)
    // 401 means unauthorized (need auth), 403 means forbidden
    // 500, 502, 503 are errors

    $isError = false;
    $errorMsg = '';

    if ($error) {
        $isError = true;
        $errorMsg = "Connection Error: $error";
    } elseif ($httpCode >= 500) {
        $isError = true;
        $errorMsg = "Server Error (HTTP $httpCode)";
    } elseif ($httpCode === 0) {
        $isError = true;
        $errorMsg = 'No Response';
    }

    if ($isError) {
        $failCount++;
        $failedEndpoints[] = [
            'endpoint' => $endpoint,
            'http_code' => $httpCode,
            'error' => $errorMsg,
        ];
        echo "✗ GET /$endpoint - HTTP $httpCode - $errorMsg\n";
    } else {
        $successCount++;
        echo "✓ GET /$endpoint - HTTP $httpCode\n";
    }
}

echo "\n===========================================\n";
echo "Test Summary\n";
echo "===========================================\n";
echo 'Total Tested: '.count($allEndpoints)."\n";
echo "Success: $successCount\n";
echo "Failed: $failCount\n";

if ($failCount > 0) {
    echo "\n===========================================\n";
    echo "Failed Endpoints:\n";
    echo "===========================================\n";
    foreach ($failedEndpoints as $failed) {
        echo "- {$failed['endpoint']}: {$failed['error']}\n";
    }
}
