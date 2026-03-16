<?php
/**
 * Quick API Test Script
 */
$baseUrl = 'http://127.0.0.1:8000/api';
$token = env('API_TEST_TOKEN', '');

$headers = [
    "Authorization: Bearer $token",
    'Accept: application/json',
];

$endpoints = [
    // Main endpoints - most commonly used
    'topics',
    'exams',
    'questions',
    'categories',
    'exam-categories',
    'users',
    'posts',
    'ads',
    'feedback',
    'tags',
    'leaderboard',
    'daily-quizzes',
    'exam-attempts',
    'student-answers',
    'scholarship-types',
    'scholarships',

    // With parameters
    'topics/1',
    'exams/1',
    'questions/1',
    'categories/1',
    'exam-categories/1',
    'posts/1',
    'ads/1',
    'feedback/1',
    'tags/1',
    'leaderboard/1',
    'daily-quizzes/1',
    'exam-attempts/1',
    'student-answers/1',
    'scholarship-types/1',
    'scholarships/1',

    // Exam specific
    'exams/available',
    'exams/1/questions',
    'exams/1/statistics',
    'exams/category/1',
    'exams/type/normal',
    'exams/creator/1',
    'exams/search?query=test',

    // Topic specific
    'topics/1/questions',
    'topics/1/analytics',
    'topics/active',
    'topics/statistics',
    'topics/difficulty/beginner',

    // Question specific
    'questions/approved',
    'questions/pending',
    'questions/topic/1',
    'questions/random',
    'questions/creator/1',

    // Daily quiz
    'daily-quizzes/today',
    'daily-quizzes/1/leaderboard',

    // Student
    'student-activity-logs',
    'student-exam-preferences',
    'student-scholarship-preferences',
    'student-answers',

    // Admin
    'admin/dashboard',
    'admin/stats',
    'admin/feature-settings',
    'admin/payment-settings',

    // Public
    'exams/public',
    'exams/public/categories',
    'exams/public/1',

    // Others
    'features/active',
    'general/info',
    'profile',
    'tutors',
    'telegram-campaigns',
    'telegram-scholarship-notifications',
];

echo 'Testing '.count($endpoints)." Endpoints\n";
echo "===========================================\n";

$success = 0;
$fail = 0;
$failed = [];

foreach ($endpoints as $ep) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "$baseUrl/$ep");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err || $code == 0 || $code >= 500) {
        $fail++;
        $failed[] = "$ep (HTTP $code)";
        echo "✗ $ep\n";
    } else {
        $success++;
        echo "✓ $ep (HTTP $code)\n";
    }
}

echo "\n===========================================\n";
echo "Results: $success passed, $fail failed\n";

if ($fail > 0) {
    echo "\nFailed endpoints:\n";
    foreach ($failed as $f) {
        echo "  - $f\n";
    }
}
