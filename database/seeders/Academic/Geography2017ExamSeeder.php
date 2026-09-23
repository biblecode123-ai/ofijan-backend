<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Geography2017ExamSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2017 Geography Exam questions...');
            
            // Find or create grade 12 social exam category
            $category = ExamCategory::where('name', 'Grade 12-social')->first();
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
            
            // Find or create 2017 Geography exam
            $exam = Exam::where('exam_title', '2017 Geography Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2017 Geography Examination',
                    'category_id' => $category->id,
                    'total_time' => 120,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            // Seed questions
            $questions = $this->getQuestions();
            
            DB::beginTransaction();
            try {
                foreach ($questions as $index => $questionData) {
                    $question = Question::create([
                                                'created_by' => 1,
                        'question_text' => $questionData['question_text'],
                        'question_type' => 'multiple_choice',
                        'topic_id' => $geographyTopic->id,
                        'points' => 1,
                        'approved' => true,
                        'order_number' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    // Create options
                    foreach ($questionData['options'] as $optionIndex => $optionText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => $optionIndex === $questionData['correct_answer'],
                        ]);
                    }

                        DB::table('exam_questions')->insert([
                            'question_id' => $question->id,
                            'exam_id' => $exam->id,
                            'order_number' => $index + 1,
                            'points' => 1,
                        ]);
                }
                
                DB::commit();
                $this->command->info("Successfully seeded " . count($questions) . " 2017 Geography Exam questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2017 Geography Exam: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'What progress has been achieved by Ethiopia in relation to sustainable development goals?',
                'options' => [
                    'Provision of quality education for the needy',
                    'Eradication of poverty once and for all',
                    'Reduction of inequalities among community members',
                    'Implementation of the Paris Climate Change Agreement'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following is a non-renewable natural resource?',
                'options' => [
                    'Soil',
                    'Minerals',
                    'Air',
                    'Water'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What type of scarcity is associated with a conflict arising between people due to unequal access to gold mine?',
                'options' => [
                    'Population growth-induced scarcity',
                    'Demand-induced scarcity',
                    'Structural-induced scarcity',
                    'Supply-induced scarcity'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'If you are a member of an Environmental Protection Club in your locality, how would you ensure good governance of natural resources?',
                'options' => [
                    'By taking part in collaborative management practices',
                    'By minimizing the level of community participation',
                    'By guaranteeing the dominance of influential minority groups',
                    'By prohibiting the practice of environmental impact assessments'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Why are indigenous conflict resolution practices effective in reducing the acts of revenge, and bringing peace in the society? This is because',
                'options' => [
                    'the mediators enforce disputants to adhere to the formal laws.',
                    '[Missing Option]',
                    'they prioritize punishments over dialogues and negotiations.',
                    'the disagreements are resolved with compensation and reconciliation.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What is the central argument of radical theories on population growth and economic development?',
                'options' => [
                    'Population growth has a neutral role in economic development.',
                    'Population growth retards economic development.',
                    'Population growth is a key to attaining balanced economy development.',
                    'Population growth should be discouraged for better economic development.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the success story of most developing countries that adopted anti-natalist population policy?',
                'options' => [
                    'Restricting the provision of family planning services',
                    'Lowering the rate of fertility and population growth',
                    'Providing incentives for females who give birth',
                    'Attracting immigrants from all over the world'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What does the concept of poverty imply?',
                'options' => [
                    'Deficiency in basic human needs',
                    'Shortage of natural resources',
                    'The incapability of using technologies',
                    'The ability to lead a descent life'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following explains the link between conflict and poverty?',
                'options' => [
                    'Poverty prevents conflict to thrive.',
                    'Conflict can reduce the risk of poverty.',
                    'Poverty and conflict have a one way link.',
                    'Conflict and poverty are inseparable.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'How does trade imbalance negatively affect the economy of nations?',
                'options' => [
                    'By increasing consumption of domestic products',
                    'By enhancing reliance on export of goods and services',
                    'By encouraging job outsourcing to foreign countries',
                    'By attracting labor migration to these countries'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Where in Africa does the highest income inequality prevail?',
                'options' => [
                    'Mauritania',
                    'South Africa',
                    '[Missing Option]',
                    'Mali'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the type of corruption that involves the diversion of community funds from their intended use to individuals\' pockets?',
                'options' => [
                    'Kick-backs',
                    'Bribery',
                    'Theft of public assets',
                    'Nepotism'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the major cause for the prevalence of frequent weather changes in the Temperate Zone?',
                'options' => [
                    'The absence of dry landmass in the region',
                    'The prevalence of overhead sun throughout the year',
                    'The convergence of tropical and polar air masses',
                    'The existence of equal length of day and night'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following is the characteristic of Coniferous Forest Region?',
                'options' => [
                    'It is found only in the northern hemisphere.',
                    'It experiences invariable temperature conditions.',
                    'It has fertile soil that supports rain-fed agriculture.',
                    'It is dominated by varied vegetation types.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the distinctive feature of the Frigid Zone?',
                'options' => [
                    'Its temperature is above freezing point throughout the year.',
                    'It is only found in the southern hemisphere.',
                    'Its inhabitants use simple technology to adapt the harsh conditions.',
                    'Its common vegetation includes olive and small short trees.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What differentiates the Polar Ice Cap region from Tundra? The Polar Ice Cap',
                'options' => [
                    'has relatively longer summer season.',
                    'has extremely cold temperature.',
                    'has scattered permanent settlement.',
                    'receives higher amount of rainfall.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which component of an ecosystem changes plant and animal remains into soil?',
                'options' => [
                    'Omnivores',
                    'Herbivores',
                    'Producers',
                    'Decomposers'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What is the impact of development in transport and communication technology on the location of economic activities?',
                'options' => [
                    'It has enabled consumers to access perishable goods easily.',
                    'It has caused location of industries to be raw material-oriented.',
                    'It has eliminated import and export trade from global market.',
                    'It has led to an increase in labor cost in production.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Why did the global human population keep growing at high rates starting from the 15th century?',
                'options' => [
                    'Growing interest in pro-natalist population policy',
                    'The genetic change in human reproduction system',
                    'The advancements in medical science and economy',
                    'The need for more work force in agricultural activities'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the major cause of mass wasting in an area?',
                'options' => [
                    'Angle of the sun',
                    'Gravity of the earth',
                    'Rotation of the earth',
                    'Dry climatic condition'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the effect of folding on the earth\'s surface?',
                'options' => [
                    'It is a cause for the existence of the Ethiopian highlands.',
                    'It results in the creation of the rift valley.',
                    'It is a cause for the origin of the Afar borst mountain',
                    'It is responsible for the formation of the Cape Ranges.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following countries lies in the Pacific Ring of Fire?',
                'options' => [
                    'Australia',
                    'Japan',
                    'Sweden',
                    'Botswana'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What does climate change refer to?',
                'options' => [
                    'It is a long time persistent variability in the properties of climate.',
                    'It is a short term change in character of elements of climate.',
                    'It is the difference in climatic conditions of two areas.',
                    'It is a seasonal fluctuation in the elements of climate.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What was the cause for the emphasis of geography on the study of relationship between humans and the environment during the 18th century?',
                'options' => [
                    '[Missing Option]',
                    'The development of advanced quantitative techniques',
                    'The growing need for qualitative description of the earth\'s surface',
                    'Consideration of the association between geography and philosophy'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which branch of physical geography is concerned with the study of distribution of landforms and forces that change them?',
                'options' => [
                    'Oceanography',
                    'Climatology',
                    'Geomorphology',
                    'Biogeography'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What makes the subject of geography a science?',
                'options' => [
                    'The systematic investigation and mapping of phenomenon on earth',
                    'The emphasis on speculative philosophical idea',
                    'The subjective analysis of man and environment relationship',
                    'The concern with religious and traditional practices'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Among the following landforms, which one is formed when magma solidifies in a vertical or near vertical crack?',
                'options' => [
                    'Laccolith',
                    'Dike',
                    'Batholith',
                    'Sill'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'How do reverse faults occur? They occur due to the action of',
                'options' => [
                    'shearing forces.',
                    'tensional forces.',
                    'coriolis forces.',
                    'compressional forces.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which geologic process mainly involves the breaking of rocks into pieces and formation of new substances?',
                'options' => [
                    'Deposition',
                    'Weathering',
                    'Sedimentation',
                    'Orogenesis'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Why is climate change becoming a pressing environmental issue of the current time? It is because',
                'options' => [
                    'its causes are mainly attributed to natural factors and process.',
                    'its impact is confined to developed nations of the world.',
                    'its effect is easily reversed and controlled with little effort',
                    'it severely threatens the human and natural system of the world.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following is the effect of desertification?',
                'options' => [
                    'It enhances the vulnerability of the land to climate change.',
                    'It raises the agricultural productive capacity of the land.',
                    'It allows the rapid regeneration of soil resource.',
                    'It increases the quality of water in downstream areas.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What type of drought occurs when a soil moisture deficit happens consistently?',
                'options' => [
                    'Hydrological drought',
                    'Agricultural drought',
                    'Intermittent drought',
                    'Meteorological drought'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What differentiates the qualitative research approach from the quantitative one? A qualitative research approach',
                'options' => [
                    'applies statistical method of data analysis.',
                    'utilizes measures that produce discrete data.',
                    'employs designs and graphs for data presentation.',
                    'uses extensive descriptive data for analysis.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What makes ocean water flow from the equator towards the pole?',
                'options' => [
                    'Low wind speed',
                    'High pressure',
                    'Low precipitation',
                    'High temperature'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Why do we use the method of regional study?',
                'options' => [
                    'To describe each element of the earth in detail',
                    'To study all aspects of the earth at a time',
                    'To examine the natural resources of the entire earth',
                    'To investigate different geographical environments'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following is among the characteristic of the Equatorial Rain Forest Region?',
                'options' => [
                    'It has low annual range of temperature.',
                    'It forms a continuous belt around the world.',
                    'It is mainly inhabited by people who use modern technologies',
                    'Its rainfall amount shows significant variation across months.'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Where are most of the lowlands of Ethiopia found? They are found in the',
                'options' => [
                    'central parts of the country.',
                    'southwestern parts of the country.',
                    'northern parts of the country.',
                    'peripheral parts of the country.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'How is a lagoon formed by the action of sea waves? It is formed when',
                'options' => [
                    'a sand hill is formed with a crescent moon shape.',
                    'a narrow ridge of sand is projected into sea and attached to land.',
                    'an area of saltwater is separated from the sea by loose sandbanks.',
                    'a strip of land along the sea coast is covered with sediments.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following is the feature of the Mesosphere?',
                'options' => [
                    'It has constant temperature than the other layers.',
                    'It experiences frequent meteorites burn and disintegration.',
                    'It has the lowest air density among layers of the atmosphere.',
                    'It contains higher concentration of ozone gases.'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the major cause of frontal rainfall in high latitude areas?',
                'options' => [
                    'Convergence of warm and cold air masses',
                    'Presence of large number of elevated landmasses',
                    'Concentration of dense forest coverage in the area',
                    'Existence of high temperature throughout the year'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the characteristic of the cumulonimbus cloud type?',
                'options' => [
                    'It is the major type of low clouds.',
                    'It is thin and appears in sheets in sky.',
                    'It is free from strong winds and tornados.',
                    'It is associated with lightning and heavy rain'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'A hypothetical town is located along the beach where its temperature is modified by the local wind. Which type of wind does this town commonly experience during the daytime?',
                'options' => [
                    'Valley breeze',
                    'Sea breeze',
                    'Land breeze',
                    'Mountain breeze'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Why do many parts of Ethiopia experience a cooler temperature despite the country\'s location in the tropics? This is due to',
                'options' => [
                    'the effect of cool ocean currents.',
                    'the larger land area of the country.',
                    'larger forest coverage of the country.',
                    'higher elevated landmass of the country.'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'In which one of the following continents were the least COVID-19 cases reported in 2021?',
                'options' => [
                    'South America',
                    'North America',
                    'Europe',
                    'Africa'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'How can the problems of environmental sustainability be reduced?',
                'options' => [
                    'By minimizing the emission of greenhouse gasses',
                    'By promoting intensive application of agricultural inputs',
                    'By reducing people\'s per-capita food consumption',
                    'By abstaining from using non-renewable energy sources'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following is the characteristic of environmental education?',
                'options' => [
                    'It is a short term training on environmental issues.',
                    'It is limited to the natural aspect of an environment.',
                    'It aims at encouraging maximum resource utilization.',
                    'It is an interdisciplinary education for human being'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which type of environmental movement recommends promotion of property rights as a tool for conserving the environment?',
                'options' => [
                    'Preservation environmentalism',
                    'Free market environmentalism',
                    'Dark greens environmentalism',
                    'Popular environmentalism'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the common environment-friendly indigenous knowledge practice in wet highland landscape of Western Ethiopia?',
                'options' => [
                    'Construction of stone terraces along the hills',
                    'Refraining from using natural resources',
                    'Preservation of medicinal plants and animals',
                    'Consideration of land as a sacred resource'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following differentiates climate change mitigation strategies from adaptation? Mitigation strategies',
                'options' => [
                    'consider climate change as an opportunity rather than a challenge.',
                    'involve traditional soil conservation mechanisms.',
                    'strive to reduce the use of fossil fuels.',
                    'can be reactive or autonomous.'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Of the following, which one indicates the strength of the Kyoto Protocol (2005)?',
                'options' => [
                    'It introduced compulsory targets in reducing emission of greenhouse gases.',
                    'It established financial support for developing nations to address climate change.',
                    'It involved all nations in the reduction of emission of greenhouse gases.',
                    'It forced developing countries to become carbon neutral in their activities.'
                ],
                'correct_answer' => 0
            ]
        ];
    }
}
