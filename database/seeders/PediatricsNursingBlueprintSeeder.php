<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PediatricsNursingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Pediatrics Nursing Exit Exam Blueprint...');

        $deptName = 'Pediatrics Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Pediatrics Nursing',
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
                'name' => 'Pediatrics Nursing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Yalemgeta Biyazin, Wandimu Muche',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Pediatric nursing Care and practice' => [
                'share' => 79.68,
                'courses' => [
                    'Fundamental of Nursing I' => ['code' => 'PCHN-2173', 'weight' => 0.08, 'general_objective' => 'Identify appropriate equipment for the patient care, assess the patients condition, formulate nursing diagnosis, prepare nursing care plan and provide appropriate nursing intervention for the patient.'],
                    'Fundamental of Nursing II' => ['code' => 'PCHN-2183', 'weight' => 0.08, 'general_objective' => 'Provide care for terminally ill and unconscious patients, collect specimens properly, and perform therapeutic and diagnostic procedures for each system.'],
                    'Pediatric Nursing I' => ['code' => 'PCHN-3273', 'weight' => 0.27, 'general_objective' => 'Assess, manage and provide nursing process to common paediatric emergency problems, manage children based on IMNCI protocol and provide nursing care for vaccine preventable diseases.'],
                    'Pediatric Nursing II' => ['code' => 'PCHN-3313', 'weight' => 0.24, 'general_objective' => 'Assess, diagnose and manage paediatric disorders of the gastrointestinal and genitourinary systems.'],
                    'Pediatric Nursing III' => ['code' => 'PCHN-4323', 'weight' => 0.22, 'general_objective' => 'Assess, diagnose and manage paediatric disorders of the musculoskeletal, integumentary, nervous and endocrine systems.'],
                    'Maternity Nursing' => ['code' => 'NURS-3253', 'weight' => 0.02, 'general_objective' => 'Provide nursing care for clients with normal and abnormal pregnancy, labour, puerperium and gynaecological cases.'],
                    'Neonatal Nursing' => ['code' => 'PCHN-3303', 'weight' => 0.10, 'general_objective' => 'Assess and manage common neonatal problems and provide essential newborn care and neonatal resuscitation.'],
                ],
            ],
            'Professional, ethical and legal practice' => [
                'share' => 6.25,
                'courses' => [
                    'Professional Ethics' => ['code' => 'PCHN-4101', 'weight' => 1.0, 'general_objective' => 'Apply professional, ethical and legal principles in relation to the pediatric client, manage ethical dilemmas, triaging, and liaison, and advocate for patients and the nursing profession.'],
                ],
            ],
            'Health promotion and disease prevention' => [
                'share' => 3.13,
                'courses' => [
                    'Health Promotion and Disease Prevention' => ['code' => 'SPH-3262', 'weight' => 1.0, 'general_objective' => 'Apply health promotion and disease prevention in relation to the pediatric client, including assessment and intervention of community health problems.'],
                ],
            ],
            'Health policy and management' => [
                'share' => 3.13,
                'courses' => [
                    'Health Policy and Management' => ['code' => 'SPH-3282', 'weight' => 1.0, 'general_objective' => 'Apply principles and methods of management and leadership for effective and efficient management of the Ethiopian health care system.'],
                ],
            ],
            'Evidence based and scholars' => [
                'share' => 7.69,
                'courses' => [
                    'Nursing Research' => ['code' => 'SPH-4332', 'weight' => 0.40, 'general_objective' => 'Explain and apply basic research methods to examine health issues as they relate to pediatric and child health nursing.'],
                    'Measurement of Health and Disease (Biostatistics and Epidemiology)' => ['code' => 'SPH-2242', 'weight' => 0.60, 'general_objective' => 'Apply public health methods for the measurement of health and disease at population level.'],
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

        $this->command->info('Pediatrics Nursing Exit Exam Blueprint seeded successfully.');
    }
}