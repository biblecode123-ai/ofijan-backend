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
                $this->command->info("Created topic '$topicName' (ID $topicId)");
            } else {
                $topicId = $topic->id;
                $this->command->info("Using existing topic '$topicName' (ID $topicId)");
            }
            $this->command->info("Using topic '$topicName' (ID $topicId)");

            // Load the SQL data file (questions and options)
            $sqlFile = database_path('seeders/Refactored/ITBedExitExamData.sql');
            if (!File::exists($sqlFile)) {
                $this->command->error("SQL data file not found: $sqlFile");
                $this->command->warn("Skipping questions import for '$examTitle'.");
                DB::commit(); // Still keep the exam record? Or rollback? 
                // Let's rollback to be clean if the data is missing.
                DB::rollBack();
                return;
            }

            $sql = File::get($sqlFile);

            // Replace exam_id and topic_id if necessary
            // The pattern expects (qid, 10, tid, ...) based on the old seeder's logic
            $pattern = '/(\d+),\s*10,\s*\d+/'; 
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
            $this->command->info("Successfully seeded questions and options for '$examTitle'");
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error("Failed to seed '$examTitle': " . $e->getMessage());
            throw $e;
        }
    }
}