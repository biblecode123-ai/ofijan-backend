<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class COTMBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Construction Technology and Management Exit Exam Blueprint...');

        $deptName = 'Construction Technology and Management';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Construction Technology and Management',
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
                'name' => 'Construction Technology and Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Bruk Solomon (Hawassa University); Alemayehu Darge (Addis Ababa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Construction Engineering' => [
                'share' => 25.8,
                'courses' => [
                    'Design of Reinforced Concrete Structures' => ['code' => 'COTM-101', 'weight' => 5, 'general_objective' => 'To familiarize students with concepts related to strength and mechanics of materials, analysis of structures, material selection and design of structures, for their behavior under Loading.'],
                    'Design & Construction of Water Works' => ['code' => 'COTM-102', 'weight' => 5, 'general_objective' => 'To understand the basic of water works planning, design and construction Procedures.'],
                    'Highway Engineering, I & II' => ['code' => 'COTM-103', 'weight' => 10, 'general_objective' => 'The course provides a breadth of knowledge and skill in the major areas associated with the design, construction, and maintenance of transport systems infrastructure.'],
                    'Foundation Engineering' => ['code' => 'COTM-104', 'weight' => 5, 'general_objective' => 'To understand the basics of site or soil exploration and defining the geotechnical engineering properties of the profile and computing bearing capacity making use of the parameters obtained from the exploration in accordance with the relevant code provisions. Design and/or construction of foundations, retaining structures and safety structures is also discussed.'],
                ],
            ],
            'Construction Technology' => [
                'share' => 25.8,
                'courses' => [
                    'Construction Materials I & II' => ['code' => 'COTM-105', 'weight' => 10, 'general_objective' => 'This course introduces the production, nature, and characteristics of different construction materials and identifying them with respect to their suitability to different engineering structures based on their quality of strength, texture, nature of production/formation etc.'],
                    'Building construction, I & II' => ['code' => 'COTM-106', 'weight' => 10, 'general_objective' => 'Students will be able to make component design, execute and supervise the developments of building components. And initiate effective methods to manage building projects.'],
                    'Modern Construction Technology and BIM' => ['code' => 'COTM-107', 'weight' => 5, 'general_objective' => 'This course is framed for the concepts, methodologies/tools and processes required for designing, building and operating sustainable structures, and evaluating their resource-efficiency (e.g. energy, cost and water efficiency), as well as environmental and socio-economic performance in various stages of their operation and overall lifecycle.'],
                ],
            ],
            'Construction Planning, Estimating, and Controlling' => [
                'share' => 34.5,
                'courses' => [
                    'Construction Specification and Quantity Surveying' => ['code' => 'COTM-108', 'weight' => 7, 'general_objective' => 'Understand different types of specification, know how to assure and control quality of construction materials and construction products. Prepare specifications and BoQ for construction projects. Work out quantity and types of material, manpower, and equipment needed for construction projects. Determine rates for construction activities using detailed cost estimation. Advice stake holders on preliminary and final costs of projects. Prepare payment certificates and final accounts of projects.'],
                    'Financial Management in Construction' => ['code' => 'COTM-109', 'weight' => 5, 'general_objective' => null],
                    'Construction Equipment & plant management' => ['code' => 'COTM-110', 'weight' => 5, 'general_objective' => 'Students acquire management skills of construction equipment and methods employed in different sectors of the construction industry including buildings, heavy-highway, and utilities construction. Includes earthmoving operations, appropriate equipment selection, operating costs, and fleet management.'],
                    'Cost Engineering' => ['code' => 'COTM-111', 'weight' => 5, 'general_objective' => 'Tender and pre-tender cost estimating: price forecasting, cost norms, price indices, construction price analysis, and synthesis of unit rates for construction trade, fixed and variable construction costs, risk-return assessment, Cost Controlling Mechanisms, Value engineering Use of computer software for cost engineering.'],
                    'Construction Planning and Scheduling' => ['code' => 'COTM-112', 'weight' => 7, 'general_objective' => 'The general objective of this course is to equip students with the necessary knowledge, skill and practices of project planning and scheduling in practices of construction industry. Supported with a planning software, it helps the students to acquire knowledge of the fundamentals of project management in order to develop successful project plans and schedules with the monitoring and controlling techniques.'],
                    'Construction Performance & Resource Optimization' => ['code' => 'COTM-113', 'weight' => 5, 'general_objective' => 'Define Construction performance management, Identify the performance indicators in managing performance of construction projects. Explain the basic measuring criteria of individual construction performance indicator factors. Prepare construction performance measurement indicators plan. Able to measure and evaluate performance of construction projects. Able to forecast future performance based on to date performance indicators. Able to generate physical and financial construction project performance reports. Apply appropriate corrective action for less performances. Identify better performance improvement tools for proposed construction projects. Explain ways of minimization of resource Wastes. Apply different resource Optimization techniques such as linear Programming & simplex algorithm techniques for best use of resources'],
                ],
            ],
            'Construction Supervision and Contract Administration' => [
                'share' => 13.7,
                'courses' => [
                    'Health and Safety Management in Construction' => ['code' => 'COTM-114', 'weight' => 5, 'general_objective' => 'The course will give a clear picture to students about the general concepts of health and safety management in a construction site and will introduce the moral and legal responsibilities of the working environment, project site layout management about OSH; and awareness of health hazards associated with different construction materials during construction. The course also will enable students to apply the concepts on Human Concerns; Costs of SH and SH Benefits; Record; Record Keeping. & OSH Management Program: Planning, Implementation, and monitoring process.'],
                    'Construction Procurement and Contract Management' => ['code' => 'COTM-115', 'weight' => 5, 'general_objective' => 'Enable learners to Know and able to successfully manage Construction Procurement & Contract Processes, Methods, Concepts, Types and Governance Frameworks. Enable learners to know the benefits and requirements of Procurement & Contract management applicable to the Construction Industry (CI). Enable Learners to know the different competences of Construction Procurement & Contract Management Course: Know and able to successfully manage Construction Procurement & Contract Processes, Methods, Concepts, Types and Governance Frameworks.'],
                    'Construction site supervision' => ['code' => 'COTM-116', 'weight' => 4, 'general_objective' => 'To supervise and monitor the day to day activity of construction sites to ensure timely and budgetary completion of projects within the intended quality of works. Able to review and understand contract documents, conduct site measurements, prepare take-off sheets and payment certificates, keep site records, inspect quality of works, issue minor technical instructions on site to fit site conditions, prepare monthly progress reports, organize site meeting, handle variation orders, etc'],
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

        $this->command->info('Construction Technology and Management Exit Exam Blueprint seeded successfully.');
    }
}