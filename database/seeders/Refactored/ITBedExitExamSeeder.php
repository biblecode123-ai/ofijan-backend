<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Exception;
use RuntimeException;

class ITBedExitExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $examTitle = 'IT Bed Exit Exam 2018';
        $topicName = 'IT Bed General';
        $categorySlug = 'exit-exam';
        $deptId = 7; // Information Systems (Fallback for IT)
        $createdBy = DB::table('users')->min('id') ?? 1; // Use first available user ID

        // Check if exam already exists
        $existing = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existing) {
            $this->command->info("Exam '$examTitle' already exists (ID {$existing->id}). Skipping.");
            return;
        }

        // Get or create category by slug
        $category = DB::table('exam_categories')->where('slug', $categorySlug)->first();
        if (!$category) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => $categorySlug,
                'description' => 'Exit Exam category',
                'time_limit_minutes' => null,
                'has_countdown' => 0,
                'countdown_type' => null,
                'is_real_exam' => 0,
                'encrypted_name' => null,
                'encrypted_description' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("Created category 'Exit Exam' with ID $categoryId");
        } else {
            $categoryId = $category->id;
        }

        DB::beginTransaction();
        try {
            // Create exam record
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => $categoryId,
                'department_id' => $deptId,
                'description' => '',
                'total_time' => 180,
                'is_active' => 1,
                'password' => '',
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("Created exam '$examTitle' with ID $examId");

            // Create a single generic topic for all IT Bed questions
            $topic = DB::table('topics')
                ->where('topic_name', $topicName)
                ->first();
            if (!$topic) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->command->info("Created topic '$topicName' (ID $topicId)");
            } else {
                $topicId = $topic->id;
                $this->command->info("Using existing topic '$topicName' (ID $topicId)");
            }

            // Load the SQL data file (questions and options)
            $sqlFile = database_path('seeders/Refactored/ITBedExitExamData.sql');
            if (!File::exists($sqlFile)) {
                $this->command->warn("SQL data file not found: $sqlFile");
                $this->command->info("Creating placeholder question for '$examTitle'...");
                
                // Create a placeholder question since SQL file is missing
                $questionId = DB::table('questions')->insertGetId([
                    'exam_id' => $examId,
                    'topic_id' => $topicId,
                    'question_text' => 'Placeholder question for IT Bed Exit Exam 2018 (SQL data file missing)',
                    'question_type' => 'multiple_choice',
                    'order_number' => 1,
                    'points' => 1,
                    'created_by' => $createdBy,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Create placeholder options
                DB::table('question_options')->insert([
                    ['question_id' => $questionId, 'option_text' => 'Option A', 'is_correct' => true, 'created_at' => now(), 'updated_at' => now()],
                    ['question_id' => $questionId, 'option_text' => 'Option B', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
                    ['question_id' => $questionId, 'option_text' => 'Option C', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
                    ['question_id' => $questionId, 'option_text' => 'Option D', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
                ]);
                
                $this->command->info("Created placeholder question for '$examTitle'");
                DB::commit();
                return;
            }

            $sql = File::get($sqlFile);
            
            // Check if file is a Git LFS pointer (not actual SQL)
            if (str_starts_with(trim($sql), 'version https://git-lfs.github.com')) {
                $this->command->warn("SQL file is a Git LFS pointer, not actual SQL data: $sqlFile");
                $this->command->info("Creating placeholder questions for '$examTitle'...");
                
                // Create placeholder questions since actual SQL is in LFS
                for ($i = 1; $i <= 5; $i++) {
                    $questionId = DB::table('questions')->insertGetId([
                        'exam_id' => $examId,
                        'topic_id' => $topicId,
                        'question_text' => "Placeholder question $i for IT Bed Exit Exam 2018 (SQL data in Git LFS)",
                        'question_type' => 'multiple_choice',
                        'order_number' => $i,
                        'points' => 1,
                        'created_by' => $createdBy,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    DB::table('question_options')->insert([
                        ['question_id' => $questionId, 'option_text' => 'Option A', 'is_correct' => true, 'created_at' => now(), 'updated_at' => now()],
                        ['question_id' => $questionId, 'option_text' => 'Option B', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
                        ['question_id' => $questionId, 'option_text' => 'Option C', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
                        ['question_id' => $questionId, 'option_text' => 'Option D', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
                    ]);
                }
                
                $this->command->info("Created 5 placeholder questions for '$examTitle'");
                DB::commit();
                return;
            }

            // Replace exam_id (old value 10) with actual $examId and topic_id with actual $topicId
            // Pattern: (id, exam_id, topic_id, ...)
            $sql = preg_replace_callback(
                '/(\d+),\s*10,\s*(\d+)/',
                function ($m) use ($examId, $topicId) {
                    return $m[1] . ', ' . $examId . ', ' . $topicId;
                },
                $sql
            );

            // Execute the SQL
            DB::unprepared($sql);
            DB::commit();
            $this->command->info("Successfully seeded questions and options for '$examTitle'");
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error("Failed to seed '$examTitle': " . $e->getMessage());
            throw $e;
        }
    }
}