<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Geography2016ECSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2016 E.C. Geography EUEE questions...');
            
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
            
            // Find or create 2016 E.C. Geography exam
            $exam = Exam::where('exam_title', '2016 E.C. Geography EUEE Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2016 E.C. Geography EUEE Examination',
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
                $this->command->info("Successfully seeded " . count($questions) . " 2016 E.C. Geography EUEE questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2016 E.C. Geography EUEE: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'Which soil types of Africa have high humus content?',
                'options' => [
                    'Ferrasols',
                    'Lixisols',
                    'Luvisols',
                    'Nitosols'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which statement explains the size of the African population?',
                'options' => [
                    'It is more populous than North America',
                    'It is the third populous continent',
                    'It has two-thirds of the world\'s population',
                    'It has half of the population of Oceania'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one describes a population characteristic of southern African as compared to other regions?',
                'options' => [
                    'Lowest life expectancy',
                    'Highest natural increase',
                    'Lowest immigration rate',
                    'Highest crude death rate'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following describes the sex structure of the African population?',
                'options' => [
                    'In the Sub-Saharan Africa, the sex ratio is below the world\'s mean',
                    'In Uganda, there is a balanced number of males and females',
                    'In the Sub-Saharan Africa, there are more males than females',
                    'In Guinea, the number of female births exceeds that of male births'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following is the main disadvantage of migration in the receiving country?',
                'options' => [
                    'Cultural integration',
                    'Reduced labor shortage',
                    'Ethnic tension',
                    'Racial interaction'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which statement describes the concept of economic development?',
                'options' => [
                    'Increase in the amount of total agricultural production',
                    'Improvement in the living condition of the people',
                    'Increase in the total amount of manufactured goods',
                    'Progress in the process of industrial domestic product'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following is a good opportunity for the development of the African continent? The availability of:',
                'options' => [
                    'Skilled labor force',
                    'Political stability',
                    'Foreign aid and loan',
                    'Abundant natural resources'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one shows the agricultural production of Africa?',
                'options' => [
                    'Africa is rich in tropical crops demanded in world markets',
                    'The continent produces huge amounts of temperate zone crops',
                    'It is dominated by the production of commercial crops',
                    'It is mainly carried out through irrigation systems'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the effect of latitude on ecosystem diversity? Ecosystem diversity:',
                'options' => [
                    'Increases as we go from the equator to the poles',
                    'Decreases from the poles towards the equator',
                    'Remains similar wherever we go mainly due to the effect of altitude',
                    'Decreases gradually when we travel from the equator to Tundra'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which statement refers to the trends of population growth of the world?',
                'options' => [
                    'The total number of human population was about 4 billion at the beginning of the 1900s',
                    'Population growth was quite low before 5000 BC mainly because of war and use of contraceptives',
                    'Rapid population growth was recorded for the first time when humans started to domesticate animals',
                    'Population growth has been constantly increasing since 5000 BC because of economic diversification'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which physical factor positively influences the distribution of human population?',
                'options' => [
                    'Expansion of industrial development',
                    'Optimum temperature and rainfall',
                    'High natural increase of human population',
                    'High relief with very high humidity'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following describes the level of urbanization in the world?',
                'options' => [
                    'Africa has higher urban population than other developing regions',
                    'Developing regions have higher urban population than the world\'s average',
                    'Japan has the highest percentage of urban population',
                    'Europe has the second highest percentage of urban population'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Among the following zones of Ethiopia, which one is densely populated?',
                'options' => [
                    'East Hararge',
                    'Gedeo',
                    'Assosa',
                    'Agnewak'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What will happen by 2030 if the current population growth rate of Ethiopia continues in the same trend?',
                'options' => [
                    'The size of the population will be quadrupled',
                    'The population density will remain the same',
                    'The population will be evenly distributed across the country',
                    'The population will exert pressure on the available infrastructure'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which economic system is criticized for allowing some groups to accumulate huge wealth and play a decisive role in the economy?',
                'options' => [
                    'Command',
                    'Free market',
                    'Mixed',
                    'Traditional'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the main task of the World Trade Organization (WTO)?',
                'options' => [
                    'It enforces regulations related to free trade agreements',
                    'It provides a framework on how to produce exportable items',
                    'It practically protects professional workers\' rights',
                    'It directly puts sanctions in a sovereign country when it violates laws'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the method of extracting metallic minerals from soil called?',
                'options' => [
                    'Quarrying',
                    'Placer mining',
                    'Strip mining',
                    'Surface mining'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the major cause of Africa being unable to exploit its potential resources?',
                'options' => [
                    'Inappropriate allocation of resources',
                    'Unfavorable climate',
                    'Inadequate revenue from resources',
                    'Political instability'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which continent is included in the Eurasian plate?',
                'options' => [
                    'North Africa',
                    'Australia',
                    'Part of Asia',
                    'Part of South America'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which landmass is formed through the convergence of two oceanic plates?',
                'options' => [
                    'The Mariana volcanic feature',
                    'The Himalayas mountain',
                    'The East African rift valley',
                    'The San Andreas Fault'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the principal agent for the chemical weathering of rocks?',
                'options' => [
                    'Glacier',
                    'Rain water',
                    'Thermal expansion',
                    'Cold temperature'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following country is found in the \'ring of fire\' zone?',
                'options' => [
                    'Norway',
                    'Brazil',
                    'United Kingdom',
                    'Peru'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which statement shows the trend of world climate change?',
                'options' => [
                    'Temperature has declined in temperate regions since the 1970s',
                    'Precipitation has increased all over the globe since the 1980s',
                    'The average global temperature has increased over the past century',
                    'The global climate fluctuates at the same rate'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one is the effect of climate change in the tropical parts of the world?',
                'options' => [
                    'Predictable rainfall',
                    'Crop yield',
                    'Snow covers',
                    'Frequency of drought'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What are non-renewable resources? They are:',
                'options' => [
                    'Replaceable resources if human beings utilize them properly',
                    'Resources that replenish themselves quickly',
                    'Resources evenly distributed across the earth\'s surface',
                    'Rare resources that will end at some time in the future'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following relates to the economic policies of Ethiopia?',
                'options' => [
                    'Encouraging over-exploitation of fossil fuels',
                    'Promoting regional administration in economic management',
                    'Focusing on shifting urban labor force to rural-based economy',
                    'Emphasizing on an economic system fully controlled by the state'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'In which geological Era is the rift valley of Ethiopia formed?',
                'options' => [
                    'The Paleozoic Era',
                    'The Mesozoic Era',
                    'The Cenozoic Era',
                    'The Precambrian Era'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which part of the earth\'s physical environment is referred to as the \'life zone\'?',
                'options' => [
                    'The atmosphere',
                    'The biosphere',
                    'The lithosphere',
                    'The hydrosphere'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following is the basic characteristic of metamorphic rock?',
                'options' => [
                    'It is produced from igneous rock through pressure',
                    'It is mostly created when lava freezes',
                    'It is composed of newly-deposited soil particles',
                    'It is produced from sedimentary rock through cooling'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which soil type is found in an area where evaporation is high?',
                'options' => [
                    'Nitosols',
                    'Solonchaks',
                    'Vertisols',
                    'Cambisols'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Where is the highest mean annual temperature recorded?',
                'options' => [
                    'The Dallol depression',
                    'The Baro lowlands',
                    'The Elkeri plains',
                    'The Ghibe lowlands'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which part of Ethiopia is in high drought probability zone?',
                'options' => [
                    'Gojjam',
                    'Wellega',
                    'Afar',
                    'Guji'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which physical element is the base to conduct a regional study?',
                'options' => [
                    'Religion',
                    'Culture',
                    'Climate',
                    'Language'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which statement describes the equatorial rainforest region?',
                'options' => [
                    'It forms a continuous belt around the world',
                    'It receives high amount of rainfall throughout the year',
                    'Its annual range of temperature exceeds the daily range',
                    'It is dominated by deciduous forests'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one explains about the lowlands of Ethiopia?',
                'options' => [
                    'They are found in between 1000-2000 m heights',
                    'Lowlands are situated at the center of the country',
                    'Tekeze occupies the floor of the rift valley',
                    'Kobar sink is the lowest place in the country'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What characterizes the physical environment of the Tundra Region?',
                'options' => [
                    'It is known for its low temperature and rainfall throughout the year',
                    'It is a densely populated region where Eskimos and Lapps are found',
                    'In area of low snow cover, all plants grow during the summer season',
                    'It is found both in the northern and southern hemispheres'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the effect of advancement in transport and communication on the location of economic activities?',
                'options' => [
                    'It encourages people to deliver their goods and services in person',
                    'It enables delivery and sale of perishable goods at a reasonable price',
                    'It enforces the establishment of industries where raw materials found',
                    'It shows how distance and time impact on the production of goods'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which area of the world is sparsely populated mainly due to physical factor?',
                'options' => [
                    'Central Africa',
                    'Peninsular Europe',
                    'East Asia',
                    'South Asia'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which type of economic activities involve top-level decision making?',
                'options' => [
                    'Primary activities',
                    'Quinary activities',
                    'Tertiary activities',
                    'Secondary activities'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which statement describes the concept of land use?',
                'options' => [
                    'Human activities related to land',
                    'Biophysical factors associated with land',
                    'The intensity of land in the rural areas',
                    'Natural factors affecting land form'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'When a new global pandemic occur, less developed countries can respond by:',
                'options' => [
                    'Letting their people resolve the crisis by themselves',
                    'Allocating a large proportion of their health care budget to the crisis',
                    'Establishing modernized health centers in a short period of time',
                    'Penalizing the people who are caught by the disease'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following is a challenge to environmental sustainability?',
                'options' => [
                    'Use of renewable energy',
                    'Slow growth of population',
                    'Environmental movements',
                    'Rapid urbanization'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which environmental movement focuses on preventing human-induced damage to the natural environment?',
                'options' => [
                    'Free market environmentalism',
                    'Preservation and conservation',
                    'Light Greens',
                    'Popular environmentalism'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one is a good practice to minimize the effects of drought?',
                'options' => [
                    'Water harvesting',
                    'Intercropping',
                    'Reducing overgrazing',
                    'Fallowing'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the importance of conducting research on an environmental problem?',
                'options' => [
                    'To document the types of problems',
                    'To create awareness about research',
                    'To address varied ecological settings',
                    'To investigate causes of the problem'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which sub-section of the quantitative research approaches are used to test a given geographical theory?',
                'options' => [
                    'Action research',
                    'Ethnographic research',
                    'Correlational analysis',
                    'Case study'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which sphere of the earth contains important minerals?',
                'options' => [
                    'Hydrosphere',
                    'Lithosphere',
                    'Biosphere',
                    'Atmosphere'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which type of extrusive land feature is formed by volcanism?',
                'options' => [
                    'Batholith',
                    'Sill',
                    'Dike',
                    'Caldera'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which statement describes the process of faulting?',
                'options' => [
                    'Reverse fault is normally associated with strong tensional forces',
                    'Compressional crack results in the formation of normal faulting',
                    'Normal faults develop under the predominant tensional forces',
                    'Faulting is a process which is mainly caused by human activities'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the type of land feature cut off from the sea by sand banks?',
                'options' => [
                    'Beach',
                    'Tombolo',
                    'Spit',
                    'Lagoon'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'How is conventional rainfall formed?',
                'options' => [
                    'When moist and less dense air is forced to rise upward',
                    'When dry air forced to rise above a mountain',
                    'When cold and warm air masses meet at the front',
                    'When warm and dry air descend a mountain'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What is the effect of Coriolis force on wind direction? It causes:',
                'options' => [
                    'Winds to bend to the left in the northern hemisphere',
                    'Winds to turn to the right in the southern hemisphere',
                    'Anti-cyclones to move clockwise direction in the southern hemisphere',
                    'Cyclones to move clockwise direction in the southern hemisphere'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following ocean current has a cooling effect on the southwestern part of Africa?',
                'options' => [
                    'The Mexican Gulf stream',
                    'The Benguela current',
                    'The Canary current',
                    'The Mozambique current'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which statement explains about the pressure belts of the world?',
                'options' => [
                    'Horse latitude is an area of high air pressure',
                    'Doldrums is a high pressure belt',
                    'Sub polar is an area of high air pressure',
                    'Polar high is known as \'belt of calm\''
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which statement relates to theories on population growth and development?',
                'options' => [
                    'Malthusian theory stresses that food production exceeds population growth',
                    'Neo-Malthusianism asserts that socio-economic problems are solved by reducing birth rate',
                    'Ester Boserup believes that there is a strong linkage between poverty and population growth',
                    'Marxians believe that population growth causes technological development'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which statement is about population growth control practices?',
                'options' => [
                    'India ratified a child-tax policy',
                    'China supports women to have large families',
                    'Most African countries have a one-child policy',
                    'Kenya encourages a national family planning policy'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following is an indicator of social development?',
                'options' => [
                    'Gross Domestic Product',
                    'Per-capita income',
                    'Literacy rate',
                    'Infant mortality rate'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the effect of rapid population growth on the socio-economic progress of developing countries?',
                'options' => [
                    'High dependency ratio',
                    'Increased savings',
                    'Labor surplus leading to high wages',
                    'Improved infrastructure'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following refers to the non-physical indicators of development?',
                'options' => [
                    'Good performance in the work place',
                    'Rational attitude towards wealth',
                    'Weakness to change the sense of inability',
                    'Non-violent dispute resolution'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Globalization contributes to the economic development of developing countries mainly through:',
                'options' => [
                    'Providing loan',
                    'Creating high tax rates',
                    'Extracting raw materials',
                    'Investing on poverty reduction'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Trade imbalance occurs in developing countries when:',
                'options' => [
                    'The amount of import item is less than that of export item',
                    'The value of goods of a country\'s export is higher than its import',
                    'A country borrows money to import goods for its population',
                    'A country has industries owned by foreigners'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What is the type of corruption committed by a public official to make decisions by receiving money?',
                'options' => [
                    'Burglary',
                    'Stealing',
                    'Theft',
                    'Bribery'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one describes the elements of weather and climate in Africa?',
                'options' => [
                    'Its northern part is characterized by high rainfall throughout the year',
                    'Its northern part has maritime climate due to the Mediterranean Sea',
                    'Its latitudinal position is the factor for the low income solar radiation',
                    'Its temperature is influenced by the presence of mountain and plateau'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What is the effect of the Mozambique Ocean current on the south eastern coastal areas of Africa?',
                'options' => [
                    'Freezing',
                    'Drying',
                    'Moisturizing',
                    'Cooling'
                ],
                'correct_answer' => 2
            ]
        ];
    }
}
