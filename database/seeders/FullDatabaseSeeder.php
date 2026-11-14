<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Database\Seeders\Legacy\OfijanCleanedSqlSeeder;

class FullDatabaseSeeder extends Seeder
{
    /**
     * FULL catalog seeder — every seeded exam, course, blueprint and demo row.
     *
     * DEV/FRESH-DB ONLY: several seeders here truncate or delete tables
     * (UniversitySeeder, ExamsSeeder, …). Never run this against
     * a production database with real data.
     *
     * The production-safe default lives in DatabaseSeeder.
     *
     * Run: php artisan db:seed --class=FullDatabaseSeeder --force
     */
    public function run()
    {
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  Ofijan — Central Database Seeder');
        $this->command->info('═══════════════════════════════════════');

        // Refuse to start when a referenced seeder class cannot be autoloaded
        // (incomplete deploy / stale composer classmap). Failing here — before
        // the first DELETE/TRUNCATE — is the difference between "nothing
        // happened" and a half-seeded database.
        $this->assertAllSeedersAreAutoloadable();

        // Disable foreign key checks for seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->seedAuth();
            $this->seedAcademic();
            // $this->seedFinance();
            $this->seedSystem();
            $this->seedStudyFeatures();
            $this->seedActivity();
            
            $this->seedUniversities();
            $this->call([UserUniversityDepartmentSeeder::class]);

            // Legacy/Migration (Optional)
            // To run legacy migration: php artisan db:seed --class="Database\Seeders\Legacy\SqlMasterSeeder"
            // To import the whole cleaned dump (INSERTs only):
            // php artisan db:seed --class="Database\Seeders\Legacy\OfijanCleanedSqlSeeder"
            
        } catch (\Throwable $e) {
            $this->command->error('Seeding failed: ' . $e->getMessage());
            // Fail loudly — a partially-seeded database must never report success.
            throw $e;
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
            Auth\NewUsersSeeder::class,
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
            Academic\AlgorithmAnalysisSeeder::class,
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
            Academic\ComputerScienceModelExitExam2015Seeder::class,
            Academic\OopJavaExamSeeder::class,
            Academic\AdvancedDatabaseExitExam2015Seeder::class,
            Academic\AdvancedProgrammingExitExam2015Seeder::class,
            Academic\ComputerMaintenanceExitExam2015Seeder::class,
            Academic\InformationAssuranceExitExam2015Seeder::class,
            Academic\InternetProgrammingIIExitExam2015Seeder::class,
            Academic\ComputerScienceExitExam2017Seeder::class,
            Academic\ComputerScienceExitExam2018Seeder::class,
            Academic\ComputerScienceModelExitExamSet2Seeder::class,
            Academic\ComputerScienceDesignAnalysisSeeder::class,
            Academic\ComputerSciencePart11Seeder::class,
            Academic\ITBedExitExamSeeder::class,
            Academic\AgroEconomicsExitExamSeeder::class,
            Academic\AfaanOromoExitExamSeeder::class,
            Academic\AfaanOromoBedExitExamSeeder::class,
            Academic\ITExitExamSeeder::class,
            Academic\ITExitExam2023Seeder::class,
            Academic\ITModelExitExam2015Seeder::class,
            Academic\ITModelExam2016Seeder::class,
            Academic\ITExitModel2024Seeder::class,
            Academic\ITModel3rdRoundSeeder::class,
            Academic\BSITMockExamSeeder::class,
            Academic\ExitModel2015Seeder::class,
            Academic\GondarUniversityMockExamSeeder::class,
            Academic\InformationSystemExitExamSeeder::class,
            Academic\InformationSystemsModelExitExamSeeder::class,
            Academic\ITProjectManagementExitExam2015Seeder::class,
            Academic\CSModelExamOSSECompilerAOCSeeder::class,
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
            // 2015 E.C. exit-exam blueprint departments (added in bulk)
            Academic\AgriculturalEconomicsCourseSeeder::class,
            Academic\AgriculturalEngineeringCourseSeeder::class,
            Academic\AnesthesiaCourseSeeder::class,
            Academic\AutomotiveEngineeringCourseSeeder::class,
            Academic\BiosystemsEngineeringCourseSeeder::class,
            Academic\DoctorOfVeterinaryMedicineCourseSeeder::class,
            Academic\EmergencyAndCriticalCareNursingCourseSeeder::class,
            Academic\EnvironmentalHealthCourseSeeder::class,
            Academic\GeomaticsEngineeringCourseSeeder::class,
            Academic\HealthInformaticsCourseSeeder::class,
            Academic\HydraulicAndWaterResourcesEngineeringCourseSeeder::class,
            Academic\LandAdministrationAndSurveyingCourseSeeder::class,
            Academic\MaterialsScienceEngineeringCourseSeeder::class,
            Academic\MedicalLaboratoryCourseSeeder::class,
            Academic\MedicalRadiologyTechnologyCourseSeeder::class,
            Academic\MedicineCourseSeeder::class,
            Academic\MeteorologyAndHydrologyCourseSeeder::class,
            Academic\MidwiferyCourseSeeder::class,
            Academic\MineralProcessingAndMetallurgicalEngineeringCourseSeeder::class,
            Academic\NaturalResourceManagementCourseSeeder::class,
            Academic\NeonatalNursingCourseSeeder::class,
            Academic\OptometryCourseSeeder::class,
            Academic\PediatricsNursingCourseSeeder::class,
            Academic\PetroleumEngineeringCourseSeeder::class,
            Academic\PhysiotherapyCourseSeeder::class,
            Academic\PsychiatryCourseSeeder::class,
            Academic\RuralDevelopmentAndAgriculturalExtensionCourseSeeder::class,
            Academic\SurgicalNursingCourseSeeder::class,
            Academic\SurveyingEngineeringCourseSeeder::class,
            Academic\TextileApparealMerchandizingCourseSeeder::class,
            Academic\TextileEngineeringCourseSeeder::class,
            Academic\VeterinaryLaboratoryTechnologyCourseSeeder::class,
            Academic\VeterinaryPharmacyCourseSeeder::class,
            Academic\WaterResourcesAndIrrigationEngineeringCourseSeeder::class,
            Academic\WaterResourcesEngineeringCourseSeeder::class,
            Academic\WaterSupplyAndEnvironmentalEngineeringCourseSeeder::class,
            Academic\WildlifeAndEcotourismManagementCourseSeeder::class,
            BiologyBlueprintSeeder::class,
            BiotechnologyBlueprintSeeder::class,
            AfanOromoAndLiteratureBlueprintSeeder::class,
            ApparelAndFashionDesignBlueprintSeeder::class,
            BankingAndFinanceBlueprintSeeder::class,
            BiomedicalEngineeringBlueprintSeeder::class,
            BusinessAdministrationAndInformationSystemBlueprintSeeder::class,
            COTMBlueprintSeeder::class,
            COTMExitExamSeeder::class,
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
            AgriculturalEconomicsBlueprintSeeder::class,
            AgriculturalEngineeringBlueprintSeeder::class,
            AnesthesiaBlueprintSeeder::class,
            AutomotiveEngineeringBlueprintSeeder::class,
            BiosystemsEngineeringBlueprintSeeder::class,
            DoctorOfVeterinaryMedicineBlueprintSeeder::class,
            EmergencyAndCriticalCareNursingBlueprintSeeder::class,
            EnvironmentalHealthBlueprintSeeder::class,
            GeomaticsEngineeringBlueprintSeeder::class,
            HealthInformaticsBlueprintSeeder::class,
            HydraulicAndWaterResourcesEngineeringBlueprintSeeder::class,
            LandAdministrationAndSurveyingBlueprintSeeder::class,
            MaterialsScienceEngineeringBlueprintSeeder::class,
            MedicalLaboratoryBlueprintSeeder::class,
            MedicalRadiologyTechnologyBlueprintSeeder::class,
            MedicineBlueprintSeeder::class,
            MeteorologyAndHydrologyBlueprintSeeder::class,
            MidwiferyBlueprintSeeder::class,
            MineralProcessingAndMetallurgicalEngineeringBlueprintSeeder::class,
            NaturalResourceManagementBlueprintSeeder::class,
            NeonatalNursingBlueprintSeeder::class,
            OptometryBlueprintSeeder::class,
            PediatricsNursingBlueprintSeeder::class,
            PetroleumEngineeringBlueprintSeeder::class,
            PhysiotherapyBlueprintSeeder::class,
            PsychiatryBlueprintSeeder::class,
            RuralDevelopmentAndAgriculturalExtensionBlueprintSeeder::class,
            SurgicalNursingBlueprintSeeder::class,
            SurveyingEngineeringBlueprintSeeder::class,
            TextileApparealMerchandizingBlueprintSeeder::class,
            TextileEngineeringBlueprintSeeder::class,
            VeterinaryLaboratoryTechnologyBlueprintSeeder::class,
            VeterinaryPharmacyBlueprintSeeder::class,
            WaterResourcesAndIrrigationEngineeringBlueprintSeeder::class,
            WaterResourcesEngineeringBlueprintSeeder::class,
            WaterSupplyAndEnvironmentalEngineeringBlueprintSeeder::class,
            WildlifeAndEcotourismManagementBlueprintSeeder::class,
            Academic\AccountingExitExamSeeder::class,
            Academic\FinancialAccountingExitExamSeeder::class,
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
            // Academic\ManagementShortNotesSeeder::class,
            Academic\DVMExitExamSeeder::class,
            Academic\DVMExitExamQuestionsSeeder::class,
            CivilEngineeringModelExitExamSeeder::class,
            CivilEngineeringModelExitExamQuestionsSeeder::class,
            WCOGPaper3QuestionsSeeder::class,
            CostManagementQuestionsSeeder::class,
            ITModelExamQuestionsSeeder::class,
            DentalMedicineExitExamQuestionsSeeder::class,
            Academic\ConstructionTechnologyManagementQuestionsSeeder::class,
            Academic\ConstructionTechnologyManagementModelExamQuestionsSeeder::class,
            Academic\AAiTCivilEngineeringModelExamSeeder::class,
            Academic\CoTMModelExamExplanationsSeeder::class,
            // Courses + blueprints for the departments above are seeded by the
            // Academic\*CourseSeeder/*BlueprintSeeder set (MOE programs). Only
            // the departments without an Academic counterpart live here.
            AccountingCourseSeeder::class,
            AccountingBlueprintSeeder::class,
            PsychologyCourseSeeder::class,
            PsychologyBlueprintSeeder::class,
            ITCourseSeeder::class,
            ITBlueprintSeeder::class,
            PharmacyCourseSeeder::class,
            PharmacyBlueprintSeeder::class,
            PublicHealthCourseSeeder::class,
            PublicHealthBlueprintSeeder::class,
            CivilEngineeringBlueprintSeeder::class,
            ComputerScienceBlueprintSeeder::class,
            SoftwareEngineeringBlueprintSeeder::class,
            LawBlueprintSeeder::class,
            MarketingBlueprintSeeder::class,
            NursingBlueprintSeeder::class,
            CoSc1012CourseContentSeeder::class,
            CoSc2041CourseContentSeeder::class,
            CoSc2042CourseContentSeeder::class,
            Academic\DataStructuresChapter3Seeder::class,
            Academic\StackDataStructureSeeder::class,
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

    /**
     * Preflight — refuse to seed when a seeder class referenced in this file
     * cannot be autoloaded.
     *
     * Without this, a stale checkout or an out-of-date composer classmap throws
     * a cryptic "Target class [...] does not exist" BindingResolutionException
     * halfway through seeding — after exams/questions have already been
     * truncated — leaving a half-seeded database. Scanning every Foo::class
     * reference costs milliseconds and fails before the first DELETE runs.
     */
    private function assertAllSeedersAreAutoloadable(): void
    {
        $missing = [];

        foreach ($this->referencedSeederClasses() as $class) {
            if (!class_exists($class)) {
                $missing[] = $class;
            }
        }

        if ($missing === []) {
            return;
        }

        $this->command->error('Refusing to seed: ' . count($missing) . ' seeder class(es) cannot be autoloaded:');
        $this->command->error('');

        foreach ($missing as $class) {
            $relative = str_replace(['Database\\Seeders\\', '\\'], ['', '/'], $class);
            $this->command->error("  {$class}");
            $this->command->error("      expected file: database/seeders/{$relative}.php");
        }

        $this->command->error('');
        $this->command->error('The deploy is incomplete or the autoloader is stale. Fix, then run again:');
        $this->command->error('  git pull                    # sync the full tree');
        $this->command->error('  composer dump-autoload -o   # rebuild the classmap');

        throw new \RuntimeException('Missing seeder classes: ' . implode(', ', $missing));
    }

    /**
     * Every class referenced as Foo::class in this file (comments excluded),
     * resolved to a fully-qualified name exactly as PHP would resolve it
     * relative to this file's namespace.
     *
     * @return string[]
     */
    private function referencedSeederClasses(): array
    {
        $source = file_get_contents(__FILE__);
        if ($source === false) {
            return [];
        }

        // PHP 8 lexes qualified names as single tokens; keep PHP 7 compat.
        $nameTokens = [T_STRING];
        foreach (['T_NAME_QUALIFIED', 'T_NAME_FULLY_QUALIFIED'] as $constant) {
            if (defined($constant)) {
                $nameTokens[] = constant($constant);
            }
        }

        $isTrivia = static function ($token): bool {
            return is_array($token)
                && in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true);
        };

        $tokens = token_get_all($source);
        $last = count($tokens) - 1;
        $classes = [];

        for ($i = 0; $i <= $last; $i++) {
            // Name token must be followed by :: then the class keyword.
            if (!is_array($tokens[$i]) || !in_array($tokens[$i][0], $nameTokens, true)) {
                continue;
            }

            $j = $i + 1;
            while ($j <= $last && $isTrivia($tokens[$j])) {
                $j++;
            }
            if ($j > $last || !is_array($tokens[$j]) || $tokens[$j][0] !== T_DOUBLE_COLON) {
                continue;
            }

            $k = $j + 1;
            while ($k <= $last && $isTrivia($tokens[$k])) {
                $k++;
            }
            if ($k > $last || !is_array($tokens[$k]) || $tokens[$k][0] !== T_CLASS) {
                continue;
            }

            $name = $tokens[$i][1];
            if (in_array(strtolower(ltrim($name, '\\')), ['self', 'static', 'parent'], true)) {
                continue;
            }

            $classes[] = str_starts_with($name, '\\')
                ? ltrim($name, '\\')
                : 'Database\\Seeders\\' . $name;
        }

        return array_values(array_unique($classes));
    }
}
