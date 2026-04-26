<?php

namespace Database\Seeders\Activity;

use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Seeds realistic notifications for admin, encoder, and students.
 */
class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();
        $encoder = User::whereHas('role', fn ($q) => $q->where('slug', 'encoder'))->first();
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->inRandomOrder()->limit(10)->get();

        // ── Admin notifications ──────────────────────────
        if ($admin) {
            $adminNotifications = [
                ['title' => 'System Ready',        'message' => 'The Ofijan platform has been successfully installed and is ready for use.', 'type' => 'success', 'is_read' => true],
                ['title' => 'New Student Joined',  'message' => 'Abebe Balcha has registered and is waiting for account activation.',         'type' => 'info',    'is_read' => false],
                ['title' => 'Payment Pending',     'message' => 'A payment of 99 ETB from Sarah J. is awaiting manual approval.',             'type' => 'warning', 'is_read' => false],
                ['title' => 'Exam Published',      'message' => '3 new exams were published in the "Grade 12 EUEE" category.',               'type' => 'info',    'is_read' => false],
                ['title' => 'Subscription Expired', 'message' => '12 student subscriptions have expired this week.',                          'type' => 'warning', 'is_read' => false],
                ['title' => 'Leaderboard Reset',   'message' => 'Weekly leaderboard has been reset automatically.',                          'type' => 'success', 'is_read' => true],
                ['title' => 'Server Backup',       'message' => 'Automated database backup completed successfully at 02:00 AM.',              'type' => 'success', 'is_read' => true],
                ['title' => 'New Feedback',        'message' => 'A student submitted feedback: "Great platform, love the daily quizzes!"',    'type' => 'info',    'is_read' => false],
            ];

            foreach ($adminNotifications as $index => $n) {
                Notification::create(array_merge($n, [
                    'user_id' => $admin->id,
                    'created_at' => Carbon::now()->subHours($index * 5),
                    'updated_at' => Carbon::now()->subHours($index * 5),
                ]));
            }
        }

        // ── Encoder notifications ─────────────────────────
        if ($encoder) {
            $encoderNotifications = [
                ['title' => 'Question Approved',  'message' => 'Your submitted question on "Calculus" has been approved by the admin.',    'type' => 'success', 'is_read' => false],
                ['title' => 'Review Required',    'message' => '5 questions are pending your review in the Grade 8 question bank.',        'type' => 'warning', 'is_read' => false],
                ['title' => 'Bulk Upload Done',   'message' => '50 questions were successfully imported from the uploaded Excel sheet.',   'type' => 'success', 'is_read' => true],
            ];

            foreach ($encoderNotifications as $index => $n) {
                Notification::create(array_merge($n, [
                    'user_id' => $encoder->id,
                    'created_at' => Carbon::now()->subHours($index * 3),
                    'updated_at' => Carbon::now()->subHours($index * 3),
                ]));
            }
        }

        // ── Student notifications (realistic per-student) ──
        $studentTemplates = [
            ['title' => 'Daily Quiz Available',    'message' => 'Today\'s daily quiz is now available. Take it before midnight!',                  'type' => 'info'],
            ['title' => 'Exam Result Ready',       'message' => 'Your Grade 12 Model Exam result is ready. You scored 82%!',                       'type' => 'success'],
            ['title' => 'Streak Alert',            'message' => 'You are on a 5-day study streak! Keep going to earn a badge.',                    'type' => 'success'],
            ['title' => 'Subscription Expiring',   'message' => 'Your premium subscription expires in 3 days. Renew to keep your privileges.',     'type' => 'warning'],
            ['title' => 'New Exam Available',      'message' => 'A new GAT practice exam has been published. Try it now!',                        'type' => 'info'],
            ['title' => 'Leaderboard Rank',        'message' => 'You moved up to rank #7 on this week\'s leaderboard!',                           'type' => 'success'],
        ];

        foreach ($students as $student) {
            // Pick 2-4 random notifications per student
            $templates = collect($studentTemplates)->shuffle()->take(rand(2, 4));
            foreach ($templates as $index => $t) {
                Notification::create([
                    'user_id' => $student->id,
                    'title' => $t['title'],
                    'message' => $t['message'],
                    'type' => $t['type'],
                    'is_read' => (bool) rand(0, 1),
                    'created_at' => Carbon::now()->subHours($index * rand(2, 12)),
                    'updated_at' => Carbon::now()->subHours($index * rand(2, 12)),
                ]);
            }
        }

        $this->command->info('Notifications seeded for admin, encoder, and '.$students->count().' students.');
    }
}
