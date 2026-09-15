<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MechanicalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Mechanical Engineering Exit Exam Blueprint...');

        $deptName = 'Mechanical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Mechanical Engineering in BSc.',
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
                'name' => 'Mechanical Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Bililign Amare (Addis Ababa University), Betelihem Zemedkun (Arba Minch University), Dilnesaw Bogale (Arba Minch University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Engineering Mechanics and Materials' => [
                'share' => 23,
                'courses' => [
                    'Engineering Materials (I & II)' => ['code' => 'MECH-101', 'weight' => 12, 'general_objective' => 'Working knowledge of engineering materials. Engineering material identification/prescription while differentiating availability and suitability. to use fault diagnosis tools and non-destructive testing.'],
                    'Strength of Materials (I & II)' => ['code' => 'MECH-102', 'weight' => 11, 'general_objective' => 'Knowledge of designing products, usage, and repairing of machines tools and machineries. testing and inspection of products. to determine compliance/stiffness of products with specifications. to identify, formulate, and solve engineering problems. to design and conduct experiments, as well as to analyze and interpret data.'],
                ],
            ],
            'Engineering Thermo-Fluid System' => [
                'share' => 29,
                'courses' => [
                    'Fluid Mechanics' => ['code' => 'MECH-103', 'weight' => 6, 'general_objective' => 'Fundamentals of Engineering Sciences, phenomena, and relationships of solid mechanics and thermo-fluids, including their limitations. to design and conduct experiments, as well as to analyze and interpret data.'],
                    'Heat Transfer' => ['code' => 'MECH-104', 'weight' => 6, 'general_objective' => 'Advanced mathematical techniques of calculus, differential equations and numerical methods. Fundamentals of Engineering Sciences, phenomena, and relationships of solid mechanics and thermo-fluids, including their limitations. Knowledge of designing products, usage, and repairing of machines tools, material handling equipment, process equipment, fluid machines, power generation systems, refrigeration, air conditioning, and steam generation systems. to identify, formulate, and solve engineering problems.'],
                    'Refrigeration and Air Conditioning' => ['code' => 'MECH-105', 'weight' => 6, 'general_objective' => 'Knowledge of designing products, usage, and repairing of machines tools, fluid machines, refrigeration, air conditioning, and steam generation systems. Knowledge of relevant standards, codes, and regulations. inspection and commissioning of equipment.'],
                    'Engineering Thermodynamics (I & II)' => ['code' => 'MECH-106', 'weight' => 11, 'general_objective' => 'Knowledge of designing products, usage, and repairing of machines tools, process equipment, fluid machines, power generation systems, refrigeration, air conditioning, and steam generation systems.'],
                ],
            ],
            'Control Engineering' => [
                'share' => 11,
                'courses' => [
                    'Instrumentation and Measurement' => ['code' => 'MECH-107', 'weight' => 5, 'general_objective' => 'Exposure to electrical and electronic circuits and machines. Principles of operation of control systems and their essential components. Knowledge of relevant standards, codes, and regulations. to design and conduct experiments, as well as to analyze and interpret data. to determine the tools and equipment needed to do a job.'],
                    'Introduction to Mechatronics' => ['code' => 'MECH-108', 'weight' => 6, 'general_objective' => 'Exposure to electrical and electronic circuits and machines. Principles of operation of control systems and their essential components. Knowledge of relevant standards, codes, and regulations. to write specifications for mechanical and electrical equipment.'],
                ],
            ],
            'Machinery Design and Energy Conversion' => [
                'share' => 34,
                'courses' => [
                    'IC Engine and Reciprocating Machines' => ['code' => 'MECH-109', 'weight' => 6, 'general_objective' => 'Fundamentals of Engineering Sciences, phenomena, and relationships of solid mechanics and thermo-fluids, including their limitations. to interpret written directions, specifications, plans, and drawings.'],
                    'Machine Elements (I & II)' => ['code' => 'MECH-110', 'weight' => 11, 'general_objective' => 'Knowledge of Engineering Graphics and CAD. Knowledge of machine elements and their respective design procedures. to analyze needs and requirements when designing products. to interpret written directions, specifications, plans, and drawings.'],
                    'Turbomachinery' => ['code' => 'MECH-111', 'weight' => 6, 'general_objective' => 'Fundamentals of Engineering Sciences, phenomena, and relationships of solid mechanics and thermo-fluids, including their limitations. Knowledge of designing products, usage, and repairing of machines tools, fluid machines, power generation systems, and steam generation systems. Knowledge of relevant standards, codes, and regulations. to interpret written directions, specifications, plans, and drawings.'],
                    'Mechanism of Machinery' => ['code' => 'MECH-112', 'weight' => 5, 'general_objective' => 'Knowledge of machine elements and their respective design procedures. to operate relevant computer software for design/analysis/optimization. to identify, formulate, and solve engineering problems.'],
                    'Materials Handling Equipment' => ['code' => 'MECH-113', 'weight' => 6, 'general_objective' => 'Knowledge of machine elements and their respective design procedures. Knowledge of designing products, usage, and repairing of material handling equipment. to determine the tools and equipment needed to do a job.'],
                ],
            ],
            'Manufacturing, Maintenance and Industrial Management' => [
                'share' => 23,
                'courses' => [
                    'Manufacturing Engineering (I & II)' => ['code' => 'MECH-114', 'weight' => 11, 'general_objective' => 'Knowledge of metal fabrication processes and assembly processes. design, sequence, and schedule production process of product. to determine the tools and equipment needed to do a job. to interpret written directions, specifications, plans, and drawings. testing and inspection of products or processes, and evaluating quality or performance.'],
                    'Maintenance of Machinery' => ['code' => 'MECH-115', 'weight' => 6, 'general_objective' => 'Knowledge of maintenance procedures of machinery. Knowledge of the industrial principles of maintenance management. testing and inspection of products or processes, and evaluating quality or performance. inspection and commissioning of equipment. to plan, control equipment maintenance, and determine life cycle costs.'],
                    'Industrial Management and Engineering Economy' => ['code' => 'MECH-116', 'weight' => 6, 'general_objective' => 'Principles and practices of personnel management and supervision. Principles of plant layout design. Basic concepts of technical management and accounting, including project management.'],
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

        $this->command->info('Mechanical Engineering Exit Exam Blueprint seeded successfully.');
    }
}