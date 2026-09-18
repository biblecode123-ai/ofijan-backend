<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmergencyAndCriticalCareNursingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Emergency and Critical Care Nursing Exit Exam Blueprint...');

        $deptName = 'Emergency and Critical Care Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Emergency and Critical Care Nursing',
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
                'name' => 'Emergency and Critical Care Nursing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Eyasu Bikamo',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Patient care' => [
                'share' => 82,
                'courses' => [
                    'Clinical Nursing I' => ['code' => 'NURS-2173', 'weight' => 0.19, 'general_objective' => 'Apply the basic knowledge, attitude and skill on common medical, surgical and psychiatric disorders.'],
                    'Clinical Nursing II' => ['code' => 'NURS-2183', 'weight' => 0.17, 'general_objective' => 'Provide nursing care for clients with normal and abnormal pregnancy, labour, puerperium and gynaecological cases; apply basic knowledge, attitude and skill to treat and care for childhood diseases.'],
                    'Foundation of Emergency and Critical Care Nursing' => ['code' => 'ECCN-3193', 'weight' => 0.10, 'general_objective' => 'Apply biomedical concepts, nursing process, airway management and anaesthesia in the provision of basic emergency and critical care of a patient in a professional manner.'],
                    'Emergency and Critical Care Nursing I' => ['code' => 'ECCN-3233', 'weight' => 0.16, 'general_objective' => 'Provide emergency and critical care nursing for patients with respiratory and circulatory emergencies.'],
                    'Emergency and Critical Care Nursing II' => ['code' => 'ECCN-3263', 'weight' => 0.08, 'general_objective' => 'Provide emergency and critical care nursing for patients with gastrointestinal emergencies.'],
                    'Emergency and Critical Care for Special Populations' => ['code' => 'ECCN-4313', 'weight' => 0.16, 'general_objective' => 'Provide basic emergency and critical care for pregnant mothers, paediatric and psychiatric patients with trauma.'],
                    'Emergency and Critical Care Nursing III' => ['code' => 'ECCN-4323', 'weight' => 0.13, 'general_objective' => 'Provide emergency and critical care nursing for patients with renal and infectious emergencies.'],
                ],
            ],
            'Trauma' => [
                'share' => 11,
                'courses' => [
                    'Trauma' => ['code' => 'ECCN-3273', 'weight' => 1.0, 'general_objective' => 'Provide basic emergency and critical care for patients with trauma.'],
                ],
            ],
            'Scholarly' => [
                'share' => 7,
                'courses' => [
                    'Nursing Research Methods' => ['code' => 'SPHM-4342', 'weight' => 0.60, 'general_objective' => 'Describe and apply basic research methods to investigate health problems as it applies to emergency and critical care nursing to improve quality of care, promote the health status of patients and families, and prevent emergency and critical illness conditions.'],
                    'Health Promotion and Disease Prevention' => ['code' => 'SPH-3252', 'weight' => 0.40, 'general_objective' => 'Apply principles and methods of health promotion to improve the health of a population.'],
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

        $this->command->info('Emergency and Critical Care Nursing Exit Exam Blueprint seeded successfully.');
    }
}