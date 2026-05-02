<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ExitExamsSeeder extends Seeder
{
    public function run()
    {
        // 1. Get or create 'Exit Exam' category
        $category = DB::table('exam_categories')->where('slug', 'exit-exam')->first();
        if (!$category) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'Exit Exam category',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $categoryId = $category->id;
        }

        $createdBy = DB::table('users')->min('id') ?? 1;

        // 2. Define the 12 exams with their target IDs and metadata
        $examsMetadata = [
            10001 => ['title' => 'Biology Exit Exam 2018', 'dept_id' => 20],
            10002 => ['title' => 'Economics Exit Exam 2018', 'dept_id' => 30],
            10003 => ['title' => 'GIS Exit Exam 2018', 'dept_id' => 31],
            10004 => ['title' => 'Management Exit Exam 2018', 'dept_id' => 32],
            10005 => ['title' => 'Marketing Exit Exam 2018', 'dept_id' => 33],
            10006 => ['title' => 'Computer Science Exit Exam 2018', 'dept_id' => 10],
            10007 => ['title' => 'IT Exit Exam 2018', 'dept_id' => 11],
            10008 => ['title' => 'Information System Exit Exam 2018', 'dept_id' => 13],
            10009 => ['title' => 'IT Bed Exit Exam 2018', 'dept_id' => 7],
            10010 => ['title' => 'Agro-Economics Exit Exam 2018', 'dept_id' => 22],
            10011 => ['title' => 'Afaan Oromo Exit Exam 2018', 'dept_id' => 34],
            10012 => ['title' => 'Afaan Oromo Bed Exit Exam 2018', 'dept_id' => 34],
        ];

        // 3. Clean up existing data for these exams to avoid duplicates/mess
        $targetExamIds = array_keys($examsMetadata);
        $mismappedExamId = 261; // The "messy" Economics questions
        
        $this->command->info('Cleaning up existing questions for target exams and ID 261...');
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Delete options first (due to foreign keys)
        DB::table('question_options')
            ->whereIn('question_id', function($query) use ($targetExamIds, $mismappedExamId) {
                $query->select('id')->from('questions')
                    ->whereIn('exam_id', array_merge($targetExamIds, [$mismappedExamId]));
            })->delete();

        // Delete questions
        DB::table('questions')
            ->whereIn('exam_id', array_merge($targetExamIds, [$mismappedExamId]))
            ->delete();

        // Delete exam_questions pivot entries
        DB::table('exam_questions')
            ->whereIn('exam_id', array_merge($targetExamIds, [$mismappedExamId]))
            ->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::beginTransaction();
        try {
            foreach ($examsMetadata as $id => $meta) {
                DB::table('exams')->updateOrInsert(
                    ['id' => $id],
                    [
                        'exam_title' => $meta['title'],
                        'category_id' => $categoryId,
                        'department_id' => $meta['dept_id'],
                        'is_active' => 1,
                        'created_by' => $createdBy,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            // 4. Import Questions from SQL files
            $this->importFromSqlFiles($examsMetadata);

            DB::commit();
            $this->command->info('ExitExamsSeeder completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('ExitExamsSeeder failed: ' . $e->getMessage());
            Log::error('ExitExamsSeeder error: ' . $e->getMessage());
        }
    }

    private function importFromSqlFiles($examsMetadata)
    {
        // Mapping of exam IDs to their source files
        $sourceFiles = [
            10001 => ['biology_exam_seeder.sql', 'biology_batch2.sql', 'biology_batch3.sql', 'biology_batch4.sql', 'biology_batch5.sql'],
            10002 => ['econ_exam_seeder.sql', 'econ_batch1.sql', 'econ_batch2.sql', 'econ_batch3.sql', 'econ_batch4.sql', 'econ_batch5.sql', 'econ_batch6.sql', 'econ_batch7.sql', 'econ_batch8.sql', 'econ_batch9.sql'],
            10003 => ['gis_exam_seeder.sql', 'gis_batch2.sql', 'gis_batch4.sql', 'gis_batch5.sql', 'gis_batch6.sql', 'gis_batch7.sql', 'gis_batch8.sql', 'gis_batch9.sql', 'gis_batch10.sql', 'gis_batch11.sql'],
            10004 => ['management_exam_seeder.sql', 'management_batch2.sql', 'management_batch3.sql', 'management_batch4.sql', 'management_batch5.sql', 'management_batch6.sql', 'management_batch7.sql', 'management_batch8.sql', 'management_batch9.sql', 'management_batch10.sql'],
            10005 => ['marketing_exam_seeder.sql'],
            10006 => ['cs_exam_seeder.sql'],
            10009 => ['IT-bed-exitexam 2018.txt'],
            10010 => ['Agro-Economics 2018.txt'],
            10011 => ['AfaanOromoExit2018Data.sql'],
            10012 => ['AfaanOromoBedExit2018Data.sql'],
        ];

        foreach ($sourceFiles as $examId => $files) {
            foreach ($files as $file) {
                $path = base_path('rawdat/' . $file);
                if (!File::exists($path)) {
                    $path = database_path('seeders/Refactored/' . $file);
                }

                if (File::exists($path)) {
                    $this->executeSqlFile($path, $examId);
                }
            }
        }
    }

    private function executeSqlFile($path, $examId)
    {
        $sql = File::get($path);
        
        // Clean SQL
        $sql = preg_replace('/--.*$/m', '', $sql);
        $sql = preg_replace('/SET .*;/i', '', $sql);
        $sql = preg_replace('/START TRANSACTION;/i', '', $sql);
        $sql = preg_replace('/COMMIT;/i', '', $sql);
        
        // Adjust IDs to avoid collisions and match target exam
        $sql = str_replace('@exam_id', $examId, $sql);
        
        // Replace hardcoded exam IDs
        $sql = preg_replace('/\((\d+),\s*11,\s*/', "($1, $examId, ", $sql); // Afaan Exit
        $sql = preg_replace('/\((\d+),\s*12,\s*/', "($1, $examId, ", $sql); // Afaan Bed
        $sql = preg_replace('/\((\d+),\s*9,\s*/', "($1, $examId, ", $sql); // Agro-Econ
        $sql = preg_replace('/\((\d+),\s*10,\s*/', "($1, $examId, ", $sql); // IT Bed

        if (!empty(trim($sql))) {
            try {
                // Split by semicolon to execute one by one if it's too large, 
                // but be careful with strings containing semicolons.
                // For now, try DB::unprepared.
                DB::unprepared($sql);
            } catch (\Exception $e) {
                $this->command->error("Error in " . basename($path) . ": " . substr($e->getMessage(), 0, 100));
            }
        }
    }

}
