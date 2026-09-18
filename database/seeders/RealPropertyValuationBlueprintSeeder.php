<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealPropertyValuationBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Real Property Valuation Exit Exam Blueprint...');

        $deptName = 'Real Property Valuation';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BSc Degree in Real Property Valuation',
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
                'name' => 'Real Property Valuation National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Real Property Valuation Curriculum Committee',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Architecture and Construction' => [
                'share' => 14.5,
                'courses' => [
                    'Architectural Drawing' => ['code' => 'RPVL-101', 'weight' => 0, 'general_objective' => null],
                    'Quantity Surveying' => ['code' => 'RPVL-102', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Urban Land Economics and Law' => [
                'share' => 24.6,
                'courses' => [
                    'Land and Real estate economics' => ['code' => 'RPVL-103', 'weight' => 0, 'general_objective' => null],
                    'Real property market analysis' => ['code' => 'RPVL-104', 'weight' => 0, 'general_objective' => null],
                    'Property & Land Law' => ['code' => 'RPVL-105', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Investment and Property Taxation' => [
                'share' => 28.9,
                'courses' => [
                    'Real estate Investment and finance' => ['code' => 'RPVL-106', 'weight' => 0, 'general_objective' => null],
                    'Asset management' => ['code' => 'RPVL-107', 'weight' => 0, 'general_objective' => null],
                    'Real estate development' => ['code' => 'RPVL-108', 'weight' => 0, 'general_objective' => null],
                    'Value capturing and property taxation' => ['code' => 'RPVL-109', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Property Valuation' => [
                'share' => 32,
                'courses' => [
                    'Property Valuation I' => ['code' => 'RPVL-110', 'weight' => 0, 'general_objective' => null],
                    'Property Valuation II' => ['code' => 'RPVL-111', 'weight' => 0, 'general_objective' => null],
                    'Mass Valuation' => ['code' => 'RPVL-112', 'weight' => 0, 'general_objective' => null],
                    'Valuation for unique properties' => ['code' => 'RPVL-113', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Real Property Valuation Exit Exam Blueprint seeded successfully.');
    }
}