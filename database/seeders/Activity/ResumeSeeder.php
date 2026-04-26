<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;

class ResumeSeeder extends Seeder
{
    /**
     * Run only the remaining seeders to avoid re-running heavy question imports.
     */
    public function run(): void
    {
        $this->command->info('Starting ResumeSeeder — skipping heavy question phases...');

        $this->call([
            // Phase 4 — Scholarships
            ScholarshipSeeder::class,
            ScholarshipImageSeeder::class,

            // Phase 6 — User Activity
            ExamAttemptSeeder::class,
            StudentAnswerSeeder::class,
            UserActivityLogSeeder::class,
            StudentExamPreferenceSeeder::class,
            StudentScholarshipPreferenceSeeder::class,

            // Phase 7 — Stats
            QuestionStatSeeder::class,
            OptionStatisticSeeder::class,

            // Phase 8 — Leaderboard
            LeaderboardSeeder::class,

            // Phase 9 — Tutor System
            TutorProfileSeeder::class,
            TutorGradeSeeder::class,
            TutorMessageSeeder::class,
            ShowcasedStudentSeeder::class,

            // Phase 10 — Social / Blog
            CategorySeeder::class,
            TagSeeder::class,
            PostSeeder::class,
            PostLikeSeeder::class,
            PostCommentSeeder::class,
            PostMediaSeeder::class,

            // Phase 11 — Subscriptions
            PlanSeeder::class,
            SubscriptionSeeder::class,
            SubscriptionPaymentSeeder::class,

            // Phase 12 — Ads & Notifications
            AdSeeder::class,
            NotificationSeeder::class,
            TelegramScholarshipNotificationSeeder::class,

            // Phase 13 — System settings
            SystemSettingSeeder::class,
            TemplateCategorySeeder::class,
            TemplateSeeder::class,
        ]);

        $this->command->info('✅ ResumeSeeder finished successfully!');
    }
}
