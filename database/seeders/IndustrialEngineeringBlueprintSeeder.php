<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IndustrialEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Industrial Engineering Exit Exam Blueprint...');

        $deptName = 'Industrial Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Industrial Engineering',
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
                'name' => 'Industrial Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Getu Girma and Tesfa Guadie',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Production and Operations Management' => [
                'share' => 34,
                'courses' => [
                    'Production Planning and Control-I' => ['code' => 'INDE-101', 'weight' => 7, 'general_objective' => 'To develop an ability to apply operations management concepts in manufacturing and service organizations. plan different production activities apply different forecasting technics develop strategies for different operations perform and develop product/service design'],
                    'Production Planning and Control-II' => ['code' => 'INDE-102', 'weight' => 7, 'general_objective' => 'To Define appropriate processes for work flow activities and production measures manage inventory plan requirement of material for any production or service operation schedule activities effectively'],
                    'Supply Chain Management and Logistics' => ['code' => 'INDE-103', 'weight' => 7, 'general_objective' => 'Determine methods and procedures of production distribution activities and Manage supplier relationship develop an appreciation for the challenges in managing a supply chain use analytical tools and conceptual frameworks to design and optimize a supply chain develop analytical and modeling skills'],
                    'Methods and Value Engineering' => ['code' => 'INDE-104', 'weight' => 7, 'general_objective' => 'To Define proper work methods for the tasks, Relate the effect of Work Study on economy and Work design, measurement, to improve worker performance, health, safety, and maintain productivity organization profit in particular Model and improve processes using the techniques of Method Study Set time standards using the techniques of Work Measurement'],
                    'Maintenance Engineering and Management' => ['code' => 'INDE-105', 'weight' => 6, 'general_objective' => 'To know Machine installation, machine operation, maintenance system, maintenance planning, maintenance performance evaluation techniques and replacement analysis of machines. make failure model analysis know and apply effective maintenance management elements develop preventive and corrective maintenance models and schedule analyze maintenance cost'],
                ],
            ],
            'Quality Control & Management' => [
                'share' => 13,
                'courses' => [
                    'Statistical Quality Control' => ['code' => 'INDE-106', 'weight' => 7, 'general_objective' => 'To help students to know the role of statistical quality control tools and techniques of calculating the process capability indices. Apply statistical thinking to quality improvement Use statistical tools to analyse work problems Develop and analyse run charts and control charts for variables and attributes data Quantify process capability Compute and interpret process capability indexes'],
                    'Quality Management System' => ['code' => 'INDE-107', 'weight' => 6, 'general_objective' => 'To Understand different quality improvement programs and apply Apply different techniques of TQM Design different products/service that best suits customers expectation Apply different ISO standards for quality management'],
                ],
            ],
            'Manufacturing Process' => [
                'share' => 13,
                'courses' => [
                    'Manufacturing Process-I' => ['code' => 'INDE-108', 'weight' => 6, 'general_objective' => 'To understand the basic types of casting processes, powder metallurgy principles and metal forming process Understand the technology, principles, terminology, and steps of powder metallurgy Understand the basic types of casting processes and analyze casting defects Understand different types of die set and die cutting operation, Understand press work and metal forging, Design die for press work and metal forging Demonstrate skill in practical works of foundry and metal forming processes'],
                    'Manufacturing Process-II' => ['code' => 'INDE-109', 'weight' => 7, 'general_objective' => 'To Understand welding process and the fundamental mechanics of metal cutting, effects of work piece and physical properties on machinability and surface integrity issues Understand different types of welding processes and decide where to apply them. Know different types of hazards in welding shop and their protection methods Understand the fundamental mechanics of metal cutting Optimize of machining parameters as a function of tool and work piece material Identify the effects of tool wear on product quality Know the types and operation principles of non-conventional machining process Demonstrate skill in practical works of arc, resistance, and gas welding process'],
                ],
            ],
            'Human Factors and Plant Design' => [
                'share' => 14,
                'courses' => [
                    'Facility Lay out Design and Material Handling' => ['code' => 'INDE-110', 'weight' => 7, 'general_objective' => '-understanding of the issues involved in the design of an industrial production system by identifying the challenges in plant location, materials handling, and plant layout Formulate models and analytical procedures for the study of facilities layout planning know and apply different material handling systems Design a factory layout incorporating product, process, and personnel requirements'],
                    'Ergonomics and Industrial Safety' => ['code' => 'INDE-111', 'weight' => 7, 'general_objective' => 'To know the interface between human beings, machines, and work environment, equipment and their selection for usability, simplicity; hazard, analysis; environmental conditions and Human fatigues Design workplace and work Familiar with the application of computers and integrating the industrial information to assist the decision making. Understand human physiological responses to stressful situations. Understand hazards in industry, and their impacts on safety of personnel, property and environments;'],
                ],
            ],
            'Engineering Optimization' => [
                'share' => 13,
                'courses' => [
                    'Operations Research-I' => ['code' => 'INDE-112', 'weight' => 7, 'general_objective' => 'To Understand deterministic analytical problem solving and resource optimization methods Develop mathematical model for deterministic problems; Solve deterministic models and interpret the result; select the best optimization technic to solve deterministic model'],
                    'Operations Research-II' => ['code' => 'INDE-113', 'weight' => 6, 'general_objective' => 'To understand stochastic analytic methods and network analysis for solving problems Model and solve a variety of problems using stochastic operations research techniques. Interpret the results of optimization design and analyse algorithms, and to distinguish good algorithms from not-so good ones; Understand and appreciate proofs; and an appreciation for the capabilities and limitations of stochastic models in operations research.'],
                ],
            ],
            'Industrial Management' => [
                'share' => 13,
                'courses' => [
                    'Engineering Economics and Costing' => ['code' => 'INDE-114', 'weight' => 6, 'general_objective' => 'To understand the basic concept of time value of money and methods for alternative and investment evaluation Apply different technics for estimating the cost of product/service Analyse industrial operations economy Know components of cost of a product Know time value of money'],
                    'Project Management' => ['code' => 'INDE-115', 'weight' => 7, 'general_objective' => 'To achieve project goals and targets while keeping in mind the project scope, time, quality, cost and facilitates the project workflow with team collaboration on a single project. Apply PERT and CPM for managing the project Crash projects by considering cost aspects, and resource levelling Use charts and networks for scheduling and managing projects Plan and organize projects'],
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

        $this->command->info('Industrial Engineering Exit Exam Blueprint seeded successfully.');
    }
}