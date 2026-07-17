<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12GeographySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Geography curriculum...');

        // Find the Geography course (G12-SS-GEO)
        $course = DB::table('courses')->where('code', 'G12-SS-GEO')->first();
        if (!$course) {
            $this->command->error('Geography course (G12-SS-GEO) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found Geography course: {$course->name} (id: {$course->id})");

        $units = $this->getCurriculumData();

        foreach ($units as $unitIndex => $unit) {
            $chapterId = DB::table('chapters')->insertGetId([
                'course_id'   => $course->id,
                'title'       => $unit['title'],
                'name'        => $unit['title'],
                'description' => $unit['description'] ?? $unit['title'],
                'sort_order'  => $unitIndex + 1,
                'order_index' => $unitIndex + 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $this->command->info("  Chapter " . ($unitIndex + 1) . ": {$unit['title']} (id: {$chapterId})");

            $topicOrder = 0;
            foreach ($unit['topics'] as $topicData) {
                $topicId = DB::table('topics')->insertGetId([
                    'chapter_id'   => $chapterId,
                    'topic_name'   => $topicData['name'],
                    'description'  => $topicData['description'] ?? $topicData['name'],
                    'is_active'    => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                $topicOrder++;
                $this->command->info("    Topic: {$topicData['name']} (id: {$topicId})");

                if (!empty($topicData['subtopics'])) {
                    foreach ($topicData['subtopics'] as $subIndex => $subtopic) {
                        $subtopicId = DB::table('sub_topics')->insertGetId([
                            'topic_id'    => $topicId,
                            'title'       => $subtopic['name'],
                            'name'        => $subtopic['name'],
                            'content'     => $subtopic['content'] ?? $subtopic['name'],
                            'sort_order'  => $subIndex + 1,
                            'is_active'   => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }
                    $this->command->info("      -> " . count($topicData['subtopics']) . " subtopics created");
                }
            }
        }

        $this->command->info('Grade 12 Geography seeded successfully.');
    }

    private function getCurriculumData(): array
    {
        return [
            [
                'title' => 'Unit 1: Basic Research Methodologies in Geography',
                'description' => 'Fundamentals of geographic research including methodology, approaches, and action research.',
                'topics' => [
                    [
                        'name' => '1.1 Definition and Concept of Research',
                        'description' => 'Understanding what research is and its core concepts.',
                    ],
                    [
                        'name' => '1.2 The Significance of Research',
                        'description' => 'Why research matters in geography and academic inquiry.',
                        'subtopics' => [
                            ['name' => '1.2.1 Qualitative Research', 'content' => 'Qualitative research methods in geography, including fieldwork, interviews, and observation techniques.'],
                            ['name' => '1.2.2 Quantitative Research', 'content' => 'Quantitative research methods in geography, including statistical analysis, surveys, and data measurement.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Approaches of Research',
                        'description' => 'Different methodological approaches used in geographic research.',
                    ],
                    [
                        'name' => '1.4 The Nature of Geographic Research',
                        'description' => 'What makes geographic research unique compared to other disciplines.',
                    ],
                    [
                        'name' => '1.5 Basic Research Methodology in Geography',
                        'description' => 'Core research methodologies specific to the study of geography.',
                    ],
                    [
                        'name' => '1.6 Conducting Action Research',
                        'description' => 'Practical action research methods and their application in geography.',
                    ],
                ],
            ],
            [
                'title' => 'Unit 2: Map Use and Map Work',
                'description' => 'Study of topographic maps, globes, projections, and sketch map drawing.',
                'topics' => [
                    [
                        'name' => '2.1 The Study of Topographic Maps',
                        'description' => 'Reading and interpreting topographic maps including contour lines, symbols, and scale.',
                    ],
                    [
                        'name' => '2.2 Globe and Map',
                        'description' => 'Understanding the relationship between the globe and flat map representations.',
                    ],
                    [
                        'name' => '2.3 Map Projection',
                        'description' => 'Methods of projecting the Earth\'s surface onto a flat surface, including Mercator, conic, and cylindrical projections.',
                    ],
                    [
                        'name' => '2.4 Drawing Sketch Map',
                        'description' => 'Techniques for creating sketch maps from memory and field observations.',
                    ],
                ],
            ],
            [
                'title' => 'Unit 3: Physical Geography of Ethiopia and the Horn',
                'description' => 'Location, geology, climate, vegetation, wildlife, and soils of Ethiopia and the Horn of Africa.',
                'topics' => [
                    [
                        'name' => '3.1 Location of the Horn of Africa and Sizes of Member Countries',
                        'description' => 'Geographic location and comparative sizes of countries in the Horn of Africa region.',
                    ],
                    [
                        'name' => '3.2 Location, Size, and Shape of Ethiopia',
                        'description' => 'Ethiopia\'s geographic coordinates, total area, and territorial shape.',
                    ],
                    [
                        'name' => '3.3 Geological Structure and Relief of the Horn of Africa',
                        'description' => 'Tectonic features, rift valley system, mountain ranges, and landforms of the region.',
                    ],
                    [
                        'name' => '3.4 Climate of Ethiopia and the Horn',
                        'description' => 'Climate zones, rainfall patterns, temperature variations, and seasonal weather across the region.',
                    ],
                    [
                        'name' => '3.5 Natural Vegetation and Wild Animals of Ethiopia',
                        'description' => 'Major vegetation zones, flora diversity, and wildlife distribution in Ethiopia.',
                    ],
                    [
                        'name' => '3.6 Soils of Ethiopia',
                        'description' => 'Soil types, distribution, fertility, and challenges of soil erosion and degradation.',
                    ],
                ],
            ],
            [
                'title' => 'Unit 4: Population of Ethiopia and the Horn',
                'description' => 'Population theories, growth trends, distribution, settlement, and policy in Ethiopia.',
                'topics' => [
                    [
                        'name' => '4.1 Population Theories',
                        'description' => 'Major population theories including Malthusian, demographic transition, and optimal population.',
                    ],
                    [
                        'name' => '4.2 Trends of Population Growth and Structure in Ethiopia',
                        'description' => 'Historical and current population growth rates, age-sex pyramids, and demographic indicators.',
                    ],
                    [
                        'name' => '4.3 The Spatial Distribution of Population in Ethiopia',
                        'description' => 'How population is spread across Ethiopia\'s regions, highlands, and lowlands.',
                    ],
                    [
                        'name' => '4.4 Factors Affecting Population Distribution in Ethiopia',
                        'description' => 'Physical, economic, social, and political factors influencing where people live.',
                    ],
                    [
                        'name' => '4.5 Settlement Patterns of Ethiopian Population',
                        'description' => 'Types of settlements, rural-urban distribution, and settlement hierarchy.',
                    ],
                    [
                        'name' => '4.6 Determinants of Population Change in Ethiopia',
                        'description' => 'Birth rates, death rates, migration, and their effects on population change.',
                    ],
                    [
                        'name' => '4.7 Impacts of Rapid Population Growth in Ethiopia',
                        'description' => 'Consequences of rapid population growth on resources, environment, economy, and society.',
                    ],
                    [
                        'name' => '4.8 Population Policy of Ethiopia',
                        'description' => 'Government population policies, family planning programs, and reproductive health initiatives.',
                    ],
                    [
                        'name' => '4.9 Urbanization in Ethiopia',
                        'description' => 'Urban growth trends, challenges of urbanization, and the role of cities in development.',
                    ],
                ],
            ],
            [
                'title' => 'Unit 5: Economic Growth and Development Trend in Ethiopia',
                'description' => 'Overview of Ethiopia\'s economic features, development trends, challenges, and plans.',
                'topics' => [
                    [
                        'name' => '5.1 An Overview of Growth and Development Trend in Ethiopia',
                        'description' => 'Historical trajectory of Ethiopia\'s economic growth and development milestones.',
                    ],
                    [
                        'name' => '5.2 Major Features of the Ethiopian Economy',
                        'description' => 'Agriculture-dominated economy, emerging sectors, GDP composition, and trade patterns.',
                    ],
                    [
                        'name' => '5.3 Present Features of Ethiopian Socio-economic Development',
                        'description' => 'Current state of infrastructure, education, health, and economic indicators.',
                    ],
                    [
                        'name' => '5.4 Challenges and Prospects of Socio-economic Development for Ethiopia',
                        'description' => 'Obstacles to development and future opportunities for sustainable growth.',
                    ],
                    [
                        'name' => '5.5 Economic Relation',
                        'description' => 'Ethiopia\'s trade relationships, foreign investment, and economic partnerships.',
                    ],
                    [
                        'name' => '5.6 PASDEP (Plan for Accelerated and Sustained Development to End Poverty)',
                        'description' => 'Overview, goals, strategies, and outcomes of Ethiopia\'s PASDEP development plan.',
                    ],
                ],
            ],
        ];
    }
}
