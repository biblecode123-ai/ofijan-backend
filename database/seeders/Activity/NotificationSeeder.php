<?php

namespace Database\Seeders\Activity;

use Database\Seeders\Support\ExistingUsers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'user_id' => '1', 'title' => 'System Ready', 'message' => 'The Ofijan platform has been successfully installed and is ready for use.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:49:59', 'updated_at' => '2026-04-25 03:49:59', 'deleted_at' => null],
            ['id' => '2', 'user_id' => '1', 'title' => 'New Student Joined', 'message' => 'Abebe Balcha has registered and is waiting for account activation.', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 22:50:00', 'updated_at' => '2026-04-24 22:50:00', 'deleted_at' => null],
            ['id' => '3', 'user_id' => '1', 'title' => 'Payment Pending', 'message' => 'A payment of 99 ETB from Sarah J. is awaiting manual approval.', 'type' => 'warning', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 17:50:00', 'updated_at' => '2026-04-24 17:50:00', 'deleted_at' => null],
            ['id' => '4', 'user_id' => '1', 'title' => 'Exam Published', 'message' => '3 new exams were published in the "Grade 12 EUEE" category.', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 12:50:00', 'updated_at' => '2026-04-24 12:50:00', 'deleted_at' => null],
            ['id' => '5', 'user_id' => '1', 'title' => 'Subscription Expired', 'message' => '12 student subscriptions have expired this week.', 'type' => 'warning', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 07:50:00', 'updated_at' => '2026-04-24 07:50:00', 'deleted_at' => null],
            ['id' => '6', 'user_id' => '1', 'title' => 'Leaderboard Reset', 'message' => 'Weekly leaderboard has been reset automatically.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-24 02:50:00', 'updated_at' => '2026-04-24 02:50:00', 'deleted_at' => null],
            ['id' => '7', 'user_id' => '1', 'title' => 'Server Backup', 'message' => 'Automated database backup completed successfully at 02:00 AM.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-23 21:50:00', 'updated_at' => '2026-04-23 21:50:00', 'deleted_at' => null],
            ['id' => '8', 'user_id' => '1', 'title' => 'New Feedback', 'message' => 'A student submitted feedback: "Great platform, love the daily quizzes!"', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-23 16:50:00', 'updated_at' => '2026-04-23 16:50:00', 'deleted_at' => null],
            ['id' => '9', 'user_id' => '17', 'title' => 'Exam Result Ready', 'message' => 'Your Grade 12 Model Exam result is ready. You scored 82%!', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:00', 'updated_at' => '2026-04-25 03:50:00', 'deleted_at' => null],
            ['id' => '10', 'user_id' => '17', 'title' => 'Subscription Expiring', 'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.', 'type' => 'warning', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 22:50:00', 'updated_at' => '2026-04-24 22:50:00', 'deleted_at' => null],
            ['id' => '11', 'user_id' => '71', 'title' => 'Leaderboard Rank', 'message' => 'You moved up to rank #7 on this week\'s leaderboard!', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:00', 'updated_at' => '2026-04-25 03:50:00', 'deleted_at' => null],
            ['id' => '12', 'user_id' => '71', 'title' => 'Daily Quiz Available', 'message' => 'Today\'s daily quiz is now available. Take it before midnight!', 'type' => 'info', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 00:50:00', 'updated_at' => '2026-04-24 20:50:00', 'deleted_at' => null],
            ['id' => '13', 'user_id' => '71', 'title' => 'New Exam Available', 'message' => 'A new GAT practice exam has been published. Try it now!', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 21:50:00', 'updated_at' => '2026-04-24 19:50:00', 'deleted_at' => null],
            ['id' => '14', 'user_id' => '71', 'title' => 'Exam Result Ready', 'message' => 'Your Grade 12 Model Exam result is ready. You scored 82%!', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-23 15:50:00', 'updated_at' => '2026-04-23 18:50:00', 'deleted_at' => null],
            ['id' => '15', 'user_id' => '97', 'title' => 'New Exam Available', 'message' => 'A new GAT practice exam has been published. Try it now!', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-25 03:50:00', 'updated_at' => '2026-04-25 03:50:00', 'deleted_at' => null],
            ['id' => '16', 'user_id' => '97', 'title' => 'Streak Alert', 'message' => 'You are on a 5-day study streak! Keep going to earn a badge.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-24 22:50:00', 'updated_at' => '2026-04-24 20:50:00', 'deleted_at' => null],
            ['id' => '17', 'user_id' => '126', 'title' => 'Streak Alert', 'message' => 'You are on a 5-day study streak! Keep going to earn a badge.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:00', 'updated_at' => '2026-04-25 03:50:00', 'deleted_at' => null],
            ['id' => '18', 'user_id' => '126', 'title' => 'Subscription Expiring', 'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.', 'type' => 'warning', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 22:50:00', 'updated_at' => '2026-04-24 21:50:00', 'deleted_at' => null],
            ['id' => '19', 'user_id' => '143', 'title' => 'Exam Result Ready', 'message' => 'Your Grade 12 Model Exam result is ready. You scored 82%!', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:00', 'updated_at' => '2026-04-25 03:50:00', 'deleted_at' => null],
            ['id' => '20', 'user_id' => '143', 'title' => 'Leaderboard Rank', 'message' => 'You moved up to rank #7 on this week\'s leaderboard!', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 01:50:01', 'updated_at' => '2026-04-24 22:50:01', 'deleted_at' => null],
            ['id' => '21', 'user_id' => '143', 'title' => 'Subscription Expiring', 'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.', 'type' => 'warning', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 11:50:01', 'updated_at' => '2026-04-24 11:50:01', 'deleted_at' => null],
            ['id' => '22', 'user_id' => '143', 'title' => 'Streak Alert', 'message' => 'You are on a 5-day study streak! Keep going to earn a badge.', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-23 21:50:01', 'updated_at' => '2026-04-23 15:50:01', 'deleted_at' => null],
            ['id' => '23', 'user_id' => '17', 'title' => 'Subscription Expiring', 'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.', 'type' => 'warning', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:01', 'updated_at' => '2026-04-25 03:50:01', 'deleted_at' => null],
            ['id' => '24', 'user_id' => '17', 'title' => 'New Exam Available', 'message' => 'A new GAT practice exam has been published. Try it now!', 'type' => 'info', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 00:50:01', 'updated_at' => '2026-04-25 00:50:01', 'deleted_at' => null],
            ['id' => '25', 'user_id' => '17', 'title' => 'Leaderboard Rank', 'message' => 'You moved up to rank #7 on this week\'s leaderboard!', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 11:50:01', 'updated_at' => '2026-04-24 11:50:01', 'deleted_at' => null],
            ['id' => '26', 'user_id' => '71', 'title' => 'New Exam Available', 'message' => 'A new GAT practice exam has been published. Try it now!', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-25 03:50:01', 'updated_at' => '2026-04-25 03:50:01', 'deleted_at' => null],
            ['id' => '27', 'user_id' => '71', 'title' => 'Streak Alert', 'message' => 'You are on a 5-day study streak! Keep going to earn a badge.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-24 16:50:01', 'updated_at' => '2026-04-24 17:50:01', 'deleted_at' => null],
            ['id' => '28', 'user_id' => '97', 'title' => 'Subscription Expiring', 'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.', 'type' => 'warning', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:01', 'updated_at' => '2026-04-25 03:50:01', 'deleted_at' => null],
            ['id' => '29', 'user_id' => '97', 'title' => 'Leaderboard Rank', 'message' => 'You moved up to rank #7 on this week\'s leaderboard!', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-25 01:50:01', 'updated_at' => '2026-04-25 01:50:01', 'deleted_at' => null],
            ['id' => '30', 'user_id' => '97', 'title' => 'Streak Alert', 'message' => 'You are on a 5-day study streak! Keep going to earn a badge.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-24 23:50:01', 'updated_at' => '2026-04-24 07:50:01', 'deleted_at' => null],
            ['id' => '31', 'user_id' => '97', 'title' => 'Daily Quiz Available', 'message' => 'Today\'s daily quiz is now available. Take it before midnight!', 'type' => 'info', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-23 15:50:01', 'updated_at' => '2026-04-24 18:50:01', 'deleted_at' => null],
            ['id' => '32', 'user_id' => '126', 'title' => 'New Exam Available', 'message' => 'A new GAT practice exam has been published. Try it now!', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-25 03:50:01', 'updated_at' => '2026-04-25 03:50:01', 'deleted_at' => null],
            ['id' => '33', 'user_id' => '126', 'title' => 'Leaderboard Rank', 'message' => 'You moved up to rank #7 on this week\'s leaderboard!', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-25 01:50:01', 'updated_at' => '2026-04-24 19:50:01', 'deleted_at' => null],
            ['id' => '34', 'user_id' => '126', 'title' => 'Exam Result Ready', 'message' => 'Your Grade 12 Model Exam result is ready. You scored 82%!', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 11:50:01', 'updated_at' => '2026-04-24 11:50:01', 'deleted_at' => null],
            ['id' => '35', 'user_id' => '126', 'title' => 'Daily Quiz Available', 'message' => 'Today\'s daily quiz is now available. Take it before midnight!', 'type' => 'info', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 21:50:01', 'updated_at' => '2026-04-24 00:50:01', 'deleted_at' => null],
            ['id' => '36', 'user_id' => '143', 'title' => 'Daily Quiz Available', 'message' => 'Today\'s daily quiz is now available. Take it before midnight!', 'type' => 'info', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-25 03:50:01', 'updated_at' => '2026-04-25 03:50:01', 'deleted_at' => null],
            ['id' => '37', 'user_id' => '143', 'title' => 'Streak Alert', 'message' => 'You are on a 5-day study streak! Keep going to earn a badge.', 'type' => 'success', 'is_read' => '1', 'data' => null, 'created_at' => '2026-04-24 22:50:01', 'updated_at' => '2026-04-24 16:50:01', 'deleted_at' => null],
            ['id' => '38', 'user_id' => '143', 'title' => 'Leaderboard Rank', 'message' => 'You moved up to rank #7 on this week\'s leaderboard!', 'type' => 'success', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 21:50:01', 'updated_at' => '2026-04-24 19:50:01', 'deleted_at' => null],
            ['id' => '39', 'user_id' => '143', 'title' => 'Subscription Expiring', 'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.', 'type' => 'warning', 'is_read' => '0', 'data' => null, 'created_at' => '2026-04-24 03:50:01', 'updated_at' => '2026-04-24 18:50:01', 'deleted_at' => null],
        ];

        // Re-point the demo notifications at the accounts that exist now.
        $data = ExistingUsers::remap($data, 'user_id');

        if ($data === []) {
            $this->command->warn('No users found. Skipping NotificationSeeder.');
            return;
        }

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('notifications')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'notifications'.");
    }
}
