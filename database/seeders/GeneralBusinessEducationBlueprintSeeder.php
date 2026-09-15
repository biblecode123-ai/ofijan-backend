<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralBusinessEducationBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding General Business Education Exit Exam Blueprint...');

        $deptName = 'General Business Education';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in General Business Education',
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
                'name' => 'General Business Education National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Hussa Allo (Madda Walabu University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fundamentals of Management and Marketing' => [
                'share' => 24,
                'courses' => [
                    'Introduction to Management' => ['code' => 'GBED-101', 'weight' => 8, 'general_objective' => null],
                    'Principles of Marketing' => ['code' => 'GBED-102', 'weight' => 8, 'general_objective' => null],
                    'International marketing' => ['code' => 'GBED-103', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Principle of Accounting, Financial Management and Taxation' => [
                'share' => 26.4,
                'courses' => [
                    'Principles of Accounting-I' => ['code' => 'GBED-104', 'weight' => 8, 'general_objective' => null],
                    'Public finance and taxation' => ['code' => 'GBED-105', 'weight' => 8, 'general_objective' => null],
                    'Financial management–I' => ['code' => 'GBED-106', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Entrepreneurship, Custom Clearing Operation and Procurement Management' => [
                'share' => 25.2,
                'courses' => [
                    'Entrepreneurship and SBM' => ['code' => 'GBED-107', 'weight' => 8, 'general_objective' => null],
                    'Bank and custom clearing operation' => ['code' => 'GBED-108', 'weight' => 8, 'general_objective' => null],
                    'Fundamental of procurement and supply management' => ['code' => 'GBED-109', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Research Method, Business Statistics and Risk Management' => [
                'share' => 18,
                'courses' => [
                    'Research method in business and economics' => ['code' => 'GBED-110', 'weight' => 8, 'general_objective' => null],
                    'Business statistics' => ['code' => 'GBED-111', 'weight' => 8, 'general_objective' => null],
                    'Risk management & insurance' => ['code' => 'GBED-112', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Management Sciences and Economics' => [
                'share' => 24,
                'courses' => [
                    'Operations management' => ['code' => 'GBED-113', 'weight' => 8, 'general_objective' => null],
                    'Mathematics for Management' => ['code' => 'GBED-114', 'weight' => 8, 'general_objective' => null],
                    'Microeconomics I' => ['code' => 'GBED-115', 'weight' => 8, 'general_objective' => null],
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

        $this->command->info('General Business Education Exit Exam Blueprint seeded successfully.');
    }
}