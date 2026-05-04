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

        // Insert a minimal placeholder record – adjust column names to your schema
        DB::table('exam_attempts')->insert([
            [
                'id' => 1,
                'user_id' => 1,
                'exam_id' => 1,
                'exam_mode_id' => 1,
                'start_time' => now(),
                'end_time' => null,
            ],
        ]);
    }
}
