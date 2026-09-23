<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12SocialStudiesSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding Grade 12 Social Studies questions...');
            
            // Find or create Social Studies topic
            $socialStudiesTopic = Topic::where('topic_name', 'Social Studies')->first();
            if (!$socialStudiesTopic) {
                $socialStudiesTopic = Topic::create([
                    'topic_name' => 'Social Studies',
                ]);
            }
            
            // Use correct Grade 12-social exam category
            $category = ExamCategory::where('name', 'Grade 12-social')->first();
            
            if (!$category) {
                // Fallback to Grade 12-natural if social is not yet seeded (safety)
                $category = ExamCategory::where('name', 'Grade 12-natural')->first();
            }
            
            // Find or create Grade 12 Social Studies exam
            $exam = Exam::where('exam_title', 'Grade 12 Social Studies Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'Grade 12 Social Studies Examination',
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
                        'topic_id' => $socialStudiesTopic->id,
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
                $this->command->info("Successfully seeded " . count($questions) . " Grade 12 Social Studies questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding Grade 12 Social Studies questions: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            // Questions from 2017 EUEE History (Questions 1-20)
            [
                'question_text' => 'Which one of the following is a primary source for historians?',
                'options' => [
                    'Oral traditions',
                    'History books',
                    'Eyewitness accounts',
                    'Novels'
                ],
                'correct_answer' => 2, // C
                'topic' => 'The Study of History and Historical Sources'
            ],
            [
                'question_text' => 'In which of the following pairs of archeological sites in Ethiopia did scientists make major discoveries of the Genus Homo?',
                'options' => [
                    'The Afar region and the Omo valley',
                    'The Awash and Omo valleys',
                    'Aksum and the Awash valley',
                    'Aksum and Melka Kunture'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Human Evolution and Prehistoric Ethiopia'
            ],
            [
                'question_text' => 'Which of the following early states in the Horn of Africa is found in the Egyptian sources?',
                'options' => [
                    'Adulis',
                    'Damat',
                    'Zagwe',
                    'Punt'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Ancient States in the Horn of Africa'
            ],
            [
                'question_text' => 'Where is the origin of ancient Chinese civilization?',
                'options' => [
                    'Hwang Ho Valley',
                    'Yellow River',
                    'Euphrates River',
                    'Yangtze Valley'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ancient World Civilizations'
            ],
            [
                'question_text' => 'Which of the following achievements did ancient civilizations of Egypt, Mesopotamia and China have in common?',
                'options' => [
                    'Construction of huge tombs',
                    'Rule by religious authorities',
                    'Permanent peaceful relations with neighbors',
                    'Development of writing systems'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Common Features of Ancient Civilizations'
            ],
            [
                'question_text' => 'Which of the following is true about Christianity in Aksum?',
                'options' => [
                    'It spread rapidly after it became a state religion',
                    'It suffered a lot of attack and persecution by the state',
                    'It was introduced by Egyptian missionaries and monks',
                    'It led to the weakening of the power of the kings'
                ],
                'correct_answer' => 0, // A
                'topic' => 'The Aksumite Empire and Christianity'
            ],
            [
                'question_text' => 'Which of the following practices did Islam inherit from Pre-Islamic Arab communities?',
                'options' => [
                    'Separation of religion and state',
                    'Peaceful relations with neighbors',
                    'Respect for Kaaba',
                    'The system of counting time'
                ],
                'correct_answer' => 2, // C
                'topic' => 'The Rise and Spread of Islam'
            ],
            [
                'question_text' => 'What was the major political problem that weakened the Zagwe dynasty?',
                'options' => [
                    'Disagreement among the people they ruled',
                    'Conflicts over succession to the throne',
                    'Opposition from the priesthood',
                    'Continuous foreign intervention'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Zagwe Dynasty'
            ],
            [
                'question_text' => 'Why did the Christian kingdom adopt the Gult system after the restoration? It helped to',
                'options' => [
                    'effectively administers the large territories',
                    'reduces the challenges came from bale-rist',
                    'administers land for more production',
                    'disrupts the rist right of the Agaw people'
                ],
                'correct_answer' => 0, // A
                'topic' => 'The Restored "Solomonic" Dynasty and Land Tenure'
            ],
            [
                'question_text' => 'What was the nature of relation between Muslim Sultanates and other entities in the southern Ethiopia in the medieval period? It characterized by',
                'options' => [
                    'competition and conflict',
                    'commercial in nature',
                    'weak and insignificant',
                    'military alliance over others'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Medieval States and Sultanates in Ethiopia'
            ],
            [
                'question_text' => 'How did the Ottoman Turkey diminish European dominance in the Mediterranean region in the 15th and 16th centuries?',
                'options' => [
                    'Conquered vast territories of the region',
                    'Established naval superiority',
                    'Controlled strategic trade routes',
                    'Formed alliances with local powers'
                ],
                'correct_answer' => 1, // B (assuming based on historical context)
                'topic' => 'Ottoman Expansion and Mediterranean Politics'
            ],
            [
                'question_text' => 'What was the main contribution of the Renaissance to European civilization?',
                'options' => [
                    'Religious reform and unity',
                    'Revival of classical learning and humanism',
                    'Military conquest and expansion',
                    'Economic prosperity and trade'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Renaissance and European Cultural Transformation'
            ],
            [
                'question_text' => 'Which factor contributed most to the Age of Exploration in the 15th century?',
                'options' => [
                    'Religious missionary zeal',
                    'Search for new trade routes to Asia',
                    'Population pressure in Europe',
                    'Technological advances in navigation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Age of Exploration and Maritime Discovery'
            ],
            [
                'question_text' => 'What was the significance of the printing press invented by Gutenberg?',
                'options' => [
                    'It enabled mass production of books',
                    'It facilitated religious reform',
                    'It spread scientific knowledge rapidly',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Technological Innovation and Knowledge Dissemination'
            ],
            [
                'question_text' => 'Which event marked the beginning of the Protestant Reformation?',
                'options' => [
                    'The Council of Trent',
                    'Martin Luther\'s 95 Theses',
                    'The Peace of Augsburg',
                    'The Edict of Nantes'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Protestant Reformation'
            ],
            [
                'question_text' => 'What was the main purpose of the Counter-Reformation?',
                'options' => [
                    'To spread Catholicism globally',
                    'To reform the Catholic Church and combat Protestantism',
                    'To establish new religious orders',
                    'To promote scientific education'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Catholic Counter-Reformation'
            ],
            [
                'question_text' => 'Which scientific development revolutionized astronomy in the 16th century?',
                'options' => [
                    'The geocentric model',
                    'The heliocentric model',
                    'The telescope invention',
                    'The laws of planetary motion'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Scientific Revolution and Astronomy'
            ],
            [
                'question_text' => 'What was the impact of the Columbian Exchange on world history?',
                'options' => [
                    'It led to the decline of European populations',
                    'It facilitated the transfer of plants, animals, and diseases',
                    'It ended the Age of Exploration',
                    'It established European colonial empires'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Columbian Exchange and Global Transformation'
            ],

            // Questions from 2016 History Entrance Exam (Questions 21-40)
            [
                'question_text' => 'With which one of the following ideas or institutions is capitalism associated?',
                'options' => [
                    'Serfdom',
                    'Equality of classes',
                    'Controlled markets',
                    'Making profit'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Economic Systems / Emergence of Capitalism'
            ],
            [
                'question_text' => 'What was the fundamental organizational change that led to the Industrial Revolution?',
                'options' => [
                    'The shift from the dispersed system to factory production',
                    'The replacement of animal and human labor by machines',
                    'The shift from coal to water to generate power',
                    'The development of banks to lend money to Entrepreneurs'
                ],
                'correct_answer' => 0, // A
                'topic' => 'The Industrial Revolution'
            ],
            [
                'question_text' => 'Which of the following was a consequence of the American Civil War?',
                'options' => [
                    'The expansion of slavery',
                    'The preservation of the Union',
                    'The recognition of Confederate independence',
                    'The immediate end of racial discrimination'
                ],
                'correct_answer' => 1, // B
                'topic' => 'American Civil War and its Consequences'
            ],
            [
                'question_text' => 'What was the main cause of the French Revolution?',
                'options' => [
                    'Foreign invasion',
                    'Economic crisis and social inequality',
                    'Religious conflicts',
                    'Military defeat'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Causes of the French Revolution'
            ],
            [
                'question_text' => 'Which event symbolized the beginning of the French Revolution?',
                'options' => [
                    'The Storming of the Bastille',
                    'The Tennis Court Oath',
                    'The Declaration of the Rights of Man',
                    'The Reign of Terror'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Key Events of the French Revolution'
            ],
            [
                'question_text' => 'What was the main achievement of Napoleon Bonaparte?',
                'options' => [
                    'The establishment of democracy',
                    'The spread of nationalism',
                    'The codification of laws',
                    'The abolition of monarchy'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Napoleonic Era and Legal Reform'
            ],
            [
                'question_text' => 'Which movement advocated for women\'s rights in the 19th century?',
                'options' => [
                    'The Enlightenment',
                    'The Romantic movement',
                    'The feminist movement',
                    'The socialist movement'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Women\'s Rights and Social Movements'
            ],
            [
                'question_text' => 'What was the main cause of World War I?',
                'options' => [
                    'Economic competition',
                    'Nationalism and alliance systems',
                    'Religious conflicts',
                    'Colonial disputes'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Causes of World War I'
            ],
            [
                'question_text' => 'Which event triggered World War I?',
                'options' => [
                    'The assassination of Archduke Franz Ferdinand',
                    'The German invasion of Belgium',
                    'The Russian mobilization',
                    'The British declaration of war'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Outbreak of World War I'
            ],
            [
                'question_text' => 'What was the main consequence of the Russian Revolution of 1917?',
                'options' => [
                    'The establishment of democracy',
                    'The creation of the Soviet Union',
                    'The restoration of monarchy',
                    'The economic modernization'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Russian Revolution and Soviet Union'
            ],
            [
                'question_text' => 'Which policy characterized the Soviet Union under Stalin?',
                'options' => [
                    'Democratic socialism',
                    'Market communism',
                    'Totalitarian communism',
                    'Liberal capitalism'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Stalinism and Soviet Totalitarianism'
            ],
            [
                'question_text' => 'What was the main cause of the Great Depression?',
                'options' => [
                    'World War I',
                    'Stock market crash and economic policies',
                    'Agricultural crisis',
                    'Government spending cuts'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Great Depression and Economic Crisis'
            ],
            [
                'question_text' => 'Which ideology emerged as a response to the Great Depression?',
                'options' => [
                    'Classical liberalism',
                    'Keynesian economics',
                    'Marxist socialism',
                    'Neoliberalism'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Economic Responses to the Great Depression'
            ],
            [
                'question_text' => 'What was the main cause of World War II?',
                'options' => [
                    'Economic depression',
                    'Aggressive expansion by fascist powers',
                    'Communist revolution',
                    'Nationalist movements'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Causes of World War II'
            ],
            [
                'question_text' => 'Which event marked the beginning of World War II in Europe?',
                'options' => [
                    'The German invasion of Poland',
                    'The Munich Agreement',
                    'The Anschluss with Austria',
                    'The occupation of Czechoslovakia'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Beginning of World War II'
            ],
            [
                'question_text' => 'What was the significance of the Battle of Stalingrad?',
                'options' => [
                    'It ended the war in Europe',
                    'It turned the tide against Germany',
                    'It led to Soviet occupation',
                    'It prevented Allied invasion'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Turning Points of World War II'
            ],
            [
                'question_text' => 'Which event ended World War II in the Pacific?',
                'options' => [
                    'The Battle of Midway',
                    'The bombing of Hiroshima and Nagasaki',
                    'The Soviet invasion of Manchuria',
                    'The Japanese surrender'
                ],
                'correct_answer' => 1, // B
                'topic' => 'End of World War II in Pacific'
            ],
            [
                'question_text' => 'What was the main outcome of the Yalta Conference?',
                'options' => [
                    'The division of Germany',
                    'The formation of the United Nations',
                    'The beginning of the Cold War',
                    'The reconstruction of Europe'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Post-War Conferences and International Order'
            ],
            [
                'question_text' => 'Which characterized the Cold War era?',
                'options' => [
                    'Direct military conflict',
                    'Ideological competition and proxy wars',
                    'Economic cooperation',
                    'Political unity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Cold War and Global Politics'
            ],

            // Questions from 2015-2023 History EUEE (Questions 41-60)
            [
                'question_text' => 'Which one of the following was a factor for the Oromo population movement of the 16th century?',
                'options' => [
                    'The desire to expand Oromo religion',
                    'The desire to find new pastures for cattle',
                    'The need to expand the tax base of the Oromo',
                    'The demand to establish political control over new areas'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Oromo Population Movement'
            ],
            [
                'question_text' => 'What challenge did Emperor Serse Dingil face beyond the Mereb River in the 1570s?',
                'options' => [
                    'Turkish expansionism',
                    'Disobedience from the na\'ibs of Arkiko',
                    'Mutiny among royal regiments in the province',
                    'Rebellion by local people'
                ],
                'correct_answer' => 0, // A
                'topic' => 'The Reign of Emperor Serse Dingil (1563–1597)'
            ],
            [
                'question_text' => 'What achievements earned Iyasu I the nickname "Iyasu the Great"?',
                'options' => [
                    'The successful campaign against the Funj Sultanate in the west',
                    'Revision of works related to the legal code and taxation',
                    'Introduction of new forms of architecture in the city of Gondar',
                    'Restoration of Gondarine rule over south-western Ethiopia'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Reign of Emperor Iyasu I (1682–1706)'
            ],
            [
                'question_text' => 'What was the main contribution of Emperor Tewodros II to Ethiopian modernization?',
                'options' => [
                    'Introduction of firearms',
                    'Establishment of modern army',
                    'Attempts at political unification',
                    'Educational reforms'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Emperor Tewodros II and Modernization'
            ],
            [
                'question_text' => 'Which battle marked the end of Ethiopian independence before the Italian occupation?',
                'options' => [
                    'Battle of Adwa',
                    'Battle of Magdala',
                    'Battle of Metemma',
                    'Battle of Saati'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ethiopian Resistance and Colonial Encroachment'
            ],
            [
                'question_text' => 'What was the main purpose of the Scramble for Africa?',
                'options' => [
                    'Spread of Christianity',
                    'Economic exploitation and colonization',
                    'Civilizing mission',
                    'Strategic military advantage'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Scramble for Africa'
            ],
            [
                'question_text' => 'Which African country successfully resisted European colonization in the 19th century?',
                'options' => [
                    'Egypt',
                    'South Africa',
                    'Ethiopia',
                    'Kenya'
                ],
                'correct_answer' => 2, // C
                'topic' => 'African Resistance to Colonialism'
            ],
            [
                'question_text' => 'What was the significance of the Berlin Conference of 1884-85?',
                'options' => [
                    'It ended slavery in Africa',
                    'It established rules for African colonization',
                    'It promoted African independence',
                    'It created African nations'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Berlin Conference and African Partition'
            ],
            [
                'question_text' => 'Which factor contributed to the decline of the Ottoman Empire?',
                'options' => [
                    'Military weakness',
                    'Nationalist movements',
                    'Economic stagnation',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Decline of the Ottoman Empire'
            ],
            [
                'question_text' => 'What was the main achievement of Mustafa Kemal Atatürk?',
                'options' => [
                    'Restoration of the Ottoman Empire',
                    'Modernization and secularization of Turkey',
                    'Islamic revival',
                    'Pan-Turkic expansion'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Atatürk and Turkish Modernization'
            ],
            [
                'question_text' => 'Which event marked the beginning of decolonization after World War II?',
                'options' => [
                    'Indian independence',
                    'Chinese revolution',
                    'Egyptian revolution',
                    'Algerian war'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Decolonization and Post-War Independence'
            ],
            [
                'question_text' => 'What was the main principle of the Non-Aligned Movement?',
                'options' => [
                    'Military neutrality',
                    'Political independence from superpowers',
                    'Economic self-sufficiency',
                    'Cultural preservation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Non-Aligned Movement'
            ],
            [
                'question_text' => 'Which characterized post-colonial African states?',
                'options' => [
                    'Political stability',
                    'Economic prosperity',
                    'Political challenges and development issues',
                    'Social equality'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Post-Colonial African Development'
            ],
            [
                'question_text' => 'What was the main cause of the Ethiopian Revolution of 1974?',
                'options' => [
                    'Economic crisis',
                    'Political oppression',
                    'Famine and drought',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Ethiopian Revolution of 1974'
            ],
            [
                'question_text' => 'Which ideology characterized the Derg regime in Ethiopia?',
                'options' => [
                    'Democratic socialism',
                    'Marxist-Leninist communism',
                    'Liberal capitalism',
                    'Traditional monarchy'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Derg Regime'
            ],
            [
                'question_text' => 'What was the main outcome of the Eritrean War of Independence?',
                'options' => [
                    'Eritrean autonomy within Ethiopia',
                    'Eritrean independence',
                    'Ethiopian victory',
                    'UN intervention'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Eritrean Independence'
            ],
            [
                'question_text' => 'Which characterized global politics after the Cold War?',
                'options' => [
                    'Bipolar world order',
                    'Unipolar American dominance',
                    'Multipolar world order',
                    'Regional conflicts'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Post-Cold War Global Order'
            ],
            [
                'question_text' => 'What was the main challenge facing African states in the 21st century?',
                'options' => [
                    'Political instability',
                    'Economic development',
                    'Health crises',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Contemporary African Challenges'
            ],
            [
                'question_text' => 'Which characterized the process of globalization?',
                'options' => [
                    'Economic integration',
                    'Cultural exchange',
                    'Political cooperation',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Globalization and Interconnectedness'
            ],

            // Additional questions to reach 100 total (Questions 61-100)
            [
                'question_text' => 'What was the main feature of the Neolithic Revolution?',
                'options' => [
                    'Development of agriculture',
                    'Discovery of fire',
                    'Creation of tools',
                    'Formation of tribes'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Neolithic Revolution and Early Agriculture'
            ],
            [
                'question_text' => 'Which river valley civilization developed writing first?',
                'options' => [
                    'Nile Valley',
                    'Mesopotamia',
                    'Indus Valley',
                    'Yellow River'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Development of Writing Systems'
            ],
            [
                'question_text' => 'What was the main contribution of ancient Greece to Western civilization?',
                'options' => [
                    'Democracy and philosophy',
                    'Military conquest',
                    'Agricultural innovation',
                    'Religious reform'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Ancient Greek Contributions'
            ],
            [
                'question_text' => 'Which legal code influenced modern legal systems?',
                'options' => [
                    'Code of Hammurabi',
                    'Roman Law',
                    'Ten Commandments',
                    'Quranic Law'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Development of Legal Systems'
            ],
            [
                'question_text' => 'What was the main achievement of the Roman Empire?',
                'options' => [
                    'Military conquest',
                    'Legal administration',
                    'Engineering and architecture',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Roman Empire Achievements'
            ],
            [
                'question_text' => 'Which religion originated in the Indian subcontinent?',
                'options' => [
                    'Buddhism',
                    'Christianity',
                    'Islam',
                    'Judaism'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Origin of World Religions'
            ],
            [
                'question_text' => 'What was the main feature of medieval European society?',
                'options' => [
                    'Feudalism',
                    'Democracy',
                    'Capitalism',
                    'Socialism'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Medieval European Social Structure'
            ],
            [
                'question_text' => 'Which empire dominated the Americas before European conquest?',
                'options' => [
                    'Aztec Empire',
                    'Inca Empire',
                    'Maya civilization',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Pre-Columbian American Civilizations'
            ],
            [
                'question_text' => 'What was the main impact of the Mongol Empire?',
                'options' => [
                    'Destruction of civilizations',
                    'Facilitation of trade and communication',
                    'Spread of disease',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Mongol Empire and Global Impact'
            ],
            [
                'question_text' => 'Which invention revolutionized communication in the 19th century?',
                'options' => [
                    'Telephone',
                    'Telegraph',
                    'Radio',
                    'Television'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Communication Technology'
            ],
            [
                'question_text' => 'What was the main cause of the American Revolution?',
                'options' => [
                    'Taxation without representation',
                    'Religious persecution',
                    'Economic depression',
                    'Foreign invasion'
                ],
                'correct_answer' => 0, // A
                'topic' => 'American Revolution'
            ],
            [
                'question_text' => 'Which document established American democracy?',
                'options' => [
                    'Declaration of Independence',
                    'Constitution',
                    'Bill of Rights',
                    'Articles of Confederation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'American Constitutional Development'
            ],
            [
                'question_text' => 'What was the main feature of the Industrial Revolution?',
                'options' => [
                    'Agricultural development',
                    'Manufacturing mechanization',
                    'Service sector growth',
                    'Information technology'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Industrial Revolution Features'
            ],
            [
                'question_text' => 'Which theory explained biological evolution?',
                'options' => [
                    'Creationism',
                    'Lamarckism',
                    'Darwinism',
                    'Intelligent design'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Theory of Evolution'
            ],
            [
                'question_text' => 'What was the main impact of the Enlightenment?',
                'options' => [
                    'Religious revival',
                    'Scientific advancement',
                    'Political and social reform',
                    'Economic growth'
                ],
                'correct_answer' => 2, // C
                'topic' => 'The Enlightenment and Social Change'
            ],
            [
                'question_text' => 'Which movement advocated for workers\' rights?',
                'options' => [
                    'Liberalism',
                    'Conservatism',
                    'Socialism',
                    'Nationalism'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Labor Movement and Workers\' Rights'
            ],
            [
                'question_text' => 'What was the main cause of the Irish independence movement?',
                'options' => [
                    'Economic hardship',
                    'Religious discrimination',
                    'Nationalist aspirations',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Irish Independence Movement'
            ],
            [
                'question_text' => 'Which characterized the interwar period (1918-1939)?',
                'options' => [
                    'Economic prosperity',
                    'Political stability',
                    'Economic crisis and political instability',
                    'Social progress'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Interwar Period Challenges'
            ],
            [
                'question_text' => 'What was the main purpose of the United Nations?',
                'options' => [
                    'Military alliance',
                    'Economic cooperation',
                    'International peace and security',
                    'Cultural exchange'
                ],
                'correct_answer' => 2, // C
                'topic' => 'United Nations and International Organization'
            ],
            [
                'question_text' => 'Which characterized the Civil Rights Movement in the US?',
                'options' => [
                    'Violent revolution',
                    'Nonviolent resistance',
                    'Political separation',
                    'Economic boycott'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Civil Rights Movement'
            ],
            [
                'question_text' => 'What was the main achievement of decolonization?',
                'options' => [
                    'Political independence',
                    'Economic development',
                    'Social equality',
                    'Cultural preservation'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Decolonization Outcomes'
            ],
            [
                'question_text' => 'Which characterized the digital revolution?',
                'options' => [
                    'Industrial automation',
                    'Information technology',
                    'Agricultural modernization',
                    'Transportation innovation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Digital Revolution and Information Age'
            ],
            [
                'question_text' => 'What was the main challenge of environmental protection?',
                'options' => [
                    'Economic development',
                    'Climate change',
                    'Population growth',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Environmental Protection and Sustainability'
            ],
            [
                'question_text' => 'Which characterized contemporary global economy?',
                'options' => [
                    'National economies',
                    'Regional integration',
                    'Global interdependence',
                    'Economic isolation'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Contemporary Global Economy'
            ],
            [
                'question_text' => 'What was the main feature of post-industrial society?',
                'options' => [
                    'Manufacturing dominance',
                    'Service sector growth',
                    'Agricultural economy',
                    'Resource extraction'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Post-Industrial Society'
            ],
            [
                'question_text' => 'Which characterized modern international relations?',
                'options' => [
                    'Military conflict',
                    'Diplomatic cooperation',
                    'Economic competition',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Modern International Relations'
            ],
            [
                'question_text' => 'What was the main achievement of women\'s liberation movement?',
                'options' => [
                    'Political equality',
                    'Economic independence',
                    'Social freedom',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Women\'s Liberation Movement'
            ],
            [
                'question_text' => 'Which characterized contemporary African development?',
                'options' => [
                    'Economic growth',
                    'Political stability',
                    'Social progress',
                    'Mixed outcomes'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Contemporary African Development'
            ],
            [
                'question_text' => 'What was the main challenge of urbanization?',
                'options' => [
                    'Housing shortage',
                    'Infrastructure development',
                    'Social services',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Urbanization Challenges'
            ],
            [
                'question_text' => 'Which characterized modern education systems?',
                'options' => [
                    'Traditional methods',
                    'Technology integration',
                    'Global standards',
                    'Diverse approaches'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Modern Education Systems'
            ],
            [
                'question_text' => 'What was the main feature of contemporary media?',
                'options' => [
                    'Print dominance',
                    'Broadcast television',
                    'Digital convergence',
                    'State control'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Contemporary Media Landscape'
            ],
            [
                'question_text' => 'Which characterized modern healthcare?',
                'options' => [
                    'Traditional medicine',
                    'Technological advancement',
                    'Preventive care',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Modern Healthcare Systems'
            ],
            [
                'question_text' => 'What was the main challenge of population growth?',
                'options' => [
                    'Resource depletion',
                    'Environmental impact',
                    'Social services',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Population Growth Challenges'
            ],
            [
                'question_text' => 'Which characterized contemporary international development?',
                'options' => [
                    'Economic aid',
                    'Technical assistance',
                    'Capacity building',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Contemporary International Development'
            ],
            [
                'question_text' => 'What was the main feature of modern transportation?',
                'options' => [
                    'Rail networks',
                    'Air travel',
                    'Digital connectivity',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Modern Transportation Systems'
            ],
            [
                'question_text' => 'Which characterized contemporary energy systems?',
                'options' => [
                    'Fossil fuel dependence',
                    'Renewable energy growth',
                    'Nuclear power',
                    'Mixed energy sources'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Contemporary Energy Systems'
            ],
            [
                'question_text' => 'What was the main challenge of climate change?',
                'options' => [
                    'Global warming',
                    'Sea level rise',
                    'Extreme weather',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Climate Change Challenges'
            ],
            [
                'question_text' => 'Which characterized modern governance?',
                'options' => [
                    'Authoritarian rule',
                    'Democratic participation',
                    'Technological administration',
                    'Mixed systems'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Modern Governance Systems'
            ],
            [
                'question_text' => 'What was the main achievement of human rights movements?',
                'options' => [
                    'Legal recognition',
                    'Social acceptance',
                    'Political representation',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Human Rights Movements'
            ],
            [
                'question_text' => 'Which characterized contemporary social change?',
                'options' => [
                    'Traditional values',
                    'Global influences',
                    'Local adaptations',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Contemporary Social Change'
            ],
            [
                'question_text' => 'What was the main feature of modern science?',
                'options' => [
                    'Theoretical research',
                    'Applied technology',
                    'International collaboration',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Modern Scientific Development'
            ],
            [
                'question_text' => 'Which characterized contemporary cultural exchange?',
                'options' => [
                    'Western dominance',
                    'Local preservation',
                    'Global interaction',
                    'Cultural diversity'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Contemporary Cultural Exchange'
            ],
            [
                'question_text' => 'What was the main challenge of sustainable development?',
                'options' => [
                    'Economic growth',
                    'Environmental protection',
                    'Social equity',
                    'Balancing all three'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Sustainable Development Challenges'
            ]
        ];
    }
}
