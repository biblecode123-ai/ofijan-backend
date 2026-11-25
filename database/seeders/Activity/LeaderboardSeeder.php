<?php

namespace Database\Seeders\Activity;

use Database\Seeders\Support\ExistingUsers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaderboardSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('leaderboards')->delete();
            DB::table('leaderboard_snapshots')->delete();

            $this->seedLeaderboards();
            $this->seedSnapshots();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function seedLeaderboards(): void
    {
        // The bulk user dump was removed — the demo rows below used to point
        // at students that no longer exist, so re-point them at the accounts
        // that do (admin, encoder, promoter) and drop rows that collapse.
        $data = ExistingUsers::remap([
            ['exam_id' => null, 'student_id' => 17, 'score' => 95.50, 'rank' => 1, 'time_taken' => 7200, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'student_id' => 71, 'score' => 88.20, 'rank' => 2, 'time_taken' => 8100, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'student_id' => 97, 'score' => 82.75, 'rank' => 3, 'time_taken' => 9000, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'student_id' => 126, 'score' => 76.40, 'rank' => 4, 'time_taken' => 10500, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'student_id' => 143, 'score' => 71.30, 'rank' => 5, 'time_taken' => 12000, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],

            ['exam_id' => 1, 'student_id' => 17, 'score' => 94.00, 'rank' => 1, 'time_taken' => 1200, 'created_at' => '2026-06-15 00:00:00', 'updated_at' => '2026-06-15 00:00:00'],
            ['exam_id' => 1, 'student_id' => 71, 'score' => 86.00, 'rank' => 2, 'time_taken' => 1500, 'created_at' => '2026-06-15 00:00:00', 'updated_at' => '2026-06-15 00:00:00'],
            ['exam_id' => 1, 'student_id' => 97, 'score' => 72.00, 'rank' => 3, 'time_taken' => 1800, 'created_at' => '2026-06-15 00:00:00', 'updated_at' => '2026-06-15 00:00:00'],

            ['exam_id' => 6, 'student_id' => 17, 'score' => 90.00, 'rank' => 1, 'time_taken' => 800, 'created_at' => '2026-06-20 00:00:00', 'updated_at' => '2026-06-20 00:00:00'],
            ['exam_id' => 6, 'student_id' => 126, 'score' => 83.33, 'rank' => 2, 'time_taken' => 1000, 'created_at' => '2026-06-20 00:00:00', 'updated_at' => '2026-06-20 00:00:00'],
            ['exam_id' => 6, 'student_id' => 143, 'score' => 70.00, 'rank' => 3, 'time_taken' => 1200, 'created_at' => '2026-06-20 00:00:00', 'updated_at' => '2026-06-20 00:00:00'],
        ], 'student_id', null, ['exam_id', 'student_id']);

        if ($data === []) {
            $this->command->warn('No users found. Skipping leaderboards.');
            return;
        }

        DB::table('leaderboards')->insert($data);
    }

    private function seedSnapshots(): void
    {
        $data = ExistingUsers::remap([
            ['period' => 'all_time', 'user_id' => 17, 'points' => 2850, 'rank' => 1, 'referral_count' => 5, 'activity_score' => 120, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'all_time', 'user_id' => 71, 'points' => 2205, 'rank' => 2, 'referral_count' => 3, 'activity_score' => 95, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'all_time', 'user_id' => 97, 'points' => 1655, 'rank' => 3, 'referral_count' => 2, 'activity_score' => 80, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'monthly', 'user_id' => 17, 'points' => 920, 'rank' => 1, 'referral_count' => 2, 'activity_score' => 45, 'period_start' => '2026-07-01 00:00:00', 'period_end' => '2026-07-31 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'monthly', 'user_id' => 71, 'points' => 850, 'rank' => 2, 'referral_count' => 1, 'activity_score' => 35, 'period_start' => '2026-07-01 00:00:00', 'period_end' => '2026-07-31 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'weekly', 'user_id' => 17, 'points' => 480, 'rank' => 1, 'referral_count' => 1, 'activity_score' => 20, 'period_start' => '2026-07-15 00:00:00', 'period_end' => '2026-07-21 23:59:59', 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],
            ['period' => 'daily', 'user_id' => 17, 'points' => 196, 'rank' => 1, 'referral_count' => 0, 'activity_score' => 8, 'period_start' => '2026-07-22 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
        ], 'user_id', null, ['period', 'user_id', 'period_start']);

        if ($data === []) {
            return;
        }

        DB::table('leaderboard_snapshots')->insert($data);
    }
}
