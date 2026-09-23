<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MidwiferyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Midwifery Exit Exam Blueprint...');

        $deptName = 'Midwifery';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Midwifery',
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
                'name' => 'Midwifery National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Dawit Tamiru, Habtamu Abie',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Patient Care' => [
                'share' => 82.6,
                'courses' => [
                    'Preconception Care' => ['code' => 'MidwM2071', 'weight' => 0.039, 'general_objective' => 'Provide preconception care.'],
                    'Reproductive Health' => ['code' => 'MidwM2072', 'weight' => 0.059, 'general_objective' => 'Provide adolescent and youth health service.'],
                    'Family Planning' => ['code' => 'MidwM3091', 'weight' => 0.078, 'general_objective' => 'Provide family planning service.'],
                    'Antenatal Care' => ['code' => 'MidwM2081', 'weight' => 0.196, 'general_objective' => 'Provide antenatal care.'],
                    'Labor and Delivery' => ['code' => 'MidwM3101', 'weight' => 0.216, 'general_objective' => 'Provide care during labor and birth.'],
                    'Postnatal Care' => ['code' => 'MidwM3102', 'weight' => 0.098, 'general_objective' => 'Provide postpartum care.'],
                    'Gynecology' => ['code' => 'MidwM3111', 'weight' => 0.098, 'general_objective' => 'Provide care for clients with gynecologic problems.'],
                    'Pediatrics and Child Health' => ['code' => 'MidwM3141', 'weight' => 0.078, 'general_objective' => 'Provide child health care.'],
                    'Neonatology' => ['code' => 'MidwM3131', 'weight' => 0.078, 'general_objective' => 'Provide newborn health care.'],
                    'Fundamentals of Nursing' => ['code' => 'MidwM1021', 'weight' => 0.059, 'general_objective' => 'Provide basic client care.'],
                ],
            ],
            'Scholar' => [
                'share' => 11.3,
                'courses' => [
                    'Epidemiology' => ['code' => 'SPHM2062', 'weight' => 0.29, 'general_objective' => 'Engage in research activities.'],
                    'Biostatistics' => ['code' => 'SPHM2063', 'weight' => 0.43, 'general_objective' => 'Engage in research activities.'],
                    'Research Methodology' => ['code' => 'MidwM4192', 'weight' => 0.29, 'general_objective' => 'Demonstrate commitment to excellence in midwifery practice through application of evidence to practice and research activities.'],
                ],
            ],
            'Leadership and Management' => [
                'share' => 1.6,
                'courses' => [
                    'Health Service Management' => ['code' => 'SPHM3152', 'weight' => 1.0, 'general_objective' => 'Demonstrate effective managerial and leadership skills in the provision of quality midwifery care.'],
                ],
            ],
            'Health Promotion and Disease Prevention' => [
                'share' => 3.3,
                'courses' => [
                    'Communicable Disease Control' => ['code' => 'SPMH2032', 'weight' => 1.0, 'general_objective' => 'Assess and diagnose/identify priority problems for health promotion and disease prevention at the individual, group, and community levels.'],
                ],
            ],
            'Professionalism' => [
                'share' => 1.6,
                'courses' => [
                    'Midwifery Professional Ethics' => ['code' => 'MidwM1022', 'weight' => 1.0, 'general_objective' => 'Uphold the midwifery practice standard and ethics and be accountable to the public and the profession.'],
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

        $this->command->info('Midwifery Exit Exam Blueprint seeded successfully.');
    }
}