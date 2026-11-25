<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CollegesSeeder extends Seeder
{
            public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('colleges')->delete();

            $this->seedPart1();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'College of Computing', 'abbreviation' => 'COMP', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 2, 'name' => 'College of Engineering', 'abbreviation' => 'ENG', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 3, 'name' => 'College of Agriculture and Natural Science', 'abbreviation' => 'AGRI', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 4, 'name' => 'College of Natural Science and Computational', 'abbreviation' => 'APSc', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 5, 'name' => 'College of Social Science and Humanities', 'abbreviation' => 'SScH', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 7, 'name' => 'College of Education and Behavioral Studies', 'abbreviation' => 'EBS', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 8, 'name' => 'School of Law', 'abbreviation' => 'Law', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 9, 'name' => 'College of Medicine', 'abbreviation' => 'MED', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 10, 'name' => 'College of Business and Economics', 'abbreviation' => 'FBE', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 11, 'name' => 'College of Health Science', 'abbreviation' => 'HSc', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 12, 'name' => 'MWU', 'abbreviation' => 'MWU', 'created_at' => '2023-12-05 08:24:33', 'updated_at' => '2023-12-05 08:24:33', 'deleted_at' => null],
            ['id' => 111, 'name' => 'General Education / High School', 'abbreviation' => 'GEN', 'created_at' => '2025-03-02 19:04:24', 'updated_at' => '2025-03-02 19:04:24', 'deleted_at' => null],
            ['id' => 6, 'name' => 'COC', 'abbreviation' => 'COC', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 13, 'name' => 'Job', 'abbreviation' => 'job', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 14, 'name' => 'GAT', 'abbreviation' => 'gat', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 19, 'name' => 'Freshman', 'abbreviation' => 'FRM', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ];
        DB::table('colleges')->insertOrIgnore($data);
    }

}
