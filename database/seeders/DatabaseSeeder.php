<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * PRODUCTION-SAFE default seeder.
 *
 * Seeds only configuration & reference data that is required for the app to
 * function and that is verified idempotent (insert-if-missing / updateOrCreate,
 * never delete or truncate). Running this on a live database is safe: it never
 * removes rows, never overwrites live-edited values, and never creates
 * known-password accounts while APP_ENV=production.
 *
 * It intentionally does NOT seed bulk content (exams, questions, courses,
 * blueprints, universities) or demo data (users, attempts, subscriptions).
 * For a fresh development database run the full catalog instead:
 *
 *   php artisan db:seed --class=FullDatabaseSeeder --force
 *
 * Every seeder called below was audited to guarantee:
 *   - no ->delete() / ->truncate() / ->forceDelete()
 *   - no known-password test users on production
 *   - re-running produces no duplicates and no data loss
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  Ofijan — Production-Safe Seeder');
        $this->command->info('═══════════════════════════════════════');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            // ── Auth & Authorization ─────────────────────────────────
            $this->command->info('[1/5] Auth & roles...');
            $this->call([
                Refactored\RolesSeeder::class,          // insert-if-missing (pinned ids 1-5)
                Auth\PermissionSeeder::class,           // insertOrIgnore
                Auth\PermissionRoleSeeder::class,       // insertOrIgnore
                Auth\PromoterRolePermissionSeeder::class, // firstOrCreate
                Auth\ProductionUsersSeeder::class, // one admin + one student
                Auth\UserRoleSeeder::class,             // assigns roles; never creates accounts
                PointsSettingsSeeder::class,            // updateOrCreate
            ]);

            // ── Academic taxonomy (categories & settings only) ───────
            $this->command->info('[2/5] Exam categories & academic settings...');
            $this->call([
                Academic\ExamCategorySeeder::class,     // insertOrIgnore + department backfill
                DepartmentCategorySeeder::class,        // backfills department exam_category_id
                Academic\DeptExamCategorySeeder::class, // update-only
                Academic\ExamShuffleSettingsSeeder::class,   // insertOrIgnore
                Academic\QuestionShuffleRuleSeeder::class,   // insertOrIgnore
                Academic\AccountingFinanceExitExam2016Seeder::class, // Accounting Finance Exit Exam 2016
                Academic\ManagementExitExam2018Seeder::class, // Management Exit Exam 2018 Session 2
            ]);

            // ── Finance configuration (plans & payment settings) ─────
            $this->command->info('[3/5] Finance config...');
            $this->call([
                Finance\PaymentSettingSeeder::class,    // updateOrCreate
                Finance\PlanSeeder::class,              // insert-if-missing (pinned ids 1-3)
                Finance\PaymentAccountSeeder::class,    // firstOrCreate
            ]);

            // ── System configuration ─────────────────────────────────
            $this->command->info('[4/5] System config & AI providers...');
            $this->call([
                System\SystemSettingSeeder::class,      // insertOrIgnore by unique key
                System\FeatureSettingSeeder::class,     // no-op (table dropped)
                System\TelegramCampaignSeeder::class,   // no-op (table dropped)
                AIProviderSeeder::class,                // firstOrCreate
                AIApiKeySeeder::class,                  // skip-if-exists; designed for production
            ]);

            $this->command->info('[5/5] Done.');
        } catch (\Throwable $e) {
            $this->command->error('Seeding failed: ' . $e->getMessage());
            // Fail loudly — never print a success banner after a failure.
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  ✅ Core seeders completed!');
        $this->command->info('═══════════════════════════════════════');
    }

    /**
     * Phase 1: Authentication & Authorization
     */
    private function seedAuth()
    {
        $this->command->info('[Phase 1] Seeding Auth & Users...');
        $this->call([
            Refactored\RolesSeeder::class,
            Auth\PermissionSeeder::class,
            Auth\PermissionRoleSeeder::class,
            Auth\PromoterRolePermissionSeeder::class,
            Auth\ProductionUsersSeeder::class, // one admin + one student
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
            Refactored\CollegesSeeder::class,
            Refactored\DepartmentsSeeder::class,
            Refactored\CoCDepartmentsSeeder::class,
            Refactored\Grade12Seeder::class,
            Refactored\Grade9to11Seeder::class,
            Academic\CourseSeeder::class,
            Refactored\FreshmanCoursesSeeder::class,
            Academic\BaseTopicsSeeder::class,
            Academic\ChapterSeeder::class, // Course structure (freshman modules)
            Academic\AnthTopicSeeder::class,
            Academic\AnthSubTopicSeeder::class,
            Academic\BioChapterSeeder::class,
            Academic\BioTopicSeeder::class,
            Academic\BioSubTopicSeeder::class,
            Academic\EngChapterSeeder::class,
            Academic\EngTopicSeeder::class,
            Academic\EngSubTopicSeeder::class,
            Academic\PhyChapterSeeder::class,
            Academic\PhyTopicSeeder::class,
            Academic\PhySubTopicSeeder::class,
            Academic\PsyChapterSeeder::class,
            Academic\PsyTopicSeeder::class,
            Academic\PsySubTopicSeeder::class,
            Academic\ChemChapterSeeder::class,
            Academic\ChemTopicSeeder::class,
            Academic\ChemSubTopicSeeder::class,
            Academic\GlafChapterSeeder::class,
            Academic\GlafTopicSeeder::class,
            Academic\GlafSubTopicSeeder::class,
            Academic\SnieChapterSeeder::class,
            Academic\SnieTopicSeeder::class,
            Academic\SnieSubTopicSeeder::class,
            Academic\EconChapterSeeder::class,
            Academic\EconTopicSeeder::class,
            Academic\EconSubTopicSeeder::class,
            Academic\MathChapterSeeder::class,
            Academic\MathTopicSeeder::class,
            Academic\MathSubTopicSeeder::class,
            Academic\Math2ChapterSeeder::class,
            Academic\Math2TopicSeeder::class,
            Academic\Math2SubTopicSeeder::class,
            Academic\McedChapterSeeder::class,
            Academic\McedTopicSeeder::class,
            Academic\McedSubTopicSeeder::class,
            Academic\SpScChapterSeeder::class,
            Academic\SpScTopicSeeder::class,
            Academic\SpScSubTopicSeeder::class,
            Academic\EnteChapterSeeder::class,
            Academic\EnteTopicSeeder::class,
            Academic\EnteSubTopicSeeder::class,
            Academic\HistChapterSeeder::class,
            Academic\HistTopicSeeder::class,
            Academic\HistSubTopicSeeder::class,
            Academic\FlenChapterSeeder::class,
            Academic\FlenTopicSeeder::class,
            Academic\FlenSubTopicSeeder::class,
            Academic\ExamCategorySeeder::class,
            Refactored\ExamsSeeder::class,
            Refactored\HolisticMarketingExamSeeder::class,
            Refactored\HolisticMarketingQuestionsSeeder::class,
            Refactored\Grade12MathNaturalExamSeeder::class,
            Refactored\Grade12MathNaturalQuestionsSeeder::class,
            Refactored\Grade12BioExamSeeder::class,
            Refactored\Grade12BioQuestionsSeeder::class,
            Refactored\QuestionsSeeder::class,
            Refactored\QuestionsOptionsSeeder::class,
            // Exit Exams 2018 (New Clean Modular Seeders)
            Academic\BiologyExitExamSeeder::class,
            Academic\BiologyExitExam2018FinalSeeder::class,
            Academic\EconomicsExitExamSeeder::class,
            Academic\GISExitExamSeeder::class,
            Academic\ManagementExitExamSeeder::class,
            Academic\MarketingExitExamSeeder::class,
            Academic\MarketingExitExam2015Seeder::class,
            Academic\ComputerScienceExitExamSeeder::class,
            Academic\ConstructionTechnologyExitExamSeeder::class,
            Academic\ConstructionTechnologyManagementQuestionsSeeder::class,
            Academic\ConstructionTechnologyManagementModelExamQuestionsSeeder::class,
            Academic\AAiTCivilEngineeringModelExamSeeder::class,
            Academic\CoTMModelExamExplanationsSeeder::class,
            Academic\PharmacyExitExam2015Seeder::class,
            Academic\PharmacyExitExam2016Seeder::class,
            Academic\PharmacyExitExam2017Seeder::class,
            PharmacyExitExam2016JuneSeeder::class,
            PharmacyExitExam2016JanuarySeeder::class,
            Academic\NursingExitExam2015Seeder::class,
            Academic\NursingExitExam2016Seeder::class,
            Academic\NursingExitExam2017Seeder::class,
            Academic\ITBedExitExamSeeder::class,
            Academic\AgroEconomicsExitExamSeeder::class,
            Academic\AfaanOromoExitExamSeeder::class,
            Academic\AfaanOromoBedExitExamSeeder::class,
            Academic\ITExitExamSeeder::class,
            Academic\InformationSystemExitExamSeeder::class,
            Academic\MathEuee2017Seeder::class,
            Academic\EnglishEuee2013Seeder::class,
            Academic\HistoryEuee2015Seeder::class,
            Academic\HistoryEuee2016Seeder::class,
            Academic\HistoryEuee2017Seeder::class,
            Academic\EconomicsQuestionsSeeder::class,
            Academic\Geography2017ExamSeeder::class,
            Academic\Geography2016ECSeeder::class,
            Academic\Geography2015EueeSeeder::class,
            Academic\Biology2014Seeder::class,
            Academic\Biology2016ECSeeder::class,
            Academic\Biology2017ECSeeder::class,
            Academic\Grade12SocialStudiesSeeder::class,
            Academic\DataIntegritySeeder::class, // Synchronize pivot table after all questions are seeded
            Academic\QuestionImageSeeder::class,
            Academic\EssayAnswerSeeder::class,
            Academic\BlankAnswerSeeder::class,
            Academic\MatchingPairSeeder::class,
            Academic\AwashBankExamSeeder::class,
            Academic\AwashBankEssaySeeder::class,
            Academic\QuestionRelatedSeeder::class,
            Academic\ExamShuffleSettingsSeeder::class,
            Academic\QuestionShuffleRuleSeeder::class,
            BloodCirculationSeeder::class,
            Academic\QuizTimeLimitSeeder::class,
            Academic\AnthropologyMidtermSeeder::class,
            Academic\PhysicsMidtermSeeder::class,
            Academic\EmergingTechMidtermSeeder::class,
            Academic\GeographyMidtermSeeder::class,
            PrimaryLevelSeeder::class,
            Academic\DeptExamCategorySeeder::class,
            Academic\Grade12GeographySeeder::class,
            Academic\Grade12EconomicsSeeder::class,
            Academic\Grade12HistorySeeder::class,
            Academic\Grade12MathSSSeeder::class,
            Academic\Grade12MathNSSeeder::class,
            Academic\Grade12PhysicsSeeder::class,
            Academic\Grade12ChemistrySeeder::class,
            Academic\Grade12BiologySeeder::class,
            Academic\Grade12EnglishSeeder::class,
            Academic\Grade12SATSeeder::class,
            Academic\PsychologyMidtermSeeder::class,
            Academic\PsychologyChapter1Seeder::class,
            Academic\PsychologyChapter2Seeder::class,
            Academic\PsychologyChapter3Seeder::class,
            Academic\PsychologyChapter4Seeder::class,
            Academic\ChemicalEngineeringModelExamSeeder::class,
            Academic\ManagementMockExamSeeder::class,
            Academic\EnglishPassageSeeder::class,
            Academic\GATExamSeeder::class,
            Academic\GATQuantitativeExamSeeder::class,
            Academic\AccountingExitExamSeeder::class,
            Academic\FinancialAccountingExitExamSeeder::class,
            Academic\AccountingFinanceExitExam2016Seeder::class,
            Academic\AccountingFinanceExitExam2016UniqueSeeder::class,
            Academic\CostAndManagementAccountingExitExamSeeder::class,
            Academic\FinancialManagementExitExamSeeder::class,
            Academic\FinancialMarketsAndInstitutionsExitExamSeeder::class,
            Academic\AuditingPrinciplesAndPracticesExitExamSeeder::class,
            Academic\AdvancedFinancialAccountingITutorialSeeder::class,
            Academic\AuditingPrinciplesAndPracticeIModelExamSeeder::class,
            Academic\CostAndManagerialAccountingIModelExitExamSeeder::class,
            Academic\CostAndManagerialAccountingIIModelExitExamSeeder::class,
            Academic\FinancialAccountingIIExitMockExamSeeder::class,
            Academic\CapitalStructureAndFinancingExamSeeder::class,
            Academic\FinancialMarketsAndInstitutionsModelExamSeeder::class,
            Academic\FundamentalsOfAccountingIExamSeeder::class,
            Academic\FinancialSystemAndFinancialInstitutionsSeeder::class,
            Academic\FinancialManagementIExamSeeder::class,
            Academic\LawExitExamSeeder::class,
            Academic\NursingExitExamSeeder::class,
            LawCourseSeeder::class,
            ComputerScienceCourseSeeder::class,
            CoSc1012CourseContentSeeder::class,
            CoSc2041CourseContentSeeder::class,
            CoSc2042CourseContentSeeder::class,
        ]);
    }

    /**
     * Phase 3: Content & Engagement
     */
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
            Finance\PaymentAccountSeeder::class,
            Finance\BackfillApprovedPaymentsSeeder::class,
        ]);
    }

    /**
     * Phase 5: System Config
     */
    private function seedSystem()
    {
        $this->command->info('[Phase 5] Seeding System Config...');
        $this->call([
            System\SystemSettingSeeder::class,
            System\FeatureSettingSeeder::class,
            System\QuizSystemSeeder::class,
            System\TelegramCampaignSeeder::class,
            PointsSettingsSeeder::class,
            SeedIntelligenceData::class,
            AIProviderSeeder::class,
        ]);
    }

    /**
     * Phase 6: Study Plans & Materials
     */
    private function seedStudyFeatures()
    {
        $this->command->info('[Phase 6] Seeding Study Plans & Materials...');
        $this->call([
            CurriculumSeeder::class,
            BlueprintSeeder::class,
            StudyPlanSeeder::class,
            StudyMaterialSeeder::class,
        ]);
    }

    /**
     * Phase 7: Activity, Tutor & Analytics
     */
    private function seedActivity()
    {
        $this->command->info('[Phase 7] Seeding Activity & Tutor...');
        $this->call([
            Activity\ExamAttemptSeeder::class,
            Activity\UserActivityLogSeeder::class,
            Activity\StudentExamPreferenceSeeder::class,
            Activity\TutorProfileSeeder::class,
            Activity\TutorGradeSeeder::class,
            Activity\TutorApplicationSeeder::class,
            Activity\TutorAvailabilitySeeder::class,
            Activity\TutorSubjectSeeder::class,
            Activity\TutorMessageSeeder::class,
            Activity\TutorRequestSeeder::class,
            Activity\TutorAssignmentSeeder::class,
            Activity\TutorSessionSeeder::class,
            Activity\TutorPaymentSeeder::class,
            Activity\TutorReviewSeeder::class,
            StudentTestimonialSeeder::class,
            Activity\ShowcasedStudentSeeder::class,
            QuestionFeedbackSeeder::class,
            Activity\NotificationSeeder::class,
            Activity\OptionStatisticSeeder::class,
            Activity\QuestionStatSeeder::class,
            Activity\LeaderboardSeeder::class,
        ]);
    }

    /**
     * Phase 8: University Data (Public + Private)
     */
    private function seedUniversities()
    {
        $this->command->info('[Phase 8] Seeding Universities...');
        $this->call([
            UniversitySeeder::class,       // 45 public universities (truncates + inserts)
            PrivateUniversitySeeder::class, // 30 private universities (inserts only)
            UniversityReviewSeeder::class,  // User reviews of universities
        ]);
        $this->command->line('Content (exams, questions, courses, universities) and demo data are');
        $this->command->line('NOT seeded by default. For a fresh development database run:');
        $this->command->line('  php artisan db:seed --class=FullDatabaseSeeder --force');
    }
}
