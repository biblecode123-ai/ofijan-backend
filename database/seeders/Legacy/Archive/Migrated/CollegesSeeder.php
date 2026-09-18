<?php

namespace Database\Seeders\Migrated;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CollegesSeeder extends Seeder
{
    public function run()
    {
        DB::table('colleges')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'College of Computing',
                'abbreviation' => 'COMP',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 2,
                'name' => 'College of Engineering',
                'abbreviation' => 'ENG',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 3,
                'name' => 'College of Agriculture and Natural Science',
                'abbreviation' => 'AGRI',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 4,
                'name' => 'College of Natural Science and Computational',
                'abbreviation' => 'APSc',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 5,
                'name' => 'College of Social Science and Humanities',
                'abbreviation' => 'SScH',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 7,
                'name' => 'College of Education and Behavioral Studies',
                'abbreviation' => 'EBS',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 8,
                'name' => 'School of Law',
                'abbreviation' => 'Law',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 9,
                'name' => 'College of Medicine',
                'abbreviation' => 'MED',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 10,
                'name' => 'College of Business and Economics',
                'abbreviation' => 'FBE',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 11,
                'name' => 'College of Health Science',
                'abbreviation' => 'HSc',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
            [
                'id' => 12,
                'name' => 'MWU',
                'abbreviation' => 'MWU',
                'created_at' => '2023-12-05 08:24:33',
                'updated_at' => '2023-12-05 08:24:33',
            ],
        ]);

    }
}
