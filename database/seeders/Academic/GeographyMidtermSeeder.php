<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\MatchingPair;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeographyMidtermSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding Geography of Ethiopia and the Horn Final Exam questions...');

            $category = ExamCategory::firstOrCreate(
                ['slug' => 'freshman-exam'],
                [
                    'name' => 'Freshman Exam',
                    'description' => 'Freshman Course Examinations',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $topic = Topic::firstOrCreate(
                ['topic_name' => 'Geography of Ethiopia and the Horn'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'Geography of Ethiopia and the Horn Final Examination (GEES 1011)')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'Geography of Ethiopia and the Horn Final Examination (GEES 1011)',
                    'category_id' => $category->id,
                    'total_time' => 120,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::beginTransaction();
            try {
                $order = 0;

                // ===== PART I: TRUE/FALSE =====
                $tfQuestions = $this->getTrueFalseQuestions();
                foreach ($tfQuestions as $qData) {
                    $order++;
                    $question = Question::create([
                                                'topic_id' => $topic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'true_false',
                        'answer' => $qData['answer'],
                        'points' => 1,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => 'True',
                        'is_correct' => $qData['correct'] === 'true',
                    ]);
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => 'False',
                        'is_correct' => $qData['correct'] === 'false',
                    ]);
                }

                // ===== PART II: MULTIPLE CHOICE =====
                $mcQuestions = $this->getMultipleChoiceQuestions();
                foreach ($mcQuestions as $qData) {
                    $order++;
                    $question = Question::create([
                                                'topic_id' => $topic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'multiple_choice',
                        'answer' => $qData['answer'],
                        'points' => 1,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    foreach ($qData['options'] as $optIndex => $optText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }

                        DB::table('exam_questions')->insert([
                            'question_id' => $question->id,
                            'exam_id' => $exam->id,
                            'order_number' => $order,
                            'points' => 1,
                        ]);
                }

                // ===== PART III: MATCHING (10 separate questions, each with one pair) =====
                $matchingData = $this->getMatchingData();
                foreach ($matchingData as $pair) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $topic->id,
                        'question_text' => 'Match: ' . $pair['left'],
                        'question_type' => 'matching',
                        'answer' => $pair['right'],
                        'points' => 1,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    MatchingPair::create([
                        'question_id' => $q->id,
                        'left_item' => $pair['left'],
                        'right_item' => $pair['right'],
                    ]);
                }

                DB::commit();
                $totalQuestions = count($tfQuestions) + count($mcQuestions) + count($matchingData);
                $this->command->info("Geography of Ethiopia and the Horn Final Exam seeded successfully with {$totalQuestions} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Geography Final Exam: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function getTrueFalseQuestions(): array
    {
        return [
            [
                'question_text' => 'The climate of Ethiopia is highly controlled by its latitude than altitude.',
                'correct' => 'false',
                'answer' => 'False. Altitude exerts a much stronger control over Ethiopia\'s climate regions than latitude.',
            ],
            [
                'question_text' => 'Variation in the length of days and night is due to the rotation of the earth.',
                'correct' => 'false',
                'answer' => 'False. Variation in the length of days and nights is caused by the tilt of the Earth\'s axis and its revolution around the sun, not rotation (which causes day and night cycles).',
            ],
            [
                'question_text' => 'The response to global warming may increase or decrease climate change impacts on ecosystem.',
                'correct' => 'true',
                'answer' => 'True. Ecosystem impacts can fluctuate dynamically based on mitigation, adaptation, or worsening global baselines.',
            ],
            [
                'question_text' => 'Climate is one of the major human-induced causes for soil degradation.',
                'correct' => 'false',
                'answer' => 'False. Climate is a natural factor influencing soil degradation; human-induced causes include overcultivation, deforestation, and overgrazing.',
            ],
            [
                'question_text' => 'Overexploitation of vegetation is one of the natural causes of soil degradation.',
                'correct' => 'false',
                'answer' => 'False. Overexploitation of vegetation is an anthropogenic (human-induced) cause, not a natural one.',
            ],
            [
                'question_text' => 'Life expectancy at birth serves as a summary measure of the mortality experience of the whole population.',
                'correct' => 'true',
                'answer' => 'True. It is the primary baseline indicator used globally to summarize population mortality across all cohorts.',
            ],
            [
                'question_text' => 'In Ethiopia, males have a higher life expectancy at birth than females.',
                'correct' => 'false',
                'answer' => 'False. In Ethiopia (and globally), females generally have a higher life expectancy at birth than males.',
            ],
            [
                'question_text' => 'The population pyramid of Ethiopia has a very narrow base and broadens very rapidly towards the top.',
                'correct' => 'false',
                'answer' => 'False. The population pyramid of Ethiopia has a very broad base due to high fertility rates and narrows rapidly toward the top.',
            ],
            [
                'question_text' => 'Agricultural density measure is more meaningful than crude density because it gives a better picture of the pressure of population on land resources.',
                'correct' => 'true',
                'answer' => 'True. Agricultural density isolates rural population against cultivated land, making it a much more realistic metric for agrarian pressure than crude density.',
            ],
            [
                'question_text' => 'Change in population size, composition, and distribution over time and space is the function of fertility, mortality, and migration.',
                'correct' => 'true',
                'answer' => 'True. These are the three fundamental pillars of demographic dynamics.',
            ],
        ];
    }

    private function getMultipleChoiceQuestions(): array
    {
        return [
            [
                'question_text' => 'Rotation of the earth on its axis results in:',
                'options' => [
                    'Occurrence of seasons',
                    'Variation in the length of days and night',
                    'Tilt angle of earth',
                    'A and B',
                    'None',
                ],
                'correct_answer' => 4,
                'answer' => 'E. None. Rotation results in the cycle of day and night. Seasons and day-length variation are caused by revolution and tilt.',
            ],
            [
                'question_text' => 'Which of the following is the correct order regarding the agro-climatic zones of Ethiopia (from highest altitude/coldest to lowest/hottest)?',
                'options' => [
                    'Wurch -> Dega -> Woina Dega -> Kolla -> Bereha',
                    'Wurch -> Dega -> Woina Dega -> Bereha -> Kolla',
                    'Dega -> Wurch -> Woina Dega -> Kolla -> Bereha',
                    'Wurch -> Dega -> Kolla -> Woina Dega -> Bereha',
                    'Kolla -> Bereha -> Wurch -> Dega -> Woina Dega',
                ],
                'correct_answer' => 0,
                'answer' => 'A. Wurch -> Dega -> Woina Dega -> Kolla -> Bereha. Correct altitudinal drop from alpine cold to desert heat.',
            ],
            [
                'question_text' => 'Which one of the following lapse rates is characterized by the actual, observed change of temperature with altitude?',
                'options' => [
                    'Atmospheric lapse rate (Environmental lapse rate)',
                    'Wet adiabatic lapse rate',
                    'Dry adiabatic lapse rate',
                    'B and C',
                    'None',
                ],
                'correct_answer' => 0,
                'answer' => 'A. Atmospheric lapse rate (Environmental Lapse Rate), which reflects the actual ambient temperature changes observed by instrumentation.',
            ],
            [
                'question_text' => 'Which one of the following is WRONG related to the latitudinal effect on Ethiopia?',
                'options' => [
                    'There is a very high daily range of temperature in the country.',
                    'The movement of the sun brings little difference between the lengths of day and night.',
                    'Tropical temperature conditions are experienced in every part of the country.',
                    'There is regular receipt of solar heat throughout the country.',
                    'None of the above',
                ],
                'correct_answer' => 2,
                'answer' => 'C. Tropical temperature conditions are experienced in every part of the country is wrong because high-altitude highlands experience temperate/alpine climates despite being in the tropics.',
            ],
            [
                'question_text' => 'Which of the following is FALSE about the appearance of solar radiation over the surface of the earth?',
                'options' => [
                    'During equinoxes, the length of the day and night in any place over the surface of the earth is equal.',
                    'During winter solstice, the position of the sun is at the Tropic of Capricorn.',
                    'There is maximum insolation in the northern hemisphere during winter solstice.',
                    'Day and night are equal throughout the year at 0 degrees latitude.',
                    'None of the above',
                ],
                'correct_answer' => 2,
                'answer' => 'C. There is maximum insolation in the northern hemisphere during winter solstice is false; during the winter solstice, the southern hemisphere receives maximum insolation.',
            ],
            [
                'question_text' => 'Which of the following is a mitigation measure for climate change?',
                'options' => [
                    'Increase the use of renewable energy',
                    'Building flood defenses',
                    'Plan for heat waves and higher temperatures',
                    'Prepare evacuation plans',
                    'Installing water-permeable pavements',
                ],
                'correct_answer' => 0,
                'answer' => 'A. Increase the use of renewable energy. The other options are active adaptation or emergency management measures, not root mitigation.',
            ],
            [
                'question_text' => 'Which one of the following is NOT a control of climate?',
                'options' => [
                    'Temperature',
                    'Latitude',
                    'Distance from the sea',
                    'Ocean currents',
                    'None',
                ],
                'correct_answer' => 0,
                'answer' => 'A. Temperature is an element of climate, whereas latitude, altitude, and distance from the sea are controls.',
            ],
            [
                'question_text' => 'Which one of the following is NOT considered a Greenhouse gas sink?',
                'options' => [
                    'Soil',
                    'Ocean',
                    'Atmosphere',
                    'Forest',
                    'None',
                ],
                'correct_answer' => 2,
                'answer' => 'C. Atmosphere. The atmosphere holds greenhouse gases; soils, oceans, and forests act as active sinks absorbing them.',
            ],
            [
                'question_text' => 'Which one of the following is TRUE about soil erosion?',
                'options' => [
                    'Splash erosion increases when forest cover increases.',
                    'Terracing and contour ploughing are the major biological conservation practices.',
                    'Biological conservation methods reduce the velocity of surface runoff.',
                    'All are correct.',
                    'None',
                ],
                'correct_answer' => 2,
                'answer' => 'C. Biological conservation methods reduce the velocity of surface runoff. A is false because cover intercepts rain; B is false because terracing/contouring are physical/structural practices.',
            ],
            [
                'question_text' => 'Which one of the following trees is found in highland forests?',
                'options' => [
                    'Acacia',
                    'Mosses and lichens',
                    'Tid (Podocarpus / Juniperus)',
                    'Kosso',
                    'C and D',
                ],
                'correct_answer' => 4,
                'answer' => 'E. C and D. Both Tid and Kosso are definitive highland afromontane tree species.',
            ],
            [
                'question_text' => '_______ is the home of pelicans.',
                'options' => [
                    'Awash',
                    'Abijata-Shalla',
                    'Nechsar',
                    'Tana',
                    'Abaya',
                ],
                'correct_answer' => 1,
                'answer' => 'B. Abijata-Shalla. Famous Rift Valley destination specifically noted as a key feeding and breeding ground for pelicans and flamingos.',
            ],
            [
                'question_text' => 'Which of the following does NOT serve as a source of demographic data?',
                'options' => [
                    'Census',
                    'Registration systems',
                    'Surveys',
                    'All',
                    'None',
                ],
                'correct_answer' => 4,
                'answer' => 'E. None. All listed items (Censuses, Vital Registrations, and Sample Surveys) are standard sources.',
            ],
            [
                'question_text' => '_______ is a type of census enumeration that counts persons according to their permanent place of residence in the country.',
                'options' => [
                    'De jure',
                    'Canvasser',
                    'Household method',
                    'De facto',
                    'None',
                ],
                'correct_answer' => 0,
                'answer' => 'A. De jure counts people by permanent home; De facto counts them wherever they physically are on census night.',
            ],
            [
                'question_text' => 'Which of the following towns belongs to slow-growing towns?',
                'options' => [
                    'Maichew',
                    'Axum',
                    'Goba',
                    'All',
                    'None',
                ],
                'correct_answer' => 3,
                'answer' => 'D. All. Axum, Goba, and Maichew have historically lagged significantly behind major commercial/industrial corridors in demographic momentum.',
            ],
            [
                'question_text' => '_______ is the death of women related to or induced by pregnancy or its management per hundred thousand live births.',
                'options' => [
                    'Child-mortality rate',
                    'Infant mortality rate',
                    'Maternal mortality rate',
                    'Live birth rate',
                    'None',
                ],
                'correct_answer' => 2,
                'answer' => 'C. Maternal mortality rate. Defined exactly as maternal deaths per 100,000 live births.',
            ],
            [
                'question_text' => '_______ measures the number of population supported per unit area of arable land.',
                'options' => [
                    'Agricultural Density',
                    'Physiological Density',
                    'Crude Density',
                    'A and C',
                    'None',
                ],
                'correct_answer' => 1,
                'answer' => 'B. Physiological Density. Total population divided by total arable land volume.',
            ],
            [
                'question_text' => 'Which fertility measure is simple to determine and a commonly used measure of fertility?',
                'options' => [
                    'Crude Birth Rate',
                    'General Fertility Rate',
                    'Age-Specific Fertility Rate',
                    'Gross Reproductive Rate',
                    'Total Fertility Rate',
                ],
                'correct_answer' => 0,
                'answer' => 'A. Crude Birth Rate. Requires only total births and total population, making it the easiest and most universally applied fertility metric.',
            ],
            [
                'question_text' => 'Which one of the following is a chemical property of soil?',
                'options' => [
                    'Soil texture',
                    'Soil structure',
                    'Soil porosity',
                    'Soil acidity',
                    'Soil consistence',
                ],
                'correct_answer' => 3,
                'answer' => 'D. Soil acidity. pH status is a chemical metric; texture, structure, porosity, and consistence are physical.',
            ],
            [
                'question_text' => 'Which of the following statements best describes Ethiopia\'s population?',
                'options' => [
                    'It has a higher proportion of old age population.',
                    'It has a smaller proportion of young age population.',
                    'It has a low birth rate and natural increase.',
                    'It has a high mortality rate and low life expectancy.',
                    'None',
                ],
                'correct_answer' => 3,
                'answer' => 'D. It has a high mortality rate and low life expectancy. Accurately fits the historic demographic structure of developing Sub-Saharan nations.',
            ],
            [
                'question_text' => 'Which of the following is CORRECT regarding the sex ratio in Ethiopia?',
                'options' => [
                    'Sex ratio is lower for rural areas and higher for urban areas.',
                    'Sex ratio is lower for rural areas due to large-scale in-migration to these areas.',
                    'At birth and young ages, females tend to be greater in number and less as age increases.',
                    'All',
                    'None',
                ],
                'correct_answer' => 4,
                'answer' => 'E. None. Urban areas generally exhibit a lower sex ratio due to high female migration for employment; more males are naturally born than females at birth.',
            ],
            [
                'question_text' => 'TFR (Total Fertility Rate) of a population shows:',
                'options' => [
                    'The average number of children that would be born to a woman at the end of her reproductive period.',
                    'The average number of daughters that would be born to a woman.',
                    'A woman reproducing herself in the next generation by having a son.',
                    'A and C',
                    'None',
                ],
                'correct_answer' => 0,
                'answer' => 'A. The average number of children that would be born to a woman at the end of her reproductive period. Standard definition of Total Fertility Rate.',
            ],
            [
                'question_text' => 'Of the following, which one is NOT considered a factor of population distribution in Ethiopia?',
                'options' => [
                    'Climate',
                    'Slope',
                    'Drainage',
                    'It is located at peripheral parts of Ethiopia',
                    'None',
                ],
                'correct_answer' => 3,
                'answer' => 'D. It is located at peripheral parts of Ethiopia. Peripheries themselves aren\'t factors; climate, rugged terrain slope, and drainage basins actively control clustering.',
            ],
            [
                'question_text' => 'Which one of the following is a highland soil?',
                'options' => [
                    'Fluvisol',
                    'Acrisol',
                    'Xerosol',
                    'A and B',
                    'None',
                ],
                'correct_answer' => 1,
                'answer' => 'B. Acrisol. Fluvisols are low valley/riverine soils; Xerosols belong to arid lowlands.',
            ],
            [
                'question_text' => 'Which one of the following is located in the all-year-round rainfall regions of Ethiopia?',
                'options' => [
                    'Mekelle',
                    'Jimma',
                    'Jigjiga',
                    'Gondar',
                    'Semera',
                ],
                'correct_answer' => 1,
                'answer' => 'B. Jimma. Located within the southwestern moist equatorial climate loop enjoying year-round rainfall dynamics.',
            ],
            [
                'question_text' => 'Why does the Dega zone of Ethiopia support a large number of human populations?',
                'options' => [
                    'It has an extremely hot temperature.',
                    'It has a reliable amount of rainfall.',
                    'It is free from tropical diseases.',
                    'None',
                    'B and C',
                ],
                'correct_answer' => 4,
                'answer' => 'E. B and C. The temperate Dega zones feature highly reliable rainfall and are historically outside endemic malaria/yellow fever tropical vector zones.',
            ],
            [
                'question_text' => 'Which one of the following contains a large Afro-alpine habitat?',
                'options' => [
                    'Omo National Park',
                    'Awash National Park',
                    'Bale Mountains National Park',
                    'Nech Sar National Park',
                    'None',
                ],
                'correct_answer' => 2,
                'answer' => 'C. Bale Mountains National Park. Hosts the largest contiguous alpine Afro-alpine habitat on the African continent.',
            ],
            [
                'question_text' => 'Organizing National Parks can be imperative for which of the following reasons?',
                'options' => [
                    'Wildlife preservation',
                    'Generation of foreign exchange in the form of tourism',
                    'Soil and water conservation',
                    'Regulating the ecological balance',
                    'All of the above',
                ],
                'correct_answer' => 4,
                'answer' => 'E. All of the above. National parks serve all of these simultaneous structural eco-tourism and preservation benefits.',
            ],
            [
                'question_text' => 'Which of the following is NOT true about the Ethiopian population?',
                'options' => [
                    'Population distribution is characterized by large-scale unevenness.',
                    'Altitude influences the distribution of population.',
                    'Mortality levels declined in the population during the last two decades.',
                    'A and C',
                    'None of the above',
                ],
                'correct_answer' => 4,
                'answer' => 'E. None of the above. Statements A, B, and C are all completely true statements regarding the Ethiopian population.',
            ],
        ];
    }

    private function getMatchingData(): array
    {
        return [
            ['left' => 'Mechanical Weathering', 'right' => 'Differential stresses due to heating and cooling'],
            ['left' => 'Vertisols', 'right' => 'Soil with high clay content'],
            ['left' => 'Afro-alpine and Sub-alpine Region', 'right' => 'Tid (Juniper)'],
            ['left' => 'Solonchaks', 'right' => 'Saline soil'],
            ['left' => 'Forest Region', 'right' => 'Trees shedding their leaves in dry season'],
            ['left' => 'Tree', 'right' => 'Tid (Juniper)'],
            ['left' => 'Lithosols', 'right' => 'Coarse texture, low water-holding capacity'],
            ['left' => 'Regional', 'right' => 'Xerosol'],
            ['left' => 'Xeromorphic plant', 'right' => 'Xerophytic / Xeromorphic plant'],
            ['left' => 'Game animal', 'right' => 'Giraffe'],
        ];
    }
}
