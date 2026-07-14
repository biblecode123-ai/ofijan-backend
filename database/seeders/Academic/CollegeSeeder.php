<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'name' => 'College of Computing', 'abbreviation' => 'COMP', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '2', 'name' => 'College of Engineering', 'abbreviation' => 'ENG', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '3', 'name' => 'College of Agriculture and Natural Science', 'abbreviation' => 'AGRI', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '4', 'name' => 'College of Natural Science and Computational', 'abbreviation' => 'APSc', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '5', 'name' => 'College of Social Science and Humanities', 'abbreviation' => 'SScH', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '6', 'name' => 'College of computing', 'abbreviation' => 'coc', 'created_at' => '2026-04-22 21:24:49', 'updated_at' => '2026-04-22 21:24:49', 'deleted_at' => null],
            ['id' => '7', 'name' => 'College of Education and Behavioral Studies', 'abbreviation' => 'EBS', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '8', 'name' => 'School of Law', 'abbreviation' => 'Law', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '9', 'name' => 'College of Medicine', 'abbreviation' => 'MED', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '10', 'name' => 'College of Business and Economics', 'abbreviation' => 'FBE', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '11', 'name' => 'College of Health Science', 'abbreviation' => 'HSc', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '12', 'name' => 'MWU', 'abbreviation' => 'MWU', 'created_at' => '2023-12-05 16:24:33', 'updated_at' => '2023-12-05 16:24:33', 'deleted_at' => null],
            ['id' => '13', 'name' => 'job', 'abbreviation' => 'job', 'created_at' => '2026-04-22 21:24:49', 'updated_at' => '2026-04-22 21:24:49', 'deleted_at' => null],
            ['id' => '14', 'name' => 'Gat', 'abbreviation' => 'gat', 'created_at' => '2026-04-22 21:24:49', 'updated_at' => '2026-04-22 21:24:49', 'deleted_at' => null],
            ['id' => '15', 'name' => 'Grade6', 'abbreviation' => 'g6', 'created_at' => '2026-04-22 21:24:49', 'updated_at' => '2026-04-22 21:24:49', 'deleted_at' => null],
            ['id' => '16', 'name' => 'Grade8', 'abbreviation' => 'g8', 'created_at' => '2026-04-22 21:24:49', 'updated_at' => '2026-04-22 21:24:49', 'deleted_at' => null],
            ['id' => '17', 'name' => 'Grade 12 Social', 'abbreviation' => 'G12S', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => '18', 'name' => 'Grade 12 Natural', 'abbreviation' => 'G12N', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => '19', 'name' => 'Freshman', 'abbreviation' => 'FRM', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => '999', 'name' => 'Miscellaneous / Other', 'abbreviation' => 'MISC', 'created_at' => '2026-04-22 21:24:49', 'updated_at' => '2026-04-22 21:24:49', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('colleges')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'colleges'.");
    }
}
