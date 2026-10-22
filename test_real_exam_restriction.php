<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Services\RealExam\RealExamService;
use Illuminate\Support\Facades\DB;

DB::beginTransaction();

try {
    $cat = ExamCategory::firstOrCreate(['slug' => 'real-exam'], ['name' => 'Real Exam']);
    $user = User::factory()->create();
    $exam = Exam::create([
        'exam_title' => 'Test Real Exam',
        'category_id' => $cat->id,
        'total_time' => 60,
    ]);

    echo "Attempt 1: ";
    list($status1) = RealExamService::start($exam, $user);
    echo $status1 === 200 ? "Success\n" : "Failed ($status1)\n";

    echo "Attempt 2 (should fail): ";
    list($status2) = RealExamService::start($exam, $user);
    echo $status2 === 409 ? "Correctly failed ($status2)\n" : "Failed to block ($status2)\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} finally {
    DB::rollBack();
}
