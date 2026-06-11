<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Exam;
use App\Http\Resources\ExamResource;

$examId = 10022;
$exam = Exam::with(['questions.options', 'questions.topic'])->find($examId);

if (!$exam) {
    echo "Exam NOT FOUND\n";
    exit;
}

$response = response()->json(['data' => new ExamResource($exam)]);
$json = json_decode($response->getContent(), true);

echo "Exam ID: {$examId}\n";
echo "exam_questions count: " . count($json['data']['exam_questions'] ?? []) . "\n";
if (empty($json['data']['exam_questions'])) {
    echo "exam_questions empty, checking plain questions...\n";
    echo "questions count: " . count($json['data']['questions'] ?? []) . "\n";
}
?>
