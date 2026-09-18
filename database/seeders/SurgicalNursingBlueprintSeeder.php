<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SurgicalNursingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Surgical Nursing Exit Exam Blueprint...');

        $deptName = 'Surgical Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Surgical Nursing',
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
                'name' => 'Surgical Nursing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Michael Geletu Alaro (Wachemo University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Surgical Nursing practice and professionalism' => [
                'share' => 92.26,
                'courses' => [
                    'Fundamental of Nursing' => ['code' => 'SURG-101', 'weight' => 17.72, 'general_objective' => 'Provide basic nursing care related to patients by applying knowledge, attitude and skills of fundamental nursing in the nursing practice.'],
                    'Legal and Ethical practice' => ['code' => 'SURG-102', 'weight' => 0.32, 'general_objective' => 'Apply nursing professionalism, ethics and legal practice in their work environment'],
                    'Pharmacology' => ['code' => 'SURG-103', 'weight' => 1.56, 'general_objective' => 'Provide basic nursing care related to patients by applying knowledge, attitude and skills of pharmacology in the nursing practice.'],
                    'Medical Surgical Nursing' => ['code' => 'SURG-104', 'weight' => 11.3, 'general_objective' => 'Enable students to be equipped with the basic knowledge, attitude and skill on common medical and surgical disorders'],
                    'Psychiatry Nursing' => ['code' => 'SURG-105', 'weight' => 1.4, 'general_objective' => 'Enable students to be equipped with the basic knowledge, attitude and skill on common psychiatry disorders'],
                    'Maternity Nursing' => ['code' => 'SURG-106', 'weight' => 8.5, 'general_objective' => 'Provide nursing care for clients with normal & abnormal pregnancy, labour, puerperium and gynecological cases.'],
                    'Pediatrics Nursing' => ['code' => 'SURG-107', 'weight' => 4.2, 'general_objective' => 'Acquire basic knowledge, attitude and skill to treat and care for patients having childhood diseases.'],
                    'Surgical Nursing I' => ['code' => 'SURG-108', 'weight' => 12.7, 'general_objective' => 'Demonstrate surgical nursing care practice for patients with disorders of head, Eye, Ear, Nose, throat, respiratory and cardiovascular systems.'],
                    'Surgical Nursing II' => ['code' => 'SURG-109', 'weight' => 15.5, 'general_objective' => 'Identify and explain surgical disorders of gastrointestinal, Reproductive and Genito-urinary system and their treatments.'],
                    'Surgical Nursing III' => ['code' => 'SURG-110', 'weight' => 13.4, 'general_objective' => 'Provide quality surgical nursing care for patients with disorders of Musculoskeletal, Endocrine, integumentary and central nervous systems'],
                    'Minor Surgical Procedures' => ['code' => 'SURG-111', 'weight' => 5.66, 'general_objective' => 'Equip surgical nurses to perform selected minor surgical operation'],
                ],
            ],
            'Organizational management and leadership skills' => [
                'share' => 2.82,
                'courses' => [
                    'Health policy and management' => ['code' => 'SURG-112', 'weight' => 2.82, 'general_objective' => 'Apply principles and methods of management and leadership for effective and efficient management of the Ethiopian health care system.'],
                ],
            ],
            'Research and public Health' => [
                'share' => 4.92,
                'courses' => [
                    'Nursing research' => ['code' => 'SURG-113', 'weight' => 2.1, 'general_objective' => 'Describe and apply basic research methodology to investigate health problems as it applies to Surgical Nursing to improve the quality of care, promote the health status of patients and families, and prevent surgical illness conditions'],
                    'Health Education' => ['code' => 'SURG-114', 'weight' => 2.1, 'general_objective' => 'Apply principles and methods of health promotion to improving the health of a population'],
                    'Nutrition' => ['code' => 'SURG-115', 'weight' => 0.72, 'general_objective' => 'Apply principles and methods of health promotion to improving the health of a population'],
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

        $this->command->info('Surgical Nursing Exit Exam Blueprint seeded successfully.');
    }
}