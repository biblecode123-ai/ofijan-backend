<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankingAndFinanceBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Banking and Finance Exit Exam Blueprint...');

        $deptName = 'Banking and Finance';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Banking and Finance',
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
                'name' => 'Banking and Finance National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Simachew Mulugeta Terefe (Dire Dawa University); Yibeltal Ayalew Mengistu (Jimma University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Accounting and Finance' => [
                'share' => 56,
                'courses' => [
                    'Principles of Accounting I' => ['code' => 'BNKF-101', 'weight' => 9, 'general_objective' => 'To enable students to understand the basic principles of Accounting.'],
                    'Cost and Management Accounting I' => ['code' => 'BNKF-102', 'weight' => 5, 'general_objective' => 'To enable students to understand the basic principles of cost and management accounting.'],
                    'Economics I' => ['code' => 'BNKF-103', 'weight' => 10, 'general_objective' => 'To enable students to understand the basic principles of economics and the fundamental concepts of economics.'],
                    'Business Statistics I' => ['code' => 'BNKF-104', 'weight' => 7, 'general_objective' => 'To enable students to understand the basic statistics and its application in business field.'],
                    'Financial Mathematics' => ['code' => 'BNKF-105', 'weight' => 8, 'general_objective' => 'To enable students to understand the basic concepts of financial mathematics.'],
                    'Public Finance' => ['code' => 'BNKF-111', 'weight' => 7, 'general_objective' => 'To enable students to understand the basic concepts of public finance.'],
                    'Micro finance' => ['code' => 'BNKF-115', 'weight' => 10, 'general_objective' => 'To enable students to Underatand the basic functions and operation of micro finance institution.'],
                ],
            ],
            'Management & marketing' => [
                'share' => 14,
                'courses' => [
                    'Principles of Marketing' => ['code' => 'BNKF-106', 'weight' => 6, 'general_objective' => 'To enable students to understand the basic principle of marketing.'],
                    'Principles of Management' => ['code' => 'BNKF-107', 'weight' => 8, 'general_objective' => 'To enable students to understand the basic concepts of management.'],
                ],
            ],
            'Economics' => [
                'share' => 8,
                'courses' => [
                    'Development Economics II' => ['code' => 'BNKF-108', 'weight' => 8, 'general_objective' => 'To enable students to understand the basic principle of development economics.'],
                ],
            ],
            'Finance' => [
                'share' => 8,
                'courses' => [
                    'Ethics and Professionalism' => ['code' => 'BNKF-109', 'weight' => 4, 'general_objective' => 'To enable students to understand market ethics and professionalism.'],
                    'Financial Institutions and Markets' => ['code' => 'BNKF-110', 'weight' => 4, 'general_objective' => 'To enable students to understand the basic concepts of financial market and institution.'],
                ],
            ],
            'Banking and Investment' => [
                'share' => 34,
                'courses' => [
                    'Banking Business' => ['code' => 'BNKF-112', 'weight' => 8, 'general_objective' => 'To enable students to understand the basic concepts of banking business.'],
                    'Investment Analysis and Portfolio Management' => ['code' => 'BNKF-113', 'weight' => 11, 'general_objective' => 'To enable students to understand the basic concepts of investment analysis and portfolio management.'],
                    'International Trade and Finance' => ['code' => 'BNKF-114', 'weight' => 9, 'general_objective' => 'To enable students to understand the basic concepts of international trade and finance.'],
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

        $this->command->info('Banking and Finance Exit Exam Blueprint seeded successfully.');
    }
}