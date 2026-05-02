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
                ->where('category_id', $categoryId)
                ->first();
            if (!$topic) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'category_id' => $categoryId,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                echo "Created topic '$topicName' (ID $topicId)\n";
            } else {
                $topicId = $topic->id;
            }
            echo "Using topic '$topicName' (ID $topicId) under category ID $categoryId\n";

            // Load the SQL data file (questions and options)
            $sqlFile = database_path('seeders/Refactored/AfaanOromoExit2018Data.sql');
            if (!File::exists($sqlFile)) {
                throw new RuntimeException("SQL data file not found: $sqlFile");
            }

            $sql = File::get($sqlFile);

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
