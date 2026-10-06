<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExam2016JanuarySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Pharmacy Exit Exam 2016 January...');

        // 1. Resolve or create Exit Exam Category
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

        // 2. Resolve or create Pharmacy Department
        $departmentId = DB::table('departments')
            ->where('name', 'Pharmacy')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Pharmacy',
                'abbreviation' => 'PH',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Pharmacy Exit Exam 2016 January'],
            [
                'description' => 'Pharmacy Exit Exam 2016 January – Questions with Answers & Explanations',
                'academic_year' => '2016',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Load questions from JSON file
        $jsonPath = database_path('seeders/data/pharmacy_exit_exam_2016_january_seeder.json');
        
        if (!file_exists($jsonPath)) {
            $this->command->error("JSON file not found at: $jsonPath");
            return;
        }

        $jsonData = json_decode(file_get_contents($jsonPath), true);
        
        if (!$jsonData || !is_array($jsonData)) {
            $this->command->error("Invalid JSON data in file: $jsonPath");
            return;
        }

        // 5. Topic resolution helper
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache) {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (!$tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $topicCache[$topicName] = $tId;
            return $tId;
        };

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $bloomLevelMap = [
                'Knowledge' => 'Remembering',
                'Comprehension' => 'Understanding',
                'Application' => 'Applying',
                'Analysis' => 'Analyzing',
                'Synthesis' => 'Evaluating',
                'Evaluation' => 'Evaluating',
                'Remembering' => 'Remembering',
                'Understanding' => 'Understanding',
                'Applying' => 'Applying',
                'Analyzing' => 'Analyzing',
                'Evaluating' => 'Evaluating',
                'Creating' => 'Creating',
            ];

            foreach ($jsonData as $q) {
                $topicId = $getTopicId($q['topic'] ?? 'General');

                // Normalize Bloom's level
                $bloomsLevel = $bloomLevelMap[$q['blooms_level']] ?? $q['blooms_level'] ?? 'Applying';

                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['question_text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'explanation' => $q['explanation'] ?? null,
                    'blooms_level' => $bloomsLevel,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Insert options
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

                // Link question to exam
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
