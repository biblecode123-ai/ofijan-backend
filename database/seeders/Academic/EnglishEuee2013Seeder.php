<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnglishEuee2013Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            $this->command->info('Seeding 2013 E.C. English EUEE questions...');
            
            // Find or create English topic
            $englishTopic = Topic::where('topic_name', 'English')->first();
            if (!$englishTopic) {
                $englishTopic = Topic::create([
                    'topic_name' => 'English',
                    'created_by' => 1,
                ]);
            }
            
            // Find or create EUEE 2013 English exam
            $exam = Exam::where('exam_title', '2013 E.C. English University Entrance Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => '2013 E.C. English University Entrance Examination',
                    'category_id' => 1, // Assuming this exists
                    'total_time' => 120,
                    'created_by' => 1,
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
                        'topic_id' => $englishTopic->id,
                        'points' => 1,
                        'approved' => true,
                        'order_number' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                        'order_number' => $index + 1,
                        'points' => 1,
                    ]);

                    // Create options
                    foreach ($questionData['options'] as $optionIndex => $optionText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => $optionIndex === $questionData['correct_answer'],
                        ]);
                    }
                }
                
                DB::commit();
                $this->command->info("Successfully seeded " . count($questions) . " 2013 E.C. English questions.");
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            $this->command->error('Error seeding 2013 E.C. English questions: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
    
    private function getQuestions(): array
    {
        return [
            // Section One: Questions 1-50
            [
                'question_text' => 'Which one of following lines is most likely taken from an informal letter?',
                'options' => [
                    'We have received a letter of your complaints about service you....',
                    'I am writing this letter to invite you to my birthday party which will be....',
                    'We had booked a table for six but when we arrived, there was no free....',
                    'In first place, I requested you to book me a room by view of sea....'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Letter Writing'
            ],
            [
                'question_text' => 'Which one of following is a possible closing salutation to an informal letter?',
                'options' => [
                    'Yours truly',
                    'Regards',
                    'Take care',
                    'Sincerely'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Letter Writing'
            ],
            [
                'question_text' => 'In an informal letter, which one of following comes following date?',
                'options' => [
                    'Receiver\'s address',
                    'Body',
                    'Receiver\'s name',
                    'Opening salutation'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Letter Writing'
            ],
            [
                'question_text' => 'What is main idea of paragraph about animal communication?',
                'options' => [
                    'Snakes and other animals have a way of warning predators.',
                    'Young chicks communicate with mothers when hungry.',
                    'The herring gull has a yellow-colored beak.',
                    'Animals have their own means of communication.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Reading Comprehension'
            ],
            [
                'question_text' => 'Which one of following is main idea of paragraph about African Nations Cup?',
                'options' => [
                    'The history of African Nations Cup goes back to 1957.',
                    'Many African countries had national clubs.',
                    'African countries were hardly involved in matches.',
                    'Three countries started African Nations Cup.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Main Idea Identification'
            ],
            [
                'question_text' => 'Arrange sentences correctly.',
                'options' => [
                    'edbac',
                    'dceab',
                    'debac',
                    'cedab'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Paragraph Coherence'
            ],
            [
                'question_text' => 'Arrange sentences correctly.',
                'options' => [
                    'cedab',
                    'dceba',
                    'cdabe',
                    'daecb'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Paragraph Coherence'
            ],
            [
                'question_text' => 'Arrange sentences correctly.',
                'options' => [
                    'badec',
                    'baecd',
                    'bdeac',
                    'bdace'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Paragraph Coherence'
            ],
            [
                'question_text' => 'Arrange sentences correctly.',
                'options' => [
                    'cebad',
                    'cbead',
                    'bceda',
                    'dacbe'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Paragraph Coherence'
            ],
            [
                'question_text' => 'Rearrange words correctly."in you girl about slim, are pretty talking neighborhood tall, this?"',
                'options' => [
                    'Are you this pretty, tall, slim girl talking about in neighborhood?',
                    'You are about pretty, talking, tall girl in this slim neighborhood?',
                    'This pretty, tall girl in neighborhood talking about you are slim?',
                    'Are you talking about this tall, slim, pretty girl in neighborhood?'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Word Order'
            ],
            [
                'question_text' => 'Rearrange words correctly."were they fifty and made they happy birr some."',
                'options' => [
                    'They made some fifty birr and they were happy.',
                    'They made fifty birr and some they were happy.',
                    'Some fifty birr they made and they were happy.',
                    'They made happy and they were some fifty birr.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Word Order'
            ],
            [
                'question_text' => 'Rearrange words correctly."better you you listen they tell what to."',
                'options' => [
                    'They better listen you to what you tell.',
                    'Better you listen what they tell to you.',
                    'You better listen what you tell to they.',
                    'You better listen to what they tell you.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Word Order'
            ],
            [
                'question_text' => 'Which sentence is correctly punctuated and capitalized?',
                'options' => [
                    'They will all receive standard discount ie., 25%.',
                    'She told me that items will be delivered at 3:30. pm.',
                    'The UN has taken irreversible measures against them.',
                    'Send me following items: a hammer, nails and a saw.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Punctuation and Capitalization'
            ],
            [
                'question_text' => 'Choose correctly punctuated sentence.',
                'options' => [
                    'What do you think of his new book, "Kind Is Not Kind?"',
                    'I can change my decision to sell house, can\'t I, whenever I wish?',
                    'Every morning he shouts, "Why don\'t you get up in time"?',
                    'She wouldn\'t collect her belongings soon, would she? in my opinion.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Punctuation and Capitalization'
            ],
            [
                'question_text' => 'Choose correctly punctuated sentence.',
                'options' => [
                    'Kindly, donate shirts, jackets, trousers, shoes and even bags.',
                    'Kindly donate, shirts, jackets, trousers, shoes and even bags.',
                    'Kindly donate shirts, jackets, trousers, shoes and even bags.',
                    'Kindly donate shirts, jackets, trousers, shoes and even, bags.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Punctuation and Capitalization'
            ],
            [
                'question_text' => 'Choose correctly spelled word.',
                'options' => [
                    'partcipation',
                    'Convienced',
                    'convension',
                    'decision'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Spelling'
            ],
            [
                'question_text' => 'Choose correctly spelled word.',
                'options' => [
                    'vaccination',
                    'programne',
                    'millenium',
                    'bussiness'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Spelling'
            ],
            [
                'question_text' => 'Gaga: Who is a famous Ethiopian singer you admire?',
                'options' => [
                    'Many people admire Tilahun Gesesse.',
                    'There are lots of famous Ethiopian singers.',
                    'I admire Sudanese singers more.',
                    'A famous Ethiopian singer I admire is Muluken Melese.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Birru: Shall we report case to the deputy manager?',
                'options' => [
                    'I think it would be safe if you report it.',
                    'What is deputy manager doing?',
                    'Who knows, they could be friends.',
                    'What is problem with them?'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Abush: ______ Friend: My dream is actually to visit Japan.',
                'options' => [
                    'Which country in world is attractive to you?',
                    'Which place in world do you want to visit?',
                    'Which place in world do you like most?',
                    'Which country are you planning to visit?'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Policeman: Tell me what you saw happening at scene of incident. Witness:',
                'options' => [
                    'The scene was full of people as usual.',
                    'I saw a crowd of people wandering around.',
                    'I was surprised to see a girl trying to talk to me.',
                    'First, he snatched her purse and vanished into village.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Tsehay: Inflation has got out of control. It has become hard to afford bread. Finote:',
                'options' => [
                    'Inflation? But there are people who have money to burn.',
                    'Sure, but another problem is that you can\'t even find items you want.',
                    'The government started controlling greedy business people.',
                    'Inflation is everywhere in world.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Boss: Novice employees have not been included in scheme this time. Employee:',
                'options' => [
                    'Why do you hate novice employees?',
                    'Novice employees are hard working.',
                    'That is not clear. Can you explain why?',
                    'When does scheme start?'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Peter: I suspect I caught current virus. Shall I go and rest? Did:',
                'options' => [
                    'Where have you been these days?',
                    'I would advise you to get tested.',
                    'Don\'t say that. The name itself is scary.',
                    'Do you mean COVID-19?'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Staff: Why hasn\'t the manager himself come? Deputy:',
                'options' => [
                    'What are your complaints?',
                    'The manager wanted me to represent him.',
                    'This is not time to boycott.',
                    'He has visitors at this time.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Ahmed: How did China develop so quickly? Nejat:',
                'options' => [
                    'How many years did it take?',
                    'A lot of countries have done it.',
                    'The Chinese have strict work discipline.',
                    'China surprised world.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Holala: Could life exist without water? Mola:',
                'options' => [
                    'We don\'t value water enough.',
                    'Is there anything more important than water?',
                    'Water is useful for humans.',
                    'No way! We would be dehydrated to death.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Audience: Sir, can I ask a question before you go? Speaker:',
                'options' => [
                    'Thank you all for your attention.',
                    'Let me move on to raw materials.',
                    'I would like to discuss next year\'s plan.',
                    'My last point concerns benefits.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Public Speaking'
            ],
            [
                'question_text' => 'Tilahun: Let\'s get them back by force. Asmara:',
                'options' => [
                    'Violence has become rampant.',
                    'What caused the conflict?',
                    'When do you intend to go?',
                    'Force may not be a good solution.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Tigist: Why did you choose to be a hostess? Lilu:',
                'options' => [
                    'You don\'t know what it took me.',
                    'Many girls are hostesses.',
                    'I am interested in visiting different places.',
                    'There are many other jobs.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Hussein: What do you mean by "education is not financially rewarding"? Bilal:',
                'options' => [
                    'A degree is materially demanding.',
                    'Many educated people are jobless.',
                    'Most educated people are economically poor.',
                    'Higher education takes many years.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Melkam: Should we send delegates and convince them? Belay:',
                'options' => [
                    'There is no point in doing that.',
                    'Convincing people needs skill.',
                    'They are causing trouble.',
                    'We have been friends for generations.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Kuku: BMC Company is going bankrupt. Zeritu:',
                'options' => [
                    'Better managers could come in.',
                    'Unity is only solution.',
                    'How old is company?',
                    'KMD did the same thing.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Chimsa: I sense danger looming. Galgalo:',
                'options' => [
                    'Things will improve soon.',
                    'It is frustrating.',
                    'How long will it continue?',
                    'We should finish work and leave immediately.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Risom: Have you seen Ghidey\'s new jacket? Kibrom:',
                'options' => [
                    'That boutique sells nice jackets.',
                    'Ghidey is too showy.',
                    'What is it made of?',
                    'I don\'t like jackets.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Journalist: Welcome to our program "Politics and Politicians". Interviewee:',
                'options' => [
                    'I follow program regularly.',
                    'Thank you for inviting me.',
                    'I am not really a politician.',
                    'What is program about?'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Interview Skills'
            ],
            [
                'question_text' => 'Alambo: Elders should impose sanctions on these young people. Jikamo:',
                'options' => [
                    'How many elders are here?',
                    'I\'m not with you.',
                    'Young people are out of control.',
                    'Young people don\'t listen to elders.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Titi: Shall I quit education and get married? Sister:',
                'options' => [
                    'You\'d better get your degree first.',
                    'Marriage is important.',
                    'Many girls are getting married.',
                    'Did you fail your course?'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Hawulet: What offends Melat? Woinitu:',
                'options' => [
                    'If you tell her she is not beautiful, she gets mad.',
                    'Some people offend her.',
                    'There are many things she dislikes.',
                    'Melat is a nice girl.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Evictees: Thank you for your assistance! Donor:',
                'options' => [
                    'It gives me pleasure to help at this difficult time.',
                    'The agents behind your eviction will be punished.',
                    'Being evicted is tormenting.',
                    'Please care for children and elderly.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Obang: My computer suddenly shut down. Technician:',
                'options' => [
                    'I hope it is not a virus.',
                    'Mine has never done that.',
                    'Were you typing?',
                    'Is it very old?'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Ambassador: What is required for a driving license? You:',
                'options' => [
                    'How many sons do you have?',
                    'Driving is not difficult.',
                    'Driving is a dream for young people.',
                    'A person must be 18 years old.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Shashitu: Are there twins in your family? Sintayehu:',
                'options' => [
                    'You mean sisters and brothers?',
                    'We have none.',
                    'I have two brothers.',
                    'I don\'t have twins.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Communicative English'
            ],
            [
                'question_text' => 'Until the world is fully vaccinated against COVID-19, global economy will not resume activity.',
                'options' => [
                    'Global economy will revive after vaccination.',
                    'Full vaccination is necessary for economic recovery.',
                    'Everyone should be vaccinated.',
                    'All nations should be vaccinated.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Sentence Comprehension'
            ],
            [
                'question_text' => 'Stay aware and sensitive to children\'s emotional needs when expressing disapproval.',
                'options' => [
                    'Correct children without hurting feelings.',
                    'Ask children about emotions.',
                    'Use emotions to stop children.',
                    'Emotional knowledge is important.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Sentence Comprehension'
            ],
            [
                'question_text' => 'They heard that ______ storing electronic materials was on fire.',
                'options' => [
                    'auditorium',
                    'classroom',
                    'warehouse',
                    'hall'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Vocabulary'
            ],
            [
                'question_text' => 'I enjoyed working with you and I ______ meeting you again.',
                'options' => [
                    'look forward to',
                    'wish',
                    'will wait until',
                    'like'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Vocabulary'
            ],
            [
                'question_text' => 'Everyone should know that ______ comes through hard work.',
                'options' => [
                    'popularity',
                    'prosperity',
                    'reputation',
                    'authority'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Vocabulary'
            ],
            [
                'question_text' => 'Your room is still ______.',
                'options' => [
                    'suffocated',
                    'crowded',
                    'unclean',
                    'untidy'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Vocabulary'
            ],
            [
                'question_text' => 'The rain brought game to an unexpected ______.',
                'options' => [
                    'finish',
                    'halt',
                    'circumstance',
                    'confusion'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Vocabulary'
            ],
            
            // Section Two: Vocabulary Substitution Questions 51-58
            [
                'question_text' => 'Despite our resistance, he decided to quit his studies and take up music.',
                'options' => [
                    'play',
                    'start',
                    'major in',
                    'sing'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Vocabulary Substitution – Phrasal Verbs'
            ],
            [
                'question_text' => 'A very important lesson I learnt from Kokeb is that you don\'t have to rely on anyone.',
                'options' => [
                    'entreat',
                    'depend',
                    'trouble',
                    'beg'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Vocabulary Substitution – Synonyms'
            ],
            [
                'question_text' => 'Problems in this country are getting more and more complex from time to time. However, ways should be sought to overcome them.',
                'options' => [
                    'overpower',
                    'solve',
                    'handle',
                    'defeat'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Vocabulary Substitution – Synonyms'
            ],
            [
                'question_text' => 'If he is visually impaired, tell him he should learn how to use braille.',
                'options' => [
                    'damaged',
                    'unable',
                    'weakened',
                    'disabled'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Vocabulary Substitution – Synonyms'
            ],
            [
                'question_text' => 'It is important to conserve some of our peace building traditions.',
                'options' => [
                    'appreciate',
                    'stock',
                    'keep',
                    'enjoy'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Vocabulary Substitution – Synonyms'
            ],
            [
                'question_text' => 'Why are you worried about her? I know she is capable.',
                'options' => [
                    'competent',
                    'diligent',
                    'bright',
                    'clever'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Vocabulary Substitution – Synonyms'
            ],
            [
                'question_text' => 'Your persistent complaints have now started to irritate me.',
                'options' => [
                    'annoy',
                    'itch',
                    'disgust',
                    'prick'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Vocabulary Substitution – Synonyms'
            ],
            [
                'question_text' => 'I heard a big bang in middle of night. Did firearms in the depot go off?',
                'options' => [
                    'burn down',
                    'catch fire',
                    'explode',
                    'heat up'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Vocabulary Substitution – Phrasal Verbs'
            ],
            
            // Section Three: Reading Comprehension Questions 59-70
            [
                'question_text' => 'Ethiopia could manage climate change and HIV/AIDS infection:',
                'options' => [
                    'by slowing industrialization to reduce carbon emission.',
                    'by reducing rural residents through urbanization.',
                    'by using environment-friendly technologies and activities.',
                    'by getting assistance from the international community.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Reading Comprehension – Main Idea'
            ],
            [
                'question_text' => 'According to passage, drought and famine of Wollo demonstrates relationship between climate change and:',
                'options' => [
                    'infrastructure.',
                    'peasantry.',
                    'overpopulation.',
                    'lack of governance.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Reading Comprehension – Inference'
            ],
            [
                'question_text' => 'According to passage, resettlement:',
                'options' => [
                    'helps to use of technology.',
                    'creates better environment for giving health services.',
                    'increases food security.',
                    'increases HIV/AIDS infection and environmental degradation.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Reading Comprehension – Supporting Details'
            ],
            [
                'question_text' => 'The resettlement and villagization programs implemented by military government:',
                'options' => [
                    'reduced environmental degradation.',
                    'raised agricultural productivity.',
                    'was forced displacement of people.',
                    'successfully accomplished its objectives.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Reading Comprehension – Historical Context'
            ],
            [
                'question_text' => 'Ethiopia has been experiencing the effects of climate change recurrently for many years. This implies Ethiopia has problems related to:',
                'options' => [
                    'agricultural resources to feed its people.',
                    'preventing causes of climate change and its consequences.',
                    'water resources to make portable water available to its people.',
                    'preventing infectious diseases such as HIV/AIDS.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Reading Comprehension – Interpretation'
            ],
            [
                'question_text' => 'According to authors one of those given below is recommended to help deal with climate change:',
                'options' => [
                    'commitment to gender equity.',
                    'modernize agriculture.',
                    'expand on urbanization.',
                    'prioritizing environmental rehabilitation.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Reading Comprehension – Recommendations'
            ],
            [
                'question_text' => 'In which of sentences in Paragraph one is the concept of diversity best reflected?',
                'options' => [
                    'Sentence six',
                    'Sentence five',
                    'Sentence three',
                    'Sentence one'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Reading Comprehension – Identifying Main Ideas'
            ],
            [
                'question_text' => 'Which one of following is NOT implied in what the author states as reasons...',
                'options' => [
                    'Promoting cooperation',
                    'Encouraging understanding',
                    'Harnessing limited resources',
                    'Creating disadvantages for others'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Reading Comprehension – Inference'
            ],
            [
                'question_text' => 'What does the word "this" in Paragraph 3, line 2, refer to?',
                'options' => [
                    'The so called cultural barriers',
                    'Answers to curbing clashes',
                    'Breaking cultural barriers',
                    'One of the many answers'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Reading Comprehension – Reference Words'
            ],
            [
                'question_text' => 'According to the author, what is a possible advantage of diversity of human beings?',
                'options' => [
                    'It has relieved us of worrying about eating differently.',
                    'It has allowed us to have enough of what we live on.',
                    'It has allowed us to live on one part of the planet.',
                    'It has proved a solution to reducing conflicts.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Reading Comprehension – Supporting Details'
            ],
            [
                'question_text' => 'Given the objective realities in world today, what can we say about the author\'s remarks at the end of Paragraph 3?',
                'options' => [
                    'They tend to be pessimistic.',
                    'They are rather too critical.',
                    'They are rather realistic.',
                    'They are too optimistic.'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Reading Comprehension – Author\'s Tone'
            ],
            [
                'question_text' => 'What is the paradox about diversity being a blessing to humanity in enhancing equity in various sectors?',
                'options' => [
                    'To most societies today, their diversity has become a source of atrocity.',
                    'Diversity has eliminated cultural differences.',
                    'Diversity discourages social interaction.',
                    'Diversity weakens economic growth.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Reading Comprehension – Critical Thinking'
            ]
        ];
    }
}
