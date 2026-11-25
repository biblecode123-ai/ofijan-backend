<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorOfVeterinaryMedicineBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Doctor of Veterinary Medicine Exit Exam Blueprint...');

        $deptName = 'Doctor of Veterinary Medicine';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Doctor of Veterinary Medicine (DVM) Degree Program',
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
                'name' => 'Doctor of Veterinary Medicine National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr Habtamu Tassew, Prof. Getachew Terefe, Prof. Bersisa Kumssa, Dr Araya Mengistu',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Animal Pathogens and Host Defense' => [
                'share' => 24,
                'courses' => [
                    'Veterinary Parasitology I & II' => ['code' => 'DVM-101', 'weight' => 10, 'general_objective' => 'Understand and perform the major animal parasitic diseases and their diagnosis, prevention and control strategies'],
                    'Veterinary Microbiology I and II' => ['code' => 'DVM-102', 'weight' => 10, 'general_objective' => 'Understand and perform microbial diseases of veterinary importance and their diagnosis, prevention and control strategies'],
                    'Veterinary Immunology' => ['code' => 'DVM-103', 'weight' => 4, 'general_objective' => 'Understand the immune system, host defence mechanisms, and apply the knowledge of immunological techniques to diagnose and prevent animal diseases'],
                ],
            ],
            'Veterinary Pathology' => [
                'share' => 11,
                'courses' => [
                    'Veterinary Systemic Pathology' => ['code' => 'DVM-104', 'weight' => 4, 'general_objective' => 'Know the gross and microscopic appearances of lesions caused by various causative agents and implement the knowledge to diagnose, prevention and control of animal diseases'],
                    'Veterinary Clinical Pathology I & II' => ['code' => 'DVM-105', 'weight' => 7, 'general_objective' => 'Understand the patho-physiological changes caused by various disease and know the different laboratory diagnostic tools/procedures, and able to perform and interpret different clinical pathological laboratory tests'],
                ],
            ],
            'Animal Welfare and Veterinary Ethics' => [
                'share' => 5,
                'courses' => [
                    'Veterinary Ethics and Jurisprudence' => ['code' => 'DVM-106', 'weight' => 2.5, 'general_objective' => 'Know and apply the principles of ethics and regulations in veterinary medical profession'],
                    'Animal Behavior and Welfare' => ['code' => 'DVM-107', 'weight' => 2.5, 'general_objective' => 'Explain and identify animal welfare and its related problems and able to provide possible solutions'],
                ],
            ],
            'Veterinary Clinical Medicine and Pharmacology' => [
                'share' => 25,
                'courses' => [
                    'Veterinary General Medicine' => ['code' => 'DVM-108', 'weight' => 5, 'general_objective' => 'Describe symptoms and health impacts of different animal diseases and use the information in the diagnosis and management of the problems'],
                    'Large Animal Medicine' => ['code' => 'DVM-109', 'weight' => 5, 'general_objective' => 'Differentiate, diagnose and treat/control specific infectious and non-infectious diseases of large animals'],
                    'Small Animal Medicine' => ['code' => 'DVM-110', 'weight' => 3.75, 'general_objective' => 'Differentiate, diagnose and treat/control specific infectious and non-infectious diseases of small animals'],
                    'Veterinary Clinical Diagnosis' => ['code' => 'DVM-111', 'weight' => 3.75, 'general_objective' => 'Apply methods of animal handling/restraint and techniques of clinical examination and sample collection to aid appropriate diagnosis of animal diseases'],
                    'Veterinary Pharmacology and Therapeutics I & II' => ['code' => 'DVM-112', 'weight' => 7.5, 'general_objective' => 'Describe pharmaceutical preparations used in veterinary medicine and make appropriate prescription through rational drug use principles'],
                ],
            ],
            'Veterinary Surgery and Theriogenology' => [
                'share' => 14,
                'courses' => [
                    'Veterinary General Surgery and Anesthesiology' => ['code' => 'DVM-113', 'weight' => 3.8, 'general_objective' => 'Explain the basics of surgical interventions and employ methods of minor surgical interventions using appropriate anesthetic regimen'],
                    'Veterinary Operative Surgery' => ['code' => 'DVM-114', 'weight' => 2.5, 'general_objective' => 'Describe surgical conditions involving different organs and apply various methods of surgical interventions in different body systems of domestic animals'],
                    'Theriogenology I & II' => ['code' => 'DVM-115', 'weight' => 7.7, 'general_objective' => 'Describe reproductive physiology, diseases and abnormalities of domestic animals and employ the knowledge and techniques learned to solve reproductive problems in field conditions'],
                ],
            ],
            'Veterinary Public Health and Epidemiology' => [
                'share' => 21,
                'courses' => [
                    'Veterinary Public Health I & II' => ['code' => 'DVM-116', 'weight' => 7.4, 'general_objective' => 'Explain the principles of food hygiene and zoonoses, sources of food contamination, major pathogens and food contaminants responsible for spoilage and zoonoses as well as application of HACCP principles in the assessment of major risk factors'],
                    'Veterinary Epidemiology' => ['code' => 'DVM-117', 'weight' => 3.7, 'general_objective' => 'Apply basic epidemiological concepts and principles to perform disease outbreak investigation within a population and evaluate the performance of a diagnostic test in determining the presence or absence of disease in a population'],
                    'Biostatistics and Research Methodology' => ['code' => 'DVM-118', 'weight' => 3.7, 'general_objective' => 'Explain the basic concepts of biostatistics and research design, and apply appropriate statistical test to analyze data and make a statistical inference'],
                    'Veterinary Preventive Medicine' => ['code' => 'DVM-119', 'weight' => 3.7, 'general_objective' => 'Describe the concept of prevention and control of animal diseases and apply the basic principles in the existing animal husbandry practices'],
                    'Animal Health Extension and Pastoralism' => ['code' => 'DVM-120', 'weight' => 2.5, 'general_objective' => 'Describe the nature of pastoralism or agro-pastoralism in Ethiopian livestock production system and propose different livestock extension approaches fit to the pastoral conditions'],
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

        $this->command->info('Doctor of Veterinary Medicine Exit Exam Blueprint seeded successfully.');
    }
}