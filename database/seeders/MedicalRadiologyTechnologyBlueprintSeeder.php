<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalRadiologyTechnologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Medical Radiology Technology Exit Exam Blueprint...');

        $deptName = 'Medical Radiology Technology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Medical Radiology Technology in BSc.',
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
                'name' => 'Medical Radiology Technology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Wondemu Geteye (Addis Ababa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Medical Radiological Imaging technology' => [
                'share' => 70,
                'courses' => [
                    'General Radiography' => ['code' => 'RADCM-2181', 'weight' => 0.29, 'general_objective' => 'Perform routine x-ray examinations.'],
                    'Routine Image Interpretation Module' => ['code' => 'RADIM-4331', 'weight' => 0.16, 'general_objective' => 'Interpret routine radiographic images.'],
                    'Special radiographic procedures Module' => ['code' => 'RADPM-2191', 'weight' => 0.08, 'general_objective' => 'Perform special radiographic procedures.'],
                    'Basic CT scan Module' => ['code' => 'RADCM-3211', 'weight' => 0.1, 'general_objective' => 'Perform routine CT scan examination.'],
                    'Basic MRI Module' => ['code' => 'RADMM-3231', 'weight' => 0.1, 'general_objective' => 'Perform basic MRI examination.'],
                    'Abdomen and pelvic US Module' => ['code' => 'RADUM-3281', 'weight' => 0.13, 'general_objective' => 'Perform and report abdominopelvic and ultrasound examinations.'],
                    'Ultrasound of Gynaecology & Obstetrics Module' => ['code' => 'RADUM-4311', 'weight' => 0.11, 'general_objective' => 'Perform and report Gynaecologic and obstetrics ultrasound examinations.'],
                    'Quality Assurance and Safety Module' => ['code' => 'RADQM-3221', 'weight' => 0.05, 'general_objective' => 'Perform quality assurance and quality control in radiology department.'],
                ],
            ],
            'Clinical for Radiology Technology' => [
                'share' => 21,
                'courses' => [
                    'Internal Medicine' => ['code' => 'IMEDM-3254', 'weight' => 0.26, 'general_objective' => 'Apply knowledge of internal medicine to perform and interpret radiographic examinations.'],
                    'Surgery Module' => ['code' => 'SURGM-3264', 'weight' => 0.32, 'general_objective' => 'Identify surgical cases and apply the knowledge to perform and interpret radiographic examinations.'],
                    'Paediatrics Module' => ['code' => 'PEDIM-3274', 'weight' => 0.16, 'general_objective' => 'Identify childhood diseases which are pertinent to imaging.'],
                    'Gynaecology and Obstetrics Module' => ['code' => 'OBGYM-4304', 'weight' => 0.26, 'general_objective' => 'Differentiate and illustrate gynaecologic and obstetrics abnormalities.'],
                ],
            ],
            'Scholar' => [
                'share' => 7,
                'courses' => [
                    'Measurements of Health and Disease' => ['code' => 'SPHDM-3294', 'weight' => 0.5, 'general_objective' => 'Apply public health methods for the measurement of health and disease at population level.'],
                    'Research Methodology' => ['code' => 'SPHRM-4324', 'weight' => 0.5, 'general_objective' => 'Undertake operational researches in a professional manner.'],
                ],
            ],
            'Leadership and Management' => [
                'share' => 2,
                'courses' => [
                    'Health Promotion & Disease Prevention Module' => ['code' => 'SPHPM-3244', 'weight' => 1, 'general_objective' => 'Provide health counseling and health education in a professional manner in a teaching and learning process.'],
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

        $this->command->info('Medical Radiology Technology Exit Exam Blueprint seeded successfully.');
    }
}