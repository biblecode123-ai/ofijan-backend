<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoryEuee2017Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2017 History EUEE questions...');
            
            // Find or create grade 12 social exam category
            $category = ExamCategory::firstOrCreate(
                ['slug' => 'grade-12-social'],
                [
                    'name' => 'Grade 12-social',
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
            
            // Find or create 2017 History EUEE exam
            $exam = Exam::where('exam_title', '2017 History EUEE Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2017 History EUEE Examination',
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
                $this->command->info("Successfully seeded " . count($questions) . " 2017 History EUEE questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2017 History EUEE questions: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            // Questions 1-20 from 2017 EUEE History
            [
                'question_text' => 'Which one of the following is a primary source for historians?',
                'options' => [
                    'Oral traditions',
                    'History books',
                    'Eyewitness accounts',
                    'Novels'
                ],
                'correct_answer' => 2, // C
                'topic' => 'The Study of History and Historical Sources',
                'explanation' => 'Primary sources are original materials created at the time of an event by someone who experienced it directly. Eyewitness accounts provide first-hand testimony that serves as raw data for historical analysis.'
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
                'topic' => 'Human Evolution and Prehistoric Ethiopia',
                'explanation' => 'The Lower Awash Valley and the Omo Valley are globally recognized for yielding some of the oldest and most significant fossil remains of the genus Homo, contributing greatly to our understanding of human origins.'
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
                'topic' => 'Ancient States in the Horn of Africa',
                'explanation' => 'Ancient Egyptian inscriptions and reliefs describe elaborate trade expeditions to the Land of Punt to acquire gold, aromatic resins (like frankincense and myrrh), and ivory.'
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
                'topic' => 'Ancient World Civilizations',
                'explanation' => 'Chinese civilization began along the Yellow River (Huang He), where the deposit of fertile loess soil supported the early development of agriculture and settled society.'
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
                'topic' => 'Common Features of Ancient Civilizations',
                'explanation' => 'While their scripts differed—hieroglyphics in Egypt, cuneiform in Mesopotamia, and logograms in China—each of these early civilizations independently developed a writing system to record laws, taxes, and history.'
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
                'topic' => 'The Aksumite Empire and Christianity',
                'explanation' => 'Following the conversion of King Ezana in the mid-4th century, Christianity received royal patronage, which allowed the faith to expand quickly across the empire\'s social and political structures.'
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
                'topic' => 'The Rise and Spread of Islam',
                'explanation' => 'The Kaaba in Mecca was already a central site of pilgrimage and religious significance for Arab tribes before the advent of Islam; the religion preserved it as the holiest site in the Islamic world.'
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
                'topic' => 'The Zagwe Dynasty',
                'explanation' => 'The Zagwe dynasty lacked a strict law of succession, leading to internal power struggles between family members that undermined the stability of the throne and contributed to its eventual replacement.'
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
                'topic' => 'The Restored "Solomonic" Dynasty and Land Tenure',
                'explanation' => 'The Gult system allowed the monarch to grant land-use rights to regional governors and officials in exchange for military service and administrative loyalty, which was essential for managing a large, decentralized kingdom.'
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
                'topic' => 'Medieval States and Sultanates in Ethiopia',
                'explanation' => 'The relationship was primarily defined by intense competition over the control of trade routes and fertile territories, leading to frequent military conflicts between the Christian Kingdom and various Muslim Sultanates like Ifat.'
            ],
            [
                'question_text' => 'How did the Ottoman Turkey diminish European dominance in the Mediterranean region in the 15th and 16th centuries?',
                'options' => [
                    'Conquered vast territories of the region',
                    'Established naval superiority',
                    'Controlled strategic trade routes',
                    'Formed alliances with local powers'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ottoman Expansion and Mediterranean Politics',
                'explanation' => 'The Ottoman fleet, under commanders like Barbarossa, achieved naval dominance in the Mediterranean, challenging European maritime power and control of key trade routes.'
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
                'topic' => 'The Renaissance and European Cultural Transformation',
                'explanation' => 'The Renaissance marked a revival of classical Greek and Roman learning, emphasizing humanism, individual potential, and secular inquiry that transformed European culture and intellectual life.'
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
                'topic' => 'Age of Exploration and Maritime Discovery',
                'explanation' => 'The primary motivation for exploration was the desire to find direct sea routes to Asian markets, particularly for spices, after traditional overland routes were disrupted by Ottoman expansion.'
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
                'topic' => 'Technological Innovation and Knowledge Dissemination',
                'explanation' => 'The printing press revolutionized information dissemination by enabling mass production of books, facilitating religious reform movements like the Protestant Reformation, and accelerating the spread of scientific knowledge.'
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
                'topic' => 'The Protestant Reformation',
                'explanation' => 'Martin Luther\'s posting of his 95 Theses on the church door in Wittenberg in 1517, challenging Catholic practices like the sale of indulgences, is widely regarded as the start of the Protestant Reformation.'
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
                'topic' => 'The Catholic Counter-Reformation',
                'explanation' => 'The Counter-Reformation was the Catholic Church\'s response to Protestantism, involving internal reforms, clarification of doctrine, and efforts to combat the spread of Protestant ideas while reasserting Catholic authority.'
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
                'topic' => 'Scientific Revolution and Astronomy',
                'explanation' => 'Copernicus\'s heliocentric model, which placed the Sun rather than Earth at the center of the universe, revolutionized astronomy and challenged the traditional geocentric view that had dominated for centuries.'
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
                'topic' => 'The Columbian Exchange and Global Transformation',
                'explanation' => 'The Columbian Exchange involved the widespread transfer of plants, animals, culture, human populations, technology, diseases, and ideas between the Americas and the Old World, fundamentally changing global demographics and ecology.'
            ],
            [
                'question_text' => 'Which characterized the relationship between European powers and African states during the early modern period?',
                'options' => [
                    'Mutual respect and equality',
                    'European military superiority',
                    'African technological advantage',
                    'Balanced trade relationships'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Early Modern European-African Relations',
                'explanation' => 'During the early modern period, European powers possessed significant military advantages due to gunpowder weapons and naval technology, which allowed them to dominate relations with many African states.'
            ],

            // Questions 21-40 - Additional comprehensive history questions
            [
                'question_text' => 'What was the main feature of feudalism in medieval Europe?',
                'options' => [
                    'Centralized government',
                    'Land-based relationships between lords and vassals',
                    'Market economy',
                    'Democratic institutions'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Medieval European Feudalism',
                'explanation' => 'Feudalism was characterized by a system of land-based relationships where lords granted land (fiefs) to vassals in exchange for military service and loyalty, creating a hierarchical social structure.'
            ],
            [
                'question_text' => 'Which empire dominated the Mediterranean world during the classical period?',
                'options' => [
                    'Persian Empire',
                    'Roman Empire',
                    'Greek Empire',
                    'Egyptian Empire'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Classical Mediterranean Empires',
                'explanation' => 'The Roman Empire achieved dominance over the Mediterranean world, controlling territories from Britain to North Africa and from Spain to the Near East during its peak.'
            ],
            [
                'question_text' => 'What was the main contribution of ancient Greek philosophy to Western thought?',
                'options' => [
                    'Religious doctrine',
                    'Scientific methodology',
                    'Rational inquiry and ethical systems',
                    'Political organization'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Ancient Greek Philosophy',
                'explanation' => 'Greek philosophy introduced systematic rational inquiry into nature, ethics, politics, and metaphysics, establishing foundations for Western philosophical thought through thinkers like Socrates, Plato, and Aristotle.'
            ],
            [
                'question_text' => 'Which river valley civilization developed the earliest writing system?',
                'options' => [
                    'Nile Valley',
                    'Mesopotamia',
                    'Indus Valley',
                    'Yellow River'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Development of Writing Systems',
                'explanation' => 'Mesopotamia developed cuneiform writing around 3200 BCE, making it one of the earliest known writing systems in the world, used for record-keeping and administration.'
            ],
            [
                'question_text' => 'What was the main cause of the Peloponnesian War?',
                'options' => [
                    'Trade disputes',
                    'Athenian imperialism and Spartan fear',
                    'Religious differences',
                    'Territorial expansion'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Classical Greek Conflicts',
                'explanation' => 'The Peloponnesian War was primarily caused by growing Athenian imperialism and Spartan fear of Athenian dominance, leading to a devastating conflict between the two major Greek powers.'
            ],
            [
                'question_text' => 'Which characterized the economy of ancient Egypt?',
                'options' => [
                    'Industrial manufacturing',
                    'Agricultural surplus and centralized distribution',
                    'Market capitalism',
                    'Trade-based economy'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ancient Egyptian Economy',
                'explanation' => 'Ancient Egypt\'s economy was based on agricultural surplus from the Nile floodplain, with centralized collection and redistribution by the state through a complex bureaucracy.'
            ],
            [
                'question_text' => 'What was the main achievement of Alexander the Great?',
                'options' => [
                    'Economic reforms',
                    'Cultural preservation',
                    'Vast territorial conquest and Hellenistic spread',
                    'Legal codification'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Alexander the Great and Hellenism',
                'explanation' => 'Alexander\'s main achievement was creating one of the largest empires in ancient history and spreading Greek (Hellenistic) culture throughout the conquered territories.'
            ],
            [
                'question_text' => 'Which characterized the Maurya Empire in ancient India?',
                'options' => [
                    'Military conquest only',
                    'Centralized administration and moral governance',
                    'Religious persecution',
                    'Economic isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ancient Indian Empires',
                'explanation' => 'The Maurya Empire, particularly under Ashoka, was known for its centralized administration and emphasis on moral governance based on Buddhist principles of non-violence and welfare.'
            ],
            [
                'question_text' => 'What was the main feature of the Silk Road trade network?',
                'options' => [
                    'Maritime trade only',
                    'Overland trade connecting East and West',
                    'Local regional trade',
                    'Military conquest routes'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ancient Trade Networks',
                'explanation' => 'The Silk Road was an extensive overland trade network connecting China with the Mediterranean world, facilitating the exchange of goods, ideas, and cultures across continents.'
            ],
            [
                'question_text' => 'Which characterized the political structure of ancient Athens?',
                'options' => [
                    'Monarchy',
                    'Direct democracy',
                    'Representative democracy',
                    'Oligarchy'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ancient Greek Democracy',
                'explanation' => 'Ancient Athens developed a system of direct democracy where citizens could participate directly in political decision-making through assemblies and juries.'
            ],
            [
                'question_text' => 'What was the main contribution of Roman law to modern legal systems?',
                'options' => [
                    'Religious law codes',
                    'Systematic legal principles and civil law tradition',
                    'Military law',
                    'Customary law only'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Roman Legal Heritage',
                'explanation' => 'Roman law developed systematic legal principles, particularly in civil law, that influenced modern legal systems throughout Europe and beyond.'
            ],
            [
                'question_text' => 'Which characterized the relationship between the Roman Empire and Christianity?',
                'options' => [
                    'Immediate acceptance',
                    'Persecution followed by acceptance and adoption',
                    'Continuous support',
                    'Complete rejection'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Christianity and the Roman Empire',
                'explanation' => 'The Roman Empire initially persecuted Christians, but later accepted Christianity under Constantine and eventually made it the official state religion under Theodosius.'
            ],
            [
                'question_text' => 'What was the main cause of the decline of the Western Roman Empire?',
                'options' => [
                    'Single factor',
                    'Multiple factors including barbarian invasions and internal decay',
                    'Economic prosperity',
                    'Military strength'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Fall of the Western Roman Empire',
                'explanation' => 'The decline of the Western Roman Empire resulted from multiple factors including barbarian invasions, internal political instability, economic problems, and military overextension.'
            ],
            [
                'question_text' => 'Which characterized the Byzantine Empire?',
                'options' => [
                    'Military weakness',
                    'Continuation of Roman traditions in the East',
                    'Cultural isolation',
                    'Economic decline'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Byzantine Empire',
                'explanation' => 'The Byzantine Empire continued Roman traditions in the Eastern Mediterranean, preserving Roman law, administration, and culture while developing its own Orthodox Christian identity.'
            ],
            [
                'question_text' => 'What was the main feature of Islamic civilization during its golden age?',
                'options' => [
                    'Military conquest only',
                    'Scientific and cultural achievements',
                    'Religious isolation',
                    'Economic stagnation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Islamic Golden Age',
                'explanation' => 'The Islamic golden age was characterized by significant scientific, mathematical, philosophical, and cultural achievements that preserved and expanded upon classical knowledge.'
            ],
            [
                'question_text' => 'Which characterized the relationship between the Islamic world and medieval Europe?',
                'options' => [
                    'Complete isolation',
                    'Cultural and intellectual exchange',
                    'Continuous warfare',
                    'Religious uniformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Islamic-European Medieval Relations',
                'explanation' => 'Despite conflicts, the Islamic world and medieval Europe maintained significant cultural and intellectual exchange through trade, translation movements, and scholarly contact.'
            ],
            [
                'question_text' => 'What was the main achievement of Charlemagne?',
                'options' => [
                    'Economic reforms',
                    'Cultural renaissance and political unification',
                    'Military conquest only',
                    'Religious reform'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Charlemagne and the Carolingian Renaissance',
                'explanation' => 'Charlemagne\'s main achievement was political unification of much of Western Europe and fostering a cultural renaissance that preserved classical learning.'
            ],
            [
                'question_text' => 'Which characterized the Viking Age in Europe?',
                'options' => [
                    'Peaceful settlement only',
                    'Trade, exploration, and raiding',
                    'Agricultural development',
                    'Religious missionary work'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Viking Age',
                'explanation' => 'The Viking Age was characterized by Scandinavian activities including extensive trade, exploration, colonization, and raiding throughout Europe and beyond.'
            ],

            // Questions 41-60 - Medieval and Early Modern Period
            [
                'question_text' => 'What was the main purpose of the Crusades?',
                'options' => [
                    'Economic gain only',
                    'Religious pilgrimage and recovery of Holy Land',
                    'Territorial expansion',
                    'Cultural exchange'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Crusades',
                'explanation' => 'The Crusades were primarily religious military campaigns sanctioned by the Latin Church to recover the Holy Land from Islamic rule, though they also had economic and cultural dimensions.'
            ],
            [
                'question_text' => 'Which characterized the Magna Carta?',
                'options' => [
                    'Absolute royal power',
                    'Limitation of royal authority and rule of law',
                    'Democratic institutions',
                    'Economic regulations'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Magna Carta and Constitutional Development',
                'explanation' => 'The Magna Carta established the principle that the king was subject to law, limiting royal authority and laying foundations for constitutional government.'
            ],
            [
                'question_text' => 'What was the main impact of the Black Death on European society?',
                'options' => [
                    'Economic prosperity only',
                    'Population decline and social changes',
                    'Political unity',
                    'Cultural stagnation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Black Death',
                'explanation' => 'The Black Death caused massive population decline, leading to significant social changes including labor shortages, economic disruption, and shifts in social structures.'
            ],
            [
                'question_text' => 'Which characterized the Hundred Years\' War?',
                'options' => [
                    'Brief conflict',
                    'Long struggle between England and France',
                    'Religious war',
                    'Civil war only'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Hundred Years\' War',
                'explanation' => 'The Hundred Years\' War was a prolonged conflict between England and France over territorial claims and the French throne, lasting from 1337 to 1453.'
            ],
            [
                'question_text' => 'What was the main feature of the Italian Renaissance?',
                'options' => [
                    'Religious revival',
                    'Cultural rebirth and humanism',
                    'Military conquest',
                    'Economic isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Italian Renaissance',
                'explanation' => 'The Italian Renaissance was characterized by a cultural rebirth emphasizing humanism, classical learning, artistic achievement, and scientific inquiry.'
            ],
            [
                'question_text' => 'Which characterized the Spanish Inquisition?',
                'options' => [
                    'Religious tolerance',
                    'Religious persecution and orthodoxy enforcement',
                    'Political reform',
                    'Cultural exchange'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Spanish Inquisition',
                'explanation' => 'The Spanish Inquisition was established to maintain Catholic orthodoxy by persecuting suspected heretics, particularly conversos and moriscos.'
            ],
            [
                'question_text' => 'What was the main achievement of the Ming Dynasty?',
                'options' => [
                    'Military conquest',
                    'Cultural restoration and maritime expeditions',
                    'Economic isolation',
                    'Religious reform'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Ming Dynasty China',
                'explanation' => 'The Ming Dynasty restored Chinese rule and achieved cultural renaissance, while also sponsoring maritime expeditions that reached Africa and the Indian Ocean.'
            ],
            [
                'question_text' => 'Which characterized the Aztec Empire?',
                'options' => [
                    'Peaceful society',
                    'Military conquest and tribute system',
                    'Economic equality',
                    'Religious tolerance'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Aztec Empire',
                'explanation' => 'The Aztec Empire was characterized by military conquest of neighboring peoples and a tribute system that extracted resources from subjugated territories.'
            ],
            [
                'question_text' => 'What was the main feature of the Inca Empire?',
                'options' => [
                    'Military weakness',
                    'Centralized administration and road system',
                    'Cultural isolation',
                    'Economic stagnation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Inca Empire',
                'explanation' => 'The Inca Empire was known for its highly centralized administration, extensive road system, and sophisticated bureaucratic control over a vast territory.'
            ],
            [
                'question_text' => 'Which characterized the Reformation\'s impact on European society?',
                'options' => [
                    'Religious unity only',
                    'Religious division and political changes',
                    'Economic stagnation',
                    'Cultural isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Reformation Impact',
                'explanation' => 'The Reformation led to religious division between Catholics and Protestants, triggering political changes, wars of religion, and reshaping European society.'
            ],
            [
                'question_text' => 'What was the main consequence of the Treaty of Westphalia?',
                'options' => [
                    'Religious uniformity',
                    'Recognition of state sovereignty and religious tolerance',
                    'Imperial unity',
                    'Economic integration'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Treaty of Westphalia',
                'explanation' => 'The Treaty of Westphalia established the principle of state sovereignty, recognized religious diversity, and laid foundations for the modern international system.'
            ],
            [
                'question_text' => 'Which characterized the Scientific Revolution?',
                'options' => [
                    'Rejection of observation',
                    'Emphasis on empirical observation and mathematical reasoning',
                    'Religious dogma only',
                    'Traditional authority'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Scientific Revolution',
                'explanation' => 'The Scientific Revolution emphasized empirical observation, mathematical reasoning, and experimental methods, challenging traditional authorities and transforming knowledge.'
            ],
            [
                'question_text' => 'What was the main achievement of Isaac Newton?',
                'options' => [
                    'Religious writings',
                    'Laws of motion and universal gravitation',
                    'Political philosophy',
                    'Economic theories'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Newtonian Physics',
                'explanation' => 'Isaac Newton\'s main achievement was formulating the laws of motion and universal gravitation, which provided a unified mathematical description of physical phenomena.'
            ],
            [
                'question_text' => 'Which characterized the Enlightenment?',
                'options' => [
                    'Religious authority',
                    'Reason, progress, and individual rights',
                    'Traditional hierarchy',
                    'Cultural isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'The Enlightenment',
                'explanation' => 'The Enlightenment emphasized reason, progress, individual rights, and skepticism toward traditional authority, laying foundations for modern democratic thought.'
            ],
            [
                'question_text' => 'What was the main impact of the Enlightenment on political thought?',
                'options' => [
                    'Support for absolutism',
                    'Development of democratic and constitutional ideas',
                    'Religious orthodoxy',
                    'Economic protectionism'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Enlightenment Political Thought',
                'explanation' => 'The Enlightenment influenced political thought by developing ideas about democracy, constitutional government, separation of powers, and individual rights.'
            ],
            [
                'question_text' => 'Which characterized the Agricultural Revolution?',
                'options' => [
                    'Traditional methods only',
                    'New farming techniques and increased productivity',
                    'Decreased food production',
                    'Social equality'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Agricultural Revolution',
                'explanation' => 'The Agricultural Revolution introduced new farming techniques, crop rotation, and enclosures that significantly increased agricultural productivity and transformed rural society.'
            ],
            [
                'question_text' => 'What was the main feature of mercantilism?',
                'options' => [
                    'Free trade',
                    'State control of trade for national power',
                    'Economic equality',
                    'Cultural exchange'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Mercantilism',
                'explanation' => 'Mercantilism emphasized state control of trade, accumulation of wealth, and favorable balance of trade to increase national power and prosperity.'
            ],

            // Questions 61-80 - Modern Period and Revolutions
            [
                'question_text' => 'What was the main cause of the American Revolution?',
                'options' => [
                    'Religious conflict',
                    'Taxation without representation and colonial grievances',
                    'Territorial disputes',
                    'Economic prosperity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'American Revolution',
                'explanation' => 'The American Revolution was primarily caused by colonial grievances over taxation without representation and perceived violations of colonial rights by the British government.'
            ],
            [
                'question_text' => 'Which characterized the American Constitution?',
                'options' => [
                    'Absolute monarchy',
                    'Limited government with separation of powers',
                    'Direct democracy',
                    'Religious authority'
                ],
                'correct_answer' => 1, // B
                'topic' => 'American Constitutional System',
                'explanation' => 'The American Constitution established a limited government with separation of powers among executive, legislative, and judicial branches to prevent tyranny.'
            ],
            [
                'question_text' => 'What was the main impact of the French Revolution?',
                'options' => [
                    'Reinforcement of monarchy',
                    'Spread of revolutionary ideals and social transformation',
                    'Religious unity',
                    'Economic stability'
                ],
                'correct_answer' => 1, // B
                'topic' => 'French Revolution Impact',
                'explanation' => 'The French Revolution spread revolutionary ideals of liberty, equality, and fraternity, transforming social structures and inspiring political changes across Europe.'
            ],
            [
                'question_text' => 'Which characterized Napoleon\'s rule?',
                'options' => [
                    'Democratic governance',
                    'Authoritarian reform and legal codification',
                    'Religious tolerance',
                    'Economic equality'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Napoleonic Rule',
                'explanation' => 'Napoleon ruled through authoritarian methods but implemented significant reforms including the Napoleonic Code, which standardized laws and promoted meritocracy.'
            ],
            [
                'question_text' => 'What was the main achievement of the Haitian Revolution?',
                'options' => [
                    'Economic development',
                    'First successful slave revolt and independent nation',
                    'Religious reform',
                    'Territorial expansion'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Haitian Revolution',
                'explanation' => 'The Haitian Revolution was the first successful slave revolt, leading to the establishment of Haiti as the first independent black republic and the first independent nation in Latin America.'
            ],
            [
                'question_text' => 'Which characterized the Industrial Revolution?',
                'options' => [
                    'Agricultural economy',
                    'Factory production and technological innovation',
                    'Traditional craftsmanship',
                    'Social equality'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Industrial Revolution',
                'explanation' => 'The Industrial Revolution transformed production through factory systems, mechanization, and technological innovations, fundamentally changing economic and social structures.'
            ],
            [
                'question_text' => 'What was the main social impact of industrialization?',
                'options' => [
                    'Traditional rural society',
                    'Urbanization and class formation',
                    'Economic equality',
                    'Political stability'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Social Impact of Industrialization',
                'explanation' => 'Industrialization led to rapid urbanization and the formation of new social classes, including industrial bourgeoisie and working class, transforming traditional social structures.'
            ],
            [
                'question_text' => 'Which characterized conservatism in the 19th century?',
                'options' => [
                    'Revolutionary change',
                    'Support for tradition and order',
                    'Liberal reforms',
                    'Social equality'
                ],
                'correct_answer' => 1, // B
                'topic' => '19th Century Conservatism',
                'explanation' => '19th century conservatism emphasized support for traditional institutions, social order, and gradual reform rather than revolutionary change.'
            ],
            [
                'question_text' => 'What was the main feature of liberalism?',
                'options' => [
                    'Authoritarian rule',
                    'Individual rights and constitutional government',
                    'Economic control',
                    'Religious orthodoxy'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Classical Liberalism',
                'explanation' => 'Liberalism emphasized individual rights, constitutional government, free markets, and limited state intervention in economic and social affairs.'
            ],
            [
                'question_text' => 'Which characterized nationalism?',
                'options' => [
                    'International cooperation',
                    'National unity and independence',
                    'Cultural uniformity',
                    'Economic isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Nationalism',
                'explanation' => 'Nationalism emphasized national unity, cultural identity, and political independence, inspiring movements for national unification and liberation across Europe and beyond.'
            ],
            [
                'question_text' => 'What was the main achievement of the Congress of Vienna?',
                'options' => [
                    'Democratic reforms',
                    'European balance of power and restoration',
                    'National self-determination',
                    'Economic integration'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Congress of Vienna',
                'explanation' => 'The Congress of Vienna established a balance of power system in Europe and attempted to restore legitimate monarchies while preventing future French expansion.'
            ],
            [
                'question_text' => 'Which characterized the Romantic movement?',
                'options' => [
                    'Rationalism and order',
                    'Emotion, nature, and individualism',
                    'Industrial progress',
                    'Social conformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Romanticism',
                'explanation' => 'Romanticism emphasized emotion, nature, individualism, and imagination as reactions against the rationalism and industrialization of the Enlightenment era.'
            ],
            [
                'question_text' => 'What was the main impact of the revolutions of 1848?',
                'options' => [
                    'Successful liberal reforms',
                    'Mixed results but spread of liberal ideas',
                    'Conservative victory',
                    'Economic prosperity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Revolutions of 1848',
                'explanation' => 'The revolutions of 1848 had mixed immediate results but spread liberal and nationalist ideas across Europe, influencing future political developments.'
            ],
            [
                'question_text' => 'Which characterized the unification of Italy?',
                'options' => [
                    'Peaceful diplomacy only',
                    'Combination of diplomacy and military action',
                    'Foreign intervention',
                    'Economic integration'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Italian Unification',
                'explanation' => 'Italian unification was achieved through a combination of diplomatic efforts by Cavour and military campaigns by Garibaldi, creating a unified Italian state.'
            ],
            [
                'question_text' => 'What was the main feature of German unification?',
                'options' => [
                    'Liberal democracy',
                    'Prussian leadership and military power',
                    'Economic cooperation',
                    'Cultural unity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'German Unification',
                'explanation' => 'German unification was achieved through Prussian political and military leadership under Bismarck, creating a powerful German Empire.'
            ],
            [
                'question_text' => 'Which characterized the Second Industrial Revolution?',
                'options' => [
                    'Traditional industries',
                    'Steel, electricity, and chemical industries',
                    'Agricultural focus',
                    'Local markets'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Second Industrial Revolution',
                'explanation' => 'The Second Industrial Revolution featured new industries like steel, electricity, chemicals, and telecommunications, transforming global production and communication.'
            ],
            [
                'question_text' => 'What was the main impact of Darwin\'s theory of evolution?',
                'options' => [
                    'Religious acceptance only',
                    'Scientific controversy and social impact',
                    'Economic stability',
                    'Political unity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Darwinism and Social Impact',
                'explanation' => 'Darwin\'s theory of evolution generated scientific controversy and had profound social impact, challenging traditional views of human nature and society.'
            ],
            [
                'question_text' => 'Which characterized imperialism in the late 19th century?',
                'options' => [
                    'Cultural exchange only',
                    'Territorial expansion and economic exploitation',
                    'Political equality',
                    'Social development'
                ],
                'correct_answer' => 1, // B
                'topic' => 'New Imperialism',
                'explanation' => 'Late 19th century imperialism involved European territorial expansion in Africa and Asia, driven by economic interests, strategic concerns, and ideological justifications.'
            ],

            // Questions 81-100 - 20th Century and Contemporary Issues
            [
                'question_text' => 'What was the main cause of World War I?',
                'options' => [
                    'Economic prosperity',
                    'Nationalism, alliances, and imperial competition',
                    'Religious harmony',
                    'Political stability'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Causes of World War I',
                'explanation' => 'World War I was caused by a complex combination of nationalism, alliance systems, imperial competition, and militarism that created a volatile international situation.'
            ],
            [
                'question_text' => 'Which characterized the Russian Revolution of 1917?',
                'options' => [
                    'Democratic reform',
                    'Bolshevik seizure of power and socialist transformation',
                    'Military victory',
                    'Economic prosperity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Russian Revolution',
                'explanation' => 'The Russian Revolution resulted in the Bolshevik seizure of power, establishing the world\'s first communist state and attempting to create a socialist society.'
            ],
            [
                'question_text' => 'What was the main impact of the Treaty of Versailles?',
                'options' => [
                    'Lasting peace',
                    'Punitive terms and future resentment',
                    'Economic recovery',
                    'Political stability'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Treaty of Versailles',
                'explanation' => 'The Treaty of Versailles imposed punitive terms on Germany, creating resentment that would contribute to future conflicts and instability in Europe.'
            ],
            [
                'question_text' => 'Which characterized the Roaring Twenties?',
                'options' => [
                    'Economic depression',
                    'Economic prosperity and cultural change',
                    'Political stability',
                    'Social conformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Roaring Twenties',
                'explanation' => 'The Roaring Twenties was characterized by economic prosperity, technological innovation, and significant cultural changes including the Jazz Age and new social norms.'
            ],
            [
                'question_text' => 'What was the main cause of the Great Depression?',
                'options' => [
                    'Government intervention',
                    'Stock market crash and economic policies',
                    'Consumer prosperity',
                    'International cooperation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Great Depression',
                'explanation' => 'The Great Depression was caused by the 1929 stock market crash combined with economic policies that failed to address the crisis, leading to worldwide economic collapse.'
            ],
            [
                'question_text' => 'Which characterized the New Deal?',
                'options' => [
                    'Laissez-faire economics',
                    'Government intervention and social programs',
                    'Isolationist policies',
                    'Traditional conservatism'
                ],
                'correct_answer' => 1, // B
                'topic' => 'New Deal',
                'explanation' => 'The New Deal represented a fundamental shift toward government intervention in the economy and the establishment of social programs to address the Great Depression.'
            ],
            [
                'question_text' => 'What was the main feature of fascism?',
                'options' => [
                    'Democratic governance',
                    'Authoritarian nationalism and militarism',
                    'Individual liberty',
                    'Economic equality'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Fascism',
                'explanation' => 'Fascism combined authoritarian governance, extreme nationalism, militarism, and anti-democratic elements, rejecting both liberal democracy and communism.'
            ],
            [
                'question_text' => 'Which characterized the Spanish Civil War?',
                'options' => [
                    'Peaceful resolution',
                    'Ideological conflict and international involvement',
                    'Economic prosperity',
                    'Social harmony'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Spanish Civil War',
                'explanation' => 'The Spanish Civil War was an ideological conflict between Republicans and Nationalists that involved international powers and served as a precursor to World War II.'
            ],
            [
                'question_text' => 'What was the main cause of World War II?',
                'options' => [
                    'Economic cooperation',
                    'Aggressive expansion by fascist powers',
                    'Diplomatic solutions',
                    'Cultural exchange'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Causes of World War II',
                'explanation' => 'World War II was caused by aggressive expansion by fascist powers (Germany, Italy, Japan) and the failure of diplomatic efforts to contain their ambitions.'
            ],
            [
                'question_text' => 'Which characterized the Holocaust?',
                'options' => [
                    'Military conflict',
                    'Systematic genocide and racial ideology',
                    'Economic competition',
                    'Political debate'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Holocaust',
                'explanation' => 'The Holocaust was the systematic genocide of six million Jews and millions of others by Nazi Germany, representing racial ideology at its most extreme.'
            ],
            [
                'question_text' => 'What was the main turning point in World War II?',
                'options' => [
                    'Early German victories',
                    'Allied victories at Stalingrad and Midway',
                    'Japanese expansion',
                    'Italian campaigns'
                ],
                'correct_answer' => 1, // B
                'topic' => 'World War II Turning Points',
                'explanation' => 'The Allied victories at Stalingrad and Midway in 1942-1943 marked the turning point, halting Axis advances and beginning the Allied counteroffensive.'
            ],
            [
                'question_text' => 'Which characterized the post-war world order?',
                'options' => [
                    'American isolation',
                    'Cold War bipolarity and decolonization',
                    'European unity',
                    'Economic equality'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Post-War World Order',
                'explanation' => 'The post-war world was characterized by Cold War bipolarity between the US and USSR, decolonization movements, and the emergence of new international institutions.'
            ],
            [
                'question_text' => 'What was the main feature of the Cold War?',
                'options' => [
                    'Direct military conflict',
                    'Ideological competition and proxy wars',
                    'Economic cooperation',
                    'Cultural unity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Cold War',
                'explanation' => 'The Cold War featured ideological competition between capitalism and communism, expressed through proxy wars, arms races, and diplomatic confrontations without direct major power conflict.'
            ],
            [
                'question_text' => 'Which characterized decolonization after World War II?',
                'options' => [
                    'Colonial retention',
                    'Independence movements and new nations',
                    'Economic integration',
                    'Cultural uniformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Decolonization',
                'explanation' => 'Post-war decolonization saw independence movements across Asia and Africa, creating dozens of new nations and transforming the global political map.'
            ],
            [
                'question_text' => 'What was the main achievement of the Civil Rights Movement?',
                'options' => [
                    'Social segregation',
                    'Legal equality and civil rights legislation',
                    'Economic inequality',
                    'Political isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Civil Rights Movement',
                'explanation' => 'The Civil Rights Movement achieved legal equality through landmark legislation like the Civil Rights Act and Voting Rights Act, ending institutional segregation.'
            ],
            [
                'question_text' => 'Which characterized the 1960s cultural revolution?',
                'options' => [
                    'Traditional values',
                    'Social change and counter-culture',
                    'Political conformity',
                    'Economic stability'
                ],
                'correct_answer' => 1, // B
                'topic' => '1960s Counter-Culture',
                'explanation' => 'The 1960s featured significant social change, counter-cultural movements, challenges to traditional authority, and new forms of cultural expression.'
            ],
            [
                'question_text' => 'What was the main impact of globalization?',
                'options' => [
                    'Economic isolation',
                    'Interconnected world economy and culture',
                    'Political unity',
                    'Cultural uniformity'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Globalization',
                'explanation' => 'Globalization created an interconnected world economy and culture, transforming trade, communication, and cultural exchange across nations.'
            ],
            [
                'question_text' => 'Which characterized the post-Cold War era?',
                'options' => [
                    'Bipolar stability',
                    'American unipolarity and new challenges',
                    'Soviet dominance',
                    'Economic isolation'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Post-Cold War Era',
                'explanation' => 'The post-Cold War era featured American unipolarity but also new challenges including regional conflicts, terrorism, and economic globalization.'
            ],
            [
                'question_text' => 'What is the main challenge of the 21st century?',
                'options' => [
                    'Local issues only',
                    'Global interconnected problems and opportunities',
                    'National isolation',
                    'Economic self-sufficiency'
                ],
                'correct_answer' => 1, // B
                'topic' => '21st Century Challenges',
                'explanation' => 'The 21st century faces global challenges including climate change, terrorism, economic integration, and technological transformation that require international cooperation.'
            ]
        ];
    }
}
