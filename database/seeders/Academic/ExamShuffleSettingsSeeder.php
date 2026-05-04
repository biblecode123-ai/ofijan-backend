<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamShuffleSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'exam_id' => '1', 'shuffle_questions' => '1', 'shuffle_options' => '1', 'shuffle_type' => 'all', 'shuffle_specific_questions' => '[1,3,5]', 'enabled' => '1', 'created_by' => '1', 'created_at' => '2026-04-24 22:46:57', 'updated_at' => '2026-04-24 22:46:57', 'deleted_at' => null],
            ['id' => '2', 'exam_id' => '4', 'shuffle_questions' => '1', 'shuffle_options' => '1', 'shuffle_type' => 'specific', 'shuffle_specific_questions' => null, 'enabled' => '1', 'created_by' => '1', 'created_at' => '2026-04-24 22:46:57', 'updated_at' => '2026-04-24 22:46:57', 'deleted_at' => null],
            ['id' => '3', 'exam_id' => '6', 'shuffle_questions' => '1', 'shuffle_options' => '1', 'shuffle_type' => 'none', 'shuffle_specific_questions' => '[1,3,5]', 'enabled' => '1', 'created_by' => '1', 'created_at' => '2026-04-24 22:46:57', 'updated_at' => '2026-04-24 22:46:57', 'deleted_at' => null],
            ['id' => '4', 'exam_id' => '7', 'shuffle_questions' => '1', 'shuffle_options' => '1', 'shuffle_type' => 'all', 'shuffle_specific_questions' => null, 'enabled' => '1', 'created_by' => '1', 'created_at' => '2026-04-24 22:46:57', 'updated_at' => '2026-04-24 22:46:57', 'deleted_at' => null],
            ['id' => '5', 'exam_id' => '8', 'shuffle_questions' => '1', 'shuffle_options' => '1', 'shuffle_type' => 'specific', 'shuffle_specific_questions' => '[1,3,5]', 'enabled' => '1', 'created_by' => '1', 'created_at' => '2026-04-24 22:46:57', 'updated_at' => '2026-04-24 22:46:57', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('exam_shuffle_settings')->insert($chunk);
=======
            DB::table('exam_shuffle_settings')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'exam_shuffle_settings'.");
    }
}
