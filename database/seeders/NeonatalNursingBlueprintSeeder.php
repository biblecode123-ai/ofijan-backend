<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NeonatalNursingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Neonatal Nursing Exit Exam Blueprint...');

        $deptName = 'Neonatal Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Sciences Degree in Neonatal Nursing',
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
                'name' => 'Neonatal Nursing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Assefa Desalew Fentaw',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Clinical Neonatal care' => [
                'share' => 76,
                'courses' => [
                    'Foundation of Neonatal Nursing' => ['code' => 'NN-3101', 'weight' => 0.15, 'general_objective' => 'Perform the common neonatal procedure and assess the growth of the newborn with the growth monitoring chart.'],
                    'Neonatal Nursing I' => ['code' => 'NN-3201', 'weight' => 0.20, 'general_objective' => 'Assess and develop a nursing diagnosis for the neonate with common systemic disorders.'],
                    'Neonatal Nursing II' => ['code' => 'NN-3202', 'weight' => 0.28, 'general_objective' => 'Provide nursing care for the neonate with common systemic disorders and monitor the neonatal response for treatments and complications of common neonatal disorders.'],
                    'Neonatal Nursing III' => ['code' => 'NN-3203', 'weight' => 0.20, 'general_objective' => 'Diagnose and manage neonates with common systemic disorders.'],
                    'Newborn Care (Maternity Nursing)' => ['code' => 'NN-3301', 'weight' => 0.18, 'general_objective' => 'Provide newborn care, assess and identify normal and high-risk pregnancy, and estimate gestational age using the Ballard score.'],
                ],
            ],
            'Professionalism' => [
                'share' => 4,
                'courses' => [
                    'Foundation of Neonatal Nursing (Professional Ethics)' => ['code' => 'NN-3102', 'weight' => 1.0, 'general_objective' => 'Apply moral and ethical principles and legal responsibilities underlying the profession including documentation and confidentiality in the care of the newborn.'],
                ],
            ],
            'Health promotion and Disease Prevention' => [
                'share' => 6,
                'courses' => [
                    'Health Education' => ['code' => 'NN-4101', 'weight' => 0.33, 'general_objective' => 'Apply principles and methods of health promotion and nutrition to improve the health of a population.'],
                    'Nutrition in Health and Illness' => ['code' => 'NN-4102', 'weight' => 0.67, 'general_objective' => 'Identify nutritional assessment methods at individual and community levels and apply appropriate models in health education.'],
                ],
            ],
            'Leadership and management' => [
                'share' => 6,
                'courses' => [
                    'Nursing Leadership and Administration' => ['code' => 'NN-4201', 'weight' => 0.50, 'general_objective' => 'Distinguish health and nursing organizational setup at various levels and apply management process in nursing.'],
                    'Health Service Management' => ['code' => 'NN-4202', 'weight' => 0.33, 'general_objective' => 'Manage the health care system (planning, organizing, staffing, directing, and controlling) and apply principles of management.'],
                    'Health Economics' => ['code' => 'NN-4203', 'weight' => 0.17, 'general_objective' => 'Apply economics to the health sector and identify the main sources of healthcare financing in Ethiopia.'],
                ],
            ],
            'Scholar' => [
                'share' => 8,
                'courses' => [
                    'Research Methodology' => ['code' => 'NN-5101', 'weight' => 0.50, 'general_objective' => 'Apply basic principles and procedures of health research.'],
                    'Measurement of Health and Disease (Biostatistics and Epidemiology)' => ['code' => 'NN-5102', 'weight' => 0.50, 'general_objective' => 'Analyse the epidemiological approach to disease causation with emphasis on infectious diseases.'],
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

        $this->command->info('Neonatal Nursing Exit Exam Blueprint seeded successfully.');
    }
}