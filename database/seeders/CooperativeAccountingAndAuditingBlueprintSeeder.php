<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CooperativeAccountingAndAuditingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Cooperative Accounting and Auditing Exit Exam Blueprint...');

        $deptName = 'Cooperative Accounting and Auditing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Cooperative Accounting and Auditing',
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
                'name' => 'Cooperative Accounting and Auditing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Mekasha Tsegaye (PhD Candidate) - Hawassa University, Alemu Fikadu (MA) - Wollega University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Cooperative Organization and Legal Framework' => [
                'share' => 17,
                'courses' => [
                    'Cooperative Theory and Practice' => ['code' => 'CPAA-101', 'weight' => 6, 'general_objective' => null],
                    'Cooperative Legal System' => ['code' => 'CPAA-102', 'weight' => 5, 'general_objective' => null],
                    'Cooperative Organization and Management' => ['code' => 'CPAA-103', 'weight' => 6, 'general_objective' => null],
                ],
            ],
            'Financial Accounting and Reporting & Accounting Information System' => [
                'share' => 33,
                'courses' => [
                    'Fundamentals of Accounting I' => ['code' => 'CPAA-104', 'weight' => 7, 'general_objective' => null],
                    'Fundamentals of Accounting II' => ['code' => 'CPAA-105', 'weight' => 7, 'general_objective' => null],
                    'Intermediate Financial Accounting I' => ['code' => 'CPAA-106', 'weight' => 7, 'general_objective' => null],
                    'Intermediate Financial Accounting II' => ['code' => 'CPAA-107', 'weight' => 6, 'general_objective' => null],
                    'Accounting Information System' => ['code' => 'CPAA-108', 'weight' => 6, 'general_objective' => null],
                ],
            ],
            'Managerial Accounting' => [
                'share' => 13,
                'courses' => [
                    'Cost and Management Accounting I' => ['code' => 'CPAA-109', 'weight' => 7, 'general_objective' => null],
                    'Cost and Management Accounting II' => ['code' => 'CPAA-110', 'weight' => 6, 'general_objective' => null],
                ],
            ],
            'Corporate Finance and Financial Cooperatives Administration' => [
                'share' => 24,
                'courses' => [
                    'Financial Management I' => ['code' => 'CPAA-111', 'weight' => 7, 'general_objective' => null],
                    'Financial Management II' => ['code' => 'CPAA-112', 'weight' => 6, 'general_objective' => null],
                    'Financial Cooperatives Administration' => ['code' => 'CPAA-113', 'weight' => 6, 'general_objective' => null],
                    'Investment Analysis and Portfolio Management' => ['code' => 'CPAA-114', 'weight' => 5, 'general_objective' => null],
                ],
            ],
            'Cooperative Auditing and Assurance Services' => [
                'share' => 13,
                'courses' => [
                    'Cooperative Auditing Principles and Practice' => ['code' => 'CPAA-115', 'weight' => 7, 'general_objective' => null],
                    'Applied Cooperative Auditing' => ['code' => 'CPAA-116', 'weight' => 6, 'general_objective' => null],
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

        $this->command->info('Cooperative Accounting and Auditing Exit Exam Blueprint seeded successfully.');
    }
}