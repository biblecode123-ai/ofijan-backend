<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorGradeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'tutor_profile_id' => '1', 'grade_level' => '6', 'hourly_rate' => '25.00', 'is_negotiable' => '0', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '2', 'tutor_profile_id' => '1', 'grade_level' => '7', 'hourly_rate' => '25.00', 'is_negotiable' => '0', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '3', 'tutor_profile_id' => '1', 'grade_level' => '8', 'hourly_rate' => '30.00', 'is_negotiable' => '1', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '4', 'tutor_profile_id' => '1', 'grade_level' => '9', 'hourly_rate' => '35.00', 'is_negotiable' => '0', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '5', 'tutor_profile_id' => '1', 'grade_level' => '10', 'hourly_rate' => '40.00', 'is_negotiable' => '1', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '6', 'tutor_profile_id' => '2', 'grade_level' => '9', 'hourly_rate' => '30.00', 'is_negotiable' => '0', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '7', 'tutor_profile_id' => '2', 'grade_level' => '10', 'hourly_rate' => '35.00', 'is_negotiable' => '0', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '8', 'tutor_profile_id' => '2', 'grade_level' => '11', 'hourly_rate' => '40.00', 'is_negotiable' => '1', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
            ['id' => '9', 'tutor_profile_id' => '2', 'grade_level' => '12', 'hourly_rate' => '45.00', 'is_negotiable' => '0', 'created_at' => '2026-04-25 03:49:39', 'updated_at' => '2026-04-25 03:49:39', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('tutor_grades')->insert($chunk);
=======
            DB::table('tutor_grades')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'tutor_grades'.");
    }
}
