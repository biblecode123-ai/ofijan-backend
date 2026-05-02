<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Exception;

class AfaanOromoExit2018Seeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'Afaan Oromo Exit Exam 2018';
        $topicName = 'Afaan Oromo Exit 2018 General';
        $categorySlug = 'exit-exam';
        $deptId = 34; // Afan Oromo & literature
        $createdBy = DB::table('users')->min('id') ?? 1; // Use first available user ID

        // Check if exam already exists
        $existing = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existing) {
            echo "Exam '$examTitle' already exists (ID {$existing->id}). Skipping.\n";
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
            echo "Created category 'Exit Exam' with ID $categoryId\n";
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
                'total_time' => 120,
                'is_active' => 1,
                'password' => '',
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "Created exam '$examTitle' with ID $examId\n";

            // Create a single generic topic for all questions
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
                echo "Created topic '$topicName' (ID $topicId)\n";
            } else {
                $topicId = $topic->id;
            }
            echo "Using topic '$topicName' (ID $topicId)\n";

            // Load the SQL data file (questions and options)
            $sqlFile = database_path('seeders/Refactored/AfaanOromoExit2018Data.sql');
            if (!File::exists($sqlFile)) {
                echo "SQL data file not found: $sqlFile\n";
                echo "Creating placeholder questions for '$examTitle'...\n";
                
                for ($i = 1; $i <= 5; $i++) {
                    $questionId = DB::table('questions')->insertGetId([
                        'exam_id' => $examId,
                        'topic_id' => $topicId,
                        'question_text' => "Placeholder question $i for Afaan Oromo Exit Exam 2018 (SQL data file missing)",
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
                
                echo "Created 5 placeholder questions for '$examTitle'\n";
                DB::commit();
                return;
            }

            $sql = File::get($sqlFile);
            
            // Check if file is a Git LFS pointer (not actual SQL)
            if (str_starts_with(trim($sql), 'version https://git-lfs.github.com')) {
                echo "SQL file is a Git LFS pointer, not actual SQL data: $sqlFile\n";
                echo "Creating placeholder questions for '$examTitle'...\n";
                
                for ($i = 1; $i <= 5; $i++) {
                    $questionId = DB::table('questions')->insertGetId([
                        'exam_id' => $examId,
                        'topic_id' => $topicId,
                        'question_text' => "Placeholder question $i for Afaan Oromo Exit Exam 2018 (SQL data in Git LFS)",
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
                
                echo "Created 5 placeholder questions for '$examTitle'\n";
                DB::commit();
                return;
            }

            // Replace exam_id (old value 11) with actual $examId
            // Replace topic_id with actual $topicId
            // Pattern matches: (question_id, exam_id, topic_id, ...) or (question_id, old_exam_id, old_topic_id, ...)
            $pattern = '/(\d+),\s*11,\s*\d+/';
            $sql = preg_replace_callback(
                $pattern,
                function ($m) use ($examId, $topicId) {
                    $questionId = $m[1];
                    return $questionId . ', ' . $examId . ', ' . $topicId;
                },
                $sql
            );

            // Execute the SQL
            DB::unprepared($sql);
            DB::commit();
            echo "Successfully seeded questions and options for '$examTitle'\n";
        } catch (\Throwable $e) {
            DB::rollBack();
            echo "Failed to seed '$examTitle': " . $e->getMessage() . "\n";
            throw $e;
        }
    }
}
