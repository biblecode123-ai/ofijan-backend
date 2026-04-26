<?php

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;

class LegacySqlMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->call([
                SqlCollegesSeeder::class,
                SqlDepartmentsSeeder::class,
                SqlTopicsSeeder::class,
                SqlAddStudsSeeder::class,
                SqlExamsSeeder::class,
                SqlQuestionsSeeder::class,
                SqlQuestionsOptionsSeeder::class,
                SqlSelectedAnswersSeeder::class,
                SqlPostsSeeder::class,
                SqlCommentsSeeder::class,
            ]);
        } finally {
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}