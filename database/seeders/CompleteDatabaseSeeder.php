<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompleteDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database in the correct dependency order.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Starting complete database seeding...');

        // Phase 1: Core entities (no dependencies)
        $this->command->info('Phase 1: Seeding core entities...');
        $this->call([
            UserSeeder::class,
            ExamCategorySeeder::class,
            TopicSeeder::class,
            ScholarshipTypeSeeder::class,
            FeatureSettingSeeder::class,
            PaymentSettingSeeder::class,
            SystemSettingSeeder::class,
            PlanSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
        ]);

        // Phase 2: Content that depends on core entities
        $this->command->info('Phase 2: Seeding content entities...');
        $this->call([
            ScholarshipSeeder::class,
            ScholarshipImageSeeder::class,
            QuestionSeeder::class,
            QuestionOptionSeeder::class,
            QuestionImageSeeder::class,
            EssayAnswerSeeder::class,
            BlankAnswerSeeder::class,
            MatchingPairSeeder::class,
            ExamSeeder::class,
            DailyQuizSeeder::class,
            PostSeeder::class,
            TutorProfileSeeder::class,
            TelegramCampaignSeeder::class,
            AdSeeder::class,
        ]);

        // Phase 3: Relations and dependent entities
        $this->command->info('Phase 3: Seeding relational entities...');
        $this->call([
            ExamQuestionSeeder::class,
            DailyQuizQuestionSeeder::class,
            PostLikeSeeder::class,
            PostCommentSeeder::class,
            PostMediaSeeder::class,
            TelegramScholarshipNotificationSeeder::class,
            TutorGradeSeeder::class,
            ShowcasedStudentSeeder::class,
        ]);

        // Phase 4: User activity and analytics
        $this->command->info('Phase 4: Seeding user activity and analytics...');
        $this->call([
            ExamAttemptSeeder::class,
            DailyQuizAnswerSeeder::class,
            StudentActivityLogSeeder::class,
            StudentAnswerSeeder::class,
            StudentExamPreferenceSeeder::class,
            StudentScholarshipPreferenceSeeder::class,
            LeaderboardSeeder::class,
            FeedbackSeeder::class,
            TutorMessageSeeder::class,
            QuestionStatisticSeeder::class,
            OptionStatisticSeeder::class,
        ]);

        // Phase 5: Payments and subscriptions
        $this->command->info('Phase 5: Seeding payment entities...');
        $this->call([
            SubscriptionSeeder::class,
            SubscriptionPaymentSeeder::class,
            PaymentSeeder::class,
        ]);

        $this->command->info('Complete database seeding finished successfully!');
    }
}
