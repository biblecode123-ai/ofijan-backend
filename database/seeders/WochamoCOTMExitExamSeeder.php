<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the CoTM Department Mock Exit Exam from Wochamo University.
 *
 * Data source: database/seeders/data/wochamo_cotm_exit_exam.json
 *
 * php artisan db:seed --class=WochamoCOTMExitExamSeeder
 */
class WochamoCOTMExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $dataFile = __DIR__ . '/data/wochamo_cotm_exit_exam.json';
        if (!is_file($dataFile)) {
            $this->command->error('Missing data file: ' . $dataFile);
            return;
        }

        $data = json_decode(file_get_contents($dataFile), true);
        if (!is_array($data) || empty($data['papers'])) {
            $this->command->error('wochamo_cotm_exit_exam.json is invalid.');
            return;
        }

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'status' => 'active',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $deptName = 'Construction Technology and Management';
        $departmentId = DB::table('departments')
            ->where('name', $deptName)
            ->whereNull('deleted_at')
            ->value('id');
        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        $topicId = DB::table('topics')->where('topic_name', $deptName)->value('id');
        if (!$topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => $deptName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['papers'] as $paper) {
            $exam = Exam::updateOrCreate(
                ['exam_title' => $paper['exam_title']],
                [
                    'description' => $paper['description'],
                    'category_id' => $categoryId,
                    'department_id' => $departmentId,
                    'total_time' => 180,
                    'is_active' => true,
                    'created_by' => $userId,
                ]
            );

            DB::transaction(function () use ($exam, $paper, $topicId, $userId) {
                // Clear existing questions for this exam
                $oldIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
                DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
                DB::table('questions')->whereIn('id', $oldIds)->delete();

                $order = 1;
                foreach ($paper['questions'] as $q) {
                    $correctMap = ['a' => 0, 'b' => 1, 'c' => 2, 'd' => 3, 'e' => 4];
                    $ansKey = strtolower($q['answer']);
                    $correctIdx = $correctMap[$ansKey] ?? 0;
                    
                    // Safety check for index
                    if (!isset($q['options'][$correctIdx])) {
                        $correctIdx = 0;
                    }
                    $correctText = $q['options'][$correctIdx]['text'];

                    $questionId = DB::table('questions')->insertGetId([
                        'topic_id' => $topicId,
                        'question_text' => $q['text'],
                        'question_type' => 'multiple_choice',
                        'answer' => $correctText,
                        'points' => 1,
                        'approved' => 1,
                        'created_by' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    foreach ($q['options'] as $i => $opt) {
                        DB::table('question_options')->insert([
                            'question_id' => $questionId,
                            'option_text' => $opt['text'],
                            'is_correct' => ($i === $correctIdx) ? 1 : 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $questionId,
                        'order_number' => $order,
                        'points' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $order++;
                }
            });

            $this->command->info("Seeded exam: {$paper['exam_title']}");
        }

        $this->command->info('Wochamo COTM Exit Exam seeded successfully.');
    }
}
