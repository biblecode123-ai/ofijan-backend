<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaderboardSeeder extends Seeder
{
    private array $premiumUserIds = [17, 71, 97, 126, 143];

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
        $data = [
            // ── Lifetime leaderboard (ranked by score DESC) ──
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 17, 'score' => 95.50, 'total_points' => 2850, 'points_earned' => 2850, 'correct_answers' => 191, 'wrong_answers' => 7, 'skipped_answers' => 2, 'period_start' => null, 'period_end' => null, 'participation_count' => 15, 'total_questions' => 200, 'rank' => 1, 'time_taken' => 7200, 'leaderboard_type' => 'lifetime', 'mode' => 'test', 'accuracy_rate' => 95.50, 'is_premium' => 1, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 71, 'score' => 88.20, 'total_points' => 2205, 'points_earned' => 2205, 'correct_answers' => 176, 'wrong_answers' => 20, 'skipped_answers' => 4, 'period_start' => null, 'period_end' => null, 'participation_count' => 12, 'total_questions' => 200, 'rank' => 2, 'time_taken' => 8100, 'leaderboard_type' => 'lifetime', 'mode' => 'test', 'accuracy_rate' => 88.00, 'is_premium' => 1, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 97, 'score' => 82.75, 'total_points' => 1655, 'points_earned' => 1655, 'correct_answers' => 165, 'wrong_answers' => 30, 'skipped_answers' => 5, 'period_start' => null, 'period_end' => null, 'participation_count' => 10, 'total_questions' => 200, 'rank' => 3, 'time_taken' => 9000, 'leaderboard_type' => 'lifetime', 'mode' => 'test', 'accuracy_rate' => 82.50, 'is_premium' => 1, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 126, 'score' => 76.40, 'total_points' => 1528, 'points_earned' => 1528, 'correct_answers' => 152, 'wrong_answers' => 40, 'skipped_answers' => 8, 'period_start' => null, 'period_end' => null, 'participation_count' => 8, 'total_questions' => 200, 'rank' => 4, 'time_taken' => 10500, 'leaderboard_type' => 'lifetime', 'mode' => 'test', 'accuracy_rate' => 76.00, 'is_premium' => 1, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 143, 'score' => 71.30, 'total_points' => 1426, 'points_earned' => 1426, 'correct_answers' => 142, 'wrong_answers' => 50, 'skipped_answers' => 8, 'period_start' => null, 'period_end' => null, 'participation_count' => 6, 'total_questions' => 200, 'rank' => 5, 'time_taken' => 12000, 'leaderboard_type' => 'lifetime', 'mode' => 'test', 'accuracy_rate' => 71.00, 'is_premium' => 1, 'created_at' => '2026-07-01 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],

            // ── Monthly leaderboard (July 2026) ──
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 17, 'score' => 92.00, 'total_points' => 920, 'points_earned' => 920, 'correct_answers' => 46, 'wrong_answers' => 3, 'skipped_answers' => 1, 'period_start' => '2026-07-01', 'period_end' => '2026-07-31', 'participation_count' => 5, 'total_questions' => 50, 'rank' => 1, 'time_taken' => 2400, 'leaderboard_type' => 'monthly', 'mode' => 'test', 'accuracy_rate' => 92.00, 'is_premium' => 1, 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 71, 'score' => 85.00, 'total_points' => 850, 'points_earned' => 850, 'correct_answers' => 42, 'wrong_answers' => 6, 'skipped_answers' => 2, 'period_start' => '2026-07-01', 'period_end' => '2026-07-31', 'participation_count' => 4, 'total_questions' => 50, 'rank' => 2, 'time_taken' => 2700, 'leaderboard_type' => 'monthly', 'mode' => 'test', 'accuracy_rate' => 84.00, 'is_premium' => 1, 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 97, 'score' => 78.00, 'total_points' => 780, 'points_earned' => 780, 'correct_answers' => 39, 'wrong_answers' => 10, 'skipped_answers' => 1, 'period_start' => '2026-07-01', 'period_end' => '2026-07-31', 'participation_count' => 3, 'total_questions' => 50, 'rank' => 3, 'time_taken' => 3000, 'leaderboard_type' => 'monthly', 'mode' => 'test', 'accuracy_rate' => 78.00, 'is_premium' => 1, 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],

            // ── Weekly leaderboard (Jul 15-21, 2026) ──
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 17, 'score' => 96.00, 'total_points' => 480, 'points_earned' => 480, 'correct_answers' => 24, 'wrong_answers' => 1, 'skipped_answers' => 0, 'period_start' => '2026-07-15', 'period_end' => '2026-07-21', 'participation_count' => 2, 'total_questions' => 25, 'rank' => 1, 'time_taken' => 900, 'leaderboard_type' => 'weekly', 'mode' => 'test', 'accuracy_rate' => 96.00, 'is_premium' => 1, 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 71, 'score' => 90.00, 'total_points' => 450, 'points_earned' => 450, 'correct_answers' => 22, 'wrong_answers' => 2, 'skipped_answers' => 1, 'period_start' => '2026-07-15', 'period_end' => '2026-07-21', 'participation_count' => 2, 'total_questions' => 25, 'rank' => 2, 'time_taken' => 1200, 'leaderboard_type' => 'weekly', 'mode' => 'test', 'accuracy_rate' => 88.00, 'is_premium' => 1, 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 126, 'score' => 82.00, 'total_points' => 410, 'points_earned' => 410, 'correct_answers' => 20, 'wrong_answers' => 4, 'skipped_answers' => 1, 'period_start' => '2026-07-15', 'period_end' => '2026-07-21', 'participation_count' => 1, 'total_questions' => 25, 'rank' => 3, 'time_taken' => 1500, 'leaderboard_type' => 'weekly', 'mode' => 'test', 'accuracy_rate' => 80.00, 'is_premium' => 1, 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],

            // ── Daily leaderboard (Jul 22, 2026) ──
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 17, 'score' => 98.00, 'total_points' => 196, 'points_earned' => 196, 'correct_answers' => 10, 'wrong_answers' => 0, 'skipped_answers' => 0, 'period_start' => '2026-07-22', 'period_end' => '2026-07-22', 'participation_count' => 1, 'total_questions' => 10, 'rank' => 1, 'time_taken' => 300, 'leaderboard_type' => 'daily', 'mode' => 'quiz', 'accuracy_rate' => 100.00, 'is_premium' => 1, 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 143, 'score' => 85.00, 'total_points' => 170, 'points_earned' => 170, 'correct_answers' => 8, 'wrong_answers' => 1, 'skipped_answers' => 1, 'period_start' => '2026-07-22', 'period_end' => '2026-07-22', 'participation_count' => 1, 'total_questions' => 10, 'rank' => 2, 'time_taken' => 400, 'leaderboard_type' => 'daily', 'mode' => 'quiz', 'accuracy_rate' => 80.00, 'is_premium' => 1, 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['exam_id' => null, 'category_id' => 5, 'student_id' => 97, 'score' => 70.00, 'total_points' => 140, 'points_earned' => 140, 'correct_answers' => 7, 'wrong_answers' => 3, 'skipped_answers' => 0, 'period_start' => '2026-07-22', 'period_end' => '2026-07-22', 'participation_count' => 1, 'total_questions' => 10, 'rank' => 3, 'time_taken' => 500, 'leaderboard_type' => 'daily', 'mode' => 'quiz', 'accuracy_rate' => 70.00, 'is_premium' => 1, 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],

            // ── Exam-specific leaderboards ──
            ['exam_id' => 1, 'category_id' => null, 'student_id' => 17, 'score' => 94.00, 'total_points' => 470, 'points_earned' => 470, 'correct_answers' => 47, 'wrong_answers' => 3, 'skipped_answers' => 0, 'period_start' => null, 'period_end' => null, 'participation_count' => 1, 'total_questions' => 50, 'rank' => 1, 'time_taken' => 1200, 'leaderboard_type' => 'exam_specific', 'mode' => 'test', 'accuracy_rate' => 94.00, 'is_premium' => 1, 'created_at' => '2026-06-15 00:00:00', 'updated_at' => '2026-06-15 00:00:00'],
            ['exam_id' => 1, 'category_id' => null, 'student_id' => 71, 'score' => 86.00, 'total_points' => 430, 'points_earned' => 430, 'correct_answers' => 43, 'wrong_answers' => 6, 'skipped_answers' => 1, 'period_start' => null, 'period_end' => null, 'participation_count' => 1, 'total_questions' => 50, 'rank' => 2, 'time_taken' => 1500, 'leaderboard_type' => 'exam_specific', 'mode' => 'test', 'accuracy_rate' => 86.00, 'is_premium' => 1, 'created_at' => '2026-06-15 00:00:00', 'updated_at' => '2026-06-15 00:00:00'],
            ['exam_id' => 1, 'category_id' => null, 'student_id' => 97, 'score' => 72.00, 'total_points' => 360, 'points_earned' => 360, 'correct_answers' => 36, 'wrong_answers' => 12, 'skipped_answers' => 2, 'period_start' => null, 'period_end' => null, 'participation_count' => 1, 'total_questions' => 50, 'rank' => 3, 'time_taken' => 1800, 'leaderboard_type' => 'exam_specific', 'mode' => 'test', 'accuracy_rate' => 72.00, 'is_premium' => 1, 'created_at' => '2026-06-15 00:00:00', 'updated_at' => '2026-06-15 00:00:00'],

            ['exam_id' => 6, 'category_id' => null, 'student_id' => 17, 'score' => 90.00, 'total_points' => 270, 'points_earned' => 270, 'correct_answers' => 27, 'wrong_answers' => 2, 'skipped_answers' => 1, 'period_start' => null, 'period_end' => null, 'participation_count' => 1, 'total_questions' => 30, 'rank' => 1, 'time_taken' => 800, 'leaderboard_type' => 'exam_specific', 'mode' => 'study', 'accuracy_rate' => 90.00, 'is_premium' => 1, 'created_at' => '2026-06-20 00:00:00', 'updated_at' => '2026-06-20 00:00:00'],
            ['exam_id' => 6, 'category_id' => null, 'student_id' => 126, 'score' => 83.33, 'total_points' => 250, 'points_earned' => 250, 'correct_answers' => 25, 'wrong_answers' => 4, 'skipped_answers' => 1, 'period_start' => null, 'period_end' => null, 'participation_count' => 1, 'total_questions' => 30, 'rank' => 2, 'time_taken' => 1000, 'leaderboard_type' => 'exam_specific', 'mode' => 'study', 'accuracy_rate' => 83.33, 'is_premium' => 1, 'created_at' => '2026-06-20 00:00:00', 'updated_at' => '2026-06-20 00:00:00'],
            ['exam_id' => 6, 'category_id' => null, 'student_id' => 143, 'score' => 70.00, 'total_points' => 210, 'points_earned' => 210, 'correct_answers' => 21, 'wrong_answers' => 8, 'skipped_answers' => 1, 'period_start' => null, 'period_end' => null, 'participation_count' => 1, 'total_questions' => 30, 'rank' => 3, 'time_taken' => 1200, 'leaderboard_type' => 'exam_specific', 'mode' => 'study', 'accuracy_rate' => 70.00, 'is_premium' => 1, 'created_at' => '2026-06-20 00:00:00', 'updated_at' => '2026-06-20 00:00:00'],
        ];

        DB::table('leaderboards')->insert($data);
    }

    private function seedSnapshots(): void
    {
        $data = [
            // ── All-time snapshots ──
            ['period' => 'all_time', 'user_id' => 17, 'points' => 2850, 'rank' => 1, 'referral_count' => 5, 'activity_score' => 120, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'all_time', 'user_id' => 71, 'points' => 2205, 'rank' => 2, 'referral_count' => 3, 'activity_score' => 95, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'all_time', 'user_id' => 97, 'points' => 1655, 'rank' => 3, 'referral_count' => 2, 'activity_score' => 80, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'all_time', 'user_id' => 126, 'points' => 1528, 'rank' => 4, 'referral_count' => 1, 'activity_score' => 60, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'all_time', 'user_id' => 143, 'points' => 1426, 'rank' => 5, 'referral_count' => 0, 'activity_score' => 45, 'period_start' => '2026-01-01 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],

            // ── Monthly snapshot (July 2026) ──
            ['period' => 'monthly', 'user_id' => 17, 'points' => 920, 'rank' => 1, 'referral_count' => 2, 'activity_score' => 45, 'period_start' => '2026-07-01 00:00:00', 'period_end' => '2026-07-31 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'monthly', 'user_id' => 71, 'points' => 850, 'rank' => 2, 'referral_count' => 1, 'activity_score' => 35, 'period_start' => '2026-07-01 00:00:00', 'period_end' => '2026-07-31 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'monthly', 'user_id' => 97, 'points' => 780, 'rank' => 3, 'referral_count' => 0, 'activity_score' => 25, 'period_start' => '2026-07-01 00:00:00', 'period_end' => '2026-07-31 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],

            // ── Weekly snapshot (Jul 15-21, 2026) ──
            ['period' => 'weekly', 'user_id' => 17, 'points' => 480, 'rank' => 1, 'referral_count' => 1, 'activity_score' => 20, 'period_start' => '2026-07-15 00:00:00', 'period_end' => '2026-07-21 23:59:59', 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],
            ['period' => 'weekly', 'user_id' => 71, 'points' => 450, 'rank' => 2, 'referral_count' => 0, 'activity_score' => 15, 'period_start' => '2026-07-15 00:00:00', 'period_end' => '2026-07-21 23:59:59', 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],
            ['period' => 'weekly', 'user_id' => 126, 'points' => 410, 'rank' => 3, 'referral_count' => 0, 'activity_score' => 10, 'period_start' => '2026-07-15 00:00:00', 'period_end' => '2026-07-21 23:59:59', 'created_at' => '2026-07-21 00:00:00', 'updated_at' => '2026-07-21 00:00:00'],

            // ── Daily snapshot (Jul 22, 2026) ──
            ['period' => 'daily', 'user_id' => 17, 'points' => 196, 'rank' => 1, 'referral_count' => 0, 'activity_score' => 8, 'period_start' => '2026-07-22 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'daily', 'user_id' => 143, 'points' => 170, 'rank' => 2, 'referral_count' => 0, 'activity_score' => 5, 'period_start' => '2026-07-22 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
            ['period' => 'daily', 'user_id' => 97, 'points' => 140, 'rank' => 3, 'referral_count' => 0, 'activity_score' => 3, 'period_start' => '2026-07-22 00:00:00', 'period_end' => '2026-07-22 23:59:59', 'created_at' => '2026-07-22 00:00:00', 'updated_at' => '2026-07-22 00:00:00'],
        ];

        DB::table('leaderboard_snapshots')->insert($data);
    }
}
