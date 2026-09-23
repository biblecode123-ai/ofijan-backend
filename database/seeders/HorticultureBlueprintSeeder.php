<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorticultureBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Horticulture Exit Exam Blueprint...');

        $deptName = 'Horticulture';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Horticulture',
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
                'name' => 'Horticulture National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Tadele Yeshiwas',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Plant Propagation, Fruit and Vegetable Crops Production' => [
                'share' => 33.33,
                'courses' => [
                    'Principles and Practices of Plant Propagation' => ['code' => 'HRTC-102', 'weight' => 0, 'general_objective' => null],
                    'Tropical Fruit Crops Production and Management' => ['code' => 'HRTC-105', 'weight' => 0, 'general_objective' => null],
                    'Sub-Tropical and Temperate Fruit Crops Production and Management' => ['code' => 'HRTC-106', 'weight' => 0, 'general_objective' => null],
                    'Vegetable Crops Production and Management' => ['code' => 'HRTC-103', 'weight' => 0, 'general_objective' => null],
                    'Root and Tuber Crops Production and Management' => ['code' => 'HRTC-104', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Stimulants, Spices and Medicinal Plants Production and Management' => [
                'share' => 20.63,
                'courses' => [
                    'Coffee Production, Processing and Quality Control-' => ['code' => 'HRTC-107', 'weight' => 0, 'general_objective' => null],
                    'Tea Production and Processing' => ['code' => 'HRTC-108', 'weight' => 0, 'general_objective' => null],
                    'Spice, Herbs and Medicinal Plants Production & Processing' => ['code' => 'HRTC-109', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Green house, Floriculture and Landscaping' => [
                'share' => 19.05,
                'courses' => [
                    'Principles and Practices of Protected Horticulture' => ['code' => 'HRTC-101', 'weight' => 0, 'general_objective' => null],
                    'Floriculture Plant Production and Management' => ['code' => 'HRTC-110', 'weight' => 0, 'general_objective' => null],
                    'Principles and Practices of Landscape Designing' => ['code' => 'HRTC-111', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Postharvest Technology and Food Safety' => [
                'share' => 7.94,
                'courses' => [
                    'Postharvest Physiology and Handling of Horticultural Products' => ['code' => 'HRTC-112', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Research methods and skills' => [
                'share' => 3.17,
                'courses' => [
                    'Research methods in Horticulture' => ['code' => 'HRTC-113', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Horticultural Crops Protection' => [
                'share' => 15.87,
                'courses' => [
                    'Horticultural crop Entomology' => ['code' => 'HRTC-114', 'weight' => 0, 'general_objective' => null],
                    'Horticultural crop Pathology' => ['code' => 'HRTC-115', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Horticulture Exit Exam Blueprint seeded successfully.');
    }
}