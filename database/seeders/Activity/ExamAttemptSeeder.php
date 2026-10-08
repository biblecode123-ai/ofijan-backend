<?php

namespace Database\Seeders\Activity;

use Database\Seeders\Support\ExistingUsers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamAttemptSeeder extends Seeder
{
    public function run(): void
    {
        // The bulk user dump was removed — attach the demo attempts to the
        // accounts that actually exist (admin, encoder, promoter).
        $attempts = ExistingUsers::remap(
            [
                [
                    'id' => 1,
                    'user_id' => 1,
                    'exam_id' => 1,
                    'mode' => 'study',
                    'score' => 85.50,
                    'start_time' => '2026-07-01 10:00:00',
                    'end_time' => '2026-07-01 10:30:00',
                ],
                [
                    'id' => 2,
                    'user_id' => 17,
                    'exam_id' => 1,
                    'mode' => 'test',
                    'score' => 92.00,
                    'start_time' => '2026-07-02 14:00:00',
                    'end_time' => '2026-07-02 14:45:00',
                ],
                [
                    'id' => 3,
                    'user_id' => 71,
                    'exam_id' => 6,
                    'mode' => 'gaming',
                    'score' => 78.50,
                    'start_time' => '2026-07-03 16:00:00',
                    'end_time' => '2026-07-03 16:20:00',
                ],
            ],
            'user_id',
            null,
            ['user_id', 'exam_id']
        );

        if ($attempts === []) {
            $this->command->warn('No users found. Skipping ExamAttemptSeeder.');
            return;
        }

        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('exam_attempts')->delete();

            DB::table('exam_attempts')->insert($attempts);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
