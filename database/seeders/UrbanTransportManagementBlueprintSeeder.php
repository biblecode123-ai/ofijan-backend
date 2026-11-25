<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UrbanTransportManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Urban Transport Management Exit Exam Blueprint...');

        $deptName = 'Urban Transport Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Urban Transport Management',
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
                'name' => 'Urban Transport Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Birhanu Negeri, Dr. Shiwaye Mersha',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Transportation Fundamental Theories' => [
                'share' => 29,
                'courses' => [
                    'Urban and Regional Development Planning' => ['code' => 'UTRN-101', 'weight' => 7, 'general_objective' => 'Use theories and techniques in analyzing urban and regional development planning.'],
                    'Transport Development and Society' => ['code' => 'UTRN-102', 'weight' => 8, 'general_objective' => 'Understanding the processes, trends and patterns of urban transport development from spatial and temporal perspective.'],
                    'Urban Transport Economics and Governance' => ['code' => 'UTRN-103', 'weight' => 7, 'general_objective' => 'Understand basic concepts related to urban transport and economics, transport demand, urban transport economics and pricing, transport good governance and the role of actors in transport governance'],
                    'Urban Transport Modes and Challenges' => ['code' => 'UTRN-104', 'weight' => 7, 'general_objective' => 'Classify and compare different types of urban transportation modes as well as demonstrate transportation principles, challenges of urban transport in developing and developed economies'],
                ],
            ],
            'Transportation planning and policy basics' => [
                'share' => 28,
                'courses' => [
                    'Fundamentals of Traffic Engineering' => ['code' => 'UTRN-105', 'weight' => 7, 'general_objective' => 'Understand how to correlate the traffic flow elements, the concept of junction type selection and design and different intersection controlling mechanisms design.'],
                    'Urban Transportation and Land Use Modeling' => ['code' => 'UTRN-106', 'weight' => 7, 'general_objective' => 'Understand transport system, interaction of land use and transportation & Familiarize with urban land use modeling'],
                    'Urban transport planning and management' => ['code' => 'UTRN-107', 'weight' => 7, 'general_objective' => 'Understand transport planning, transport modeling & trip production.'],
                    'Transport Policy' => ['code' => 'UTRN-108', 'weight' => 7, 'general_objective' => 'Identify approaches in transport policy formulation, Evaluate different best practices on urban transport policy & analyze the implementation of policy related to gender in transportation'],
                ],
            ],
            'Transport vehicles and Technologies' => [
                'share' => 14,
                'courses' => [
                    'Intelligent Transport System' => ['code' => 'UTRN-109', 'weight' => 7, 'general_objective' => 'Comprehend applications of modern transport information, Input data and generate software environments management.'],
                    'Fundamentals of Motor Vehicles and maintenance' => ['code' => 'UTRN-110', 'weight' => 7, 'general_objective' => 'Identify structure of motor vehicles, acquainted with basic knowledge on maintenance of motor vehicles'],
                ],
            ],
            'Transport and Logistics' => [
                'share' => 14,
                'courses' => [
                    'Ports, terminals and parking management' => ['code' => 'UTRN-111', 'weight' => 7, 'general_objective' => 'Identify types of ports, parking management and challenges in Addis Ababa'],
                    'Transport Logistics and Supply Chain Management' => ['code' => 'UTRN-112', 'weight' => 7, 'general_objective' => 'Identify supply chain management, demonstrate vehicle & implement efficient vehicle maintenance'],
                ],
            ],
            'Safety in Transportation' => [
                'share' => 9,
                'courses' => [
                    'Road Safety, Transport Rules and Regulations' => ['code' => 'UTRN-113', 'weight' => 9, 'general_objective' => 'Understand road safety, importance of road safety education &Ethiopian and Addis Ababa road safety conditions'],
                ],
            ],
            'Fundamentals of Environment and Transport' => [
                'share' => 6,
                'courses' => [
                    'Transport and Environment' => ['code' => 'UTRN-114', 'weight' => 7, 'general_objective' => 'Understand concept of Environment and identifying environmental problems, effects, and externalities'],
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

        $this->command->info('Urban Transport Management Exit Exam Blueprint seeded successfully.');
    }
}