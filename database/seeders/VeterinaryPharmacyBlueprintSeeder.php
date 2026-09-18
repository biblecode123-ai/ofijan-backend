<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VeterinaryPharmacyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Veterinary Pharmacy Exit Exam Blueprint...');

        $deptName = 'Veterinary Pharmacy';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Veterinary Pharmacy',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $deptId],
            [
                'name' => 'Veterinary Pharmacy National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Miss Hana Tesfaye (Gonder), Mr. Melaku Getahun (Gonder)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Drug and Excipient Development' => [
                'share' => 34.78,
                'courses' => [
                    'Veterinary Pharmacology I and II' => ['code' => 'VETP-101', 'weight' => 11.59, 'general_objective' => 'Understand the mechanism of action and fate of drugs in the body, know how drugs can modify the functioning of the body system, and know the pharmacokinetics, pharmacodynamics, therapeutic use and toxic effects of chemotherapeutic agents and drugs acting on specific organs and systems.'],
                    'Pharmacognosy' => ['code' => 'VETP-102', 'weight' => 5.8, 'general_objective' => 'Understand the type, source, habitat, botanical features and methods employed in the extraction, screening, isolation and purification of drugs of natural origin.'],
                    'Chemistry of Natural Product' => ['code' => 'VETP-103', 'weight' => 4.35, 'general_objective' => 'Understand the basic chemical reactions, synthesis and structural elucidation of selected groups of medicinally important natural products.'],
                    'Medicinal Chemistry I and II' => ['code' => 'VETP-104', 'weight' => 8.7, 'general_objective' => 'Understand the metabolic and regulatory events that control the functioning of normal cells, tissues and organs at the molecular level.'],
                    'Ethno Veterinary Medicine' => ['code' => 'VETP-105', 'weight' => 2.9, 'general_objective' => 'Understand people\'s knowledge, skills, methods, practices and beliefs about the care of their animals.'],
                    'Introduction to Veterinary Pharmacy' => ['code' => 'VETP-106', 'weight' => 1.45, 'general_objective' => 'Understand the entry-point to the profession of veterinary pharmacy.'],
                ],
            ],
            'Drug Chemistry and Kinetics' => [
                'share' => 11.6,
                'courses' => [
                    'Biopharmaceutics and Clinical Pharmacokinetics' => ['code' => 'VETP-107', 'weight' => 4.35, 'general_objective' => 'Understand the theoretical, practical and mathematical backgrounds that describe drug availability and kinetics in the body.'],
                    'Veterinary Biochemistry' => ['code' => 'VETP-108', 'weight' => 5.8, 'general_objective' => 'Understand clinical biochemistry and its integration with physiology and pathological disease states.'],
                    'Veterinary Pharmaceutical Calculations' => ['code' => 'VETP-109', 'weight' => 1.45, 'general_objective' => 'Understand basic pharmaceutical calculations for prescription of drugs.'],
                ],
            ],
            'Drug, Excipient and Feed Quality Analysis' => [
                'share' => 14.5,
                'courses' => [
                    'Pharmaceutical Analysis I and II' => ['code' => 'VETP-110', 'weight' => 11.6, 'general_objective' => 'Understand the purpose of pharmacopoeia and quality control and provide proper knowledge on the application of classical and instrumental methods in the analysis of drugs.'],
                    'Veterinary Toxicology' => ['code' => 'VETP-111', 'weight' => 2.8, 'general_objective' => 'Understand the concepts of adverse health effects and problems encountered in the environment and during the development and use of drugs; know major toxic plants of veterinary importance.'],
                ],
            ],
            'Drug and Vaccine Manufacturing and Dosage Form Design' => [
                'share' => 15.94,
                'courses' => [
                    'Industrial Pharmacy' => ['code' => 'VETP-112', 'weight' => 4.35, 'general_objective' => 'Understand the pertinent unit operations employed in the production of drugs and dosage forms.'],
                    'Integrated Physical Pharmacy and Pharmaceutics I and II' => ['code' => 'VETP-113', 'weight' => 11.6, 'general_objective' => 'Understand the physicochemical properties of ingredients, formulation, preparation, packaging and storage conditions of dosage forms.'],
                ],
            ],
            'Integrated Therapeutics and Drug Supply Chain Management' => [
                'share' => 11.6,
                'courses' => [
                    'Veterinary Integrated Therapeutics I and II' => ['code' => 'VETP-114', 'weight' => 8.7, 'general_objective' => 'Understand the basic concepts in evidence-based medicine, clinical pharmacokinetics, pharmacodynamics, and pharmacogenetics, and the appropriate use of medicines in the treatment of diseases and the role of the pharmacist in maximizing health outcomes from the treatment plan.'],
                    'Veterinary Drug Supply Management' => ['code' => 'VETP-115', 'weight' => 2.9, 'general_objective' => 'Understand the concept of drug management for better supply of veterinary drugs.'],
                ],
            ],
            'Veterinary Biomedical Sciences' => [
                'share' => 11.6,
                'courses' => [
                    'Veterinary Molecular Biology' => ['code' => 'VETP-116', 'weight' => 2.9, 'general_objective' => 'Understand the molecular mechanisms of the cells and the application of molecular biology techniques for disease diagnosis and control as well as for animal breed improvement.'],
                    'Veterinary Physiology I and II' => ['code' => 'VETP-117', 'weight' => 8.7, 'general_objective' => 'Understand the function of cells, tissue, organ and organ system of the body.'],
                ],
            ],
        ];

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $info) {
                $course = Course::where('code', $info['code'])->first();
                if (! $course) {
                    $this->command->error("Course {$info['code']} not found, skipping.");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $info['weight'],
                        'general_objective' => $info['general_objective'],
                    ]
                );

                // K: 85%, S: 11%, A: 4%
                $cognitive = round($info['weight'] * 0.85);
                $psychomotor = round($info['weight'] * 0.11);
                $affective = $info['weight'] - $cognitive - $psychomotor;

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'affective_items' => $affective,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $info['weight'],
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$info['weight']}% ({$cognitive}C + {$affective}A + {$psychomotor}P)");
            }
        }

        $this->command->info('Veterinary Pharmacy Exit Exam Blueprint seeded successfully.');
    }
}