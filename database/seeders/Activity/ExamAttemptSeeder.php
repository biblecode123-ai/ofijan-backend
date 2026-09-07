<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamAttemptSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('exam_attempts')->delete();

            DB::table('exam_attempts')->insert([
                [
                    'id' => 1,
                    'student_id' => 1,
                    'exam_id' => 1,
                    'mode' => 'study',
                    'score' => 85.50,
                    'start_time' => '2026-07-01 10:00:00',
                    'end_time' => '2026-07-01 10:30:00',
                ],
                [
                    'id' => 2,
                    'student_id' => 17,
                    'exam_id' => 1,
                    'mode' => 'test',
                    'score' => 92.00,
                    'start_time' => '2026-07-02 14:00:00',
                    'end_time' => '2026-07-02 14:45:00',
                ],
                [
                    'id' => 3,
                    'student_id' => 71,
                    'exam_id' => 6,
                    'mode' => 'gaming',
                    'score' => 78.50,
                    'start_time' => '2026-07-03 16:00:00',
                    'end_time' => '2026-07-03 16:20:00',
                ],
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
