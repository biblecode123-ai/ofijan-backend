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
            ['id' => 1, 'name' => 'College of Computing', 'abrevation' => 'COMP', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 2, 'name' => 'College of Engineering', 'abrevation' => 'ENG', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 3, 'name' => 'College of Agriculture and Natural Science', 'abrevation' => 'AGRI', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 4, 'name' => 'College of Natural Science and Computational', 'abrevation' => 'APSc', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 5, 'name' => 'College of Social Science and Humanities', 'abrevation' => 'SScH', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 7, 'name' => 'College of Education and Behavioral Studies', 'abrevation' => 'EBS', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 8, 'name' => 'School of Law', 'abrevation' => 'Law', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 9, 'name' => 'College of Medicine', 'abrevation' => 'MED', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 10, 'name' => 'College of Business and Economics', 'abrevation' => 'FBE', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 11, 'name' => 'College of Health Science', 'abrevation' => 'HSc', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
            ['id' => 12, 'name' => 'MWU', 'abrevation' => 'MWU', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => ' NULL'],
        ];
        DB::table('colleges')->insertOrIgnore($data);
    }

}
