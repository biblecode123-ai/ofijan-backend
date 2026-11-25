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

        // Clean up any existing Geography curriculum data for this course
        $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
        if ($existingChapters->isNotEmpty()) {
            $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
            if ($existingTopics->isNotEmpty()) {
                DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
            }
            DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
            $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters and topics");
        }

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
                        'subtopics' => [
                            ['name' => 'Meaning of Research', 'content' => 'Research as a systematic process of inquiry aimed at discovering new knowledge or validating existing facts.'],
                            ['name' => 'Key Terminology in Research', 'content' => 'Definitions of hypothesis, variables, population, sample, theory, and methodology.'],
                            ['name' => 'Purpose of Research', 'content' => 'Why research is conducted: to describe, explain, predict, and solve problems.'],
                        ],
                    ],
                    [
                        'name' => '1.2 The Significance of Research',
                        'description' => 'Why research matters in geography and academic inquiry.',
                        'subtopics' => [
                            ['name' => '1.2.1 Qualitative Research', 'content' => 'Qualitative research methods in geography, including fieldwork, interviews, observation techniques, and case studies.'],
                            ['name' => '1.2.2 Quantitative Research', 'content' => 'Quantitative research methods in geography, including statistical analysis, surveys, data measurement, and numerical interpretation.'],
                            ['name' => '1.2.3 Mixed Methods Research', 'content' => 'Combining qualitative and quantitative approaches for a more comprehensive understanding of geographic phenomena.'],
                            ['name' => '1.2.4 Role of Research in Geography', 'content' => 'How research contributes to understanding spatial patterns, environmental change, and human-environment interactions.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Approaches of Research',
                        'description' => 'Different methodological approaches used in geographic research.',
                        'subtopics' => [
                            ['name' => 'Descriptive Approach', 'content' => 'Describing the characteristics of a phenomenon, population, or area being studied.'],
                            ['name' => 'Correlational Approach', 'content' => 'Examining the relationship between two or more variables without manipulating them.'],
                            ['name' => 'Experimental Approach', 'content' => 'Testing hypotheses under controlled conditions to determine cause-and-effect relationships.'],
                            ['name' => 'Exploratory Approach', 'content' => 'Investigating little-understood phenomena or generating new hypotheses for further study.'],
                        ],
                    ],
                    [
                        'name' => '1.4 The Nature of Geographic Research',
                        'description' => 'What makes geographic research unique compared to other disciplines.',
                        'subtopics' => [
                            ['name' => 'Spatial Perspective', 'content' => 'How geographic research focuses on the location and spatial distribution of phenomena.'],
                            ['name' => 'Integration of Physical and Human Geography', 'content' => 'Combining natural science and social science methods to study human-environment interactions.'],
                            ['name' => 'Scale in Geographic Research', 'content' => 'How research varies from local to global scales and how scale affects findings.'],
                        ],
                    ],
                    [
                        'name' => '1.5 Basic Research Methodology in Geography',
                        'description' => 'Core research methodologies specific to the study of geography.',
                        'subtopics' => [
                            ['name' => 'Fieldwork and Field Survey', 'content' => 'Collecting primary data through direct observation and measurement in the field.'],
                            ['name' => 'Remote Sensing and GIS', 'content' => 'Using satellite imagery, aerial photographs, and Geographic Information Systems for data collection and analysis.'],
                            ['name' => 'Sampling Techniques', 'content' => 'Random, stratified, systematic, and cluster sampling methods used in geographic research.'],
                            ['name' => 'Data Collection Instruments', 'content' => 'Questionnaires, interview guides, observation checklists, and measurement tools used in geographic fieldwork.'],
                        ],
                    ],
                    [
                        'name' => '1.6 Conducting Action Research',
                        'description' => 'Practical action research methods and their application in geography.',
                        'subtopics' => [
                            ['name' => 'Definition and Cycle of Action Research', 'content' => 'Action research as a reflective process of progressive problem solving: plan, act, observe, reflect.'],
                            ['name' => 'Steps in Action Research', 'content' => 'Identifying the problem, planning action, implementing, evaluating, and refining solutions.'],
                            ['name' => 'Application in Geographic Studies', 'content' => 'Using action research to address community environmental issues, land use planning, and resource management.'],
                        ],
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
                        'subtopics' => [
                            ['name' => 'Definition and Purpose of Topographic Maps', 'content' => 'What topographic maps are and how they represent the three-dimensional surface of the Earth on a two-dimensional sheet.'],
                            ['name' => 'Contour Lines and Their Interpretation', 'content' => 'Understanding contour intervals, contour shape, and how contour lines reveal slopes, hills, valleys, ridges, and depressions.'],
                            ['name' => 'Map Symbols and Conventions', 'content' => 'Standard colors, line types, point symbols, and lettering used to represent natural and cultural features.'],
                            ['name' => 'Scale and Distance Measurement', 'content' => 'Using representative fraction, linear scale, and verbal scale to measure real-world distances on a map.'],
                            ['name' => 'Relief Representation', 'content' => 'Techniques such as hill shading, layer tinting, and trigonometrical stations used to show terrain height.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Globe and Map',
                        'description' => 'Understanding the relationship between the globe and flat map representations.',
                        'subtopics' => [
                            ['name' => 'The Globe as a Model of the Earth', 'content' => 'How a globe accurately represents the shape, size, and relative positions of Earth\'s features.'],
                            ['name' => 'Advantages and Limitations of Globes', 'content' => 'Why globes are accurate for direction and distance but impractical for portable use and detailed study.'],
                            ['name' => 'Advantages and Limitations of Maps', 'content' => 'Why maps are more convenient but inevitably introduce distortion in one or more properties.'],
                            ['name' => 'Grid Systems: Latitude and Longitude', 'content' => 'How graticules of latitude and longitude lines provide a coordinate system for locating any point on Earth.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Map Projection',
                        'description' => 'Methods of projecting the Earth\'s surface onto a flat surface, including Mercator, conic, and cylindrical projections.',
                        'subtopics' => [
                            ['name' => 'Definition of Map Projection', 'content' => 'The mathematical process of transforming coordinates from the Earth\'s curved surface to a flat plane.'],
                            ['name' => 'Types of Map Projections', 'content' => 'Cylindrical, conic, and azimuthal projections: how they are created and their geometric basis.'],
                            ['name' => 'Properties of Projections', 'content' => 'Conformal, equal-area (authalic), equidistant, and azimutal properties and the trade-offs between them.'],
                            ['name' => 'The Mercator Projection', 'content' => 'How the Mercator projection works, its uses in navigation, and its distortion of area at high latitudes.'],
                            ['name' => 'Other Common Projections', 'content' => 'Peters, Robinson, Mollweide, and UTM projections and their specific applications.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Drawing Sketch Map',
                        'description' => 'Techniques for creating sketch maps from memory and field observations.',
                        'subtopics' => [
                            ['name' => 'Purpose and Uses of Sketch Maps', 'content' => 'Why sketch maps are valuable tools for fieldwork, communication, and quick spatial representation.'],
                            ['name' => 'Steps in Drawing a Sketch Map', 'content' => 'Selecting the area, choosing a title, adding a key, drawing boundaries, and labeling features.'],
                            ['name' => 'Essential Elements of a Sketch Map', 'content' => 'Title, compass rose, legend/key, scale bar, and spatial accuracy.'],
                            ['name' => 'Field Sketching Techniques', 'content' => 'Observing the landscape, selecting focal points, and translating field observations into a sketch.'],
                        ],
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
                        'subtopics' => [
                            ['name' => 'Definition of the Horn of Africa', 'content' => 'The Horn of Africa as the easternmost projection of the African continent, comprising Ethiopia, Eritrea, Djibouti, and Somalia.'],
                            ['name' => 'Geographic Location and Coordinates', 'content' => 'Latitude, longitude, and the strategic position of the Horn at the junction of the Red Sea and Indian Ocean.'],
                            ['name' => 'Comparative Sizes of Countries', 'content' => 'Land area comparisons: Ethiopia as the largest, Djibouti as the smallest, and their relative proportions.'],
                            ['name' => 'Strategic Importance', 'content' => 'The geopolitical and economic significance of the Horn of Africa in global trade and security.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Location, Size, and Shape of Ethiopia',
                        'description' => 'Ethiopia\'s geographic coordinates, total area, and territorial shape.',
                        'subtopics' => [
                            ['name' => 'Geographic Coordinates of Ethiopia', 'content' => 'Ethiopia\'s position between 3°N and 15°N latitude and 33°E to 48°E longitude.'],
                            ['name' => 'Total Land Area', 'content' => 'Ethiopia\'s approximate 1.1 million km² making it the second most populous country in Africa.'],
                            ['name' => 'Shape and Boundaries', 'content' => 'Ethiopia\'s roughly pentagonal shape and its land borders with six neighboring countries.'],
                            ['name' => 'Administrative Regions', 'content' => 'The current regional state structure and the special administration of Addis Ababa and Dire Dawa.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Geological Structure and Relief of the Horn of Africa',
                        'description' => 'Tectonic features, rift valley system, mountain ranges, and landforms of the region.',
                        'subtopics' => [
                            ['name' => 'Plate Tectonics and the Horn', 'content' => 'How the African, Arabian, and Somali tectonic plates interact to shape the region.'],
                            ['name' => 'The East African Rift Valley', 'content' => 'Formation, extent, and features of the Rift Valley as it passes through Ethiopia, including faults, grabens, and lakes.'],
                            ['name' => 'Major Landforms of Ethiopia', 'content' => 'The Ethiopian Highlands, the Rift Valley, the Somali lowlands, and the Danakil Depression.'],
                            ['name' => 'Volcanic Activity and Rock Formations', 'content' => 'Volcanic peaks, basaltic plateaus, igneous intrusions, and sedimentary formations in the region.'],
                        ],
                    ],
                    [
                        'name' => '3.4 Climate of Ethiopia and the Horn',
                        'description' => 'Climate zones, rainfall patterns, temperature variations, and seasonal weather across the region.',
                        'subtopics' => [
                            ['name' => 'Climate Classification of Ethiopia', 'content' => 'Applying Köppen classification and the five climatic zones: tropical, subtropical, temperate, cool, and dry.'],
                            ['name' => 'Rainfall Patterns', 'content' => 'The Kiremt (main rainy season), Belg (short rains), and spatial variation from over 2000mm to less than 500mm annually.'],
                            ['name' => 'Temperature Variations', 'content' => 'How altitude creates temperature differences between highlands and lowlands despite similar latitudes.'],
                            ['name' => 'Factors Influencing Ethiopian Climate', 'content' => 'Altitude, latitude, moisture sources, and the Inter-Tropical Convergence Zone (ITCZ).'],
                            ['name' => 'Climate of the Horn of Africa', 'content' => 'Comparative climate features of Eritrea, Djibouti, and Somalia including arid and semi-arid conditions.'],
                        ],
                    ],
                    [
                        'name' => '3.5 Natural Vegetation and Wild Animals of Ethiopia',
                        'description' => 'Major vegetation zones, flora diversity, and wildlife distribution in Ethiopia.',
                        'subtopics' => [
                            ['name' => 'Vegetation Zones of Ethiopia', 'content' => 'Tropical forest, subtropical, temperate, afroalpine, and dry lowland vegetation zones and their plant communities.'],
                            ['name' => 'Major Plant Species', 'content' => 'Indigenous trees and plants such as Podocarpus, Weyra, Cordia africana, and afroalpine giant lobelias.'],
                            ['name' => 'Wildlife and Animal Distribution', 'content' => 'Mammals, birds, and other fauna across different ecological zones including the Ethiopian wolf, Gelada baboon, and Walia ibex.'],
                            ['name' => 'National Parks and Conservation Areas', 'content' => 'Key protected areas including Simien Mountains, Bale Mountains, Awash, and Nechisar National Parks.'],
                            ['name' => 'Threats to Vegetation and Wildlife', 'content' => 'Deforestation, habitat loss, climate change, and human encroachment on natural ecosystems.'],
                        ],
                    ],
                    [
                        'name' => '3.6 Soils of Ethiopia',
                        'description' => 'Soil types, distribution, fertility, and challenges of soil erosion and degradation.',
                        'subtopics' => [
                            ['name' => 'Major Soil Types in Ethiopia', 'content' => 'Vertisols (black cotton soils), Nitisols, Cambisols, Luvisols, and their characteristics.'],
                            ['name' => 'Soil Distribution Across Regions', 'content' => 'How soil types correspond to altitude, climate, and parent rock material in different parts of Ethiopia.'],
                            ['name' => 'Soil Fertility and Agriculture', 'content' => 'Relationship between soil type, nutrient content, and agricultural productivity.'],
                            ['name' => 'Soil Erosion and Degradation', 'content' => 'Causes and types of soil erosion (gully, sheet, rill), consequences, and conservation measures.'],
                            ['name' => 'Soil Conservation Practices', 'content' => 'Terracing, contour plowing, afforestation, check dams, and other methods to protect soil resources.'],
                        ],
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
                        'subtopics' => [
                            ['name' => 'Malthusian Population Theory', 'content' => 'Malthus\'s argument that population grows geometrically while food supply grows arithmetically, leading to eventual crisis.'],
                            ['name' => 'Demographic Transition Theory', 'content' => 'The four-stage model of population change from high birth/death rates to low birth/death rates through economic development.'],
                            ['name' => 'Optimum Population Theory', 'content' => 'The concept that a country has an ideal population size that, combined with its resources and technology, produces the best standard of living.'],
                            ['name' => 'Neo-Malthusian Theory', 'content' => 'Updated Malthusian ideas emphasizing the need for birth control and the impact of overpopulation on the environment.'],
                            ['name' => 'Marxist Theory of Population', 'content' => 'Marx\'s view that overpopulation is a capitalist problem related to mode of production rather than absolute numbers.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Trends of Population Growth and Structure in Ethiopia',
                        'description' => 'Historical and current population growth rates, age-sex pyramids, and demographic indicators.',
                        'subtopics' => [
                            ['name' => 'Historical Population Growth of Ethiopia', 'content' => 'Population trends from pre-1900 to present, including census data from 1984, 1994, 2007, and recent estimates.'],
                            ['name' => 'Current Population Growth Rate', 'content' => 'Ethiopia\'s annual population growth rate and its position among the fastest-growing populations globally.'],
                            ['name' => 'Age-Sex Structure', 'content' => 'Interpreting population pyramids showing Ethiopia\'s youthful population with a wide base indicating rapid growth.'],
                            ['name' => 'Dependency Ratio', 'content' => 'The high proportion of dependent age groups (children and elderly) relative to the working-age population.'],
                            ['name' => 'Fertility and Mortality Rates', 'content' => 'Total fertility rate, crude birth rate, crude death rate, and infant mortality rate trends in Ethiopia.'],
                        ],
                    ],
                    [
                        'name' => '4.3 The Spatial Distribution of Population in Ethiopia',
                        'description' => 'How population is spread across Ethiopia\'s regions, highlands, and lowlands.',
                        'subtopics' => [
                            ['name' => 'Population Density Across Regions', 'content' => 'Variations in population density from densely populated highlands to sparsely populated lowlands and pastoral areas.'],
                            ['name' => 'Highland vs. Lowland Distribution', 'content' => 'Why the central and northern highlands are more densely populated than the eastern and southern lowlands.'],
                            ['name' => 'Urban vs. Rural Distribution', 'content' => 'The predominantly rural character of Ethiopia with increasing urban population concentration.'],
                            ['name' => 'Methods of Measuring Population Distribution', 'content' => 'Using dot maps, choropleth maps, and population density calculations to visualize distribution.'],
                        ],
                    ],
                    [
                        'name' => '4.4 Factors Affecting Population Distribution in Ethiopia',
                        'description' => 'Physical, economic, social, and political factors influencing where people live.',
                        'subtopics' => [
                            ['name' => 'Physical Factors', 'content' => 'Climate, rainfall, altitude, soil fertility, water availability, and natural hazards.'],
                            ['name' => 'Economic Factors', 'content' => 'Agricultural potential, employment opportunities, industrial development, and trade routes.'],
                            ['name' => 'Social Factors', 'content' => 'Availability of services (health, education), cultural ties, ethnic homeland, and historical settlement patterns.'],
                            ['name' => 'Political Factors', 'content' => 'Government policies, resettlement programs, conflict zones, and administrative decisions affecting population movement.'],
                        ],
                    ],
                    [
                        'name' => '4.5 Settlement Patterns of Ethiopian Population',
                        'description' => 'Types of settlements, rural-urban distribution, and settlement hierarchy.',
                        'subtopics' => [
                            ['name' => 'Types of Settlements', 'content' => 'Dispersed, clustered, linear, and nucleated settlement patterns and their geographic contexts.'],
                            ['name' => 'Rural Settlement Patterns', 'content' => 'Characteristics of Ethiopian rural settlements including farming hamlets, pastoral camps, and village communities.'],
                            ['name' => 'Urban Settlement Hierarchy', 'content' => 'The classification of Ethiopian urban centers from smallest towns to the primate city of Addis Ababa.'],
                            ['name' => 'Factors Influencing Settlement Patterns', 'content' => 'Physical terrain, water supply, defense, trade routes, and administrative functions.'],
                        ],
                    ],
                    [
                        'name' => '4.6 Determinants of Population Change in Ethiopia',
                        'description' => 'Birth rates, death rates, migration, and their effects on population change.',
                        'subtopics' => [
                            ['name' => 'Natural Increase', 'content' => 'The difference between birth rate and death rate as the primary driver of Ethiopia\'s population growth.'],
                            ['name' => 'Fertility Determinants', 'content' => 'Factors influencing high fertility: early marriage, lack of family planning, cultural norms, and desire for large families.'],
                            ['name' => 'Mortality Determinants', 'content' => 'Factors affecting death rates: healthcare access, disease prevalence, nutrition, and sanitation.'],
                            ['name' => 'Migration', 'content' => 'Internal migration (rural-to-urban, pastoralist displacement) and international migration patterns.'],
                        ],
                    ],
                    [
                        'name' => '4.7 Impacts of Rapid Population Growth in Ethiopia',
                        'description' => 'Consequences of rapid population growth on resources, environment, economy, and society.',
                        'subtopics' => [
                            ['name' => 'Impact on Natural Resources', 'content' => 'Deforestation, overgrazing, water scarcity, and depletion of natural resources due to growing demand.'],
                            ['name' => 'Impact on Food Security', 'content' => 'Land fragmentation, declining per-capita food production, and food insecurity in vulnerable regions.'],
                            ['name' => 'Impact on Employment', 'content' => 'Youth unemployment, underemployment, and pressure on the labor market.'],
                            ['name' => 'Impact on Social Services', 'content' => 'Strain on education, healthcare, housing, and infrastructure caused by rapid population growth.'],
                            ['name' => 'Impact on the Environment', 'content' => 'Soil erosion, biodiversity loss, pollution, and environmental degradation from population pressure.'],
                        ],
                    ],
                    [
                        'name' => '4.8 Population Policy of Ethiopia',
                        'description' => 'Government population policies, family planning programs, and reproductive health initiatives.',
                        'subtopics' => [
                            ['name' => 'Historical Population Policies', 'content' => 'Evolution of Ethiopia\'s population policy from the Imperial era through the Derg to the current government.'],
                            ['name' => 'National Population Policy of 1993', 'content' => 'Key objectives and strategies of Ethiopia\'s comprehensive population policy.'],
                            ['name' => 'Family Planning Programs', 'content' => 'Government and NGO efforts to expand contraceptive access and reproductive health services.'],
                            ['name' => 'Reproductive Health Initiatives', 'content' => 'Maternal health, child survival, and gender equity programs linked to population management.'],
                            ['name' => 'Challenges in Policy Implementation', 'content' => 'Cultural resistance, resource constraints, and regional disparities in policy effectiveness.'],
                        ],
                    ],
                    [
                        'name' => '4.9 Urbanization in Ethiopia',
                        'description' => 'Urban growth trends, challenges of urbanization, and the role of cities in development.',
                        'subtopics' => [
                            ['name' => 'Rate of Urbanization', 'content' => 'The increasing proportion of Ethiopia\'s population living in urban areas and projected future trends.'],
                            ['name' => 'Major Cities and Their Roles', 'content' => 'Addis Ababa, Dire Dawa, Mekelle, Adama, and Hawassa as economic, political, and cultural centers.'],
                            ['name' => 'Causes of Urbanization', 'content' => 'Rural push factors (poverty, land scarcity) and urban pull factors (employment, services, modernization).'],
                            ['name' => 'Challenges of Urbanization', 'content' => 'Housing shortages, unemployment, traffic congestion, inadequate sanitation, and urban poverty.'],
                            ['name' => 'Urban Planning and Management', 'content' => 'Government strategies for sustainable urban development, land use planning, and infrastructure expansion.'],
                        ],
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
                        'subtopics' => [
                            ['name' => 'Pre-1991 Economic History', 'content' => 'The feudal economy, subsistence agriculture, and limited industrialization before the Derg regime.'],
                            ['name' => 'Derg Era Economy (1974-1991)', 'content' => 'Nationalization, command economy, civil war impacts, and famine-related economic crises.'],
                            ['name' => 'Post-1991 Economic Transformation', 'content' => 'Economic liberalization, market-oriented reforms, and sustained high GDP growth rates.'],
                            ['name' => 'Ethiopia\'s Vision 2025 and Beyond', 'content' => 'National development goals, middle-income country aspirations, and strategic economic directions.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Major Features of the Ethiopian Economy',
                        'description' => 'Agriculture-dominated economy, emerging sectors, GDP composition, and trade patterns.',
                        'subtopics' => [
                            ['name' => 'Agriculture as the Backbone', 'content' => 'The dominance of agriculture in GDP, employment, exports, and rural livelihoods.'],
                            ['name' => 'GDP Composition', 'content' => 'The sectoral breakdown of GDP: agriculture, industry, and services, and their changing proportions.'],
                            ['name' => 'Emerging Sectors', 'content' => 'Growth of manufacturing, construction, tourism, and ICT sectors in the Ethiopian economy.'],
                            ['name' => 'Trade and Export Earnings', 'content' => 'Major exports (coffee, sesame, flowers, livestock) and the chronic trade deficit.'],
                            ['name' => 'Foreign Direct Investment', 'content' => 'Trends in FDI, industrial parks, and the role of international investment in economic development.'],
                        ],
                    ],
                    [
                        'name' => '5.3 Present Features of Ethiopian Socio-economic Development',
                        'description' => 'Current state of infrastructure, education, health, and economic indicators.',
                        'subtopics' => [
                            ['name' => 'Infrastructure Development', 'content' => 'Roads, railways (Addis Ababa-Djibouti), energy (Grand Ethiopian Renaissance Dam), and telecommunications expansion.'],
                            ['name' => 'Education Sector Progress', 'content' => 'Expanding access to primary, secondary, and tertiary education and remaining quality challenges.'],
                            ['name' => 'Health Sector Improvements', 'content' => 'Reductions in child mortality, expansion of health extension programs, and healthcare infrastructure.'],
                            ['name' => 'Poverty Reduction Efforts', 'content' => 'Declining poverty rates, safety net programs, and ongoing challenges of inequality.'],
                        ],
                    ],
                    [
                        'name' => '5.4 Challenges and Prospects of Socio-economic Development for Ethiopia',
                        'description' => 'Obstacles to development and future opportunities for sustainable growth.',
                        'subtopics' => [
                            ['name' => 'Major Development Challenges', 'content' => 'Population pressure, unemployment, climate change, conflict, foreign debt, and governance issues.'],
                            ['name' => 'Human Capital Limitations', 'content' => 'Skills gaps, brain drain, and the need for quality education and vocational training.'],
                            ['name' => 'Prospects for Economic Growth', 'content' => 'Demographic dividend, agricultural modernization, industrialization, and renewable energy potential.'],
                            ['name' => 'Role of Good Governance', 'content' => 'Transparency, accountability, anti-corruption measures, and political stability in driving development.'],
                        ],
                    ],
                    [
                        'name' => '5.5 Economic Relation',
                        'description' => 'Ethiopia\'s trade relationships, foreign investment, and economic partnerships.',
                        'subtopics' => [
                            ['name' => 'Bilateral Trade Agreements', 'content' => 'Ethiopia\'s trade partnerships with China, USA, EU, Turkey, India, and neighboring countries.'],
                            ['name' => 'Regional Economic Integration', 'content' => 'Ethiopia\'s role in IGAD, COMESA, the African Continental Free Trade Area (AfCFTA), and regional cooperation.'],
                            ['name' => 'Foreign Aid and Development Assistance', 'content' => 'The role of bilateral and multilateral aid in financing Ethiopia\'s development projects.'],
                            ['name' => 'Ethiopia and the Global Economy', 'content' => 'WTO accession efforts, balance of payments challenges, and integration into global value chains.'],
                        ],
                    ],
                    [
                        'name' => '5.6 PASDEP (Plan for Accelerated and Sustained Development to End Poverty)',
                        'description' => 'Overview, goals, strategies, and outcomes of Ethiopia\'s PASDEP development plan.',
                        'subtopics' => [
                            ['name' => 'Overview of PASDEP', 'content' => 'The 2005-2010 five-year plan as Ethiopia\'s first Poverty Reduction Strategy Paper (PRSP).'],
                            ['name' => 'Goals and Objectives', 'content' => 'Key targets: GDP growth, poverty reduction, food security, and improved human development indicators.'],
                            ['name' => 'Strategic Pillars', 'content' => 'Agricultural Development, Rural Roads and Market Access, and Governance and Capacity Building.'],
                            ['name' => 'Achievements and Outcomes', 'content' => 'GDP growth rates, poverty reduction progress, and improvements in health and education indicators during PASDEP.'],
                            ['name' => 'Limitations and Lessons Learned', 'content' => 'Shortcomings in implementation, regional disparities, and lessons for subsequent plans (GTP I & II, Ten-Year Development Plan).'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
