<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WerabeModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding WERABE Model Exam...');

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

        $departmentId = DB::table('departments')
            ->where('name', 'Marketing')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Marketing',
                'abbreviation' => 'MKT',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        $exam = Exam::updateOrCreate(
            ['exam_title' => 'WERABE Model Exam'],
            [
                'description' => 'WERABE Model Exam – Complete Question Bank',
                'academic_year' => '2026',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        $jsonPath = database_path('seeders/data/werabe_exam.json');

        if (!file_exists($jsonPath)) {
            $this->command->error("JSON file not found at: $jsonPath");
            return;
        }

        $jsonData = json_decode(file_get_contents($jsonPath), true);

        if (!$jsonData || !is_array($jsonData)) {
            $this->command->error("Invalid JSON data in file: $jsonPath");
            return;
        }

        DB::beginTransaction();
        try {
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;

            foreach ($jsonData as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => DB::table('topics')->where('topic_name', $q['topic'] ?? 'Marketing')->value('id') ?? DB::table('topics')->insertGetId(['topic_name' => $q['topic'] ?? 'Marketing', 'created_at' => now(), 'updated_at' => now()]),
                    'question_text' => $q['question_text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'explanation' => $q['explanation'] ?? null,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $opt['label'] ?? null,
                        'option_text' => $opt['text'] ?? null,
                        'is_correct' => $opt['is_correct'] ?? 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($jsonData) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding data: ' . $e->getMessage());
            throw $e;
        }
    }
}
