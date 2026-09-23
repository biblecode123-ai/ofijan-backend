<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\MatchingPair;
use App\Models\Passage;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnglishPassageSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding English examination questions...');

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
                ['topic_name' => 'Reading Comprehension'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $grammarTopic = Topic::firstOrCreate(
                ['topic_name' => 'Grammar'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $vocabTopic = Topic::firstOrCreate(
                ['topic_name' => 'Vocabulary'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $writingTopic = Topic::firstOrCreate(
                ['topic_name' => 'Writing'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'English Reading Comprehension Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'English Reading Comprehension Examination',
                    'category_id' => $category->id,
                    'course_id' => 11,
                    'total_time' => 120,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::beginTransaction();
            try {
                $order = 0;

                // ==================== PASSAGE ====================
                $passage = Passage::create([
                    'title' => 'The Immune System',
                    'content' => $this->getPassageContent(),
                ]);

                // ===== PART I-A: TRUE/FALSE (5 questions, passage-based) =====
                foreach ($this->getTrueFalseQuestions() as $qData) {
                    $order++;
                    $question = Question::create([
                                                'topic_id' => $topic->id,
                        'passage_id' => $passage->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'true_false',
                        'answer' => $qData['answer'],
                        'points' => 0.5,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                    QuestionOption::create(['question_id' => $question->id, 'option_text' => 'True', 'is_correct' => $qData['correct'] === 'true']);
                    QuestionOption::create(['question_id' => $question->id, 'option_text' => 'False', 'is_correct' => $qData['correct'] === 'false']);
                }

                // ===== PART I-B: MULTIPLE CHOICE (7 questions) =====
                foreach ($this->getMultipleChoiceQuestions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                                                'topic_id' => $topic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
                        'points' => 0.5,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                    foreach ($qData['options'] as $optIndex => $optText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // ===== PART I-C: REFERENCE QUESTIONS (4 blank) =====
                foreach ($this->getReferenceQuestions() as $qData) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $topic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'blank',
                        'answer' => $qData['answer'],
                        'points' => 0.5,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $q->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                }

                // ===== PART I-D: MATCHING (4 items) =====
                foreach ($this->getContextualMatchingData() as $pair) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $topic->id,
                        'question_text' => 'Match: ' . $pair['left'],
                        'question_type' => 'matching',
                        'answer' => $pair['right'],
                        'points' => 0.5,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $q->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                    MatchingPair::create([
                        'question_id' => $q->id,
                        'left_item' => $pair['left'],
                        'right_item' => $pair['right'],
                    ]);
                }

                // ===== PART II-A: GRAMMAR TENSES (10 blank) =====
                foreach ($this->getGrammarTenseQuestions() as $qData) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $grammarTopic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'blank',
                        'answer' => $qData['answer'],
                        'points' => 0.25,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $q->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                }

                // ===== PART II-B: CONDITIONAL SENTENCES (10 blank) =====
                foreach ($this->getConditionalQuestions() as $qData) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $grammarTopic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'blank',
                        'answer' => $qData['answer'],
                        'points' => 0.25,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $q->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                }

                // ===== PART III-A: VOCABULARY SENTENCE COMPLETION (5 blank) =====
                foreach ($this->getVocabularyFillQuestions() as $qData) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $vocabTopic->id,
                        'question_text' => $qData['question_text'],
                        'question_type' => 'blank',
                        'answer' => $qData['answer'],
                        'points' => 1,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $q->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                }

                // ===== PART III-B: VOCABULARY MATCHING (5 items) =====
                foreach ($this->getVocabularyMatchingData() as $pair) {
                    $order++;
                    $q = Question::create([
                                                'topic_id' => $vocabTopic->id,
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

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $q->id,
                        'order_number' => $order,
                        'points' => 1,
                    ]);
                    MatchingPair::create([
                        'question_id' => $q->id,
                        'left_item' => $pair['left'],
                        'right_item' => $pair['right'],
                    ]);
                }

                // ===== PART IV: WRITING (1 essay) =====
                $order++;
                $q = Question::create([
                                        'topic_id' => $writingTopic->id,
                    'question_text' => 'Choose ONE topic and write a paragraph of about 150 words: (1) Cellphones have a lot of advantages. (2) Living in dormitory has both advantages and disadvantages.',
                    'question_type' => 'essay',
                    'points' => 10,
                    'order_number' => $order,
                    'created_by' => 1,
                    'approved' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $q->id,
                    'order_number' => $order,
                    'points' => 1,
                ]);

                DB::commit();
                $this->command->info("English examination seeded successfully with {$order} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding English examination: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function getPassageContent(): string
    {
        return "The immune system is equal in complexity to the combined intricacies of the brain and nervous system. The success of the immune system in defending the body relies on a dynamic regulatory communications network consisting of millions and millions of cells. Organized into sets and subsets, these cells pass information back and forth like clouds of bees swarming around a hive. The result is a sensitive system of checks and balances that produces an immune response that is prompt, appropriate, effective, and self-limiting.\n\nAt the heart of the immune system is the ability to distinguish between self and non-self. When immune defenders encounter cells or organisms carrying foreign or non-self-molecules, the immune troops move quickly to eliminate the intruders. Virtually every body cell carries distinctive molecules that identify it as self. The body's immune defenses do not normally attack other body cells. Rather, immune cells and other body cells coexist peaceably in a state known as self-tolerance. When a normally functioning immune system attacks a non-self-molecule, the system has the ability to remember the specifics of the foreign body. Upon subsequent encounters with the same species of molecules, the immune system reacts accordingly. With the possible exception of antibodies passed during lactation, this so-called immune system memory is not inherited. Despite the occurrence of a virus in your family, your immune system must learn from experience with the many millions of distinctive non-self-molecules in the sea of microbes in which we live. Learning entails producing the appropriate molecules and cells to match up with and counteract each non-self-invader.\n\nAny substance capable of triggering an immune response is called an antigen. Antigens are not to be confused with allergens, which are most often harmless substances (such as ragweed pollen or cat hair) that provoke the immune system to set off the inappropriate and harmful response known as allergy. An antigen can be a virus, a bacterium, a fungus, a parasite, or even a portion or product of one of these organisms. Tissues or cells from another individual (except an identical twin, whose cells carry identical self-markers) also act as antigens; because the immune system recognizes transplanted tissues as foreign, it rejects them. The body will even reject nourishing proteins unless they are first broken down by the digestive system into their primary, non-antigenic building blocks.\n\nAn antigen announces its foreignness by means of intricate and characteristic shapes called epitopes, which protrude from its surface. Most antigens, even the simplest microbes, carry several different kinds of epitopes on their surface; some may even carry several hundred. Some epitopes will be more effective than others at stimulating an immune response. Only in abnormal situations does the immune system wrongly identify self as non-self and execute a misdirected immune attack. The result can be a so-called autoimmune disease such as rheumatoid arthritis or systemic lupus erythematosis. The painful side effects of these diseases are caused by a person's immune system actually attacking itself.";
    }

    private function getTrueFalseQuestions(): array
    {
        return [
            ['question_text' => 'The immune system has its own sophisticated checks and balances.', 'correct' => 'true', 'answer' => 'True. The passage states: "The result is a sensitive system of checks and balances."'],
            ['question_text' => 'The body\'s immune defenses normally attack tissues that carry a self-marker.', 'correct' => 'false', 'answer' => 'False. The passage explicitly states that "The body\'s immune defenses do not normally attack other body cells [carrying self-markers]."'],
            ['question_text' => 'An autoimmune disease is the result of the immune system wrongly identifying self as non-self and attacking it.', 'correct' => 'true', 'answer' => 'True. Paragraph 3 states that an autoimmune disease results when the immune system "wrongly identify self as non-self and execute a misdirected immune attack."'],
            ['question_text' => 'Antigens and allergens are parts of the immune system which do the same job.', 'correct' => 'false', 'answer' => 'False. Paragraph 3 highlights that antigens and allergens are distinct and "not to be confused," as allergens provoke an inappropriate/harmful response to harmless substances.'],
            ['question_text' => 'What is clearly stated in the passage is the fact that the immune system has a strong connection with the brain and the nervous system.', 'correct' => 'false', 'answer' => 'False. Paragraph 1 compares their level of structural complexity ("equal in complexity to"), but does not state they have a physical or operational connection.'],
        ];
    }

    private function getMultipleChoiceQuestions(): array
    {
        return [
            [
                'question_text' => 'What is the comparison used to describe the communications network among the cells in the immune system?',
                'options' => ['the immune system\'s memory', 'immune troops eliminating intruders', 'bees swarming around a hive', 'a sea of microbes'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'The immune cells and other cells in the body coexist peaceably in a state known as:',
                'options' => ['equilibrium', 'self-tolerance', 'harmony', 'tolerance'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'What is the specific term for the substance capable of triggering an inappropriate or harmful immune response to a harmless substance such as ragweed pollen?',
                'options' => ['antigen', 'microbe', 'allergen', 'autoimmune disease'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'How do the cells in the immune system recognize an antigen as foreign or non-self?',
                'options' => ['through an allergic response', 'through blood type', 'through fine hairs protruding from the antigen surface', 'through characteristic shapes on the antigen surface'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'After you have had the chickenpox, your immune system will be able to do all of the following EXCEPT:',
                'options' => ['prevent your offspring from infection by the chicken pox virus.', 'distinguish between your body cells and that of the chicken pox virus.', 'remember previous experiences with the chicken pox virus.', 'match up and counteract non-self-molecules in the form of the chicken pox virus.'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'Which of the following best expresses the main idea of this passage?',
                'options' => ['An antigen is any substance that triggers an immune response.', 'The basic function of the immune system is to distinguish between self and non-self.', 'One of the immune system\'s primary functions is the allergic response.', 'The human body presents an opportune habitat for microbes.'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'Why would tissue transplanted from father to daughter have a greater risk of being detected as foreign than a tissue transplanted between identical twins?',
                'options' => ['The age of the twins\' tissue would be the same and, therefore, less likely to be rejected.', 'The identical twin\'s tissue would carry the same self-markers and would, therefore, be less likely to be rejected.', 'The difference in the sex of the father and daughter would cause the tissue to be rejected by the daughter\'s immune system.', 'The twins\' immune systems would remember the same encounters with childhood illnesses.'],
                'correct_answer' => 1,
            ],
        ];
    }

    private function getReferenceQuestions(): array
    {
        return [
            ['question_text' => 'In paragraph 1, line 4, what does "these cells" refer to?', 'answer' => 'millions and millions of cells (of the immune system)'],
            ['question_text' => 'In paragraph 2, line 4, what does "it" refer to?', 'answer' => 'virtually every body cell'],
            ['question_text' => 'In paragraph 3, line 2, what does "which" refer to?', 'answer' => 'allergens'],
            ['question_text' => 'In paragraph 3, line 5, what does "them" refer to?', 'answer' => 'transplanted tissues'],
        ];
    }

    private function getContextualMatchingData(): array
    {
        return [
            ['left' => 'encounter', 'right' => 'come against face to face, meet'],
            ['left' => 'entail', 'right' => 'imply, result'],
            ['left' => 'reject', 'right' => 'refuse to accept'],
            ['left' => 'execute', 'right' => 'carry out, effect or order'],
        ];
    }

    private function getGrammarTenseQuestions(): array
    {
        return [
            ['question_text' => 'A: I _____ (not/see) you for a long time. (Fill with simple past or present perfect)', 'answer' => 'have not seen'],
            ['question_text' => 'B: I _____ (come) back from the Semein Mountains two days ago. (Fill with simple past or present perfect)', 'answer' => 'came'],
            ['question_text' => 'A: What _____ (you/do) there? (Fill with simple past or present perfect)', 'answer' => 'did you do'],
            ['question_text' => 'B: I _____ (take) a nature tour. (Fill with simple past or present perfect)', 'answer' => 'took'],
            ['question_text' => 'B: I _____ (watch) the Walia ibex, the gelada baboon and the Semein fox. (Fill with simple past or present perfect)', 'answer' => 'watched'],
            ['question_text' => 'A: _____ (you/spend) a holiday in the Semein Mountains before? (Fill with simple past or present perfect)', 'answer' => 'Have you spent'],
            ['question_text' => 'B: Yes, I _____ (travel) to the Semein Mountains twice so far. (Fill with simple past or present perfect)', 'answer' => 'have traveled'],
            ['question_text' => 'A: When _____ (you/go) there? (Fill with simple past or present perfect)', 'answer' => 'did you go'],
            ['question_text' => 'B: The first time I went there _____ (be) in 1997. (Fill with simple past or present perfect)', 'answer' => 'was'],
            ['question_text' => 'B: I absolutely _____ (love) it. (Fill with simple past or present perfect)', 'answer' => 'loved'],
        ];
    }

    private function getConditionalQuestions(): array
    {
        return [
            ['question_text' => 'If we _____ (not/spend) as much as we did, we would have more money now.', 'answer' => 'had not spent'],
            ['question_text' => 'If we had not spent as much, we _____ (go) where I suggested.', 'answer' => 'would have gone'],
            ['question_text' => 'If we had not spent as much, we _____ (have) some more money now.', 'answer' => 'would have'],
            ['question_text' => 'If I _____ (not/be) ill, I would not have met her.', 'answer' => 'had not been'],
            ['question_text' => 'If she _____ (not/be) the doctor, we would not have met.', 'answer' => 'had not been'],
            ['question_text' => 'If I had not been ill and she had not been the doctor, we _____ (not/meet).', 'answer' => 'would not have met'],
            ['question_text' => 'If I had not been ill and she had not been the doctor, we _____ (not/get) married.', 'answer' => 'would not have got'],
            ['question_text' => 'If I _____ (have) some money, do you think I would be here?', 'answer' => 'had'],
            ['question_text' => 'If I had some money, do you think I _____ (be) here?', 'answer' => 'would be'],
            ['question_text' => 'If I had some money, I _____ (be) in Hawassa.', 'answer' => 'would be'],
        ];
    }

    private function getVocabularyFillQuestions(): array
    {
        return [
            ['question_text' => 'She can say the lines of the song _____ along with the singer. (Fill from: linchpin, access, debut, extract, perception, distractions, prone, key, verbatim)', 'answer' => 'verbatim'],
            ['question_text' => 'There is a general public _____ that the standards of education have been deteriorating. (Fill from: linchpin, access, debut, extract, perception, distractions, prone, key, verbatim)', 'answer' => 'perception'],
            ['question_text' => 'Students who do not use their time wisely are more _____ to score lower grades. (Fill from: linchpin, access, debut, extract, perception, distractions, prone, key, verbatim)', 'answer' => 'prone'],
            ['question_text' => 'Improving the quality of education is the _____ for the all-rounded development of our country. (Fill from: linchpin, access, debut, extract, perception, distractions, prone, key, verbatim)', 'answer' => 'key'],
            ['question_text' => 'To _____ sugar, the sugar cane is crushed, the juice is collected, filtered and boiled. (Fill from: linchpin, access, debut, extract, perception, distractions, prone, key, verbatim)', 'answer' => 'extract'],
        ];
    }

    private function getVocabularyMatchingData(): array
    {
        return [
            ['left' => 'maneuver', 'right' => 'manipulate or struggle through to reach a goal'],
            ['left' => 'coveted', 'right' => 'greatly desired'],
            ['left' => 'honing', 'right' => 'improving a skill perfect through time'],
            ['left' => 'transient', 'right' => 'lasting only for a short time'],
            ['left' => 'repertoire', 'right' => 'a collection or repository'],
        ];
    }
}
