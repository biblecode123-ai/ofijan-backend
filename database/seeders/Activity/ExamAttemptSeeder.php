<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamAttemptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure a clean state for fresh seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('exam_attempts')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Ensure exam_modes exist first
        $examModeExists = DB::table('exam_modes')->where('id', 1)->exists();
        
        if (!$examModeExists) {
            // Create the exam_mode if it doesn't exist
            DB::table('exam_modes')->insert([
                [
                    'id' => 1,
                    'name' => 'study',
                    'description' => 'Study mode — review questions with explanations',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Insert a minimal placeholder record
        DB::table('exam_attempts')->insert([
            [
                'id' => 1,
                'user_id' => 1,
                'exam_id' => 1,
                'exam_mode_id' => 1, // Now this should exist
                'start_time' => now(),
                'end_time' => null,
            ],
        ]);
    }
}
