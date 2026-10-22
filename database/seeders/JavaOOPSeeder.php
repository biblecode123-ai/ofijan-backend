<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the Object-Oriented Programming (Java) exam.
 *
 * Data source: database/seeders/data/java_oop_exam.json
 *
 *   php artisan db:seed --class=JavaOOPSeeder
 */
class JavaOOPSeeder extends Seeder
{
    public function run(): void
    {
        $dataFile = __DIR__ . '/data/java_oop_exam.json';
        if (!is_file($dataFile)) {
            $this->command->error('Missing data file: database/seeders/data/java_oop_exam.json');
            return;
        }

        $data = json_decode(file_get_contents($dataFile), true);
        if (!is_array($data) || empty($data['questions'])) {
            $this->command->error('java_oop_exam.json is invalid or contains no questions.');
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

        $deptName = 'Computer Science';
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

        $topicId = DB::table('topics')->where('topic_name', 'Object-Oriented Programming')->value('id');
        if (!$topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Object-Oriented Programming',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $exam = Exam::updateOrCreate(
            ['exam_title' => $data['title']],
            [
                'description' => $data['brand'],
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => $userId,
            ]
        );

        DB::transaction(function () use ($exam, $data, $topicId, $userId) {
            $oldIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldIds)->delete();

            $order = 1;
            foreach ($data['questions'] as $q) {
                // Find correct option text
                $correctOption = collect($q['options'])->firstWhere('is_correct', true);
                $correctText = $correctOption ? $correctOption['text'] : '';

                $questionId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['question_text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $correctText,
                    'points' => $q['marks'],
                    'approved' => 1,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_text' => $opt['text'],
                        'is_correct' => $opt['is_correct'] ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => $q['marks'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $order++;
            }
        });

        $count = DB::table('exam_questions')->where('exam_id', $exam->id)->count();
        $this->command->info("{$data['title']}: {$count} questions seeded (exam #{$exam->id}).");
    }
}
