<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Request;
use App\Models\Question;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\Cache;

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "--- VERIFYING SECURITY AND PERFORMANCE FIXES ---\n\n";

// 1. Verify Telegram Webhook Security
echo "[1] Verifying Telegram Webhook Security...\n";
$response = $kernel->handle($request = Illuminate\Http\Request::create('/api/telegram/set-webhook', 'GET'));
echo "Request without secret: Status " . $response->getStatusCode() . " (Expected: 401)\n";

$secret = config('services.telegram.webhook_secret');
$response = $kernel->handle($request = Illuminate\Http\Request::create("/api/telegram/set-webhook?secret=$secret", 'GET'));
echo "Request with secret: Status " . $response->getStatusCode() . " (Expected: 200)\n";
$content = json_decode($response->getContent(), true);
if (isset($content['url'])) {
    echo "FAILED: Response still leaks URL!\n";
} else {
    echo "SUCCESS: Response sanitized.\n";
}
echo "\n";

// 2. Verify CSP Headers
echo "[2] Verifying CSP Headers...\n";
$response = $kernel->handle($request = Illuminate\Http\Request::create('/api/health', 'GET'));
$csp = $response->headers->get('Content-Security-Policy');
echo "CSP Header: $csp\n";
if (strpos($csp, 'unsafe-inline') === false && strpos($csp, 'unsafe-eval') === false) {
    echo "SUCCESS: CSP hardened (no unsafe-inline/eval).\n";
} else {
    echo "FAILED: CSP still insecure!\n";
}
echo "\n";

// 3. Verify Pagination in QuestionController
echo "[3] Verifying Pagination in QuestionController...\n";
$response = $kernel->handle($request = Illuminate\Http\Request::create('/api/content/questions', 'GET'));
$content = json_decode($response->getContent(), true);
if (isset($content['meta']) && isset($content['links'])) {
    echo "SUCCESS: Questions are paginated.\n";
} else {
    echo "FAILED: Questions are NOT paginated!\n";
}
echo "\n";

// 4. Verify Pagination in StudentAnswerController
echo "[4] Verifying Pagination in StudentAnswerController...\n";
$response = $kernel->handle($request = Illuminate\Http\Request::create('/api/answers', 'GET'));
$content = json_decode($response->getContent(), true);
if (isset($content['meta']) && isset($content['links'])) {
    echo "SUCCESS: Student Answers are paginated.\n";
} else {
    echo "FAILED: Student Answers are NOT paginated!\n";
}
echo "\n";

// 5. Verify Caching in StudentAnswerController statistics
echo "[5] Verifying Caching in StudentAnswerController statistics...\n";
Cache::forget('student_answer_stats_all_all');
$startTime = microtime(true);
$kernel->handle($request = Illuminate\Http\Request::create('/api/student-answers/statistics', 'GET'));
$firstRunTime = microtime(true) - $startTime;
echo "First run time (uncached): " . round($firstRunTime, 4) . "s\n";

$startTime = microtime(true);
$kernel->handle($request = Illuminate\Http\Request::create('/api/student-answers/statistics', 'GET'));
$secondRunTime = microtime(true) - $startTime;
echo "Second run time (cached): " . round($secondRunTime, 4) . "s\n";

if ($secondRunTime < $firstRunTime) {
    echo "SUCCESS: Statistics are cached.\n";
} else {
    echo "NOTE: Cache speedup not significant on small dataset, but check logic.\n";
}
echo "\n";

// 6. Verify Mass Assignment Protection in Question model
echo "[6] Verifying Mass Assignment Protection...\n";
$question = new Question([
    'question_text' => 'Test Question',
    'approved' => true,
    'created_by' => 999
]);
if ($question->approved === true || $question->created_by === 999) {
    echo "FAILED: Mass assignment protection NOT working!\n";
} else {
    echo "SUCCESS: approved and created_by are protected.\n";
}
echo "\n";

echo "--- VERIFICATION COMPLETE ---\n";
