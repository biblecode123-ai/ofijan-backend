<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Civil Engineering Exit Exam Blueprint...');

        $deptName = 'Civil Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Civil Engineering',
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
                'name' => 'Civil Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Eliyas Bezabeh (Addis Ababa Science and Technology University), Addisu Gari (Haromaya University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Construction Materials, Building Construction, and Construction Management' => [
                'share' => 24,
                'courses' => [
                    'Construction Materials' => [
                        'code' => 'CIVL-101',
                        'weight' => 6,
                        'general_objective' => 'Introduces the production, nature and characteristics of different construction materials and identify them with respect to their suitability to different Engineering structures. Understand the physical and chemical property of construction materials under different conditions having basic skill how to mix and produce concrete',
                    ],
                    'Building Construction' => [
                        'code' => 'CIVL-102',
                        'weight' => 6,
                        'general_objective' => 'The course introduces students with the different types of buildings, their components and methods of construction. The overall building processes beginning from site works will be covered',
                    ],
                    'Contract, Specification and Quantity Surveying' => [
                        'code' => 'CIVL-103',
                        'weight' => 6,
                        'general_objective' => 'Students will gain knowledge in the legal aspects of contracts and bidding; types of construction documents including bonds; interpretation of technical building specifications and their application to selection and installation of materials, equipment and systems.',
                    ],
                    'Construction Management' => [
                        'code' => 'CIVL-104',
                        'weight' => 6,
                        'general_objective' => 'Time Management, Cost Management, Quality Assurance and Control, Risk Management, Safety and Health in Construction',
                    ],
                ],
            ],
            'Structural Engineering' => [
                'share' => 29,
                'courses' => [
                    'Reinforced Concrete Structures I' => [
                        'code' => 'CIVL-105',
                        'weight' => 6,
                        'general_objective' => 'This course induces the structural analysis and design of reinforced concrete structural members subjected to gravity load.',
                    ],
                    'Reinforced Concrete Structures II' => [
                        'code' => 'CIVL-106',
                        'weight' => 5,
                        'general_objective' => 'This course induces the structural analysis and design of reinforced concrete of structural members.',
                    ],
                    'Steel & Timber Structures' => [
                        'code' => 'CIVL-107',
                        'weight' => 6,
                        'general_objective' => 'This course induces the structural analysis with design of steel and timber members subjected to gravity and lateral loading along with the connection details.',
                    ],
                    'Fundamentals of Bridge Design' => [
                        'code' => 'CIVL-108',
                        'weight' => 6,
                        'general_objective' => 'To identify the different types of bridges: arch, suspension, truss, beam, cantilever and cable stayed. Learning various loads acting on bridges.',
                    ],
                    'Structural Design' => [
                        'code' => 'CIVL-109',
                        'weight' => 6,
                        'general_objective' => 'This course induces the plastic analysis of frame structures, calculation lateral load on structure and design of detailing and connections.',
                    ],
                ],
            ],
            'Geotechnical Engineering' => [
                'share' => 23,
                'courses' => [
                    'Soil Mechanics I' => [
                        'code' => 'CIVL-110',
                        'weight' => 6,
                        'general_objective' => 'In this course, students will be introduced to the basic concepts of the physical properties of soils as a civil engineering material and the fundamental principles of soil mechanics.',
                    ],
                    'Soil Mechanics II' => [
                        'code' => 'CIVL-111',
                        'weight' => 5,
                        'general_objective' => 'To equip students with the basic inputs required for the design and construction of geotechnical structures.',
                    ],
                    'Foundation Engineering I' => [
                        'code' => 'CIVL-112',
                        'weight' => 6,
                        'general_objective' => 'This course covers the basic concepts of logic and set theory, the real and complex number systems, Mathematical induction, least upper bound and greatest lower bound, functions and types of functions, polynomial and rational functions, logarithmic and exponential functions, trigonometric functions, hyperbolic functions and their graphs and analytic geometry.',
                    ],
                    'Foundation Engineering II' => [
                        'code' => 'CIVL-113',
                        'weight' => 6,
                        'general_objective' => 'To design and construction of deep foundations, marine structures, foundations on expansive soils, and understand environmental issues related to geotechnical engineering.',
                    ],
                ],
            ],
            'Road and Transport Engineering' => [
                'share' => 18,
                'courses' => [
                    'Transport Engineering' => [
                        'code' => 'CIVL-114',
                        'weight' => 6,
                        'general_objective' => 'Introduction to transport systems: Highways, railways, airways, and waterways. Transport planning: elements of transport planning, urban transport planning, and evaluating transport alternatives. Driver, pedestrian, vehicle, and road characteristics. Traffic Engineering studies: spot speed studies, volume studies, travel time and delay studies parking studies and road traffic safety. Fundamental principles of traffic flow: traffic flow elements, and flow-density relationships. Traffic-control devices and systems: traffic signs, pavement markings and islands, and traffic signals. Highway capacity: level of service, capacity of highways, and intersections.',
                    ],
                    'Highway Engineering I' => [
                        'code' => 'CIVL-115',
                        'weight' => 6,
                        'general_objective' => 'Introduction to Highway Engineering, Highway Geometric Design Factors Geometric Design of Highway Alignment, Highway Drainage Design & drainage Structures, Earth work quantity & Mass Haul Diagram, Introduction to Intersection, Road Terminal & Interchanges Introduction to geometric design of Airfields',
                    ],
                    'Highway Engineering II' => [
                        'code' => 'CIVL-116',
                        'weight' => 6,
                        'general_objective' => 'Overview of pavement structures & types, Stresses in pavement structures. Traffic volume and loading Sub grade soils, special soil tests for pavement design, soil classification for highway purposes. Unbound pavement materials. Stabilized pavement materials. Bituminous materials: sources and properties of binders; types of asphalt mixtures. Marshall Method of mix design, and surface treatments. Structural design of flexible pavements: AASHTO method of flexible pavement design; Design of flexible pavement structures using ERA and AACRA design procedures, Design of gravel surfaced road using ERA procedures Pavement design for Airfields',
                    ],
                ],
            ],
            'Hydraulic Engineering' => [
                'share' => 6,
                'courses' => [
                    'Hydraulic Structures (I)' => [
                        'code' => 'CIVL-117',
                        'weight' => 6,
                        'general_objective' => 'The course provides students with basic principles of design of dams and its appurtenant structures',
                    ],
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

        $this->command->info('Civil Engineering Exit Exam Blueprint seeded successfully.');
    }
}