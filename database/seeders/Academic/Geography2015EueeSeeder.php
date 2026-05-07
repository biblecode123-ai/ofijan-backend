<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Geography2015EueeSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2015 Geography EUEE questions...');
            
            // Find or create grade 12 social exam category
            $category = ExamCategory::where('name', 'grade 12 social')->first();
            if (!$category) {
                $category = ExamCategory::create([
                    'name' => 'grade 12 social',
                    'slug' => 'grade-12-social',
                    'description' => 'Grade 12 Social Studies Examinations',
                    'time_limit_minutes' => null,
                    'has_countdown' => '0',
                    'countdown_type' => null,
                    'is_real_exam' => '0',
                    'encrypted_name' => null,
                    'encrypted_description' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]);
            }
            
            // Find or create Geography topic
            $geographyTopic = Topic::where('topic_name', 'Geography')->first();
            if (!$geographyTopic) {
                $geographyTopic = Topic::create([
                    'topic_name' => 'Geography',
                ]);
            }
            
            // Find or create 2015 Geography EUEE exam
            $exam = Exam::where('exam_title', '2015 Geography EUEE Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2015 Geography EUEE Examination',
                    'exam_category_id' => $category->id,
                    'topic_id' => $geographyTopic->id,
                    'exam_year' => '2015',
                    'exam_type' => 'EUEE',
                    'difficulty_level' => 'medium',
                    'time_limit_minutes' => 120,
                    'total_marks' => 100,
                    'passing_marks' => 50,
                    'is_active' => '1',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]);
            }
            
            // Get questions
            $questions = $this->getQuestions();
            
            foreach ($questions as $index => $questionData) {
                $question = Question::create([
                    'exam_id' => $exam->id,
                    'question_text' => $questionData['question'],
                    'question_type' => 'multiple_choice',
                    'difficulty_level' => 'medium',
                    'marks' => 2,
                    'order_number' => $index + 1,
                    'explanation' => $questionData['explanation'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Create question options
                foreach ($questionData['options'] as $optionIndex => $optionText) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'is_correct' => $optionIndex == $questionData['correct_answer'],
                        'order_number' => $optionIndex + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            
            $this->command->info('2015 Geography EUEE questions seeded successfully!');
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2015 Geography EUEE questions: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question' => 'Which of the following is the southern limit of the Western lowlands?',
                'options' => [
                    'Baro-Akobo lowlands',
                    'Abay-Dinder lowlands',
                    'Omo-Ghibe lowlands',
                    'Tekezze-Angereb lowlands'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Physiographic Divisions of Ethiopia',
                'explanation' => 'The Western Lowlands of Ethiopia stretch from the Humera area in the north down to the Baro-Akobo area. The Baro-Akobo lowlands represent the southernmost part of this specific physiographic sub-region.'
            ],
            [
                'question' => 'Which one describes the general characteristics of Ethiopian rivers?',
                'options' => [
                    'They are very suitable for water transportation.',
                    'Most rivers originate from lowland areas.',
                    'They are perennial with steady volume of water.',
                    'They serve as domestic and international boundaries.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Drainage Systems of Ethiopia',
                'explanation' => 'Most Ethiopian rivers are difficult for transport due to rapids and seasonal flow (ruling out A and C) and start in the highlands (ruling out B). However, they frequently serve as natural boundaries between regions or countries (e.g., the Abbay, Wabi-Shebelle, and Baro).'
            ],
            [
                'question' => 'What characterizes the inland drainage system of Ethiopia?',
                'options' => [
                    'It drains most parts of the northwestern Ethiopia.',
                    'It includes the river basins of the Omo-Ghibe.',
                    'Its rivers join the Red sea during the summer season.',
                    'It is the largest in terms of the discharge of water.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Drainage Systems of Ethiopia',
                'explanation' => 'The Inland (Closed) drainage system consists of rivers that do not reach the sea. This includes the Omo-Ghibe (which flows into Lake Turkana) and the Awash (which ends in the Danakil depression).'
            ],
            [
                'question' => 'Which one of the following explains the temporal variation of rainfall in Ethiopia?',
                'options' => [
                    'Spring is the rainy season in most parts of Ethiopia.',
                    'In Autumn, many places in Ethiopia receive the highest rainfall.',
                    'There is little seasonal variation in the amount of rain in Ethiopia.',
                    'The lowlands of Afar typically receive rain in summer.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Climate of Ethiopia',
                'explanation' => 'Rainfall in Ethiopia is highly seasonal. While the Afar region is very dry, what little rain it receives usually occurs during the summer (Kiremt) season when the ITCZ moves north.'
            ],
            [
                'question' => 'Which one is correct about the Ethiopian Woodland Savanna vegetation?',
                'options' => [
                    'It is very similar to European Alpine vegetation.',
                    'It is known for dense acacia trees.',
                    'It grows mainly along the river banks.',
                    'It is found both in the highlands and lowlands.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Natural Vegetation of Ethiopia',
                'explanation' => 'The Woodland Savanna is primarily found in the lowlands and is characterized by drought-resistant plants, most notably the various species of Acacia trees.'
            ],
            [
                'question' => 'If you were asked by a tourist who wanted to see Chelad bahir in Ethiopia, which specific national park would be your recommendation?',
                'options' => [
                    'The Bale Mountains',
                    'The Nechisar Park',
                    'The Semien Highlands',
                    'The Awash Park'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Tourism and Wildlife',
                'explanation' => 'Chew Bahir (Chelad Bahir) is located in the southern Rift Valley near the border of the Southern Nations, Nationalities, and Peoples\' Region and Oromia. Nechisar National Park is the closest major park to this general geographic area.'
            ],
            [
                'question' => 'If you are asked to propose a strategy for conservation of wildlife where hunting is strictly forbidden, what would be your suggestion as conservation area?',
                'options' => [
                    'National parks',
                    'Sanctuaries',
                    'Game reserves',
                    'Zoological gardens'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Resource Conservation',
                'explanation' => 'While National Parks allow for some tourism, Sanctuaries are established for the absolute protection of specific endangered species where hunting and most human interference are strictly prohibited.'
            ],
            [
                'question' => 'Which measure of soil conservation should be widely used against soil erosion in arid and semi-arid areas of the Horn?',
                'options' => [
                    'Terracing',
                    'Intercropping',
                    'Check dams',
                    'Shelter belts'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Soil Conservation',
                'explanation' => 'In arid areas, wind is a major cause of erosion. Shelter belts (rows of trees or shrubs) act as windbreaks to protect the soil surface, whereas terracing is more specific to mountainous slopes.'
            ],
            [
                'question' => 'Which of the following igneous rock has clearly observed crystals and coarse grains?',
                'options' => [
                    'Obsidian',
                    'Granite',
                    'Marble',
                    'Basalt'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Geology (Rocks)',
                'explanation' => 'Granite is an intrusive (plutonic) igneous rock that cools slowly beneath the Earth\'s surface, allowing large, coarse crystals to form. Obsidian is volcanic glass (no crystals), and Basalt is fine-grained.'
            ],
            [
                'question' => 'One of the following is a poorly drained and aerated soil type. Which one is it?',
                'options' => [
                    'Loam soils',
                    'Silt soils',
                    'Clay soils',
                    'Sandy soils'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Soil Science',
                'explanation' => 'Clay soils have the smallest particle sizes and the least amount of pore space between them. This causes them to hold water too tightly (poor drainage) and prevents air from circulating (poor aeration).'
            ],
            [
                'question' => 'Which of the following is correct about natural causes of climate change?',
                'options' => [
                    'Continental drift changes the flow of ocean currents and winds.',
                    'Volcanic eruption leads to atmospheric heating.',
                    'Natural causes are becoming the major causes of climate change.',
                    'Ocean currents via releasing water vapor have a net cooling effect.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Climate Change',
                'explanation' => 'Over millions of years, the movement of continents (Continental Drift) alters the position of landmasses, which fundamentally changes how ocean currents and global wind belts distribute heat around the planet.'
            ],
            [
                'question' => 'How do you explain the spatio-temporal distribution of temperature in Ethiopia?',
                'options' => [
                    'Annual range of temperature is greater than the daily range.',
                    'Temperature decreases from the center to the peripheries.',
                    'Daily range of temperature is the highest during winter season.',
                    'Highlands exhibit the highest annual range of temperature.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Temperature in Ethiopia',
                'explanation' => 'In Ethiopia, the daily (diurnal) range of temperature is much larger than the annual range. During the winter (Bega) season, the lack of cloud cover allows for intense heating by day and rapid cooling by night, leading to a high daily range.'
            ],
            [
                'question' => 'Which climatic zone of Ethiopia experiences hot temperature, small cloud cover and very windy conditions throughout the year?',
                'options' => [
                    'Woina Dega',
                    'Bereha',
                    'Dega',
                    'Wurch'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Traditional Agro-climatic Zones',
                'explanation' => 'Bereha is the traditional name for the desert/arid zone (found below 500 meters). It is characterized by extreme heat, low humidity, clear skies (little cloud cover), and high evaporation rates often accelerated by wind.'
            ],
            [
                'question' => 'Why are some regions of the world more sparsely populated than others? This is because of the',
                'options' => [
                    'availability of fertile soil.',
                    'presence of a favorable climate.',
                    'practice of farm economic activity.',
                    'existence of rugged topography.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Population Distribution',
                'explanation' => 'Rugged topography (mountains, steep slopes, high elevations) makes settlement, agriculture, and transportation difficult, leading to lower population densities compared to flat, fertile areas.'
            ],
            [
                'question' => 'How do we generalize the level of the world\'s urbanization across continents?',
                'options' => [
                    'Africa has the highest level of urbanization.',
                    'Asia has a higher level of urbanization than Latin America.',
                    'North America is the most urbanized continent.',
                    'There is a high level of urbanization in the developing world.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Global Urbanization',
                'explanation' => 'North America has the highest percentage of its population living in urban areas (over 80%). While Africa and Asia have the fastest rates of urbanization, their overall levels are lower than North America and Europe.'
            ],
            [
                'question' => 'How do we describe rural and urban settlements?',
                'options' => [
                    'Rural settlements have defined shapes.',
                    'Rural areas are known by dense population.',
                    'Urban settlements have planned streets.',
                    'Urban areas have a low division of labor.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Settlement Geography',
                'explanation' => 'A defining characteristic of urban settlements is modern planning, which includes designated street patterns, zoning for different activities, and high division of labor (specialized jobs).'
            ],
            [
                'question' => 'Why was hilltops mainly preferred for the establishment of old urban centers of Ethiopia? This was due to their',
                'options' => [
                    'water resources.',
                    'defensive locations.',
                    'fertile alluvial soil.',
                    'natural beauty.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Historical Geography of Ethiopia',
                'explanation' => 'Historically, Ethiopian settlements (like the many capitals before Addis Ababa) were built on hilltops primarily for defense. High ground provided a strategic vantage point to spot and repel potential invaders.'
            ],
            [
                'question' => 'What is the size of Africa compared to the sizes of other continents?',
                'options' => [
                    'It is the largest continent next to the Asian continent.',
                    'It constitutes half of the total land surface of the earth.',
                    'It nearly doubles the total size of North America.',
                    'It is four times larger than the size of Antarctica.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Regional Geography of Africa',
                'explanation' => 'Africa is the second-largest continent in the world, covering about 30.3 million km². It is smaller than Asia but larger than North America, South America, Antarctica, Europe, and Australia.'
            ],
            [
                'question' => 'How do the relative compact shape and unbroken coastline of Africa impact its development?',
                'options' => [
                    'Its compact shape discourages intra-continental movements.',
                    'Its unbroken coastline makes the continent rich in natural harbors.',
                    'Its unbroken coastline encourages external communications.',
                    'Its compact shape relatively eases administration and defense.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Map and Shape of Africa',
                'explanation' => 'Africa\'s "compact" shape (the distance from the center to the edges is relatively equal) makes it theoretically easier to manage and defend. Conversely, its "unbroken" (straight) coastline is actually a disadvantage because it results in very few natural harbors for shipping.'
            ],
            [
                'question' => 'Which of the following distinguishes the regions of Africa?',
                'options' => [
                    'Eastern Africa is the smallest in terms of area.',
                    'Western Africa has the highest urban population.',
                    'Central Africa is the most sparsely populated.',
                    'Northern Africa has the highest number of countries.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Regional Geography of Africa',
                'explanation' => 'Central Africa is dominated by the Congo Basin\'s dense tropical rainforests. Due to the thick vegetation and difficult climate, it has the lowest population density (most sparsely populated) compared to other regions like Western or Eastern Africa.'
            ],
            [
                'question' => 'Which region of Africa lies both in the northern and southern hemispheres?',
                'options' => [
                    'Northern Africa',
                    'Southern Africa',
                    'Western Africa',
                    'Eastern Africa'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Africa\'s Location',
                'explanation' => 'The Equator (0° latitude) passes through several East African countries, including Uganda, Kenya, and Somalia. Therefore, Eastern Africa is the region that spans across both the Northern and Southern Hemispheres.'
            ],
            [
                'question' => 'Among the following geological events, which one happened during the Cenozoic Era?',
                'options' => [
                    'Formation of Laurasia and Gondwanaland',
                    'Formation of plateau and volcanic mountains',
                    'The slow sinking and rising of landmass',
                    'Transgression and regression of the sea'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Geology of Africa/Ethiopia',
                'explanation' => 'The Cenozoic Era is known for intense tectonic activity. In Africa, this included the uplifting of the Ethiopian plateau and massive volcanic eruptions that created the highlands and the Great Rift Valley system.'
            ],
            [
                'question' => 'Which of the following is correct about the African plateaus?',
                'options' => [
                    'Plateaus account for more than half of the landscape of the continent.',
                    'The Bihé plateau is an example of low plateaus.',
                    'Eastern Africa is largely areas of low plateaus.',
                    'High plateaus are abundantly found in Northern and Western Africa.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'African Landforms',
                'explanation' => 'Africa is often described as the "Plateau Continent" because high-elevation tablelands and plateaus cover the vast majority (well over 50%) of its total land area.'
            ],
            [
                'question' => 'Which wind type is dominantly affecting the tropical climate of Africa?',
                'options' => [
                    'Polar easterlies',
                    'Guinea Monsoon',
                    'Westerly winds',
                    'Trade winds'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Climate of Africa',
                'explanation' => 'The Trade Winds (Northeast and Southeast) converge near the Equator. These winds are the primary atmospheric circulation systems that determine the rainfall and temperature patterns across tropical Africa.'
            ],
            [
                'question' => 'How do you describe the seasonal temperature condition of Africa?',
                'options' => [
                    'Months from March to May exhibit low temperature in the most parts of the northern Africa.',
                    'The Sahara Desert experiences a relatively high temperature between June to August.',
                    'Southern Africa experiences low temperature from December to February.',
                    'When the sun is overhead at the Tropic of Capricorn, northern parts of Africa experience the highest temperature.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Seasonal Temperature',
                'explanation' => 'From June to August, the Northern Hemisphere is tilted toward the sun (Northern Summer). During this time, the Sahara Desert experiences its peak temperatures. Conversely, December to February is winter in the North and summer in the South.'
            ],
            [
                'question' => 'One of the following is the main feature of warm temperate continental climatic region of Africa. Which one is it?',
                'options' => [
                    'Its main source of rainfall is from the Atlantic Ocean.',
                    'It is mostly found in the northern parts of Africa.',
                    'It occupies the largest climatic region of Africa.',
                    'It has a high rainfall and low air temperature.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Climatic Regions of Africa',
                'explanation' => 'The warm temperate continental climate (often found in Southeast Africa/The Veld) receives most of its moisture from the maritime air masses originating over the ocean (Atlantic/Indian influence).'
            ]
        ];
    }
}
