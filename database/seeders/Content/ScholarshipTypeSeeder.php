<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScholarshipTypeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'name' => 'Academic Scholarship', 'type_name' => 'academic', 'description' => null, 'is_active' => '1', 'deleted_at' => null],
            ['id' => '2', 'name' => 'Athletic Scholarship', 'type_name' => 'athletic', 'description' => null, 'is_active' => '1', 'deleted_at' => null],
            ['id' => '3', 'name' => 'Need-Based Scholarship', 'type_name' => 'need_based', 'description' => null, 'is_active' => '1', 'deleted_at' => null],
            ['id' => '4', 'name' => 'International Scholarship', 'type_name' => 'international', 'description' => null, 'is_active' => '1', 'deleted_at' => null],
            ['id' => '5', 'name' => 'STEM Scholarship', 'type_name' => 'stem', 'description' => null, 'is_active' => '1', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('scholarship_types')->insert($chunk);
=======
            DB::table('scholarship_types')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'scholarship_types'.");
    }
}
