<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WildlifeAndEcotourismManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Wildlife and Ecotourism Management Exit Exam Blueprint...');

        $deptName = 'Wildlife and Ecotourism Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Wildlife and Ecotourism Management',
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
                'name' => 'Wildlife and Ecotourism Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Mezgebu Ashagrie (Bahir Dar University), Mr. Dereje Chukala (Wolkite University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Biodiversity Conservation and Ecosystem Management' => [
                'share' => 8.33,
                'courses' => [
                    'Biodiversity Conservation and Management' => ['code' => 'WEM-101', 'weight' => 8.33, 'general_objective' => 'Differentiate the levels of biodiversity, value the benefits of biodiversity conservation, identify the causes and impacts of biodiversity loss, and apply the basic techniques of biodiversity inventory and monitoring'],
                ],
            ],
            'Wildlife Ecology and Management' => [
                'share' => 27.78,
                'courses' => [
                    'Protected Area Planning and Management' => ['code' => 'WEM-102', 'weight' => 8.33, 'general_objective' => 'Differentiate the IUCN categories of protected areas, identify the criteria for measuring conservation value, comprehend practical approaches to protected area designation and management, and apply criteria for assessing the conservation threat status of species'],
                    'Wildlife Ecology and Management' => ['code' => 'WEM-103', 'weight' => 11.12, 'general_objective' => 'Describe ecological factors affecting wildlife distribution, abundance and diversity, principles of wildlife management, wildlife adaptation to tropical ecosystems, population estimation and habitat quality evaluation methods, and wildlife translocation success criteria'],
                    'Human-Wildlife Conflict Management' => ['code' => 'WEM-104', 'weight' => 8.33, 'general_objective' => 'Describe the types, major causes and consequences of human-wildlife conflicts, characterize stakeholder engagement, analyze the principles of conflict resolution, and develop and implement strategies to resolve human-wildlife conflicts'],
                ],
            ],
            'Wildlife Sciences' => [
                'share' => 16.67,
                'courses' => [
                    'Ornithology' => ['code' => 'WEM-105', 'weight' => 8.34, 'general_objective' => 'Use bird anatomy, plumage and body parts for bird identification, comprehend nest types and bird communication, describe causes of bird migration, conservation approaches and threats, and demonstrate handling of bird-watching equipment'],
                    'Mammalogy' => ['code' => 'WEM-106', 'weight' => 8.34, 'general_objective' => 'Describe the characteristics and subclasses of mammals, differentiate social organization and mating systems in mammals, apply diversity, distribution and abundance assessment techniques, and name large endemic mammals of Ethiopia and their conservation status'],
                ],
            ],
            'Sustainable Wildlife Resource Utilization' => [
                'share' => 25,
                'courses' => [
                    'Zoo and Aquarium Management' => ['code' => 'WEM-107', 'weight' => 8.33, 'general_objective' => 'Explain the purpose of zoos and aquarium establishment, factors for designing zoo enclosures, animal acquisition and disposition principles, the five freedoms in animal care, captive animal collection, enrichment, and aquarium design and classification'],
                    'Museum and Herbarium Techniques and Management' => ['code' => 'WEM-108', 'weight' => 8.33, 'general_objective' => 'Recognize the importance of herbarium and museum, demonstrate techniques of herbarium specimen preparation, preservation and storage, describe museum types and planning for specimen collections, and apply the code of ethics for specimen collection and management'],
                    'Wildlife Utilization and Trafficking' => ['code' => 'WEM-109', 'weight' => 8.33, 'general_objective' => 'Identify types of wildlife resource utilization, techniques to manage wildlife trafficking, community based wildlife utilization, ranching and farm systems, examine laws and regulations to control wildlife smugglers, and create databases of wildlife resource utilization'],
                ],
            ],
            'Ecotourism Development and Promotion' => [
                'share' => 22.22,
                'courses' => [
                    'Ecotourism Principles and Approaches' => ['code' => 'WEM-110', 'weight' => 8.33, 'general_objective' => 'Comprehend concepts and types of tourism, determine impacts of tourism, compare and contrast ecotourism from other forms of tourism, classify major attractions, explain the relation of ecotourism with carrying capacity, and value contributions of ecotourism towards conservation and sustainable development'],
                    'Ecotourism Planning and Management' => ['code' => 'WEM-111', 'weight' => 8.33, 'general_objective' => 'Describe the approaches in tourism planning, analyze the levels in the processes of ecotourism planning, understand visitor and visitation management, human, operations and finance management, examine strategic plan elements, risks and leadership, and identify criteria for visitor management actions'],
                    'Ecotourism Tour Guide Techniques' => ['code' => 'WEM-112', 'weight' => 5.56, 'general_objective' => 'Describe the basic concepts of tour guiding and the role of a tour guide, apply basic tour guiding approaches and skills, comprehend the fundamental principles of customer and hospitality management, value ethics and etiquette in tour guiding, and develop tour activity planning'],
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

        $this->command->info('Wildlife and Ecotourism Management Exit Exam Blueprint seeded successfully.');
    }
}