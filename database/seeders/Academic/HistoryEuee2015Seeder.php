<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoryEuee2015Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2015 History EUEE questions...');
            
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
            
            // Find or create History topic
            $historyTopic = Topic::where('topic_name', 'History')->first();
            if (!$historyTopic) {
                $historyTopic = Topic::create([
                    'topic_name' => 'History',
                ]);
            }
            
            // Find or create 2015 History EUEE exam
            $exam = Exam::where('exam_title', '2015 History EUEE Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2015 History EUEE Examination',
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
                $this->command->info("Successfully seeded " . count($questions) . " 2015 History EUEE questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2015 History EUEE: ' . $e->getMessage());
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            [
                'question_text' => 'Which one of the following was a factor for the Oromo population movement of the 16th century?',
                'options' => [
                    'The desire to expand Oromo religion',
                    'The desire to find new pastures for cattle',
                    'The need to expand the tax base of the Oromo',
                    'The demand to establish political control over new areas'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What challenge did Emperor Serse Dingil face beyond the Mereb River in the 1570s?',
                'options' => [
                    'Turkish expansionism',
                    'Disobedience from the na\'ibs of Arkiko',
                    'Mutiny among royal regiments in the province',
                    'Rebellion by local people'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What achievements earned Iyasu I the nickname "Iyasu the Great"?',
                'options' => [
                    'The successful campaign against the Funj Sultanate in the west',
                    'Revision of works related to the legal code and taxation',
                    'Introduction of new forms of architecture in the city of Gondar',
                    'Restoration of Gondarine rule over south-western Ethiopia'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What helped the Ching (Qing) dynasty in China to gain the support of the indigenous Han ruling class?',
                'options' => [
                    'The continuation of Chinese administrative practices by the Ching',
                    'The successful rejection of the "Unequal Treaties" by the Ching',
                    'The reduction of the tax on the Chinese peasantry',
                    'The opening of China for foreign trade and civilization by the Ching'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What was the fundamental source of conflict between Charles I and the English Short Parliament?',
                'options' => [
                    'Disagreement on the authority of the king to sign treaties without consulting Parliament',
                    'Dispute as to whether or not Presbyterians can be head of the English Church',
                    'Disagreement on the nature of union between England and Scotland',
                    'Dispute over raising taxes to suppress the rebellion in Scotland'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which of the following is a dominant idea among Enlightenment thinkers?',
                'options' => [
                    'Man can attain salvation only through good work',
                    'Humans can achieve progress through the application of reason',
                    'Democracy is the best form of government',
                    'Religion is important for social cohesion'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What was behind the outbreak of the Latin American revolutions in the early 19th century?',
                'options' => [
                    'Implementation of the Monroe Doctrine by the US',
                    'Re-division of Latin America between the Spanish and Portuguese',
                    'Decline of French rule in the Atlantic colonies',
                    'Ideas generated by the Enlightenment thinkers'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What was the common feature of the 1848 revolutions in Europe?',
                'options' => [
                    'They were inspired by the idea of establishing a liberal government',
                    'They were primarily led by a coalition of youth groups and bourgeoisie',
                    'They drew inspiration from the successful revolutions in America',
                    'They ultimately failed because of divisions among the leadership on future goals'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Who was responsible for the end of the Funj Sultanate?',
                'options' => [
                    'The Abdallabi',
                    'Iyasu II',
                    'Amara Dunqas',
                    'Mohammed Ali'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following explains Egypt\'s prosperity under the Mamluks?',
                'options' => [
                    'The successful participation of Egypt in the Crusades',
                    'The decline of Ottoman control over the Mediterranean',
                    'Egypt\'s participation in the trans-Saharan trade',
                    'The construction of a canal across the Red Sea'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which of the following people was responsible for invading India in the 14th century?',
                'options' => [
                    'The Han',
                    'The Arabs',
                    'The Mongols',
                    'The Huns'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following is a Central Cushitic language?',
                'options' => [
                    'Gedeo',
                    'Burji',
                    'Beja',
                    'Bilen'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Where was the ancient state of Punt located?',
                'options' => [
                    'The Eastern coast of the Red Sea',
                    'In Northeast Africa',
                    'On the Swahili Coast',
                    'Along the Ethio-Sudan borderlands'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What factors facilitated the rise of the Zagwe Dynasty?',
                'options' => [
                    'The popularity that the Agaw gained because of the rock hewn churches',
                    'The increased interaction of the Agaw elite with the Aksumite court',
                    'The spread of Christianity among the Agaw populations',
                    'The shift of the major trade routes from Massawa to Zeila'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following was characteristic of Renaissance Humanism?',
                'options' => [
                    'Desire to recreate the Roman Empire',
                    'Study of classical Islamic literature',
                    'Focus on how to achieve salvation',
                    'Interest in everyday human conditions'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'How did the Solomonic rulers of the medieval period in Ethiopia try to solve the problem of royal succession?',
                'options' => [
                    'By inventing a system of a caretaker administration...',
                    'By designing a system in which the decisions of the Church leaders...',
                    'By developing a prison system for male royal descendants...',
                    'By establishing a clear rule of succession'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following was a characteristic feature of the Muslim sultanates of Medieval Ethiopia?',
                'options' => [
                    'Their economy was mainly dependent on trade',
                    'Their rulers exercised limited power and authority',
                    'Their populations were made up of Muslims and Christians',
                    'Their ruling class were immigrants from Arabia'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following is true about the Kingdom of Kafa?',
                'options' => [
                    'It was ruled by a king who had limited power',
                    'It was created by invaders from neighbouring Enarya',
                    'It had a dynasty that came from the Manjo clan',
                    'It had developed an efficient system of defending its territory'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What was the main cause for the expansion of the Christian kingdom during the medieval period?',
                'options' => [
                    'Determination to restore the lost territories of the Aksumites',
                    'Ambition to acquire slaves for export to Arabia',
                    'Desire to expand its resource base',
                    'The need to expand Christianity'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following factors intensified the conflict between the Christian kingdom and the Sultanate of Adal in the 15th and early 16th centuries?',
                'options' => [
                    'The shift of the Christian political center to Shewa',
                    'The introduction of new weapons like muskets',
                    'The establishment of the Turks along the Red Sea coast',
                    'The pressure created by the migration of lowland pastoralists'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What was the factor that led to the decline of the gada institution among the Oromo of the Gibe region?',
                'options' => [
                    'Political influence of Sudanese states of the Ethio-Sudan border',
                    'The shift of the economy from pastoralism to agriculture',
                    'Warfare and the rise of powerful war leaders',
                    'The conquest of the region by the forces of Menelik'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which of the following is NOT a correct description of long-distance trade routes of 19th century Ethiopia?',
                'options' => [
                    'Jiren-Rogge-Harar-Massawa',
                    'Basso-Darita-Gonder-Metema',
                    'Jiren-Seka-Soddo-Aliya Amba',
                    'Bonga-Jiren-Asendabo-Darita'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What was Giuseppe Garibaldi\'s role in the unification of Italy?',
                'options' => [
                    'He brought together the Pope and Cavour to work for unification',
                    'He inspired and led a popular uprising for Italian unification',
                    'He secured Napoleon III\'s diplomatic support for Italian unification',
                    'He deepened Italian national consciousness through his writings'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'How did the Congress of Vienna of 1815 lay the ground for the German unification?',
                'options' => [
                    'It made Prussia the leading German state of the confederation',
                    'It brought the different German states under one customs union',
                    'It made German an official language for the confederation',
                    'It created a German confederation led by Austria'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following was a consequence of the American Civil War?',
                'options' => [
                    'Industrialization of American economy',
                    'Colonization of the south by the north',
                    'Toleration of slavery in some parts of the south',
                    'End of racism across the whole of the United States'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which of the following processes contributed to the emergence of the "Eastern Question"?',
                'options' => [
                    'The discovery of oil in territories ruled by the Ottoman Empire',
                    'The rivalry between the Ottomans and Russians for control of the Mediterranean',
                    'The spread of nationalism among the Slavic peoples of the Ottoman Empire',
                    'The expansion of the Austrian Empire to lands that were previously under the control of the Ottomans'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'How did Tewodros II come to power?',
                'options' => [
                    'By defeating his opponents through military means',
                    'By gaining the support of the Orthodox Church',
                    'By claiming he was the Tewodros of The Fikaré lyesus',
                    'By using British diplomatic support'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What was the significance of the Battle of Assam for Kassa Mircha of Tigray?',
                'options' => [
                    'It convinced the British to support him in his bid to become emperor',
                    'It helped him defeat a major rival and hence become emperor',
                    'It convinced him to modernize his army if he wanted to become emperor',
                    'It helped him become the sole governor of the province of Tigray'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What strategy did Menelik use in his expansion to the south prior to 1889?',
                'options' => [
                    'Overwhelming force across the whole region',
                    'Force for state societies but negotiation among non-state peoples',
                    'A combination of diplomacy and force across the whole region',
                    'Peaceful methods among Christians but force in non-Christian areas'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Why did Article 17 of the Wuchale Treaty become a source of conflict between Ethiopia and Italy?',
                'options' => [
                    'Because the Italian version stated that Ethiopia has agreed to become an Italian protectorate',
                    'Because the Amharic and Italian versions did not agree on the boundaries of the two states',
                    'Because the Italian version suggested that Menelik had agreed to give Mereb Melash to Italy',
                    'Because the Amharic and Italian versions did not agree how long Italy should stay at Massawa'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following southern states exercised extensive influence in areas south of the Abbay before the 14th century?',
                'options' => [
                    'Damot',
                    'Bizamo',
                    'Hadiya',
                    'Enarea'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following was a feature of European society during the "Dark Ages"?',
                'options' => [
                    'The movement of large number of people from the countryside to the cities',
                    'The decline of Christianity and rise of traditional religious beliefs',
                    'The rise in the power of local rulers at the expense of kings and emperors',
                    'The shift of regional political power from Italy northwards to Scandinavia'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following was a feature of early capitalism in Europe?',
                'options' => [
                    'The withdrawal of the special privileges granted to cities by rulers',
                    'The growth of conflict between states and merchants over control of markets',
                    'The shift of the economy from trading to banking and manufacturing',
                    'The rise in importance of the bourgeoisie in economic and cultural life'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What was the cause of the conflict between the Christian highland kingdom and the Muslim sultanates in the Medieval period?',
                'options' => [
                    'The desire of the ruling classes to collect war booty',
                    'The determination by both parties to spread their religions',
                    'The desire to control the lucrative Zeila trade route',
                    'The need to control the salt producing regions of Afar'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following was NOT a consequence of the Oromo population movement of the 16th century?',
                'options' => [
                    'The adoption of aspects of the gada system by the Christian state',
                    'The shift of some Oromo people to sedentary agriculture',
                    'The assimilation of large number of groups by the Oromo',
                    'The loss of territory by the Christian highland kingdom'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Why did the Jesuits fail to keep Ethiopia a Catholic country during the reign of Susenyos? Because:',
                'options' => [
                    'they failed to bring in the military support they had promised',
                    'their attempt led to widespread opposition by the population',
                    'they sought to secure the support of the nobility for their cause',
                    'they disagreed with Susenyos over the abolition of the tabot'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following southern African peoples were cattle herders?',
                'options' => [
                    'The Khoi',
                    'The Hausa',
                    'The Swahili',
                    'The San'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following was a term used for the second phase of the Trans-Atlantic slave trade?',
                'options' => [
                    'Legitimate slave trade',
                    'Free Slave trade',
                    'Pirratic Slave trade',
                    'Monopolistic slave trade'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which one of the following was a distinct feature of industrial capitalism in Europe in the 19th century?',
                'options' => [
                    'The emergence of big share companies that traded all over the world',
                    'The transformation of communication through advances in air transportation',
                    'The replacement of human and animal labor by new inanimate sources of power',
                    'The shift of production from the factory to household workshops'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What was the fundamental cause of the American War of Independence?',
                'options' => [
                    'The formation of closer relationship with the French by the colonists',
                    'Attempts by the British to tighten control over the colonies',
                    'Opposition by the colonies to British policy on slavery',
                    'The unpopularity of George III in the colonies'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following is true about modernization in Ethiopia under Menelik II?',
                'options' => [
                    'It failed mainly for lack of finance',
                    'It was not supported by large sections of the population',
                    'It was advanced by the Cabinet established in 1907',
                    'It was limited to the building of schools by foreign missionaries'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'What was the consequence of Bismarck\'s system of alliances for European politics?',
                'options' => [
                    'It helped Germany expand its influence in Europe as well as Asia',
                    'It encouraged resort to diplomacy rather than war',
                    'It established a balance of forces in Europe, thus averting war',
                    'It led to the establishment of two hostile military camps in Europe'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which of the following was a consequence of the First World War?',
                'options' => [
                    'The establishment of British and French dominance in the Middle East',
                    'The partition of Poland among the victorious powers',
                    'The strengthening of the Austrian and Czarist empires',
                    'The complete break-up of the German army and navy'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Why did the Russian working class support the 1917 Revolution? Because:',
                'options' => [
                    'Conscription of workers had been introduced',
                    'Living conditions of workers had worsened',
                    'Many conscript workers had lost their lives',
                    'the Czar had imposed a war tax on workers'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What strategy did Italy use to undermine Ethiopian unity before the invasion of 1935?',
                'options' => [
                    'Preventing Ethiopia from producing arms locally',
                    'Signing a treaty of peace and friendship with Ethiopia',
                    'Bribing Ethiopian officials to weaken the imperial government',
                    'Supporting Ethiopia\'s application to the League of Nations'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Why was the Fascist rule limited largely to the urban centers during the period of Italian occupation of Ethiopia?',
                'options' => [
                    'the small Italian army could only control the towns',
                    'the countryside was a base for the resistance',
                    'urban services were concentrated in the towns',
                    'Italian soldiers hated service in the countryside'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What was the fundamental factor for the outbreak of the Second World War?',
                'options' => [
                    'The spread of racism in Germany and Italy',
                    'The arms race between the Triple Alliance and the Triple Entente',
                    'The feeling of victimhood felt by Germans about the Versailles Treaty',
                    'The policy of appeasement pursued by Britain and France'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which of the following describes the "Great Purge" in the Soviet Union?',
                'options' => [
                    'A campaign to improve agricultural production',
                    'Stalin\'s attempt to eliminate political rivals and "enemies of the people"',
                    'The relocation of industrial plants to the east',
                    'The movement to secularize the Soviet state'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'The 1930 Salt March in India was led by:',
                'options' => [
                    'Jawaharlal Nehru',
                    'Mahatma Gandhi',
                    'Muhammad Ali Jinnah',
                    'Subhas Chandra Bose'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following countries was a member of the Warsaw Pact?',
                'options' => [
                    'Hungary',
                    'Turkey',
                    'Greece',
                    'Norway'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'How does a historian establish the value of a source for his work?',
                'options' => [
                    'By carrying out a critical evaluation of the source he/she uses',
                    'By making sure that the source comes from a national archive',
                    'By checking it out against books written on a related subject',
                    'By making sure that the source has been used by other historians'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'Which one of the following has been a limitation of Ethiopian historiography?',
                'options' => [
                    'Focus on the pre-modern period rather than the modern period',
                    'Heavy dependence on oral sources rather than documents',
                    'Heavy emphasis on political history than other kinds of history',
                    'Focus on the history of the masses than elite members of society'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'In which of the following regions did the earliest human ancestors evolve?',
                'options' => [
                    'The Middle East',
                    'East Africa',
                    'Central Asia',
                    'Western Europe'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'The transition from hunting and gathering to sedentary farming is known as the:',
                'options' => [
                    'Paleolithic Revolution',
                    'Neolithic Revolution',
                    'Mesolithic Transition',
                    'Industrial Revolution'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'What is the key idea of the theory of Oriental Despotism?',
                'options' => [
                    'That states emerged from the necessity of control over trade routes',
                    'That states came into being as a result of war among despotic tribal leaders',
                    'That states emerged out of the necessity of organizing irrigation works',
                    'That early states first emerged in the Orient'
                ],
                'correct_answer' => 2
            ],
            [
                'question_text' => 'Which one of the following is an achievement in Egypt during the New Kingdom?',
                'options' => [
                    'The unification of upper and lower Egypt',
                    'The development of ideas about the afterlife',
                    'The invention of the "nomes" as units of administration',
                    'The expansion of the empire to parts of Asia and Africa'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'Which one of the following is an achievement of Sumerian civilization?',
                'options' => [
                    'The invention of a monotheistic religion',
                    'The development of the first writing system (Cuneiform)',
                    'The construction of the Great Pyramids',
                    'The creation of the first postal system'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which civilization is credited with the development of the "Polis" (City-state)?',
                'options' => [
                    'Ancient Greece',
                    'Ancient Rome',
                    'The Phoenicians',
                    'The Persians'
                ],
                'correct_answer' => 0
            ],
            [
                'question_text' => 'What role did the Catholic Church play in Europe during the early Middle Ages?',
                'options' => [
                    'As a home for the development of democratic ideas',
                    'As a supporter of capitalistic enterprises',
                    'As a protector of the rights of peasants and serfs',
                    'As a center of culture and learning'
                ],
                'correct_answer' => 3
            ],
            [
                'question_text' => 'What was the battle that led to the end of the Persian Empire in the 7th century?',
                'options' => [
                    'The Battle of Karbala',
                    'The Battle of Nihawand',
                    'The Battle of Tours',
                    'The Battle of Qadesiyya'
                ],
                'correct_answer' => 1
            ],
            [
                'question_text' => 'Which of the following helped Italy achieve unification in the 19th century?',
                'options' => [
                    'The adoption of a policy of neutrality by Cavour in the Crimean War',
                    'The weakening of the power of the Pope in Europe',
                    'The spread of Italian nationalism in the Peninsula',
                    'The support of France and Austria to the Italian cause'
                ],
                'correct_answer' => 2
            ]
        ];
    }
}
