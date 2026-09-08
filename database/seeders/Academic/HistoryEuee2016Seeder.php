<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoryEuee2016Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2016 History EUEE questions...');
            
            $category = ExamCategory::firstOrCreate(
                ['slug' => 'grade-12-social'],
                [
                    'name' => 'grade 12 social',
                    'description' => 'Grade 12 Social Studies Examinations',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            
            // Find or create History topic
            $historyTopic = Topic::where('topic_name', 'History')->first();
            if (!$historyTopic) {
                $historyTopic = Topic::create([
                    'topic_name' => 'History',
                ]);
            }
            
            // Find or create 2016 History EUEE exam
            $exam = Exam::where('exam_title', '2016 History EUEE Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2016 History EUEE Examination',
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
                        'topic_id' => $historyTopic->id,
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
                $this->command->info("Successfully seeded " . count($questions) . " 2016 History EUEE questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2016 History EUEE questions: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            // Questions 1-20 from 2016 History EUEE
            [
                'question_text' => 'With which one of the following ideas or institutions is capitalism associated?',
                'options' => [
                    'Serfdom',
                    'Equality of classes',
                    'Controlled markets',
                    'Making profit'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Economic Systems / Emergence of Capitalism',
                'explanation' => 'Capitalism is an economic system based on the private ownership of the means of production and their operation for profit. Characteristics central to capitalism include capital accumulation, competitive markets, and a price system.'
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
                'topic' => 'The Industrial Revolution',
                'explanation' => 'While machines were crucial, the "fundamental organizational change" was the transition from the domestic system (dispersed production in homes) to the factory system, where labor was centralized and supervised under one roof.'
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
                'topic' => 'American Civil War and its Consequences',
                'explanation' => 'The American Civil War (1861-1865) resulted in the preservation of the Union, the abolition of slavery, and the strengthening of federal authority over the states.'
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
                'topic' => 'Causes of the French Revolution',
                'explanation' => 'The French Revolution was caused by economic crisis (huge national debt), social inequality (estates system), and Enlightenment ideas that challenged traditional authority.'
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
                'topic' => 'Key Events of the French Revolution',
                'explanation' => 'The Storming of the Bastille on July 14, 1789, symbolized the beginning of the French Revolution as the people of Paris attacked this royal fortress and prison.'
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
                'topic' => 'Napoleonic Era and Legal Reform',
                'explanation' => 'Napoleon\'s main achievement was the Napoleonic Code, which standardized laws across France and influenced legal systems worldwide, promoting equality before the law.'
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
                'topic' => 'Women\'s Rights and Social Movements',
                'explanation' => 'The feminist movement in the 19th century advocated for women\'s rights, including suffrage, property rights, and educational opportunities, challenging traditional gender roles.'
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
                'topic' => 'Causes of World War I',
                'explanation' => 'World War I was caused by a complex system of alliances, intense nationalism, imperial competition, and militarism that created a volatile situation in Europe.'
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
                'topic' => 'Outbreak of World War I',
                'explanation' => 'The assassination of Archduke Franz Ferdinand of Austria-Hungary by a Serbian nationalist on June 28, 1914, triggered the chain reaction that led to World War I.'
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
                'topic' => 'Russian Revolution and Soviet Union',
                'explanation' => 'The Russian Revolution led to the creation of the Soviet Union, the world\'s first communist state, which would exist until 1991 and influence global politics for decades.'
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
                'topic' => 'Stalinism and Soviet Totalitarianism',
                'explanation' => 'Stalin\'s rule was characterized by totalitarian communism, including collectivization, industrialization, purges, and a cult of personality that controlled all aspects of Soviet life.'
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
                'topic' => 'The Great Depression and Economic Crisis',
                'explanation' => 'The Great Depression was caused by the 1929 stock market crash combined with banking failures, reduced international trade, and economic policies that failed to address the crisis.'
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
                'topic' => 'Economic Responses to the Great Depression',
                'explanation' => 'Keynesian economics emerged as a response to the Great Depression, advocating government intervention and fiscal policies to manage economic cycles.'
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
                'topic' => 'Causes of World War II',
                'explanation' => 'World War II was caused by aggressive expansion by fascist powers (Germany, Italy, Japan) seeking territorial conquest and the failure of appeasement policies.'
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
                'topic' => 'Beginning of World War II',
                'explanation' => 'World War II in Europe began on September 1, 1939, when Germany invaded Poland, prompting Britain and France to declare war on Germany.'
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
                'topic' => 'Turning Points of World War II',
                'explanation' => 'The Battle of Stalingrad (1942-1943) was the turning point on the Eastern Front, where Soviet forces defeated the German army, marking the beginning of Germany\'s defeat.'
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
                'topic' => 'End of World War II in Pacific',
                'explanation' => 'World War II in the Pacific ended after the United States dropped atomic bombs on Hiroshima (August 6, 1945) and Nagasaki (August 9, 1945), leading to Japan\'s surrender.'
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
                'topic' => 'Post-War Conferences and International Order',
                'explanation' => 'The Yalta Conference (February 1945) among Roosevelt, Churchill, and Stalin made decisions about the formation of the United Nations and post-war world order.'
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
                'topic' => 'The Cold War and Global Politics',
                'explanation' => 'The Cold War (1947-1991) was characterized by ideological competition between capitalism and communism, expressed through proxy wars, arms races, and diplomatic confrontations.'
            ],

            // Questions 21-40 - Additional comprehensive history questions for 2016
            [
                'question_text' => 'What was the main feature of the Neolithic Revolution?',
                'options' => [
                    'Development of agriculture',
                    'Discovery of fire',
                    'Creation of tools',
                    'Formation of tribes'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Neolithic Revolution and Early Agriculture',
                'explanation' => 'The Neolithic Revolution was characterized by the development of agriculture, including the domestication of plants and animals, which transformed human societies from hunting-gathering to farming.'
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
                'topic' => 'Development of Writing Systems',
                'explanation' => 'Mesopotamia developed the earliest known writing system (cuneiform) around 3200 BCE, used for record-keeping, administration, and literature.'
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
                'topic' => 'Ancient Greek Contributions',
                'explanation' => 'Ancient Greece contributed democracy and philosophy to Western civilization, developing systems of citizen participation and rational inquiry that influenced later societies.'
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
                'topic' => 'Development of Legal Systems',
                'explanation' => 'Roman Law, particularly through the Corpus Juris Civilis under Justinian, established principles of justice and legal procedure that influenced modern legal systems worldwide.'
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
                'topic' => 'Roman Empire Achievements',
                'explanation' => 'The Roman Empire achieved military conquest, sophisticated legal administration, and impressive engineering and architecture that influenced Western civilization for centuries.'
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
                'topic' => 'Origin of World Religions',
                'explanation' => 'Buddhism originated in the Indian subcontinent in the 6th century BCE, founded by Siddhartha Gautama (the Buddha) and spreading throughout Asia.'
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
                'topic' => 'Medieval European Social Structure',
                'explanation' => 'Medieval European society was characterized by feudalism, a hierarchical system where lords granted land to vassals in exchange for military service and loyalty.'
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
                'topic' => 'Pre-Columbian American Civilizations',
                'explanation' => 'Before European conquest, the Americas were dominated by sophisticated civilizations including the Aztec, Inca, and Maya, each with complex political and social systems.'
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
                'topic' => 'Mongol Empire and Global Impact',
                'explanation' => 'The Mongol Empire had multiple impacts including destruction during conquest, facilitation of trade across Eurasia, and spread of diseases like the Black Death.'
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
                'topic' => 'Communication Technology',
                'explanation' => 'The telegraph, invented by Samuel Morse in the 1830s, revolutionized long-distance communication and laid the foundation for modern telecommunications.'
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
                'topic' => 'American Revolution',
                'explanation' => 'The American Revolution was primarily caused by colonial opposition to British taxation without representation in Parliament, violating principles of consent and self-governance.'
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
                'topic' => 'American Constitutional Development',
                'explanation' => 'The U.S. Constitution (1787) established the framework of American democracy with separation of powers, checks and balances, and federalism.'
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
                'topic' => 'Industrial Revolution Features',
                'explanation' => 'The Industrial Revolution was characterized by manufacturing mechanization, including factory systems, steam power, and mass production that transformed economic production.'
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
                'topic' => 'Theory of Evolution',
                'explanation' => 'Darwin\'s theory of evolution by natural selection, published in "On the Origin of Species" (1859), explained how species evolve through adaptation to their environment.'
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
                'topic' => 'The Enlightenment and Social Change',
                'explanation' => 'The Enlightenment promoted reason, individual rights, and skepticism toward traditional authority, inspiring political revolutions and social reforms across Europe and America.'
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
                'topic' => 'Labor Movement and Workers\' Rights',
                'explanation' => 'Socialism advocated for workers\' rights, including better working conditions, fair wages, and social welfare, challenging capitalist exploitation of labor.'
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
                'topic' => 'Irish Independence Movement',
                'explanation' => 'The Irish independence movement was driven by multiple factors including economic hardship under British rule, religious discrimination against Catholics, and nationalist aspirations for self-determination.'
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
                'topic' => 'Interwar Period Challenges',
                'explanation' => 'The interwar period was characterized by economic crisis (Great Depression), political instability (rise of fascism), and social tensions that set the stage for World War II.'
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
                'topic' => 'United Nations and International Organization',
                'explanation' => 'The United Nations was established in 1945 to maintain international peace and security, promote human rights, and facilitate international cooperation.'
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
                'topic' => 'Civil Rights Movement',
                'explanation' => 'The Civil Rights Movement (1950s-1960s) was characterized by nonviolent resistance, including marches, sit-ins, and boycotts, to challenge racial segregation and discrimination.'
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
                'topic' => 'Decolonization Outcomes',
                'explanation' => 'The main achievement of decolonization was political independence for dozens of former colonies in Asia and Africa, though economic and social challenges remained.'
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
                'topic' => 'Digital Revolution and Information Age',
                'explanation' => 'The digital revolution was characterized by information technology, including computers, internet, and digital communication that transformed society and economy.'
            ],

            // Questions 41-60 - Additional comprehensive questions for 2016
            [
                'question_text' => 'What was the main challenge of environmental protection?',
                'options' => [
                    'Economic development',
                    'Climate change',
                    'Population growth',
                    'All of the above'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Environmental Protection and Sustainability',
                'explanation' => 'Environmental protection faces multiple challenges including balancing economic development with sustainability, addressing climate change, and managing population growth impacts.'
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
                'topic' => 'Contemporary Global Economy',
                'explanation' => 'The contemporary global economy is characterized by global interdependence, with international trade, investment, and financial systems connecting economies worldwide.'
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
                'topic' => 'Post-Industrial Society',
                'explanation' => 'Post-industrial society is characterized by service sector growth, information-based economy, and knowledge work replacing manufacturing as the dominant economic activity.'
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
                'topic' => 'Modern International Relations',
                'explanation' => 'Modern international relations involve complex interactions including military conflicts, diplomatic cooperation, economic competition, and global governance.'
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
                'topic' => 'Women\'s Liberation Movement',
                'explanation' => 'The women\'s liberation movement achieved multiple advances including political equality through voting rights, economic independence through career opportunities, and social freedom from traditional gender roles.'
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
                'topic' => 'Contemporary African Development',
                'explanation' => 'Contemporary African development shows mixed outcomes with some countries achieving economic growth while others face political instability and social challenges.'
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
                'topic' => 'Urbanization Challenges',
                'explanation' => 'Urbanization presents multiple challenges including housing shortages, infrastructure development needs, and provision of social services for growing urban populations.'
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
                'topic' => 'Modern Education Systems',
                'explanation' => 'Modern education systems are characterized by diverse approaches including traditional methods, technology integration, and global educational standards.'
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
                'topic' => 'Contemporary Media Landscape',
                'explanation' => 'Contemporary media is characterized by digital convergence, where traditional print, broadcast, and online media merge into integrated digital platforms.'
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
                'topic' => 'Modern Healthcare Systems',
                'explanation' => 'Modern healthcare combines traditional medicine with technological advancement, preventive care, and evidence-based treatments to improve health outcomes.'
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
                'topic' => 'Population Growth Challenges',
                'explanation' => 'Population growth creates multiple challenges including resource depletion, environmental impact, and strain on social services and infrastructure.'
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
                'topic' => 'Contemporary International Development',
                'explanation' => 'Contemporary international development involves comprehensive approaches including economic aid, technical assistance, and capacity building to promote sustainable development.'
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
                'topic' => 'Modern Transportation Systems',
                'explanation' => 'Modern transportation systems integrate traditional rail networks, air travel, and digital connectivity to create comprehensive mobility solutions.'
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
                'topic' => 'Contemporary Energy Systems',
                'explanation' => 'Contemporary energy systems are characterized by mixed energy sources including fossil fuels, renewable energy, and nuclear power to meet diverse energy needs.'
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
                'topic' => 'Climate Change Challenges',
                'explanation' => 'Climate change presents multiple challenges including global warming, sea level rise, extreme weather events, and impacts on ecosystems and human societies.'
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
                'topic' => 'Modern Governance Systems',
                'explanation' => 'Modern governance systems show mixed characteristics including democratic participation, technological administration, and varying degrees of authoritarian control.'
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
                'topic' => 'Human Rights Movements',
                'explanation' => 'Human rights movements achieved multiple advances including legal recognition of rights, greater social acceptance, and increased political representation for marginalized groups.'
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
                'topic' => 'Contemporary Social Change',
                'explanation' => 'Contemporary social change involves complex interactions between traditional values, global influences, and local adaptations that shape modern societies.'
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
                'topic' => 'Modern Scientific Development',
                'explanation' => 'Modern science is characterized by integrated approaches combining theoretical research, applied technology, and international collaboration to advance knowledge.'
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
                'topic' => 'Contemporary Cultural Exchange',
                'explanation' => 'Contemporary cultural exchange is characterized by cultural diversity, global interaction, local preservation of traditions, and complex patterns of cultural influence.'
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
                'topic' => 'Sustainable Development Challenges',
                'explanation' => 'Sustainable development requires balancing economic growth, environmental protection, and social equity to meet present needs without compromising future generations.'
            ],

            // Questions 61-80 - More comprehensive questions for 2016
            [
                'question_text' => 'What was the main contribution of the printing press to European society?',
                'options' => [
                    'Military conquest',
                    'Literacy and knowledge dissemination',
                    'Agricultural improvement',
                    'Religious uniformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Printing Press and Knowledge Revolution',
                'explanation' => 'The printing press revolutionized European society by increasing literacy, facilitating knowledge dissemination, and enabling the spread of ideas that fueled religious and political reform.'
            ],
            [
                'question_text' => 'Which characterized the relationship between science and religion during the Scientific Revolution?',
                'options' => [
                    'Complete harmony',
                    'Total conflict',
                    'Complex interaction',
                    'Mutual isolation'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Science and Religion in Early Modern Period',
                'explanation' => 'The relationship between science and religion during the Scientific Revolution was complex, involving both conflicts and accommodations as new scientific ideas challenged traditional religious worldviews.'
            ],
            [
                'question_text' => 'What was the main impact of the Columbian Exchange on the Americas?',
                'options' => [
                    'Economic prosperity only',
                    'Demographic catastrophe and cultural transformation',
                    'Political unity',
                    'Technological advancement'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Columbian Exchange Impact on Americas',
                'explanation' => 'The Columbian Exchange caused a demographic catastrophe in the Americas due to disease, while also facilitating cultural transformation through the exchange of plants, animals, and technologies.'
            ],
            [
                'question_text' => 'Which characterized the Atlantic slave trade?',
                'options' => [
                    'Voluntary migration',
                    'Forced labor and human tragedy',
                    'Cultural exchange',
                    'Economic cooperation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Atlantic Slave Trade',
                'explanation' => 'The Atlantic slave trade was characterized by forced labor and human tragedy, involving the capture and transportation of millions of Africans under brutal conditions.'
            ],
            [
                'question_text' => 'What was the main feature of the Enlightenment philosophy?',
                'options' => [
                    'Religious dogma',
                    'Reason and empirical inquiry',
                    'Traditional authority',
                    'Mystical knowledge'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Enlightenment Philosophy',
                'explanation' => 'Enlightenment philosophy emphasized reason and empirical inquiry, challenging traditional authority and religious dogma with rational analysis and scientific methods.'
            ],
            [
                'question_text' => 'Which characterized the relationship between European powers and Asian civilizations?',
                'options' => [
                    'European dominance only',
                    'Cultural exchange and power dynamics',
                    'Asian isolation',
                    'Mutual respect'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Euro-Asian Relations in Early Modern Period',
                'explanation' => 'Relations between European powers and Asian civilizations involved complex cultural exchange and shifting power dynamics, with European influence growing over time.'
            ],
            [
                'question_text' => 'What was the main achievement of the Glorious Revolution in England?',
                'options' => [
                    'Absolute monarchy',
                    'Constitutional monarchy',
                    'Military conquest',
                    'Religious uniformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Glorious Revolution',
                'explanation' => 'The Glorious Revolution (1688) established constitutional monarchy in England by limiting royal power and establishing parliamentary supremacy without bloodshed.'
            ],
            [
                'question_text' => 'Which characterized the Ottoman Empire at its peak?',
                'options' => [
                    'Military weakness',
                    'Cultural diversity and administrative efficiency',
                    'Economic isolation',
                    'Religious intolerance'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ottoman Empire at Peak',
                'explanation' => 'At its peak, the Ottoman Empire was characterized by cultural diversity, administrative efficiency, military strength, and relative religious tolerance.'
            ],
            [
                'question_text' => 'What was the main impact of the Protestant Reformation on European society?',
                'options' => [
                    'Religious unity',
                    'Religious division and social change',
                    'Economic stagnation',
                    'Cultural isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Protestant Reformation Social Impact',
                'explanation' => 'The Protestant Reformation caused religious division across Europe and led to significant social changes including wars of religion and new forms of religious expression.'
            ],
            [
                'question_text' => 'Which characterized the Scientific Revolution\'s methodology?',
                'options' => [
                    'Traditional authority',
                    'Empirical observation and experimentation',
                    'Centralized royal power',
                    'Democratic participation',
                    'Religious authority'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Absolutist State',
                'explanation' => 'The absolutist state was characterized by centralized royal power, where monarchs claimed divine right to rule and controlled all aspects of government without constitutional limitations.'
            ],
            [
                'question_text' => 'Which characterized the Dutch Golden Age?',
                'options' => [
                    'Military conquest',
                    'Economic prosperity and cultural achievement',
                    'Religious persecution',
                    'Political isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Dutch Golden Age',
                'explanation' => 'The Dutch Golden Age (17th century) was characterized by economic prosperity through trade and finance, cultural achievement in arts and science, and relative religious tolerance.'
            ],
            [
                'question_text' => 'What was the main contribution of the Enlightenment to political thought?',
                'options' => [
                    'Support for absolutism',
                    'Ideas of democracy and human rights',
                    'Religious authority',
                    'Traditional hierarchy'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Enlightenment Political Thought',
                'explanation' => 'The Enlightenment contributed ideas of democracy, human rights, separation of powers, and constitutional government that influenced revolutionary movements worldwide.'
            ],
            [
                'question_text' => 'Which characterized the relationship between Europe and the Ottoman Empire?',
                'options' => [
                    'Continuous peace',
                    'Military conflict and diplomatic relations',
                    'Economic isolation',
                    'Cultural uniformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Euro-Ottoman Relations',
                'explanation' => 'Relations between Europe and the Ottoman Empire involved military conflicts, diplomatic negotiations, trade relationships, and cultural exchanges over centuries.'
            ],
            [
                'question_text' => 'What was the main impact of the Agricultural Revolution?',
                'options' => [
                    'Food shortages',
                    'Increased food production and population growth',
                    'Rural depopulation',
                    'Economic decline'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Agricultural Revolution Impact',
                'explanation' => 'The Agricultural Revolution increased food production through improved farming techniques, leading to population growth and supporting urbanization and industrialization.'
            ],
            [
                'question_text' => 'Which characterized the early modern period?',
                'options' => [
                    'Medieval stagnation',
                    'Global exploration and cultural transformation',
                    'Technological isolation',
                    'Political unity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Early Modern Period',
                'explanation' => 'The early modern period (1500-1800) was characterized by global exploration, cultural transformation through Renaissance and Reformation, and the beginnings of modern state formation.'
            ],
            [
                'question_text' => 'What was the main feature of the mercantilist economic system?',
                'options' => [
                    'Free trade',
                    'State control and wealth accumulation',
                    'International cooperation',
                    'Economic equality'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Mercantilist Economic System',
                'explanation' => 'Mercantilism was characterized by state control of economic activity and wealth accumulation through favorable trade balances, colonial exploitation, and protectionist policies.'
            ],
            [
                'question_text' => 'Which characterized the Catholic Counter-Reformation?',
                'options' => [
                    'Acceptance of Protestant ideas',
                    'Internal reform and response to Protestantism',
                    'Global interconnectedness and colonization',
                    'Cultural stagnation',
                    'Economic decline'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Age of Exploration Impact',
                'explanation' => 'The Age of Exploration created global interconnectedness through new trade routes and colonization, while also leading to cultural exchange and conflict.'
            ],
            [
                'question_text' => 'Which characterized the relationship between science and technology in the modern era?',
                'options' => [
                    'Separate development',
                    'Mutual reinforcement and integration',
                    'Scientific dominance',
                    'Technological isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Science and Technology Relationship',
                'explanation' => 'In the modern era, science and technology have developed through mutual reinforcement and integration, with scientific discoveries enabling technological innovations and technology facilitating scientific research.'
            ],
            [
                'question_text' => 'What was the main challenge of modern nation-building?',
                'options' => [
                    'Economic prosperity only',
                    'National identity and state formation',
                    'Cultural uniformity',
                    'International cooperation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Nation-Building',
                'explanation' => 'Modern nation-building involves creating national identity and establishing effective state institutions, often through education, language standardization, and political integration.'
            ],
            [
                'question_text' => 'Which characterized the relationship between tradition and modernity?',
                'options' => [
                    'Complete rejection',
                    'Integration and transformation',
                    'Mutual isolation',
                    'Religious conflict'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Tradition and Modernity',
                'explanation' => 'The relationship between tradition and modernity involves integration and transformation, where traditional elements are adapted to modern contexts rather than being completely rejected.'
            ],
            [
                'question_text' => 'What was the main feature of modern education?',
                'options' => [
                    'Religious instruction only',
                    'Secular knowledge and critical thinking',
                    'Military training',
                    'Agricultural skills'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Education Systems',
                'explanation' => 'Modern education emphasizes secular knowledge and critical thinking, preparing students for participation in democratic society and modern economy.'
            ],
            [
                'question_text' => 'Which characterized the development of modern democracy?',
                'options' => [
                    'Rapid establishment',
                    'Gradual evolution and expansion',
                    'Universal acceptance',
                    'Military imposition'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Democratic Development',
                'explanation' => 'Modern democracy developed through gradual evolution and expansion of political participation, from limited voting rights to universal suffrage over centuries.'
            ],

            // Questions 81-100 - Final comprehensive questions for 2016
            [
                'question_text' => 'What was the main impact of the Industrial Revolution on society?',
                'options' => [
                    'Preservation of traditional society',
                    'Transformation of social structure and economy',
                    'Religious revival',
                    'Political stability'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Industrial Revolution Social Impact',
                'explanation' => 'The Industrial Revolution transformed social structure and economy through urbanization, new class formations, and changes in work patterns and family life.'
            ],
            [
                'question_text' => 'Which characterized the relationship between capitalism and democracy?',
                'options' => [
                    'Mutual exclusion',
                    'Complex interaction and support',
                    'Complete harmony',
                    'Constant conflict'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Capitalism and Democracy Relationship',
                'explanation' => 'The relationship between capitalism and democracy involves complex interaction, with capitalism supporting economic freedom while democracy provides political framework for market operations.'
            ],
            [
                'question_text' => 'What was the main feature of modern nationalism?',
                'options' => [
                    'Local identity only',
                    'National unity and sovereignty',
                    'International cooperation',
                    'Cultural homogeneity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Nationalism',
                'explanation' => 'Modern nationalism emphasizes national unity and sovereignty, seeking to create nation-states with unified populations, governments, and territories.'
            ],
            [
                'question_text' => 'Which characterized the development of modern science?',
                'options' => [
                    'Individual genius only',
                    'Institutional collaboration and specialization',
                    'Religious guidance',
                    'Philosophical speculation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Scientific Development',
                'explanation' => 'Modern science developed through institutional collaboration and specialization, with universities, research institutes, and professional societies advancing knowledge collectively.'
            ],
            [
                'question_text' => 'What was the main impact of globalization on culture?',
                'options' => [
                    'Cultural isolation',
                    'Cultural exchange and hybridization',
                    'Cultural uniformity',
                    'Traditional preservation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Globalization Cultural Impact',
                'explanation' => 'Globalization has led to cultural exchange and hybridization, creating new cultural forms through interaction between diverse cultural traditions.'
            ],
            [
                'question_text' => 'Which characterized modern environmental consciousness?',
                'options' => [
                    'Exploitation of resources',
                    'Conservation and sustainability',
                    'Economic priority',
                    'Industrial development'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Environmental Consciousness',
                'explanation' => 'Modern environmental consciousness emphasizes conservation and sustainability, recognizing the need to protect natural resources and ecosystems for future generations.'
            ],
            [
                'question_text' => 'What was the main challenge of modern urbanization?',
                'options' => [
                    'Rural development',
                    'Infrastructure and social services',
                    'Agricultural productivity',
                    'Population distribution'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Urbanization Challenges',
                'explanation' => 'Modern urbanization faces challenges in providing adequate infrastructure and social services to growing urban populations, including housing, transportation, and healthcare.'
            ],
            [
                'question_text' => 'Which characterized the development of modern media?',
                'options' => [
                    'State control only',
                    'Diverse platforms and global reach',
                    'Print dominance',
                    'Local focus'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Media Development',
                'explanation' => 'Modern media has developed through diverse platforms including print, broadcast, and digital media with global reach, transforming how information is disseminated.'
            ],
            [
                'question_text' => 'What was the main impact of technology on modern society?',
                'options' => [
                    'Minimal change',
                    'Transformation of communication and production',
                    'Traditional preservation',
                    'Social stability'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Technology Impact on Modern Society',
                'explanation' => 'Technology has transformed modern society through revolutionizing communication, production methods, transportation, and nearly every aspect of daily life.'
            ],
            [
                'question_text' => 'Which characterized modern international cooperation?',
                'options' => [
                    'National isolation',
                    'Multinational institutions and agreements',
                    'Religious healing',
                    'Natural remedies'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Healthcare Systems',
                'explanation' => 'Modern healthcare is characterized by scientific medicine, evidence-based treatments, public health initiatives, and advanced medical technologies.'
            ],
            [
                'question_text' => 'Which characterized the development of modern transportation?',
                'options' => [
                    'Animal power only',
                    'Mechanical and digital systems',
                    'Human labor',
                    'Natural movement'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Transportation Systems',
                'explanation' => 'Modern transportation has developed through mechanical systems like automobiles and aircraft, and increasingly through digital systems for traffic management and navigation.'
            ],
            [
                'question_text' => 'What was the main challenge of modern communication?',
                'options' => [
                    'Limited reach',
                    'Information overload and privacy',
                    'Slow transmission',
                    'Cultural barriers'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Communication Challenges',
                'explanation' => 'Modern communication faces challenges including information overload, privacy concerns, and maintaining meaningful human connection in digital environments.'
            ],
            [
                'question_text' => 'Which characterized the development of modern education?',
                'options' => [
                    'Elite education only',
                    'Mass education and lifelong learning',
                    'Religious instruction',
                    'Apprenticeship systems'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Education Development',
                'explanation' => 'Modern education has developed toward mass education systems and lifelong learning opportunities, emphasizing literacy, critical thinking, and skills for modern economy.'
            ],
            [
                'question_text' => 'What was the main impact of modern technology on employment?',
                'options' => [
                    'No change',
                    'Job transformation and creation',
                    'Job elimination only',
                    'Traditional preservation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Technology Impact on Employment',
                'explanation' => 'Modern technology has transformed employment by eliminating some jobs while creating new ones, requiring continuous skill development and adaptation to changing labor markets.'
            ],
            [
                'question_text' => 'Which characterized modern economic systems?',
                'options' => [
                    'Simple barter',
                    'Complex financial markets and global trade',
                    'Local production only',
                    'Agricultural economy'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Economic Systems',
                'explanation' => 'Modern economic systems are characterized by complex financial markets, global trade networks, and sophisticated mechanisms for capital allocation and risk management.'
            ],
            [
                'question_text' => 'What was the main feature of modern social movements?',
                'options' => [
                    'Local issues only',
                    'Global networks and digital activism',
                    'Traditional methods',
                    'Government control'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Social Movements',
                'explanation' => 'Modern social movements utilize global networks and digital activism to organize campaigns and advocate for change across national boundaries.'
            ],
            [
                'question_text' => 'Which characterized the development of modern family structures?',
                'options' => [
                    'Traditional extended families',
                    'Diverse family forms and smaller households',
                    'Patriarchal systems',
                    'Agricultural communities'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Family Structures',
                'explanation' => 'Modern family structures have diversified beyond traditional extended families to include smaller households, single-parent families, and various other family forms.'
            ],
            [
                'question_text' => 'What was the main impact of modern technology on culture?',
                'options' => [
                    'Cultural preservation only',
                    'Cultural transformation and globalization',
                    'Traditional maintenance',
                    'Local isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Technology Impact on Culture',
                'explanation' => 'Modern technology has transformed culture through globalization, creating new forms of cultural expression while challenging traditional cultural boundaries.'
            ],
            [
                'question_text' => 'Which characterized the development of modern governance?',
                'options' => [
                    'Absolute monarchy',
                    'Democratic participation and accountability',
                    'Military rule',
                    'Traditional authority'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Governance Systems',
                'explanation' => 'Modern governance systems emphasize democratic participation, political accountability, rule of law, and protection of individual rights.'
            ],
            [
                'question_text' => 'What was the main challenge of modern environmental protection?',
                'options' => [
                    'Local issues only',
                    'Global cooperation and sustainable development',
                    'Economic growth priority',
                    'Technological solutions'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Environmental Protection',
                'explanation' => 'Modern environmental protection requires global cooperation and sustainable development approaches to address climate change, biodiversity loss, and other global environmental challenges.'
            ],
            [
                'question_text' => 'Which characterized the development of modern human rights?',
                'options' => [
                    'Limited rights only',
                    'Universal rights and international protection',
                    'National sovereignty',
                    'Traditional customs'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Human Rights Development',
                'explanation' => 'Modern human rights have developed toward universal rights recognized internationally, with legal protection through international institutions and national constitutions.'
            ],
            [
                'question_text' => 'What was the main feature of modern scientific knowledge?',
                'options' => [
                    'Static and complete',
                    'Dynamic and evolving',
                    'Limited to natural sciences',
                    'Based on tradition'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Modern Scientific Knowledge',
                'explanation' => 'Modern scientific knowledge is dynamic and evolving, continuously expanding through research, discovery, and revision of existing theories based on new evidence.'
            ]
        ];
    }
}
