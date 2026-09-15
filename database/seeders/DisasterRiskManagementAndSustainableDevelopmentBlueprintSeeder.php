<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DisasterRiskManagementAndSustainableDevelopmentBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Disaster Risk Management and Sustainable Development Exit Exam Blueprint...');

        $deptName = 'Disaster Risk Management and Sustainable Development';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in DRMSD',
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
                'name' => 'Disaster Risk Management and Sustainable Development National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Tesfahun Asmamaw Kasie, Mr. Asaye Yismaw Workie',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Disaster Risk Management and Sustainable Development Concepts' => [
                'share' => 33,
                'courses' => [
                    'Introduction to DRM' => ['code' => 'DRMS-101', 'weight' => 7, 'general_objective' => null],
                    'Natural Hazards' => ['code' => 'DRMS-102', 'weight' => 7, 'general_objective' => null],
                    'Anthropogenic Hazards' => ['code' => 'DRMS-103', 'weight' => 7, 'general_objective' => null],
                    'Climate Change & Disaster' => ['code' => 'DRMS-104', 'weight' => 5, 'general_objective' => null],
                    'Sustainable Development' => ['code' => 'DRMS-105', 'weight' => 7, 'general_objective' => null],
                ],
            ],
            'Disaster Risk Information and Assessment' => [
                'share' => 26,
                'courses' => [
                    'Perception & Identification of Risk' => ['code' => 'DRMS-106', 'weight' => 5, 'general_objective' => null],
                    'EW & Risk Information System' => ['code' => 'DRMS-107', 'weight' => 7, 'general_objective' => null],
                    'Community-Based DRM' => ['code' => 'DRMS-108', 'weight' => 7, 'general_objective' => null],
                    'Environmental & Social Impact Assessment' => ['code' => 'DRMS-109', 'weight' => 7, 'general_objective' => null],
                ],
            ],
            'Disaster Risk Management and Development' => [
                'share' => 41,
                'courses' => [
                    'Disaster Risk Reduction' => ['code' => 'DRMS-110', 'weight' => 8, 'general_objective' => null],
                    'Emergency Preparedness & Response' => ['code' => 'DRMS-111', 'weight' => 7, 'general_objective' => null],
                    'Gender, Disaster & Development' => ['code' => 'DRMS-112', 'weight' => 5, 'general_objective' => null],
                    'Risk Governance & Policy' => ['code' => 'DRMS-113', 'weight' => 7, 'general_objective' => null],
                    'Drought and Flood Management' => ['code' => 'DRMS-114', 'weight' => 7, 'general_objective' => null],
                    'Urban Risk Management (Drms3044)' => ['code' => 'DRMS-115', 'weight' => 7, 'general_objective' => null],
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

        $this->command->info('Disaster Risk Management and Sustainable Development Exit Exam Blueprint seeded successfully.');
    }
}