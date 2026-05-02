<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquestionsSeeder extends Seeder
{
            public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('equestions')->truncate();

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
            ['id' => 1, 'question_text' => '<p>Explain briefly about Biology</p>', 'exam_id' =>  222, 'teacher_id' =>  16, 'department_id' =>  1, 'created_at' => '2025-01-07 09:29:22', 'updated_at' => '2025-01-07 09:29:22'],
            ['id' => 2, 'question_text' => '<p>dffffffdfdfdfdfd</p>', 'exam_id' =>  274, 'teacher_id' =>  16, 'department_id' =>  1, 'created_at' => '2025-09-17 08:53:28', 'updated_at' => '2025-09-17 08:53:28'],
            ['id' => 3, 'question_text' => '<p>fdfdfadfadfdafaf</p>', 'exam_id' =>  280, 'teacher_id' =>  26296, 'department_id' =>  1, 'created_at' => '2025-11-08 08:18:38', 'updated_at' => '2025-11-08 08:18:38'],
        ];
        DB::table('equestions')->insertOrIgnore($data);
    }

}
