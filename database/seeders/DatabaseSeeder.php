<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
<<<<<<< HEAD
use Database\Seeders\Legacy\OfijanCleanedSqlSeeder;
=======

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01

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
<<<<<<< HEAD
=======
            $this->seedDataIntegrity();
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
            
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
<<<<<<< HEAD
            Auth\RoleSeeder::class,
            Auth\PermissionSeeder::class,
            Auth\UserSeeder::class,
            Auth\UserRoleSeeder::class,
=======
            Refactored\RolesSeeder::class,
            Auth\PermissionSeeder::class,
            Refactored\UsersSeeder::class, // Based on add_studs
            Auth\UserRoleSeeder::class,
            Refactored\PersonalAccessTokensSeeder::class,
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        ]);
    }

    /**
     * Phase 2: Academic Core
     */
    private function seedAcademic()
    {
        $this->command->info('[Phase 2] Seeding Academic Data...');
        $this->call([
<<<<<<< HEAD
            Academic\CollegeSeeder::class,
            Academic\DepartmentSeeder::class,
            Academic\ExamCategorySeeder::class,
            Academic\ExamModeSeeder::class,
            Academic\QuizTimeLimitSeeder::class,
            Academic\TopicSeeder::class,
            Academic\ExamSeeder::class,
            Academic\QuestionSeeder::class,
            // Academic\QuestionOptionSeeder::class, // REMOVED: duplicates options from SQL dump
            Legacy\SqlQuestionsOptionsSeeder::class,
=======
            Refactored\CollegesSeeder::class,
            Refactored\DepartmentsSeeder::class,
            // Use Academic version for TopicSeeder if Refactored is missing
            Academic\TopicSeeder::class, 
            Academic\ExamCategorySeeder::class,
            Refactored\ExamsSeeder::class,
            Refactored\QuestionsSeeder::class,
            Refactored\QuestionsOptionsSeeder::class,
            // Exit Exams 2018 (New Clean Modular Seeders)
            Academic\BiologyExitExamSeeder::class,
            Academic\EconomicsExitExamSeeder::class,
            Academic\GISExitExamSeeder::class,
            Academic\ManagementExitExamSeeder::class,
            Academic\MarketingExitExamSeeder::class,
            Academic\ComputerScienceExitExamSeeder::class,
            Academic\ITBedExitExamSeeder::class,
            Academic\AgroEconomicsExitExamSeeder::class,
            Academic\AfaanOromoExitExamSeeder::class,
            Academic\AfaanOromoBedExitExamSeeder::class,
            Academic\ITExitExamSeeder::class,
            Academic\InformationSystemExitExamSeeder::class,
            Academic\DataIntegritySeeder::class, // Synchronize pivot table after all questions are seeded
            // Refactored\BsquestionsSeeder::class, // Table dropped/merged
            // Refactored\EquestionsSeeder::class, // Table dropped/merged
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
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
<<<<<<< HEAD
=======
            // Refactored\BlogsSeeder::class, // Table dropped/merged
            // Refactored\CommentsSeeder::class, // Table dropped/merged
            // Refactored\PdfsSeeder::class, // Table dropped/merged
            // Refactored\TagsSeeder::class, // Table dropped/merged
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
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
<<<<<<< HEAD
            Content\ShowcasedStudentSeeder::class,
=======
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        ]);
    }

    /**
     * Phase 4: Finance & Subscriptions
     */
    private function seedFinance()
    {
        $this->command->info('[Phase 4] Seeding Finance...');
        $this->call([
<<<<<<< HEAD
            Finance\PaymentSettingSeeder::class,
            Finance\PlanSeeder::class,
            Finance\SubscriptionSeeder::class,
            Finance\SubscriptionPaymentSeeder::class,
            Finance\PaymentSeeder::class,
=======
            // Refactored\PurchasesSeeder::class, // Legacy
            // Refactored\SellerEdusSeeder::class, // Legacy
            Finance\PlanSeeder::class,
            Finance\SubscriptionSeeder::class,
            Finance\SubscriptionPaymentSeeder::class,
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        ]);
    }

    /**
     * Phase 5: System & Templates
     */
    private function seedSystem()
    {
        $this->command->info('[Phase 5] Seeding System Config...');
        $this->call([
<<<<<<< HEAD
            System\SystemSettingSeeder::class,
            System\FeatureSettingSeeder::class,
            System\QuizSystemSeeder::class,
            System\TemplateCategorySeeder::class,
            System\TemplateSeeder::class,
            System\TelegramCampaignSeeder::class,
=======
            // Refactored\MigrationsSeeder::class, // Legacy
            System\SystemSettingSeeder::class,
            System\QuizSystemSeeder::class,
            System\TemplateCategorySeeder::class,
            System\TemplateSeeder::class,
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        ]);
    }

    /**
     * Phase 6: Activity, Tutor & Analytics
     */
    private function seedActivity()
    {
        $this->command->info('[Phase 6] Seeding Activity & Tutor...');
        $this->call([
<<<<<<< HEAD
=======
            // Refactored\ExamStatsSeeder::class, // Legacy
            // Refactored\EnrolledStudentsSeeder::class, // Legacy
            // Refactored\ResultsSeeder::class, // Legacy
            // Refactored\SelectedAnswersSeeder::class, // Legacy
            // Refactored\UserActionsSeeder::class, // Legacy
            // Refactored\ViewsSeeder::class, // Legacy
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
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
<<<<<<< HEAD
=======
        ]);
    }

    /**
     * Phase 7: Data Integrity Checks
     */
    private function seedDataIntegrity()
    {
        $this->command->info('[Phase 7] Enforcing Data Integrity...');
        $this->call([
            Academic\DataIntegritySeeder::class,
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        ]);
    }
}
