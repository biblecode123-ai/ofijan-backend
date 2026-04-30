<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CollegesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('colleges')->truncate();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'College of Computing', 'abbreviation' => 'COMP', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 2, 'name' => 'College of Engineering', 'abbreviation' => 'ENG', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 3, 'name' => 'College of Agriculture and Natural Science', 'abbreviation' => 'AGRI', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 4, 'name' => 'College of Natural Science and Computational', 'abbreviation' => 'APSc', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 5, 'name' => 'College of Social Science and Humanities', 'abbreviation' => 'SScH', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 7, 'name' => 'College of Education and Behavioral Studies', 'abbreviation' => 'EBS', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 8, 'name' => 'School of Law', 'abbreviation' => 'Law', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 9, 'name' => 'College of Medicine', 'abbreviation' => 'MED', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 10, 'name' => 'College of Business and Economics', 'abbreviation' => 'FBE', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 11, 'name' => 'College of Health Science', 'abbreviation' => 'HSc', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 12, 'name' => 'MWU', 'abbreviation' => 'MWU', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
        ];
        DB::table('colleges')->insertOrIgnore($data);
    }

}
