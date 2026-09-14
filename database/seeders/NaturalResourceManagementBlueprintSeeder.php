<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NaturalResourceManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Natural Resource Management Exit Exam Blueprint...');

        $deptName = 'Natural Resource Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Natural Resource Management',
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
                'name' => 'Natural Resource Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Gezahegn Gashu (University of Gondar), Getinet Seid (Jimma University), Tasisa Temesgen (Haramaya University), Dereje Gebrie (Debre Markos University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Soil Resource and Land Management' => [
                'share' => 30,
                'courses' => [
                    'Integrated Soil Fertility Management' => ['code' => 'NARM 212', 'weight' => 8, 'general_objective' => 'Explain integrated soil fertility management (ISFM) concepts, nutrient cycles, soil fertility depletion, and practices; diagnose soil fertility and apply ISFM practices to replenish nutrients under different land-use types.'],
                    'Soil and Water Management' => ['code' => 'NARM 362', 'weight' => 7, 'general_objective' => 'Comprehend causes of land degradation, soil-water-plant relationships, soil erosion and conservation principles, and design, survey, construct and manage major physical conservation structures and estimate runoff.'],
                    'Integrated Watershed Management' => ['code' => 'NARM 411', 'weight' => 8, 'general_objective' => 'Explain watershed concepts, ecology, functions and management approaches; collect biophysical and socio-economic data; prepare, implement, monitor and evaluate integrated watershed management plans.'],
                    'Land Evaluation and Land use Planning' => ['code' => 'NARM 412', 'weight' => 7, 'general_objective' => 'Describe concepts, terminologies and principles of land use planning and land evaluation; evaluate land suitability and capability; develop sustainable land use plans in collaboration with stakeholders.'],
                ],
            ],
            'Water Resource Management' => [
                'share' => 12,
                'courses' => [
                    'Water Resource Planning, Development and Management' => ['code' => 'NARM 372', 'weight' => 7, 'general_objective' => 'Describe the water cycle, hydrology, water use trends and planning processes for water resource planning, development and management, including political and institutional contexts, planning tools, and water harvesting techniques.'],
                    'Limnology and Wetland Management' => ['code' => 'NARM 332', 'weight' => 5, 'general_objective' => 'Understand the structure and function of freshwater ecosystems and wetlands, characterize their physical, chemical, and biological attributes, and identify human-induced threats with remedial measures to sustain ecological integrity.'],
                ],
            ],
            'Forest Resources Management' => [
                'share' => 22,
                'courses' => [
                    'Nursery Establishment and Plantation Management' => ['code' => 'NARM 231', 'weight' => 7, 'general_objective' => 'Explain forest seed collection and handling, nursery establishment and management, plantation establishment and management, and silvicultural operations to improve stand quality.'],
                    'Sustainable Forest Management' => ['code' => 'NARM 351', 'weight' => 7, 'general_objective' => 'Explain sustainable forest management, principles of sustainable forestry, forest inventory and mensuration practices, forest protection, policy and governance, and linkages of biodiversity and livelihoods.'],
                    'Agro-forestry System and Practice' => ['code' => 'NARM 471', 'weight' => 8, 'general_objective' => 'Explain agroforestry concepts, systems and practices, species effects on soils and crop production, socioeconomic contributions, component interactions, and short- and long-term species management.'],
                ],
            ],
            'Wildlife and Biodiversity Resources Management' => [
                'share' => 12,
                'courses' => [
                    'Wildlife Ecology and Management' => ['code' => 'NARM 311', 'weight' => 5, 'general_objective' => 'Discuss principles of wildlife ecology and management, wildlife habitats, population dynamics and survey methods, wildlife management techniques, and legal and administrative initiatives for effective wildlife management.'],
                    'Biodiversity Conservation and Management' => ['code' => 'NARM 222', 'weight' => 7, 'general_objective' => 'Explain the concept and importance of biodiversity, major threats and effects of biodiversity loss, conservation approaches, social, economic and legal frameworks, and the ecosystem types and biota of Ethiopia.'],
                ],
            ],
            'Environment and Climate Change' => [
                'share' => 12,
                'courses' => [
                    'Climate Change Adaptation and Mitigation' => ['code' => 'NARM 331', 'weight' => 5, 'general_objective' => 'Explain and evaluate evidence for human-caused climate change, components and drivers of climate, impacts on environmental, biological and social systems, and identify potential adaptation and mitigation responses.'],
                    'Energy and Environment' => ['code' => 'NARM 312', 'weight' => 7, 'general_objective' => 'Describe basic energy concepts, major sources and uses of energy, conventional and renewable energy technologies, and the nature, scope and impact of environmental problems arising from the current energy system.'],
                ],
            ],
            'Tools and Social Aspects in Natural Resources' => [
                'share' => 12,
                'courses' => [
                    'Natural Resource Policy and Law' => ['code' => 'NARM 451', 'weight' => 5, 'general_objective' => 'Identify the role of natural resources in society and economic development, describe concepts, theories and stages of policy making, natural resource law and policy, and Ethiopia\'s experiences in natural resource policy making.'],
                    'Environmental and Social Impact Assessment' => ['code' => 'NARM 422', 'weight' => 7, 'general_objective' => 'Comprehend underlying principles and concepts of environmental impact assessment, the operation and legal framework of EIA in Ethiopia, the stages of the EIA process, and methods and techniques for impact analysis of environmental and social factors.'],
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

        $this->command->info('Natural Resource Management Exit Exam Blueprint seeded successfully.');
    }
}