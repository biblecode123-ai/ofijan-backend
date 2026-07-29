<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$token = trim(file_get_contents('C:/Users/k/AppData/Local/Temp/opencode/token.txt'));
$baseUrl = 'http://127.0.0.1:8000/api';

// Test endpoints that returned 500 and get the actual error
$endpoints = [
    'admin/users',
    'study-plans',
    'study-plans/dashboard',
    'study-plan-notifications',
    'study-materials/search?q=test',
    'study-sessions',
    'study-analytics',
    'admin/users/stats',
    'admin/payment-accounts',
    'admin/points-settings',
    'admin/fraud-logs',
    'subscription-plans',
    'payment-accounts',
    'leaderboard?period=daily',
    'scholarship-types',
    'content-readiness/overview',
    'ai-suggestions',
    'ai-suggestions/stats',
    'admin/study/sessions',
    'admin/study/analytics',
    'user/referral',
    'user/points',
    'activity/stats',
    'rewards/available',
    'subscriptions/my',
    'user/payments',
    'exam-categories/dashboard',
    'study-adaptive-quiz/weak-topics',
];

foreach ($endpoints as $route) {
    $url = $baseUrl . '/' . ltrim($route, '/');
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json',
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $decoded = json_decode($body, true);
    $msg = $decoded['message'] ?? $decoded['error'] ?? substr($body, 0, 200);
    echo "{$code} /{$route}: {$msg}\n";
}
