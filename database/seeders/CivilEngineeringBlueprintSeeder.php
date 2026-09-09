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
use Illuminate\Support\Facades\DB;

class CivilEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Civil Engineering Blueprint...');

        $college = College::firstOrCreate(['name' => 'College of Engineering']);
        $dept = Department::updateOrCreate(
            ['name' => 'Civil Engineering'],
            ['abbreviation' => 'CiEn', 'college_id' => $college->id]
        );

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'academic_year_ec' => '2018 E.C.',
                'published_date' => 'September, 2026',
                'compiled_by' => 'Civil Engineering Curriculum Committee',
            ]
        );

        $themesData = [
            'Construction Engineering & Management' => [
                'share' => 24,
                'courses' => [
                    'Construction Materials' => ['code' => 'CiEn1001', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                    'Building Construction' => ['code' => 'CiEn1002', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                    'Contract, Specification & Quantity Surveying' => ['code' => 'CiEn2001', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                    'Construction Project Management' => ['code' => 'CiEn2002', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                ],
            ],
            'Structural Engineering' => [
                'share' => 30,
                'courses' => [
                    'Reinforced Concrete Structures I' => ['code' => 'CiEn3001', 'weight' => 20, 'credits' => 3, 'questions' => 6],
                    'Reinforced Concrete Structures II' => ['code' => 'CiEn3002', 'weight' => 20, 'credits' => 3, 'questions' => 6],
                    'Steel & Timber Structures' => ['code' => 'CiEn3003', 'weight' => 20, 'credits' => 3, 'questions' => 6],
                    'Fundamentals of Bridge Design' => ['code' => 'CiEn3004', 'weight' => 20, 'credits' => 3, 'questions' => 6],
                    'Structural Design' => ['code' => 'CiEn3005', 'weight' => 20, 'credits' => 3, 'questions' => 6],
                ],
            ],
            'Geotechnical Engineering' => [
                'share' => 24,
                'courses' => [
                    'Fundamentals of Geotechnical Engineering I' => ['code' => 'CiEn4001', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                    'Fundamentals of Geotechnical Engineering II' => ['code' => 'CiEn4002', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                    'Geotechnical Engineering Design I' => ['code' => 'CiEn4003', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                    'Geotechnical Engineering Design II' => ['code' => 'CiEn4004', 'weight' => 25, 'credits' => 3, 'questions' => 6],
                ],
            ],
            'Road & Transport Engineering' => [
                'share' => 16,
                'courses' => [
                    'Traffic and Road Safety Engineering' => ['code' => 'CiEn5001', 'weight' => 25, 'credits' => 2, 'questions' => 4],
                    'Geometric Design of Highways' => ['code' => 'CiEn5002', 'weight' => 37.5, 'credits' => 3, 'questions' => 6],
                    'Pavement Materials, Analysis & Design' => ['code' => 'CiEn5003', 'weight' => 37.5, 'credits' => 3, 'questions' => 6],
                ],
            ],
            'Hydraulic Engineering' => [
                'share' => 6,
                'courses' => [
                    'Hydraulic Structures I' => ['code' => 'CiEn5004', 'weight' => 100, 'credits' => 3, 'questions' => 6],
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

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $info['questions'],
                        'affective_items' => 0,
                        'psychomotor_items' => 0,
                        'total_items' => $info['questions'],
                    ]
                );
            }
        }

        $this->command->info('Civil Engineering Blueprint seeded successfully.');
    }
}
