<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Database\Seeders\Legacy\OfijanCleanedSqlSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  Ofijan — Central Database Seeder');
        $this->command->info('═══════════════════════════════════════');

        // Disable foreign key checks for seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->seedAuth();
            $this->seedAcademic();
            $this->seedContent();
            $this->seedFinance();
            $this->seedSystem();
            $this->seedActivity();
            
            // Legacy/Migration (Optional)
            // To run legacy migration: php artisan db:seed --class="Database\Seeders\Legacy\SqlMasterSeeder"
            // To import the whole cleaned dump (INSERTs only):
            // php artisan db:seed --class="Database\Seeders\Legacy\OfijanCleanedSqlSeeder"
            
        } catch (\Exception $e) {
            $this->command->error('Seeding failed: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  ✅ All organized seeders completed!');
        $this->command->info('═══════════════════════════════════════');
    }

    /**
     * Phase 1: Authentication & Authorization
     */
    private function seedAuth()
    {
        $this->command->info('[Phase 1] Seeding Auth & Users...');
        $this->call([
            Auth\RoleSeeder::class,
            Auth\PermissionSeeder::class,
            Auth\UserSeeder::class,
            Auth\UserRoleSeeder::class,
        ]);
    }

    /**
     * Phase 2: Academic Core
     */
    private function seedAcademic()
    {
        $this->command->info('[Phase 2] Seeding Academic Data...');
        $this->call([
            Academic\CollegeSeeder::class,
            Academic\DepartmentSeeder::class,
            Academic\ExamCategorySeeder::class,
            Academic\ExamModeSeeder::class,
            Academic\QuizTimeLimitSeeder::class,
            Academic\TopicSeeder::class,
            Academic\ExamSeeder::class,
            Academic\QuestionSeeder::class,
            Academic\QuestionOptionSeeder::class,
            Academic\InformationSystemExamSeeder::class,
            Academic\ITExamSeeder::class,
            Academic\BiologyExamSeeder::class,
            Academic\CSExamSeeder::class,
            Academic\EconExamSeeder::class,
            Academic\GISExamSeeder::class,
            Academic\ManagementExamSeeder::class,
            Academic\MarketingExamSeeder::class,
            Academic\QuestionImageSeeder::class,
            Academic\EssayAnswerSeeder::class,
            Academic\BlankAnswerSeeder::class,
            Academic\MatchingPairSeeder::class,
            Academic\QuestionRelatedSeeder::class,
            Academic\ExamShuffleSettingsSeeder::class,
            Academic\QuestionShuffleRuleSeeder::class,
        ]);
    }

    /**
     * Phase 3: Content & Engagement
     */
    private function seedContent()
    {
        $this->command->info('[Phase 3] Seeding Content & Social...');
        $this->call([
            Content\TagSeeder::class,
            Content\BlogCategorySeeder::class,
            Content\PostSeeder::class,
            Content\PostLikeSeeder::class,
            Content\PostCommentSeeder::class,
            Content\PostMediaSeeder::class,
            Content\ScholarshipTypeSeeder::class,
            Content\ScholarshipSeeder::class,
            Content\ScholarshipImageSeeder::class,
            Content\AdSeeder::class,
            Content\SocialHubSeeder::class,
            Content\TelegramScholarshipNotificationSeeder::class,
            Content\ShowcasedStudentSeeder::class,
        ]);
    }

    /**
     * Phase 4: Finance & Subscriptions
     */
    private function seedFinance()
    {
        $this->command->info('[Phase 4] Seeding Finance...');
        $this->call([
            Finance\PaymentSettingSeeder::class,
            Finance\PlanSeeder::class,
            Finance\SubscriptionSeeder::class,
            Finance\SubscriptionPaymentSeeder::class,
            Finance\PaymentSeeder::class,
        ]);
    }

    /**
     * Phase 5: System & Templates
     */
    private function seedSystem()
    {
        $this->command->info('[Phase 5] Seeding System Config...');
        $this->call([
            System\SystemSettingSeeder::class,
            System\FeatureSettingSeeder::class,
            System\QuizSystemSeeder::class,
            System\TemplateCategorySeeder::class,
            System\TemplateSeeder::class,
            System\TelegramCampaignSeeder::class,
        ]);
    }

    /**
     * Phase 6: Activity, Tutor & Analytics
     */
    private function seedActivity()
    {
        $this->command->info('[Phase 6] Seeding Activity & Tutor...');
        $this->call([
            Activity\ExamAttemptSeeder::class,
            Activity\StudentAnswerSeeder::class,
            Activity\UserActivityLogSeeder::class,
            Activity\StudentExamPreferenceSeeder::class,
            Activity\StudentScholarshipPreferenceSeeder::class,
            Activity\LeaderboardSeeder::class,
            Activity\TutorProfileSeeder::class,
            Activity\TutorGradeSeeder::class,
            Activity\TutorMessageSeeder::class,
            Activity\NotificationSeeder::class,
            Activity\OptionStatisticSeeder::class,
            Activity\QuestionStatSeeder::class,
            Activity\ResumeSeeder::class,
        ]);
    }
}
