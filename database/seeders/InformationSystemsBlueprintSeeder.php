<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationSystemsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Information Systems Exit Exam Blueprint...');

        $deptName = 'Information Systems';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BSc in Information Systems',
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
                'name' => 'Information Systems National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Asemrie Yemata',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Computer programming and Web-Technology' => [
                'share' => 28.26,
                'courses' => [
                    'Basic Computer Programming' => ['code' => 'ISYS-101', 'weight' => 0, 'general_objective' => null],
                    'Object Oriented Programming' => ['code' => 'ISYS-102', 'weight' => 0, 'general_objective' => null],
                    'Multimedia Information Systems' => ['code' => 'ISYS-103', 'weight' => 0, 'general_objective' => null],
                    'Internet Programming' => ['code' => 'ISYS-104', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Computer network and information security' => [
                'share' => 13.04,
                'courses' => [
                    'Data Communication and Computer Networks' => ['code' => 'ISYS-108', 'weight' => 0, 'general_objective' => null],
                    'Information System Security' => ['code' => 'ISYS-109', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Data and Information Management' => [
                'share' => 13.04,
                'courses' => [
                    'Database Systems' => ['code' => 'ISYS-106', 'weight' => 0, 'general_objective' => null],
                    'Introduction to Information Storage and Retrieval' => ['code' => 'ISYS-107', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Intelligent Systems' => [
                'share' => 19.57,
                'courses' => [
                    'Fundamentals of Artificial Intelligence' => ['code' => 'ISYS-110', 'weight' => 0, 'general_objective' => null],
                    'Knowledge Management' => ['code' => 'ISYS-111', 'weight' => 0, 'general_objective' => null],
                    'Introduction to Machine Learning' => ['code' => 'ISYS-112', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Information Systems Development and Management' => [
                'share' => 26.09,
                'courses' => [
                    'System Analysis and Design' => ['code' => 'ISYS-105', 'weight' => 0, 'general_objective' => null],
                    'Management of Information Systems and Services' => ['code' => 'ISYS-113', 'weight' => 0, 'general_objective' => null],
                    'Information Systems Project Management' => ['code' => 'ISYS-114', 'weight' => 0, 'general_objective' => null],
                    'Enterprise Systems' => ['code' => 'ISYS-115', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Information Systems Exit Exam Blueprint seeded successfully.');
    }
}