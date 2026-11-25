<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MineralProcessingAndMetallurgicalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Mineral Processing and Metallurgical Engineering Exit Exam Blueprint...');

        $deptName = 'Mineral Processing and Metallurgical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Mineral Processing and Metallurgical Engineering',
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
                'name' => 'Mineral Processing and Metallurgical Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Eyerus Mulugeta, Eba Mala',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Mineral Processing' => [
                'share' => 42.22,
                'courses' => [
                    'Introduction to Mineral Processing Engineering' => ['code' => 'MPME-101', 'weight' => 0.16, 'general_objective' => 'Student will develop a broad knowledge on mineral processing methods and beneficiation operation.'],
                    'Mining Methods & Unit Operations' => ['code' => 'MPME-102', 'weight' => 0.16, 'general_objective' => 'Student will develop basic knowledge of mining methods.'],
                    'Mineralogy' => ['code' => 'MPME-103', 'weight' => 0.10, 'general_objective' => 'Student will have basic knowledge of mineral properties, classification and structure types.'],
                    'Petrology' => ['code' => 'MPME-104', 'weight' => 0.21, 'general_objective' => 'Student will have knowledge on the petrology of sedimentary rocks.'],
                    'Transport phenomenon' => ['code' => 'MPME-105', 'weight' => 0.21, 'general_objective' => 'Students will have knowledge on momentum transfer, mass transfer and heat transfer.'],
                    'Surface Phenomenon and Froth Flotation' => ['code' => 'MPME-106', 'weight' => 0.16, 'general_objective' => 'Students will have knowledge on interfaces and floatation fundamentals.'],
                ],
            ],
            'Metallurgical Engineering' => [
                'share' => 33.33,
                'courses' => [
                    'Introduction to Metallurgy and Material science' => ['code' => 'MPME-107', 'weight' => 0.20, 'general_objective' => 'Students will have knowledge on metallurgy and material science.'],
                    'Extractive Metallurgy' => ['code' => 'MPME-108', 'weight' => 0.20, 'general_objective' => 'students will able to understand iron and steel production'],
                    'Physical Metallurgy' => ['code' => 'MPME-109', 'weight' => 0.20, 'general_objective' => 'Student will able to understand phase evolution and phase diagrams'],
                    'Iron and steel making technology' => ['code' => 'MPME-110', 'weight' => 0.20, 'general_objective' => 'Students will have understanding on iron and steel making technology'],
                    'Materials Testing Lab' => ['code' => 'MPME-111', 'weight' => 0.07, 'general_objective' => 'Students will have knowledge on material testing'],
                    'Phase transformation and heat treatment' => ['code' => 'MPME-112', 'weight' => 0.13, 'general_objective' => 'Students will have basic knowledge Phase transformation and heat treatment of steel'],
                ],
            ],
            'Geology' => [
                'share' => 24.45,
                'courses' => [
                    'General Geology' => ['code' => 'MPME-113', 'weight' => 0.36, 'general_objective' => 'Students will have knowledge on fundamentals of geology'],
                    'Structural Geology' => ['code' => 'MPME-114', 'weight' => 0.27, 'general_objective' => 'Students will analyze structure of rock and will have knowledge on mechanism of rock deformation'],
                    'Economic geology and geological resources of Ethiopia' => ['code' => 'MPME-115', 'weight' => 0.36, 'general_objective' => 'Students will have knowledge on economic geology and geological resources of Ethiopia.'],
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

        $this->command->info('Mineral Processing and Metallurgical Engineering Exit Exam Blueprint seeded successfully.');
    }
}