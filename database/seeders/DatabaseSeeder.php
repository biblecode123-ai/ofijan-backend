<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            ExamCategorySeeder::class,
            TopicSeeder::class,
            ScholarshipTypeSeeder::class,
            ScholarshipSeeder::class,
            QuestionSeeder::class,
            QuestionOptionSeeder::class,
            QuestionImageSeeder::class,
            EssayAnswerSeeder::class,
            BlankAnswerSeeder::class,
            MatchingPairSeeder::class,
            ExamSeeder::class,
            ExamQuestionSeeder::class,
            ExamAttemptSeeder::class,
            DailyQuizSeeder::class,
            DailyQuizQuestionSeeder::class,
            DailyQuizAnswerSeeder::class,
            StudentActivityLogSeeder::class,
            StudentAnswerSeeder::class,
            StudentExamPreferenceSeeder::class,
            StudentScholarshipPreferenceSeeder::class,
            TelegramCampaignSeeder::class,
            TelegramScholarshipNotificationSeeder::class,
            AdSeeder::class,
            LeaderboardSeeder::class,
            FeedbackSeeder::class,
            // New Seeders for Tutor Marketplace & Analytics
            TutorProfileSeeder::class,
            TutorGradeSeeder::class,
            ShowcasedStudentSeeder::class,
            TutorMessageSeeder::class,
            QuestionStatisticSeeder::class,
            OptionStatisticSeeder::class,
            // Feature Settings
            FeatureSettingSeeder::class,
            PaymentSettingSeeder::class,
            // Subscription Plans
            PlanSeeder::class,
        ]);
    }
}
