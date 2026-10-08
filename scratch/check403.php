<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use App\Models\User;
use App\Models\Exam;
use App\Models\ExamCategory;

$cat = ExamCategory::firstOrCreate(['slug'=>'real-exam'], ['name'=>'Real Exam']);
$creator = User::factory()->student()->create();
$exam = Exam::create([
    'exam_title'=>'Chk403 '.uniqid(), 'category_id'=>$cat->id, 'total_time'=>60,
    'passing_percentage'=>50, 'is_active'=>1, 'audience'=>'public', 'created_by'=>$creator->id,
]);
$exam->forceFill(['exam_password_hash' => null, 'password' => 'exam-pass'])->save();
$student = User::factory()->student()->create();
$token = $student->createToken('t')->plainTextToken;

$req = Illuminate\Http\Request::create('/api/v1/real-exams/'.$exam->id.'/start', 'POST',
    ['password'=>'exam-pass'], [], [],
    ['HTTP_AUTHORIZATION'=>'Bearer '.$token, 'HTTP_ACCEPT'=>'application/json', 'CONTENT_TYPE'=>'application/json']);
$resp = $kernel->handle($req);
echo "STATUS=".$resp->getStatusCode()."\n";
echo substr($resp->getContent(), 0, 600)."\n";
echo "student department_id=".var_export($student->fresh()->department_id, true)."\n";
echo "exam department_id=".var_export($exam->fresh()->department_id, true)."\n";
