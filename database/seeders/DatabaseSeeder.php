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
            $this->seedFinance();
            $this->seedSystem();
            $this->seedStudyFeatures();
            $this->seedActivity();
            
            $this->seedUniversities();
            $this->call([UserUniversityDepartmentSeeder::class]);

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
            Refactored\RolesSeeder::class,
            Auth\PermissionSeeder::class,
            Auth\PermissionRoleSeeder::class,
            Auth\PromoterRolePermissionSeeder::class,
            Academic\PromoterUserSeeder::class,
            Refactored\UsersSeeder::class, // Based on add_studs
            Auth\UserRoleSeeder::class,
            Refactored\PersonalAccessTokensSeeder::class,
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
            // Departments must never be uncategorized (DepartmentObserver
            // enforces the invariant for every writer) — backfill any department
            // the seeders above created without an exam_category_id.
            DepartmentCategorySeeder::class,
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
            PrimaryLevelSeeder::class,
            Refactored\ExamsSeeder::class,
            Refactored\HolisticMarketingExamSeeder::class,
            Refactored\HolisticMarketingQuestionsSeeder::class,
            Refactored\Grade12MathNaturalExamSeeder::class,
            Refactored\Grade12MathNaturalQuestionsSeeder::class,
            Refactored\Grade12BioExamSeeder::class,
            Refactored\Grade12BioQuestionsSeeder::class,
            Refactored\Grade6GibireGebExamSeeder::class,
            Refactored\Grade6GibireGebQuestionsSeeder::class,
            Refactored\Grade6AradaAmharic2017ExamSeeder::class,
            Refactored\Grade6AradaAmharic2017QuestionsSeeder::class,
            Refactored\Grade6LidetaEnvScience2016ExamSeeder::class,
            Refactored\Grade6LidetaEnvScience2016QuestionsSeeder::class,
            Refactored\Grade6KolfeEnvScienceExamSeeder::class,
            Refactored\Grade6KolfeEnvScienceQuestionsSeeder::class,
            Refactored\Grade6AradaEnglishCleanExamSeeder::class,
            Refactored\Grade6AradaEnglishCleanQuestionsSeeder::class,
            Refactored\Grade6OromooExamSeeder::class,
            Refactored\Grade6OromooQuestionsSeeder::class,
            Refactored\Grade6AmharicExamSeeder::class,
            Refactored\Grade6AmharicQuestionsSeeder::class,
            Refactored\Grade6AradaAmharicExamSeeder::class,
            Refactored\Grade6AradaAmharicQuestionsSeeder::class,
            Refactored\Grade6AradaEnglishExamSeeder::class,
            Refactored\Grade6AradaEnglishQuestionsSeeder::class,
            Refactored\Grade6AradaMath2017ExamSeeder::class,
            Refactored\Grade6AradaMath2017QuestionsSeeder::class,
            Refactored\Grade6EnvScienceExamSeeder::class,
            Refactored\Grade6EnvScienceQuestionsSeeder::class,
            Refactored\Grade6KolfeAmharicExamSeeder::class,
            Refactored\Grade6KolfeAmharicQuestionsSeeder::class,
            Refactored\Grade6KolfeEnglish2017ExamSeeder::class,
            Refactored\Grade6KolfeEnglish2017QuestionsSeeder::class,
            Refactored\Grade6AradaEnvScience2017ExamSeeder::class,
            Refactored\Grade6AradaEnvScience2017QuestionsSeeder::class,

            Refactored\QuestionsSeeder::class,
            Refactored\QuestionsOptionsSeeder::class,
            // Exit Exams 2018 (New Clean Modular Seeders)
            Academic\BiologyExitExamSeeder::class,
            Academic\EconomicsExitExamSeeder::class,
            Academic\GISExitExamSeeder::class,
            Academic\ManagementExitExamSeeder::class,
            Academic\MarketingExitExamSeeder::class,
            Academic\ComputerScienceExitExamSeeder::class,
            Academic\ComputerScienceModelExitExamSeeder::class,
            Academic\ComputerScienceExitExam2018Seeder::class,
            Academic\ComputerScienceModelExitExamSet2Seeder::class,
            Academic\ComputerScienceDesignAnalysisSeeder::class,
            Academic\ComputerSciencePart11Seeder::class,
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
            Academic\DeduplicateQuestionsSeeder::class, // Deduplicate questions by text to prevent duplicate questions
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
            Academic\AnthropologyMidtermSeeder::class,
            Academic\PhysicsMidtermSeeder::class,
            Academic\EmergingTechMidtermSeeder::class,
            Academic\GeographyMidtermSeeder::class,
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
            Academic\GATFullLengthExamSeeder::class,
            Academic\BiologyCourseSeeder::class,
            Academic\BiotechnologyCourseSeeder::class,
            Academic\AfanOromoAndLiteratureCourseSeeder::class,
            Academic\ApparelAndFashionDesignCourseSeeder::class,
            Academic\BankingAndFinanceCourseSeeder::class,
            Academic\BiomedicalEngineeringCourseSeeder::class,
            Academic\BusinessAdministrationAndInformationSystemCourseSeeder::class,
            Academic\COTMCourseSeeder::class,
            Academic\MarketingManagementCourseSeeder::class,
            Academic\NursingCourseSeeder::class,
            Academic\ChemicalEngineeringCourseSeeder::class,
            Academic\ChemistryCourseSeeder::class,
            Academic\ComputerScienceCourseSeeder::class,
            Academic\CooperativeAccountingAndAuditingCourseSeeder::class,
            Academic\CooperativeBusinessManagementCourseSeeder::class,
            Academic\DisasterRiskManagementAndSustainableDevelopmentCourseSeeder::class,
            Academic\EconomicsCourseSeeder::class,
            Academic\ElectricalAndComputerEngineeringCourseSeeder::class,
            Academic\ElectroMechanicalEngineeringCourseSeeder::class,
            Academic\EngineeringDrawingAndDesignCourseSeeder::class,
            Academic\EnglishLanguageAndLiteratureCourseSeeder::class,
            Academic\FinanceAndDevelopmentEconomicsCourseSeeder::class,
            Academic\CivilEngineeringCourseSeeder::class,
            Academic\FoodEngineeringCourseSeeder::class,
            Academic\FoodScienceAndPostHarvestTechnologyCourseSeeder::class,
            Academic\GeneralBusinessEducationCourseSeeder::class,
            Academic\GeologyCourseSeeder::class,
            Academic\HorticultureCourseSeeder::class,
            Academic\HospitalityAndTourismManagementCourseSeeder::class,
            Academic\HotelManagementCourseSeeder::class,
            Academic\IndustrialEngineeringCourseSeeder::class,
            Academic\InformationScienceCourseSeeder::class,
            Academic\InformationSystemsCourseSeeder::class,
            Academic\JournalismAndCommunicationCourseSeeder::class,
            Academic\LawCourseSeeder::class,
            Academic\LeatherProductEngineeringCourseSeeder::class,
            Academic\LogisticsAndSupplyChainManagementCourseSeeder::class,
            Academic\ManagementCourseSeeder::class,
            Academic\MathematicsCourseSeeder::class,
            Academic\MechanicalEngineeringCourseSeeder::class,
            Academic\PhysicsCourseSeeder::class,
            Academic\PublicAdministrationAndDevelopmentManagementCourseSeeder::class,
            Academic\RealPropertyValuationCourseSeeder::class,
            Academic\SociologyCourseSeeder::class,
            Academic\SoftwareEngineeringCourseSeeder::class,
            Academic\StatisticsCourseSeeder::class,
            Academic\TextileChemicalProcessEngineeringCourseSeeder::class,
            Academic\TourismManagementCourseSeeder::class,
            Academic\UrbanTransportManagementCourseSeeder::class,
            BiologyBlueprintSeeder::class,
            BiotechnologyBlueprintSeeder::class,
            AfanOromoAndLiteratureBlueprintSeeder::class,
            ApparelAndFashionDesignBlueprintSeeder::class,
            BankingAndFinanceBlueprintSeeder::class,
            BiomedicalEngineeringBlueprintSeeder::class,
            BusinessAdministrationAndInformationSystemBlueprintSeeder::class,
            COTMBlueprintSeeder::class,
            MarketingManagementBlueprintSeeder::class,
            ChemicalEngineeringBlueprintSeeder::class,
            ChemistryBlueprintSeeder::class,
            CooperativeAccountingAndAuditingBlueprintSeeder::class,
            CooperativeBusinessManagementBlueprintSeeder::class,
            DisasterRiskManagementAndSustainableDevelopmentBlueprintSeeder::class,
            EconomicsBlueprintSeeder::class,
            ElectricalAndComputerEngineeringBlueprintSeeder::class,
            ElectroMechanicalEngineeringBlueprintSeeder::class,
            EngineeringDrawingAndDesignBlueprintSeeder::class,
            EnglishLanguageAndLiteratureBlueprintSeeder::class,
            FinanceAndDevelopmentEconomicsBlueprintSeeder::class,
            FoodEngineeringBlueprintSeeder::class,
            FoodScienceAndPostHarvestTechnologyBlueprintSeeder::class,
            GeneralBusinessEducationBlueprintSeeder::class,
            GeologyBlueprintSeeder::class,
            HorticultureBlueprintSeeder::class,
            HospitalityAndTourismManagementBlueprintSeeder::class,
            HotelManagementBlueprintSeeder::class,
            IndustrialEngineeringBlueprintSeeder::class,
            InformationScienceBlueprintSeeder::class,
            InformationSystemsBlueprintSeeder::class,
            JournalismAndCommunicationBlueprintSeeder::class,
            LeatherProductEngineeringBlueprintSeeder::class,
            LogisticsAndSupplyChainManagementBlueprintSeeder::class,
            ManagementBlueprintSeeder::class,
            MathematicsBlueprintSeeder::class,
            MechanicalEngineeringBlueprintSeeder::class,
            PhysicsBlueprintSeeder::class,
            PublicAdministrationAndDevelopmentManagementBlueprintSeeder::class,
            RealPropertyValuationBlueprintSeeder::class,
            SociologyBlueprintSeeder::class,
            StatisticsBlueprintSeeder::class,
            TextileChemicalProcessEngineeringBlueprintSeeder::class,
            TourismManagementBlueprintSeeder::class,
            UrbanTransportManagementBlueprintSeeder::class,
            Academic\AccountingExitExamSeeder::class,
            Academic\FinancialAccountingExitExamSeeder::class,
            Academic\CostAndManagementAccountingExitExamSeeder::class,
            Academic\FinancialManagementExitExamSeeder::class,
            Academic\FinancialMarketsAndInstitutionsExitExamSeeder::class,
            Academic\AuditingPrinciplesAndPracticesExitExamSeeder::class,
            Academic\LawExitExamSeeder::class,
            Academic\NursingExitExamSeeder::class,
            Academic\PublicHealthOfficerExitExamSeeder::class,
            Academic\CivilEngineeringExitExamSeeder::class,
            Academic\MedicalLabScienceExitExamSeeder::class,
            Academic\PharmacyExitExamSeeder::class,
            Academic\PublicAdminExitExamSeeder::class,
            Academic\DentalMedicineExitExamSeeder::class,
            Academic\DentalMedicineSet2ExamSeeder::class,
            Academic\DentalMedicineSet3ExamSeeder::class,
            Academic\MidwiferyExitExamSeeder::class,
            Academic\NursingLicensureExamSeeder::class,
            Academic\MedicineLicensureExamSeeder::class,
            Academic\MedicalLaboratoryScienceLicensureExamSeeder::class,
            Academic\MidwiferyLicensureExamSeeder::class,
            Academic\ManagementShortNotesSeeder::class,
            Academic\DVMExitExamSeeder::class,
            Academic\DVMExitExamQuestionsSeeder::class,
            CivilEngineeringModelExitExamSeeder::class,
            CivilEngineeringModelExitExamQuestionsSeeder::class,
            WCOGPaper3QuestionsSeeder::class,
            CostManagementQuestionsSeeder::class,
            ITModelExamQuestionsSeeder::class,
            DentalMedicineExitExamQuestionsSeeder::class,
            LawCourseSeeder::class,
            ComputerScienceCourseSeeder::class,
            CivilEngineeringCourseSeeder::class,
            CivilEngineeringBlueprintSeeder::class,
            AccountingCourseSeeder::class,
            AccountingBlueprintSeeder::class,
            ComputerScienceCourseSeeder::class,
            ComputerScienceBlueprintSeeder::class,
            SoftwareEngineeringCourseSeeder::class,
            SoftwareEngineeringBlueprintSeeder::class,
            LawCourseSeeder::class,
            LawBlueprintSeeder::class,
            PsychologyCourseSeeder::class,
            PsychologyBlueprintSeeder::class,
            ITCourseSeeder::class,
            ITBlueprintSeeder::class,
            MarketingCourseSeeder::class,
            MarketingBlueprintSeeder::class,
            NursingCourseSeeder::class,
            NursingBlueprintSeeder::class,
            PharmacyCourseSeeder::class,
            PharmacyBlueprintSeeder::class,
            PublicHealthCourseSeeder::class,
            PublicHealthBlueprintSeeder::class,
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
            System\TelegramCampaignSeeder::class,
            PointsSettingsSeeder::class,
            SeedIntelligenceData::class,
            AIProviderSeeder::class,
            AIApiKeySeeder::class,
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
            StudentTestimonialSeeder::class,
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
            UniversityProfileSeeder::class, // Complete + incomplete profile content model
        ]);
    }
}
