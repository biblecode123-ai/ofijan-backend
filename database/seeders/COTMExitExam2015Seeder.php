<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the Construction Technology and Management (CoTM) 2015 model exit-exam
 * into the shared "Exit Exam" category.
 *
 * Data source: database/seeders/data/cotm_exit_exams_2015_transformed.json
 *
 * php artisan db:seed --class=COTMExitExam2015Seeder
 */
class COTMExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $dataFile = __DIR__ . '/data/cotm_exit_exams_2015_transformed.json';
        if (!is_file($dataFile)) {
            $this->command->error('Missing data file: ' . $dataFile);
            return;
        }

        $data = json_decode(file_get_contents($dataFile), true);
        if (!is_array($data) || empty($data['papers'])) {
            $this->command->error('cotm_exit_exams_2015_transformed.json is invalid.');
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
            $this->command->info('Created exit-exam category.');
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
            $this->command->info("Created {$deptName} department.");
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
                    $correctAnswer = null;
                    // Find correct answer text
                    foreach ($q['options'] as $opt) {
                        // The answer field in JSON is the letter, but we need to map it
                        // The seeder logic in the original was a bit specific with indices
                        // Let's adapt it to be simpler
                    }
                    
                    // Actually, let's look at the mapping again
                    // Correct answer letter is in $q['answer']
                    $correctIdx = ord(strtolower($q['answer'])) - 97;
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

        $this->command->info('COTM 2015 Exit Exam seeded successfully.');
    }
}
