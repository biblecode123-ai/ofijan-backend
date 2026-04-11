<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ExamCategorySeeder;
use Database\Seeders\ExamModeSeeder;
use Database\Seeders\ScholarshipTypeSeeder;
use Database\Seeders\ExamSeeder;
use Database\Seeders\TopicSeeder;
use Database\Seeders\QuestionSeeder;
use Database\Seeders\QuestionOptionSeeder;
use Database\Seeders\QuestionImageSeeder;
use Database\Seeders\EssayAnswerSeeder;
use Database\Seeders\BlankAnswerSeeder;
use Database\Seeders\MatchingPairSeeder;
use Database\Seeders\ScholarshipSeeder;
use Database\Seeders\ScholarshipImageSeeder;
use Database\Seeders\DailyQuizSeeder;
use Database\Seeders\DailyQuizQuestionSeeder;
use Database\Seeders\ExamAttemptSeeder;
use Database\Seeders\StudentAnswerSeeder;
use Database\Seeders\DailyQuizAnswerSeeder;
use Database\Seeders\StudentActivityLogSeeder;
use Database\Seeders\StudentExamPreferenceSeeder;
use Database\Seeders\StudentScholarshipPreferenceSeeder;
use Database\Seeders\QuestionStatSeeder;
use Database\Seeders\OptionStatisticSeeder;
use Database\Seeders\LeaderboardSeeder;
use Database\Seeders\TutorProfileSeeder;
use Database\Seeders\TutorGradeSeeder;
use Database\Seeders\TutorMessageSeeder;
use Database\Seeders\ShowcasedStudentSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\TagSeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\PostLikeSeeder;
use Database\Seeders\PostCommentSeeder;
use Database\Seeders\PostMediaSeeder;
use Database\Seeders\PaymentSettingSeeder;
use Database\Seeders\PlanSeeder;
use Database\Seeders\SubscriptionSeeder;
use Database\Seeders\SubscriptionPaymentSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\AdSeeder;
use Database\Seeders\FeedbackSeeder;
use Database\Seeders\NotificationSeeder;
use Database\Seeders\TelegramScholarshipNotificationSeeder;
use Database\Seeders\SystemSettingSeeder;

/**
 * MasterSeeder — runs ALL seeders in the correct dependency order.
 *
 * Usage:
 *   php artisan db:seed --class=MasterSeeder
 *   php artisan migrate:fresh --seed --seeder=MasterSeeder
 *
 * Dependency order is strictly respected:
 *   1. Core lookup tables (no FKs)
 *   2. Exam / question infrastructure
 *   3. Scholarship / financial
 *   4. User activity (attempts, answers, leaderboard)
 *   5. Social / content (posts, tags)
 *   6. Tutor / notification
 *   7. System config & payments
 */
class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  Ofijan — Full Database Seeder');
        $this->command->info('═══════════════════════════════════════');

        // ────────────────────────────────────────────
        // Phase 1 — Core Users & Lookups (no FK deps)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 1] Users & Lookup tables');
        $this->call([
            UserSeeder::class,             // users
            ExamCategorySeeder::class,     // exam_categories
            ExamModeSeeder::class,         // exam_modes   ← new
            ScholarshipTypeSeeder::class,  // scholarship_types
            ExamSeeder::class,             // exams (FK → exam_categories, users) ← moved up
        ]);

        // ────────────────────────────────────────────
        // Phase 2 — Question Bank
        // (depends on: users, exam_categories)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 2] Question bank');
        $this->call([
            TopicSeeder::class,            // topics
            QuestionSeeder::class,         // questions (FK → topics, users)
            QuestionOptionSeeder::class,   // question_options (FK → questions)
            QuestionImageSeeder::class,    // question_images (FK → questions)
            EssayAnswerSeeder::class,      // essay_answers (FK → questions)
            BlankAnswerSeeder::class,      // blank_answers (FK → questions)
            MatchingPairSeeder::class,     // matching_pairs (FK → questions)
        ]);

        // ────────────────────────────────────────────
        // Phase 3 — Exams & Question Mapping
        // (depends on: exam_categories, users, questions, exam_modes)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 3] Exams & question mapping (deprecated)');
        // ExamSeeder was here, now in Phase 1/2
        // ExamQuestionSeeder was here, now deleted

        // ────────────────────────────────────────────
        // Phase 4 — Scholarships
        // (depends on: scholarship_types, users)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 4] Scholarships');
        $this->call([
            ScholarshipSeeder::class,       // scholarships (FK → scholarship_types, users)
            ScholarshipImageSeeder::class,  // scholarship_images (FK → scholarships)
        ]);

        // ────────────────────────────────────────────
        // Phase 5 — Daily Quizzes
        // (depends on: exam_categories, topics, exams)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 5] Daily quizzes');
        $this->call([
            DailyQuizSeeder::class,         // daily_quizzes (FK → exam_categories, topics)
            DailyQuizQuestionSeeder::class, // daily_quiz_questions (FK → daily_quizzes, questions)
        ]);

        // ────────────────────────────────────────────
        // Phase 6 — User Activity & Attempts
        // (depends on: users, exams, exam_modes, questions)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 6] User activity & attempts');
        $this->call([
            ExamAttemptSeeder::class,          // exam_attempts (FK → users, exams, exam_modes)
            StudentAnswerSeeder::class,        // student_answers (FK → exam_attempts, questions)
            DailyQuizAnswerSeeder::class,      // daily_quiz_answers (FK → daily_quizzes, users)
            StudentActivityLogSeeder::class,   // student_activity_logs (FK → users)
            StudentExamPreferenceSeeder::class,        // student_exam_preferences
            StudentScholarshipPreferenceSeeder::class, // student_scholarship_preferences
        ]);

        // ────────────────────────────────────────────
        // Phase 7 — Question & Option Statistics
        // (depends on: questions, options, attempts)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 7] Question statistics');
        $this->call([
            QuestionStatSeeder::class, // question_stats
            OptionStatisticSeeder::class,   // option_statistics
        ]);

        // ────────────────────────────────────────────
        // Phase 8 — Leaderboard
        // (depends on: users, exams, exam_attempts, daily_quizzes)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 8] Leaderboard');
        $this->call([
            LeaderboardSeeder::class,
        ]);

        // ────────────────────────────────────────────
        // Phase 9 — Tutor System
        // (depends on: users)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 9] Tutor system');
        $this->call([
            TutorProfileSeeder::class,
            TutorGradeSeeder::class,
            TutorMessageSeeder::class,
            ShowcasedStudentSeeder::class,
        ]);

        // ────────────────────────────────────────────
        // Phase 10 — Social / Blog
        // (depends on: users)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 10] Blog & social');
        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            PostSeeder::class,
            PostLikeSeeder::class,
            PostCommentSeeder::class,
            PostMediaSeeder::class,
        ]);

        // ────────────────────────────────────────────
        // Phase 11 — Payments & Subscriptions
        // (depends on: users, plans)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 11] Payments & subscriptions');
        $this->call([
            PaymentSettingSeeder::class,
            PlanSeeder::class,
            SubscriptionSeeder::class,
            SubscriptionPaymentSeeder::class,
            PaymentSeeder::class,
        ]);

        // ────────────────────────────────────────────
        // Phase 12 — Ads, Feedback & Notifications
        // (depends on: users)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 12] Ads, feedback & notifications');
        $this->call([
            AdSeeder::class,
            FeedbackSeeder::class,
            NotificationSeeder::class,
            TelegramScholarshipNotificationSeeder::class,
        ]);

        // ────────────────────────────────────────────
        // Phase 13 — System Configuration
        // (no FK deps — idempotent, safe last)
        // ────────────────────────────────────────────
        $this->command->info('[Phase 13] System settings');
        $this->call([
            SystemSettingSeeder::class,
        ]);

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  ✅ All seeders completed successfully!');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  Admin:   admin@ofijan.com / password123');
        $this->command->info('  Encoder: encoder@ofijan.com / password123');
        $this->command->info('═══════════════════════════════════════');
    }
}
