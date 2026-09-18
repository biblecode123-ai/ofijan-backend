<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiosystemsEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Biosystems Engineering Exit Exam Blueprint...');

        $deptName = 'Biosystems Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Biosystems Engineering',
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
                'name' => 'Biosystems Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Mr. Tarekegn Elias (Hawassa University), Mr. Yosef Mamuye (Hawassa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Processing Engineering' => [
                'share' => 12.69,
                'courses' => [
                    'Processing Engineering I' => ['code' => 'BSE-101', 'weight' => 50, 'general_objective' => 'Apply engineering and technology to agricultural product handling and processing'],
                    'Processing Engineering II' => ['code' => 'BSE-102', 'weight' => 50, 'general_objective' => 'Identify and categorize various products based on their post-harvest behaviors; design, construct and manage packinghouse and storage structures, handling systems and environmental control of storage structures'],
                ],
            ],
            'Energy' => [
                'share' => 7.93,
                'courses' => [
                    'Alternative Energy Resources' => ['code' => 'BSE-103', 'weight' => 100, 'general_objective' => 'Acquaint students with the working principle and applications of alternative energy sources mainly solar, wind, hydro, and geothermal energies'],
                ],
            ],
            'Mechanization' => [
                'share' => 46.03,
                'courses' => [
                    'Farm Implements and Machinery' => ['code' => 'BSE-104', 'weight' => 14, 'general_objective' => 'Understand farm mechanization and its scope and comprehend the application of different types of tillage, planting, weed control, harvesting, and threshing machines on the farm'],
                    'Selection and Management of Farm Machinery' => ['code' => 'BSE-105', 'weight' => 17, 'general_objective' => 'Select a mechanization system suitable to a policy environment, soils, climate, crop and operation at hand; estimate labor, machine and power costs and make key management decisions concerning the use, replacement and choice among mechanization inputs'],
                    'Maintenance of Agricultural Machinery' => ['code' => 'BSE-106', 'weight' => 17, 'general_objective' => 'Acquainted with maintenance of motor vehicles and different agricultural machines; understand engine trouble shooting and practice servicing of engine components, fuel system, cooling system, lubrication system and electric system'],
                    'Performance Evaluation and Testing of Farm Machineries' => ['code' => 'BSE-107', 'weight' => 14, 'general_objective' => 'Identify the recognized testing standards in Ethiopia and elsewhere; test and evaluate the performance of a power unit and farm machinery and prepare available test and evaluation reports to the end user'],
                    'Farm Power Units' => ['code' => 'BSE-108', 'weight' => 17, 'general_objective' => 'Analyze exhaust systems, lubrication system, fuel system, cooling system and electrical system of tractors as well as power trains, PTOs, hydraulic system, steering systems and brakes system of tractors'],
                    'Hydraulics and Pneumatics Power Control' => ['code' => 'BSE-109', 'weight' => 14, 'general_objective' => 'Acquaint students with the principle of hydraulics and pneumatics and its application in agricultural machinery, aspects of control engineering and control instrumentation in hydraulic and pneumatic devices and modeling and simulation'],
                    'Tractor Operation I' => ['code' => 'BSE-110', 'weight' => 7, 'general_objective' => 'Knowledge about the safety precaution, proper handling of the tractor, driving the tractor with and without a trailer, forward and backward, and hitching an implement to the three-point linkage of the tractor'],
                ],
            ],
            'Soil and Water Engineering and Watershed Management' => [
                'share' => 33.33,
                'courses' => [
                    'Soil and Water Conservation Engineering I' => ['code' => 'BSE-111', 'weight' => 19, 'general_objective' => 'Introduce students to natural resources and their rate of depletion and equip students with the tools required for soil loss assessment and estimation'],
                    'Soil and Water Conservation Engineering II' => ['code' => 'BSE-112', 'weight' => 19, 'general_objective' => 'Give students the knowledge of wind and water-initiated erosion processes, the concepts of agronomic and mechanistic soil conservation measures, and the skill to undertake soil and water conservation practices at a field level'],
                    'Land Evaluation and Watershed Management' => ['code' => 'BSE-113', 'weight' => 19, 'general_objective' => 'Enable students to understand and describe physical, technical and socio-economic considerations and effects of land and watershed management interventions in a watershed at different levels'],
                    'Soil Physics and Mechanics' => ['code' => 'BSE-114', 'weight' => 19, 'general_objective' => 'Give students the required knowledge and skill in fundamentals of soil physics and mechanics'],
                    'Irrigation Engineering' => ['code' => 'BSE-115', 'weight' => 24, 'general_objective' => 'Give students the required knowledge and skill in basics of surface irrigation methods and pressurized irrigation methods'],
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

        $this->command->info('Biosystems Engineering Exit Exam Blueprint seeded successfully.');
    }
}