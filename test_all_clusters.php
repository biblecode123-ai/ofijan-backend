<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$token = trim(file_get_contents('C:/Users/k/AppData/Local/Temp/opencode/token.txt'));
$baseUrl = 'http://127.0.0.1:8000/api';

$clusters = [
    'Cluster 3: Study Plans' => [
        'GET', 'study-plans',
        'GET', 'study-plans/dashboard',
        'GET', 'study-plan-notifications',
    ],
    'Cluster 4: Study Materials & Sessions' => [
        'GET', 'study-materials/search?q=test',
        'GET', 'study-materials/hierarchy',
        'GET', 'study-materials/short-notes',
        'GET', 'study-sessions',
        'GET', 'study-sessions/statistics',
    ],
    'Cluster 5: Mastery, Profile, Adaptive' => [
        'GET', 'study-mastery/profile',
        'GET', 'study-mastery/by-course',
        'GET', 'study-mastery/by-topic',
        'GET', 'study-profile',
        'GET', 'study-profile/knowledge-map',
        'GET', 'study-profile/priorities',
        'GET', 'study-adaptive/sessions',
        'GET', 'study-adaptive/summary',
    ],
    'Cluster 6: Analytics, Quizzes, AI Learning' => [
        'GET', 'study-analytics',
        'GET', 'study-analytics/quizzes',
        'GET', 'study-analytics/study',
        'GET', 'study-analytics/topics',
        'GET', 'study-analytics/areas',
        'GET', 'study-analytics/streak',
        'GET', 'study-analytics/weekly',
        'GET', 'study-analytics/trend',
        'GET', 'study-adaptive-quiz/weak-topics',
        'GET', 'study-adaptive-quiz/history',
        'GET', 'study-adaptive-quiz/analytics',
        'GET', 'study-learning',
    ],
    'Cluster 7: Admin - Users, Depts, Colleges' => [
        'GET', 'admin/users',
        'GET', 'admin/users/stats',
        'GET', 'users',
        'GET', 'departments',
        'GET', 'colleges',
        'GET', 'admin/dashboard',
        'GET', 'admin/stats',
        'GET', 'admin/detailed-analytics',
        'GET', 'admin/premium-users',
    ],
    'Cluster 8: Admin - Analytics, Settings, Gamification' => [
        'GET', 'admin/analytics/users',
        'GET', 'admin/analytics/exams',
        'GET', 'admin/analytics/topics',
        'GET', 'admin/analytics/questions',
        'GET', 'admin/analytics/dashboard',
        'GET', 'admin/settings',
        'GET', 'admin/subscription-plans',
        'GET', 'admin/payments',
        'GET', 'admin/payments/pending',
        'GET', 'admin/payment-accounts',
        'GET', 'admin/points-settings',
        'GET', 'admin/points-settings/group',
        'GET', 'admin/fraud-logs',
    ],
    'Cluster 9: Content, Questions, Topics' => [
        'GET', 'content/questions',
        'GET', 'content/exams',
        'GET', 'exam-categories/search',
        'GET', 'exam-categories/dashboard',
        'GET', 'exam-attempts',
        'GET', 'subscription-plans',
        'GET', 'payment-accounts',
        'GET', 'leaderboard?period=daily',
        'GET', 'scholarship-types',
    ],
    'Cluster 10: AI Content Readiness & Quality' => [
        'GET', 'content-readiness/overview',
        'GET', 'ai-suggestions',
        'GET', 'ai-suggestions/stats',
        'GET', 'questions/quality/statistics',
        'GET', 'questions/quality',
    ],
    'Cluster 11: Study Admin' => [
        'GET', 'admin/study/plans',
        'GET', 'admin/study/tasks',
        'GET', 'admin/study/sessions',
        'GET', 'admin/study/quizzes',
        'GET', 'admin/study/analytics',
        'GET', 'admin/study/at-risk',
        'GET', 'admin/study/blueprint-readiness',
    ],
    'Cluster 12: Teacher' => [
        'GET', 'teacher/dashboard',
        'GET', 'teacher/exams',
        'GET', 'teacher/topics',
        'GET', 'teacher/categories',
        'GET', 'teacher/students',
    ],
    'Cluster 13: Gamification' => [
        'GET', 'user/referral',
        'GET', 'user/points',
        'GET', 'user/points/history',
        'GET', 'activity/stats',
        'GET', 'rewards/available',
        'GET', 'rewards',
        'GET', 'premium/options',
        'GET', 'user/fraud-score',
    ],
    'Cluster 14: Subscriptions & Payments' => [
        'GET', 'subscriptions/my',
        'GET', 'user/payments',
        'GET', 'payments/my',
    ],
];

foreach ($clusters as $name => $routes) {
    echo "\n=== {$name} ===\n";
    $method = 'GET';
    for ($i = 0; $i < count($routes); $i++) {
        $route = $routes[$i];
        if ($route === 'GET' || $route === 'POST') {
            $method = $route;
            continue;
        }
        $url = $baseUrl . '/' . ltrim($route, '/');
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
        }
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            echo "  ERR  {$method} /{$route} -> CURL: {$error}\n";
        } elseif ($code >= 200 && $code < 300) {
            echo "  OK   {$method} /{$route} -> {$code}\n";
        } else {
            echo "  ERR  {$method} /{$route} -> {$code}\n";
        }
        $method = 'GET';
    }
}
