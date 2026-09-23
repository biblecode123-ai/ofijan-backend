<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Nursing Exit Exam Blueprint...');

        $deptName = 'Nursing';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Comprehensive Nursing',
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
                'name' => 'Nursing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Sr. Feven Mulugeta (Addis Ababa University); Mr. Abebe Abera (Jimma University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Patient Care' => [
                'share' => 77,
                'courses' => [
                    'Foundation of Nursing I' => ['code' => 'NRSG-101', 'weight' => 5.39, 'general_objective' => 'Provide basic nursing care by applying knowledge of fundamentals of nursing. Identify appropriate equipment\'s for the patient care, assess patients\' condition, diagnose the patients\' problems. Provide appropriate nursing intervention for the patient and provide first aid with recommended infection prevention and patient safety practices.'],
                    'Foundation of Nursing II' => ['code' => 'NRSG-102', 'weight' => 10.78, 'general_objective' => 'Provide basic nursing care by applying knowledge, attitude and skills of fundamental nursing'],
                    'Medical-Surgical Nursing I' => ['code' => 'NRSG-103', 'weight' => 14.63, 'general_objective' => 'Provide high-quality and standardized nursing care for patients with bio-psychosocial, EENT, respiratory, gastrointestinal, MSS, immunology, gerontology and oncologic disorders'],
                    'Medical-Surgical II' => ['code' => 'NRSG-104', 'weight' => 17.71, 'general_objective' => 'Assess and manage various medical and surgical disorders of the Integumentary, endocrine, genitourinary, cardiovascular and nervous systems and be competent to provide individualized nursing care using nursing process as a framework. Furthermore, they will demonstrate skills in therapeutic communications in the health institution and in the community'],
                    'Pediatric and child health nursing' => ['code' => 'NRSG-105', 'weight' => 10.78, 'general_objective' => 'Manage and provide comprehensive nursing care for newborns and children.'],
                    'Maternity and Reproductive health nursing' => ['code' => 'NRSG-106', 'weight' => 11.55, 'general_objective' => 'Provide high quality, acceptable comprehensive reproductive health services. Provide high quality culturally sensitive comprehensive care for women before and during pregnancy, during labor and delivery and postpartum period. Provide high quality, culturally sensitive, individualized care for patient with gynecologic problem'],
                    'Mental Health Nursing' => ['code' => 'NRSG-107', 'weight' => 6.16, 'general_objective' => 'Assess, diagnose, and manage common mental health problems based on DSM-5 and the nursing process as a framework.'],
                ],
            ],
            'Professionalism' => [
                'share' => 3.77,
                'courses' => [
                    'Nursing Professional Ethics' => ['code' => 'NRSG-108', 'weight' => 1.32, 'general_objective' => 'Uphold the nursing practice standard and ethics and be accountable to the public and the profession.'],
                    'Nursing Education and curriculum development' => ['code' => 'NRSG-109', 'weight' => 2.45, 'general_objective' => 'Effectively design, develop, facilitate and monitor teaching - learning experience in nursing professions'],
                ],
            ],
            'Scholarly' => [
                'share' => 9.71,
                'courses' => [
                    'Nursing Research Methods' => ['code' => 'NRSG-110', 'weight' => 4.07, 'general_objective' => 'Demonstrate commitment to excellence in nursing practice through application of evidence to practice and research activities.'],
                    'Measurement of Health and disease' => ['code' => 'NRSG-111', 'weight' => 5.63, 'general_objective' => 'Apply public health methods for the measurement of health and disease at population level.'],
                ],
            ],
            'Nursing Leadership and management' => [
                'share' => 5.66,
                'courses' => [
                    'Nursing Leadership and management' => ['code' => 'NRSG-112', 'weight' => 5.66, 'general_objective' => 'Lead and manage nursing service administration. Understand health informatics and information technology as applied in the healthcare environment.'],
                ],
            ],
            'Health Promotion and disease prevention' => [
                'share' => 4.04,
                'courses' => [
                    'Health Promotion and disease prevention' => ['code' => 'NRSG-113', 'weight' => 4.04, 'general_objective' => 'Assess and diagnose/identify priority problems for health promotion and disease prevention at the individual, group, and community levels. Plan, implement, monitor, and evaluate health promotion and disease prevention interventions for individuals, groups, and communities'],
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

        $this->command->info('Nursing Exit Exam Blueprint seeded successfully.');
    }
}