<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamModeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '5', 'name' => 'quiz', 'description' => 'Standard quiz mode - 24 minutes, single attempt, premium only', 'created_at' => '2026-04-22 21:24:22', 'updated_at' => '2026-04-22 21:24:22', 'deleted_at' => null],
            ['id' => '6', 'name' => 'study', 'description' => 'Relaxed mode for learning — answers are shown after each question.', 'created_at' => '2026-04-24 22:46:19', 'updated_at' => '2026-04-24 22:46:19', 'deleted_at' => null],
            ['id' => '7', 'name' => 'test', 'description' => 'Classic timed exam — results are revealed at the end.', 'created_at' => '2026-04-24 22:46:19', 'updated_at' => '2026-04-24 22:46:19', 'deleted_at' => null],
            ['id' => '8', 'name' => 'gaming', 'description' => 'Competitive, streak-based mode for premium users.', 'created_at' => '2026-04-24 22:46:19', 'updated_at' => '2026-04-24 22:46:19', 'deleted_at' => null],
            ['id' => '9', 'name' => 'real_state', 'description' => 'Password-protected, strictly timed mode that simulates an official exam.', 'created_at' => '2026-04-24 22:46:19', 'updated_at' => '2026-04-24 22:46:19', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('exam_modes')->insert($chunk);
=======
            DB::table('exam_modes')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'exam_modes'.");
    }
}
