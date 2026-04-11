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
            QuizTimeLimitSeeder::class,
            TopicSeeder::class,
            QuestionRelatedSeeder::class,
            ScholarshipTypeSeeder::class,
            ScholarshipSeeder::class,
            ScholarshipImageSeeder::class,
            ExamSeeder::class,
            QuestionSeeder::class,
            QuestionOptionSeeder::class,
            QuestionImageSeeder::class,
            EssayAnswerSeeder::class,
            BlankAnswerSeeder::class,
            MatchingPairSeeder::class,
            ExamModeSeeder::class,
            ExamAttemptSeeder::class,
            DailyQuizSeeder::class,
            DailyQuizQuestionSeeder::class,
            DailyQuizAnswerSeeder::class,
            StudentActivityLogSeeder::class,
            StudentAnswerSeeder::class,
            StudentExamPreferenceSeeder::class,
            StudentScholarshipPreferenceSeeder::class,
            TelegramScholarshipNotificationSeeder::class,
            AdSeeder::class,
            LeaderboardSeeder::class,
            FeedbackSeeder::class,
            TutorProfileSeeder::class,
            TutorGradeSeeder::class,
            ShowcasedStudentSeeder::class,
            TutorMessageSeeder::class,
            OptionStatisticSeeder::class,

            PaymentSettingSeeder::class,
            SystemSettingSeeder::class,
            PlanSeeder::class,
            SubscriptionSeeder::class,
            SubscriptionPaymentSeeder::class,
            PaymentSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            BlogCategorySeeder::class,
            PostSeeder::class,
            PostLikeSeeder::class,
            PostCommentSeeder::class,
            PostMediaSeeder::class,

            // New exam shuffling seeders
            ExamShuffleSettingsSeeder::class,
            QuestionShuffleRuleSeeder::class,
        ]);
    }
}
