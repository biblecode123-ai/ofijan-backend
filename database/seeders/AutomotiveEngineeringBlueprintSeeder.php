<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutomotiveEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Automotive Engineering Exit Exam Blueprint...');

        $deptName = 'Automotive Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Automotive Engineering',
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
                'name' => 'Automotive Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Birhanu Adise, Simon Yishak, Mubarek Teshome',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Automotive Engines' => [
                'share' => 35,
                'courses' => [
                    'IC Engine and Reciprocating Machines' => ['code' => 'AUTO-101', 'weight' => 0.20, 'general_objective' => 'Know IC engine operation, performance and selection'],
                    'Diesel and Gasoline Engine Overhauling' => ['code' => 'AUTO-102', 'weight' => 0.20, 'general_objective' => 'IC engine troubleshooting, and overhauling'],
                    'Diesel Mechanics' => ['code' => 'AUTO-103', 'weight' => 0.20, 'general_objective' => 'Understanding of modern diesel engine technology'],
                    'Vehicle Performance Evaluation and Testing' => ['code' => 'AUTO-104', 'weight' => 0.20, 'general_objective' => 'Test vehicle performance and evaluate.'],
                    'Engine Design' => ['code' => 'AUTO-105', 'weight' => 0.20, 'general_objective' => 'Understand the general engine design consideration and design major components'],
                ],
            ],
            'Modern Automotive' => [
                'share' => 25,
                'courses' => [
                    'Automotive Electrical and Electronics System I' => ['code' => 'AUTO-106', 'weight' => 0.28, 'general_objective' => 'Theoretical and practical understanding of automotive electrical and electronics'],
                    'Automotive Electrical and Electronics System II' => ['code' => 'AUTO-107', 'weight' => 0.28, 'general_objective' => 'Basics of vehicle sensors, actuators and safety system'],
                    'Modern Automotive System Technology' => ['code' => 'AUTO-108', 'weight' => 0.28, 'general_objective' => 'Understand the modern features of current and future vehicle technology'],
                    'Automotive air conditioning system' => ['code' => 'AUTO-109', 'weight' => 0.17, 'general_objective' => 'Understand principles of automotive air conditioning systems.'],
                ],
            ],
            'Basic Automotive' => [
                'share' => 14,
                'courses' => [
                    'Suspension and Ride Control' => ['code' => 'AUTO-110', 'weight' => 0.50, 'general_objective' => 'Basic understanding of vehicle suspension and their riding comfort'],
                    'Automotive Power Train' => ['code' => 'AUTO-111', 'weight' => 0.50, 'general_objective' => 'Basic understanding and design considerations of vehicle power train system'],
                ],
            ],
            'Machinery and Equipment Technology' => [
                'share' => 6,
                'courses' => [
                    'Construction Machinery and Heavy Equipment Technology' => ['code' => 'AUTO-112', 'weight' => 1.00, 'general_objective' => 'Basic understanding of construction machinery operation principles, selection, and maintenance'],
                ],
            ],
            'Automotive Mechanics and Body Engineering' => [
                'share' => 14,
                'courses' => [
                    'Vehicle Dynamics' => ['code' => 'AUTO-113', 'weight' => 0.50, 'general_objective' => 'To familiarize the students in Vehicle Dynamics'],
                    'Vehicle Body Engineering and Aerodynamics' => ['code' => 'AUTO-114', 'weight' => 0.50, 'general_objective' => 'Understand design consideration and role of body style for vehicle performance'],
                ],
            ],
            'Automotive Management' => [
                'share' => 6,
                'courses' => [
                    'Fleet Management (Logistics) and Vehicle driving' => ['code' => 'AUTO-115', 'weight' => 1.00, 'general_objective' => 'Understanding on basics of vehicle managment'],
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

        $this->command->info('Automotive Engineering Exit Exam Blueprint seeded successfully.');
    }
}