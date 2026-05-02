<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BsquestionsSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('bsquestions')->truncate();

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
            ['id' => 2, 'question_text' => '<p>__________________ i unknown so far</p>', 'answers' => '\\"[\\\\\\"i don tknow man\\\\\\"]\\"', 'exam_id' =>  222, 'teacher_id' =>  16, 'department_id' =>  1, 'created_at' => '2025-01-12 13:36:58', 'updated_at' => '2025-01-12 13:36:58'],
            ['id' => 3, 'question_text' => '<p>dfdfddddddddddd</p>', 'answers' => '\\"[\\\\\\"fddddddddddddvf\\\\\\"]\\"', 'exam_id' =>  274, 'teacher_id' =>  16, 'department_id' =>  1, 'created_at' => '2025-09-17 08:53:07', 'updated_at' => '2025-09-17 08:53:07'],
            ['id' => 4, 'question_text' => '<p>efdefdefddfdgfdfdf</p>', 'answers' => '\\"[\\\\\\"aws\\\\\\"]\\"', 'exam_id' =>  280, 'teacher_id' =>  26296, 'department_id' =>  1, 'created_at' => '2025-11-08 08:18:25', 'updated_at' => '2025-11-08 08:18:25'],
            ['id' => 5, 'question_text' => '<p>efdefdefddfdgfdfdf</p>', 'answers' => '\\"[\\\\\\"aws\\\\\\"]\\"', 'exam_id' =>  280, 'teacher_id' =>  26296, 'department_id' =>  1, 'created_at' => '2025-11-08 08:18:25', 'updated_at' => '2025-11-08 08:18:25'],
        ];
        DB::table('bsquestions')->insertOrIgnore($data);
    }

}
