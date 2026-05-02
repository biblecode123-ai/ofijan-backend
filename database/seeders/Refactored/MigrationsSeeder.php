<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrationsSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('migrations')->truncate();

        DB::beginTransaction();
        try {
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
            ['id' => 1, 'migration' => '2014_10_12_100000_create_password_resets_table', 'batch' =>  1],
            ['id' => 2, 'migration' => '2016_11_22_155331_create_roles_table', 'batch' =>  1],
            ['id' => 3, 'migration' => '2016_11_22_155331_create_users_table', 'batch' =>  1],
            ['id' => 4, 'migration' => '2016_11_22_155332_create_user_actions_table', 'batch' =>  1],
            ['id' => 5, 'migration' => '2016_11_22_160552_create_topics_table', 'batch' =>  1],
            ['id' => 6, 'migration' => '2016_11_22_160943_create_questions_table', 'batch' =>  1],
            ['id' => 7, 'migration' => '2016_11_22_161439_create_questions_options_table', 'batch' =>  1],
            ['id' => 8, 'migration' => '2016_11_23_140354_create_results_table', 'batch' =>  1],
            ['id' => 9, 'migration' => '2016_11_28_161439_create_tests_table', 'batch' =>  1],
            ['id' => 10, 'migration' => '2016_11_28_161440_create_test_answers_table', 'batch' =>  1],
            ['id' => 11, 'migration' => '2019_12_14_000001_create_personal_access_tokens_table', 'batch' =>  1],
            ['id' => 12, 'migration' => '2020_05_15_003532_create_question_essay_table', 'batch' =>  1],
            ['id' => 13, 'migration' => '2020_05_15_103625_create_exams_table', 'batch' =>  1],
            ['id' => 14, 'migration' => '2020_05_15_103701_create_marks_table', 'batch' =>  1],
            ['id' => 15, 'migration' => '2020_05_15_105031_create_essay_answers_table', 'batch' =>  1],
            ['id' => 16, 'migration' => '2020_05_18_110224_create_attendencs_1_table', 'batch' =>  1],
            ['id' => 17, 'migration' => '2023_01_19_164143_create_departments_table', 'batch' =>  1],
            ['id' => 18, 'migration' => '2023_01_19_174400_create_courses_table', 'batch' =>  1],
            ['id' => 19, 'migration' => '2023_01_20_053115_create_products_table', 'batch' =>  1],
            ['id' => 20, 'migration' => '2023_01_21_173325_add_department_id', 'batch' =>  1],
            ['id' => 21, 'migration' => '2023_01_25_091435_departments', 'batch' =>  1],
            ['id' => 22, 'migration' => '2023_04_05_133211_create_add_studs_table', 'batch' =>  1],
            ['id' => 23, 'migration' => '2023_04_08_123752_create_colleges_table', 'batch' =>  1],
            ['id' => 24, 'migration' => '2005_01_21_123319_add_payment_status_to_users_table', 'batch' =>  2],
            ['id' => 25, 'migration' => '2004_02_14_014208_create_enrolled_students_table', 'batch' =>  3],
            ['id' => 26, 'migration' => '0000_00_00_000000_create_websockets_statistics_entries_table', 'batch' =>  4],
            ['id' => 27, 'migration' => '0000_00_00_000000_rename_statistics_counters', 'batch' =>  4],
        ];
        DB::table('migrations')->insertOrIgnore($data);
    }

}
