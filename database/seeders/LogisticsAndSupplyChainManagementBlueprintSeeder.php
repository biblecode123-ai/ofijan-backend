<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LogisticsAndSupplyChainManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Logistics and Supply Chain Management Exit Exam Blueprint...');

        $deptName = 'Logistics and Supply Chain Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Logistics and Supply Chain Management BA Program',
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
                'name' => 'Logistics and Supply Chain Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Busha Temesgen (Associate Professor at Addis Ababa University), Tafere Worku (Assistant Professor at Bahir Dar University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Supply Chain operations and strategy' => [
                'share' => 28,
                'courses' => [
                    'Essentials of Supply Chain Management' => ['code' => 'LSCM-101', 'weight' => 8, 'general_objective' => 'Understand the strategic importance of designing, planning, coordinating and operations of supply chain'],
                    'E-Commerce and Supply Chain Information System' => ['code' => 'LSCM-102', 'weight' => 8, 'general_objective' => 'Copy, place and trace electronic transaction related to procurement and supply chain. Explain the concept of electronic procurement and supply chain information systems'],
                    'Strategic Supply Chain Management' => ['code' => 'LSCM-103', 'weight' => 8, 'general_objective' => 'Know how to develop a comprehensive supply chain strategy'],
                    'Sustainable Supply Chain Management' => ['code' => 'LSCM-104', 'weight' => 4, 'general_objective' => 'Practice pursuing the economic, environmental, and social sustainability goals'],
                ],
            ],
            'Strategic Sourcing and Procurement Management' => [
                'share' => 17,
                'courses' => [
                    'Negotiation and Contract Management' => ['code' => 'LSCM-105', 'weight' => 8, 'general_objective' => 'Discuss the role of planning, preparation and power for negotiation. Grasp different negotiation tactics'],
                    'Government Procurement' => ['code' => 'LSCM-106', 'weight' => 4, 'general_objective' => 'Express concepts, principles and procedures of Ethiopian government procurement. Articulate when to use the different public procurement methods'],
                    'Foreign Procurement' => ['code' => 'LSCM-107', 'weight' => 5, 'general_objective' => 'Replicate tenders for foreign procurement. Identify factors affecting international procurement'],
                ],
            ],
            'Logistics Service Management' => [
                'share' => 23,
                'courses' => [
                    'Fundamentals of Logistics Management' => ['code' => 'LSCM-108', 'weight' => 8, 'general_objective' => 'Discuss the evolution and functions of Logistics Management'],
                    'Transportation Management' => ['code' => 'LSCM-109', 'weight' => 8, 'general_objective' => 'Examine various transport related decisions and systems. Reproduce the steps involved in planning, operating and controlling freight mobility'],
                    'Customs Clearing and Freight Forwarding Management' => ['code' => 'LSCM-110', 'weight' => 7, 'general_objective' => 'Accurately specify the steps in the process of customs clearing. Explain appropriate payment modalities and trade terms for imports or exports'],
                ],
            ],
            'Operations and Inventory Management' => [
                'share' => 15,
                'courses' => [
                    'Inventory Management' => ['code' => 'LSCM-111', 'weight' => 7, 'general_objective' => 'Accurately determine inventory levels, timing and coordinate inventory control'],
                    'Operations Management' => ['code' => 'LSCM-112', 'weight' => 8, 'general_objective' => 'Describe concepts, tools and areas of applications, and decisions made in operations management'],
                ],
            ],
            'Business Fundamentals and Analysis' => [
                'share' => 17,
                'courses' => [
                    'Introduction to Management' => ['code' => 'LSCM-113', 'weight' => 5, 'general_objective' => 'Explain the concepts, principles, ideas, theories, functions, required skills and abilities to be a manager'],
                    'Organizational Behaviour' => ['code' => 'LSCM-114', 'weight' => 5, 'general_objective' => 'Align individual and group dynamics with organizational needs'],
                    'Research Methods in Logistics and Supply Chain Management' => ['code' => 'LSCM-115', 'weight' => 7, 'general_objective' => 'Collect, organize and manipulate data and produce report to enable better decision making'],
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

        $this->command->info('Logistics and Supply Chain Management Exit Exam Blueprint seeded successfully.');
    }
}