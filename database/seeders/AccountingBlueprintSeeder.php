<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use Illuminate\Database\Seeder;

class AccountingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Accounting & Finance Blueprint...');

        $college = College::firstOrCreate(['name' => 'College of Business and Economics']);
        $dept = Department::updateOrCreate(
            ['name' => 'Accounting & Finance'],
            ['abbreviation' => 'AcFi', 'college_id' => $college->id]
        );

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'academic_year_ec' => '2018 E.C.',
                'published_date' => 'September, 2026',
                'compiled_by' => 'Accounting & Finance Curriculum Committee',
            ]
        );

        $themesData = [
            'Financial Accounting and Reporting' => [
                'share' => 44,
                'courses' => [
                    'Fundamentals of Accounting I' => ['code' => 'AcFi1001', 'weight' => 7],
                    'Fundamentals of Accounting II' => ['code' => 'AcFi1002', 'weight' => 8],
                    'Intermediate Financial Accounting I' => ['code' => 'AcFi2001', 'weight' => 6],
                    'Intermediate Financial Accounting II' => ['code' => 'AcFi2002', 'weight' => 7],
                    'Advanced Financial Accounting I' => ['code' => 'AcFi3001', 'weight' => 8],
                    'Advanced Financial Accounting II' => ['code' => 'AcFi3002', 'weight' => 8],
                ],
            ],
            'Cost and Managerial Accounting' => [
                'share' => 12,
                'courses' => [
                    'Cost and Management Accounting I' => ['code' => 'AcFi3003', 'weight' => 6],
                    'Cost and Management Accounting II' => ['code' => 'AcFi3004', 'weight' => 6],
                ],
            ],
            'Corporate Finance & Financial Inst.' => [
                'share' => 19,
                'courses' => [
                    'Financial Management I' => ['code' => 'AcFi4001', 'weight' => 6],
                    'Financial Management II' => ['code' => 'AcFi4002', 'weight' => 5],
                    'Financial Markets and Institutions' => ['code' => 'AcFi4003', 'weight' => 8],
                ],
            ],
            'Auditing and Assurance Services' => [
                'share' => 12,
                'courses' => [
                    'Auditing Principles and Practices I' => ['code' => 'AcFi5001', 'weight' => 6],
                    'Auditing Principles and Practices II' => ['code' => 'AcFi5002', 'weight' => 6],
                ],
            ],
            'Taxation & Public Sector Accounting' => [
                'share' => 13,
                'courses' => [
                    'Public Finance and Taxation' => ['code' => 'AcFi5003', 'weight' => 5],
                    'Accounting for Public Sector & Civil Society' => ['code' => 'AcFi5004', 'weight' => 8],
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
                if (!$course) {
                    $this->command->error("Course {$info['code']} not found, skipping.");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    ['weight_percentage' => $info['weight']]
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
            }
        }

        $this->command->info('Accounting & Finance Blueprint seeded successfully.');
    }
}
