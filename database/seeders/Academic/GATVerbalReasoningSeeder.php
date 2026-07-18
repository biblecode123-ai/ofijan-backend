<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Instruction;
use App\Models\Passage;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GATVerbalReasoningSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding GAT Verbal Reasoning questions...');

            $category = ExamCategory::firstOrCreate(
                ['slug' => 'gat'],
                [
                    'name' => 'GAT',
                    'description' => 'GAT (Graduate Admission Test)',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $sentenceCompTopic = Topic::firstOrCreate(
                ['topic_name' => 'Sentence Completion'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $antonymsTopic = Topic::firstOrCreate(
                ['topic_name' => 'Antonyms'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $analogiesTopic = Topic::firstOrCreate(
                ['topic_name' => 'Analogies'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $readingCompTopic = Topic::firstOrCreate(
                ['topic_name' => 'Reading Comprehension'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $grammarTopic = Topic::firstOrCreate(
                ['topic_name' => 'Grammar and Usage'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'GAT English Verbal Reasoning')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'GAT English Verbal Reasoning',
                    'description' => 'Graduate Admission Test - English Verbal Reasoning Section covering Sentence Completion, Antonyms, Analogies, Reading Comprehension, and Grammar.',
                    'category_id' => $category->id,
                    'total_time' => 1800,
                    'created_by' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::beginTransaction();
            try {
                $order = 0;

                // ===== PART 1: SENTENCE COMPLETION (Questions 1-9) =====
                $scInstruction = Instruction::create([
                    'content' => 'SENTENCE COMPLETION: In this part of the test, you have 9 MCQs about English. Each sentence below has one or two blanks, each blank shows that something has been omitted. Choose the correct answer from the four answer choices given with each question, numbered (A), (B), (C), (D).',
                    'type' => 'section_header',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 1,
                    'is_active' => true,
                ]);

                foreach ($this->getSentenceCompletionQuestions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $sentenceCompTopic->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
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
                            'option_label' => $optIndex === 0 ? 'A' : ($optIndex === 1 ? 'B' : ($optIndex === 2 ? 'C' : 'D')),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // ===== PART 2: ANTONYMS (Questions 10-18) =====
                $antInstruction = Instruction::create([
                    'content' => 'ANTONYMS: In each of the following antonym questions, a word printed in capital letters precedes four or five lettered words or phrases. From these five lettered words or phrases, pick the one most nearly opposite in meaning to the capitalized word.',
                    'type' => 'section_header',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 2,
                    'is_active' => true,
                ]);

                foreach ($this->getAntonymQuestions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $antonymsTopic->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
                        'points' => 1,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $labels = ['A', 'B', 'C', 'D', 'E'];
                    foreach ($qData['options'] as $optIndex => $optText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_label' => $labels[$optIndex] ?? ($optIndex + 1),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // ===== PART 3: ANALOGIES (Questions 19-27) =====
                $analogInstruction = Instruction::create([
                    'content' => 'ANALOGIES: Each of the following analogy questions presents a related pair of words linked by a colon. Four or five lettered pairs of words follow the linked pair. Choose the lettered pair of words whose relationship is most like the relationship expressed in the original linked pair.',
                    'type' => 'section_header',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 3,
                    'is_active' => true,
                ]);

                foreach ($this->getAnalogyQuestions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $analogiesTopic->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
                        'points' => 1,
                        'order_number' => $order,
                        'created_by' => 1,
                        'approved' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $labels = ['A', 'B', 'C', 'D', 'E'];
                    foreach ($qData['options'] as $optIndex => $optText) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_label' => $labels[$optIndex] ?? ($optIndex + 1),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // ===== PART 4: READING COMPREHENSION (Questions 28-40) =====
                $rcInstruction = Instruction::create([
                    'content' => 'READING COMPREHENSION: Read each passage carefully and answer the questions that follow.',
                    'type' => 'section_header',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 4,
                    'is_active' => true,
                ]);

                // --- Passage 1: Education (Questions 28-30) ---
                $passage1 = Passage::create([
                    'title' => 'The Purpose of Education',
                    'content' => $this->getPassage1Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 28-30)',
                    'type' => 'passage_header',
                    'context_type' => Passage::class,
                    'context_id' => $passage1->id,
                    'order_index' => 1,
                    'is_active' => true,
                ]);

                foreach ($this->getPassage1Questions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $readingCompTopic->id,
                        'passage_id' => $passage1->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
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
                            'option_label' => $optIndex === 0 ? 'A' : ($optIndex === 1 ? 'B' : ($optIndex === 2 ? 'C' : 'D')),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // --- Passage 2: Aristotle (Questions 31-32) ---
                $passage2 = Passage::create([
                    'title' => 'Aristotle on Happiness',
                    'content' => $this->getPassage2Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 31-32)',
                    'type' => 'passage_header',
                    'context_type' => Passage::class,
                    'context_id' => $passage2->id,
                    'order_index' => 2,
                    'is_active' => true,
                ]);

                foreach ($this->getPassage2Questions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $readingCompTopic->id,
                        'passage_id' => $passage2->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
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
                            'option_label' => $optIndex === 0 ? 'A' : ($optIndex === 1 ? 'B' : ($optIndex === 2 ? 'C' : 'D')),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // --- Passage 3: Rights and Duties (Questions 33-37) ---
                $passage3 = Passage::create([
                    'title' => 'Rights and Duties',
                    'content' => $this->getPassage3Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 33-37)',
                    'type' => 'passage_header',
                    'context_type' => Passage::class,
                    'context_id' => $passage3->id,
                    'order_index' => 3,
                    'is_active' => true,
                ]);

                foreach ($this->getPassage3Questions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $readingCompTopic->id,
                        'passage_id' => $passage3->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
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
                            'option_label' => $optIndex === 0 ? 'A' : ($optIndex === 1 ? 'B' : ($optIndex === 2 ? 'C' : 'D')),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // --- Passage 4: Confronting Danger (Questions 38-40) ---
                $passage4 = Passage::create([
                    'title' => 'Confronting Danger',
                    'content' => $this->getPassage4Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 38-40)',
                    'type' => 'passage_header',
                    'context_type' => Passage::class,
                    'context_id' => $passage4->id,
                    'order_index' => 4,
                    'is_active' => true,
                ]);

                foreach ($this->getPassage4Questions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $readingCompTopic->id,
                        'passage_id' => $passage4->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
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
                            'option_label' => $optIndex === 0 ? 'A' : ($optIndex === 1 ? 'B' : ($optIndex === 2 ? 'C' : 'D')),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                // ===== PART 5: GRAMMAR AND USAGE (Questions 41-60) =====
                $grammarInstruction = Instruction::create([
                    'content' => 'GRAMMAR AND USAGE: Answer the following grammar and vocabulary questions.',
                    'type' => 'section_header',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 5,
                    'is_active' => true,
                ]);

                foreach ($this->getGrammarQuestions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                        'exam_id' => $exam->id,
                        'topic_id' => $grammarTopic->id,
                        'question_text' => $qData['question'],
                        'question_type' => 'multiple_choice',
                        'answer' => $answerText,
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
                            'option_label' => $optIndex === 0 ? 'A' : ($optIndex === 1 ? 'B' : ($optIndex === 2 ? 'C' : 'D')),
                            'option_text' => $optText,
                            'is_correct' => $optIndex === $qData['correct_answer'],
                        ]);
                    }
                }

                DB::commit();
                $this->command->info("GAT Verbal Reasoning seeded successfully with {$order} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding GAT Verbal Reasoning: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    // ============================================================
    // PASSAGE CONTENTS
    // ============================================================

    private function getPassage1Content(): string
    {
        return 'The purpose of education is to make the student an expert in his subject. This must be clearly understood, and mere muddling through lessons and lectures and books and passing examinations are relegated to secondary importance as means to end- which is excellence in the field chosen. But there are so many fields, and no man can become an expert in all the fields. It is necessary to decide which fields are the important ones that a man should know well. It is clear that one\'s own work is the most important. This has been realized and modern civilization has accordingly provided vocational education. It is now possible to acquire high professional skill in the various fields, medicine, engineering production, commerce and so on-but with good and bad mixed together, and no standard for guidance.';
    }

    private function getPassage2Content(): string
    {
        return 'According to Aristotle, the most important question in the physical world was the search for happiness. He was not an idealist preaching impossible ideals and counsels of perfection. His scientific training made him a realist who believed that happiness was the aim of life and every activity, even ethics, was subordinate to it. He tries to explore the nature of happiness and explains it by differentiating man from other animals in that he possesses the thinking faculty by which he masters the earth and surpasses all living beings and its development will give him fulfillment and happiness.';
    }

    private function getPassage3Content(): string
    {
        return 'A duty is an obligation. It is something we owe to others as social beings when we live together. We must let others live with us. May right of living implies my duty to my fellowmen to allow them the same conditions of life. Infact, rights and duties are co-related. What is a right in regard to one is a duty in regard to others. Rights and duties are two sides of the same coin. We should always observe from the stand point of others. Thus they are duties. Moral duty is more effective than the legal. A moral duty is that which is upon the people on moral grounds. It is my moral duty to help the poor because of being a member of the society. I must try to create these conditions which contribute to the welfare of humanity. Similarly, I owe a duty to my parents-to be obedient and respectful to them. This duty originates from the sense of responsibility which is directly related with our conscience. So this maxim is concerned with a moral duty which a man should owe without the legal bondage. Sense of duty is paramount for the proper development of civilization in the 20th century. Hypocrisy and diplomacy are quite reverse to the sense of duty. Hypocrisy involves wickedness duty involves sincerity and faithfulness.';
    }

    private function getPassage4Content(): string
    {
        return 'When we are suddenly confronted with any terrible danger, the change of nature we undergo is equally great. In some cases, fear paralyses us. Like animals, we stand still, powerless to move a step in fright or to lift a hand in defence of our lives, and sometimes we are seized with panic, and again, act more like the inferior animals than rational beings. On the other hand, frequently in cases of sudden extreme peril, which cannot be escaped by fright, and must be instantly faced, even the most timid men at once as if by miracle, become possessed of the necessary courage, sharp quick apprehension, and swift decision. This is a miracle very common in nature. Man and the inferior animals alike, when confronted with almost certain death \'gather resolution from despair\' but there can really be no trace of so debilitating a feeling in the person fighting, or prepared to fight for dear life. At such times, the mind is clearer than it has ever been; the nerves are steel, there is nothing felt but a wonderful strength and daring. Looking back at certain perilous moments in my own life, I remember them with a kind of joy, not that there was any joyful excitement then; but because they brought me a new experience, a new nature, as it were and lifted me for a time above myself.';
    }

    // ============================================================
    // PART 1: SENTENCE COMPLETION (Questions 1-9)
    // ============================================================

    private function getSentenceCompletionQuestions(): array
    {
        return [
            [
                'question' => 'Viruses are invisible through the _____ microscope; but we know that they are there because we can see the _____ they cause.',
                'options' => ['Cheap; Damage', 'Elementary; Harm', 'Simple; Danger', 'Ordinary; Havoc'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'The sea was coming after me as high as a great hill and _____ as a _____ enemy.',
                'options' => ['Furious; Charging', 'Dreadful; Advancing', 'Terrible; Charging', 'Angry; Attacking'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Although its publicity has been _____, the film itself is intelligent, well-acted, handsomely produced and altogether _____.',
                'options' => ['Tasteless; Respectable', 'Extensive; Moderate', 'Sophisticated; Moderate', 'Risqué; Crude'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'It takes _____ character to _____ the extremities of the arctic region.',
                'options' => ['An unflappable; Sustain', 'A dictatorial; Brook', 'A Spartan; Negotiate', 'An inimitable; Resist'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'As a journalist who works to overturn erroneous convictions, Griffin Nicholson was opposed to the court ruling _____ appeals for inmates who might be _____.',
                'options' => ['Barring; Culpable', 'Curbing; Exonerated', 'Encouraging; Innocent', 'Scrutinizing; Eligible'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'Their conversation was unsettling, for the gravity of their topic contrasted so oddly with the _____ of their tone.',
                'options' => ['Uniqueness', 'Rapidity', 'Lightness', 'Precision'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'The driver suddenly applied the brakes when he saw a _____ truck ahead of him.',
                'options' => ['Stationary', 'Moving', 'Static', 'Immobile'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Salma is much too _____ to have anything to do with that obnoxious affair.',
                'options' => ['Noble', 'Proud', 'Happy', 'Difficult'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Roberto Clement was seen as _____ during his life because of both his selflessness on the baseball field and his humanitarian work in his native Nicaragua.',
                'options' => ['An individualist', 'A grandstander', 'A sybarite', 'An altruist'],
                'correct_answer' => 1,
            ],
        ];
    }

    // ============================================================
    // PART 2: ANTONYMS (Questions 10-18)
    // ============================================================

    private function getAntonymQuestions(): array
    {
        return [
            [
                'question' => 'ABBREVIATE:',
                'options' => ['abridge', 'expand', 'achieve', 'accept'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'ABJURE:',
                'options' => ['acknowledge', 'disown', 'deny', 'hate'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'ABSURD:',
                'options' => ['scarcity', 'adorn', 'rational', 'flourish'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'ABUNDANT:',
                'options' => ['ample', 'enough', 'great', 'scant'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'ACERBITY:',
                'options' => ['sweat', 'gentleness', 'tasty', 'account'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'BLOOMING:',
                'options' => ['fading', 'flowering', 'quiet', 'mild'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'BLISS:',
                'options' => ['merge', 'disseminate', 'dull', 'suffering'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'BEWITCH:',
                'options' => ['disenchant', 'rapture', 'profit', 'avail'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'BAUBLE:',
                'options' => ['plaything', 'valuable', 'modest', 'besiege'],
                'correct_answer' => 1,
            ],
        ];
    }

    // ============================================================
    // PART 3: ANALOGIES (Questions 19-27)
    // ============================================================

    private function getAnalogyQuestions(): array
    {
        return [
            [
                'question' => 'BOOK : READ',
                'options' => ['Ointment : Apply', 'Bat : Ball', 'Watch : Time', 'Marriage : Home'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'SUSPICION : FAITH',
                'options' => ['Prisoner : Punishment', 'Court : Justice', 'Rule : Serve', 'Dawn : Morning'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'ENGINE : COMPARTMENT',
                'options' => ['Gear : Car', 'Heart : Lungs', 'Needle : Thread', 'Pen : Write'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'EDUCATION : SCHOOL',
                'options' => ['Medicine : Hospital', 'Production : Factory', 'Wood : Furniture', 'Milk : Cow'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'RENOVATION : RENEWAL',
                'options' => ['Fail : Examination', 'Tumble : Topple', 'Poor : Poverty', 'Up : Climb'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'BUSH : FLORA',
                'options' => ['Plant : Fauna', 'Horse : Carriage', 'Fish : Water', 'Blue : Color'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'HEAVY : LIGHT',
                'options' => ['Loophole : Proof', 'Weight : Bulb', 'Dark : Night', 'Water : Fire'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'BOOK : PAGE',
                'options' => ['Parliament : Minister', 'Rope : Fiber', 'Ship : Wood', 'Star : Space'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'EXAMINATION : DEGREE',
                'options' => ['Doctor : Ph.D', 'Music : Instrument', 'Interview : Selection', 'Sports : Medal'],
                'correct_answer' => 2,
            ],
        ];
    }

    // ============================================================
    // PART 4: READING COMPREHENSION - Passage 1 (Questions 28-30)
    // ============================================================

    private function getPassage1Questions(): array
    {
        return [
            [
                'question' => 'The purpose of education is to make the student:',
                'options' => ['An expert in all fields', 'An expert in his subject', 'Only capable of earning', 'Confident only'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'What, according to the writer, is the end?',
                'options' => ['Excellence in the field chosen', 'Passing the examination', 'Earning more and more money', 'Cramming lectures and books'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'The modern civilization has provided:',
                'options' => ['Vocational education', 'Art of conversation', 'Adult education', 'Higher education'],
                'correct_answer' => 0,
            ],
        ];
    }

    // ============================================================
    // PART 4: READING COMPREHENSION - Passage 2 (Questions 31-32)
    // ============================================================

    private function getPassage2Questions(): array
    {
        return [
            [
                'question' => 'In the given paragraph:',
                'options' => [
                    'Aristotle surpasses the earth and all living beings',
                    'Aristotle tries to explore the nature of physical world',
                    'Aristotle speaks about all living beings',
                    'Aristotle tries to explore the nature of happiness',
                ],
                'correct_answer' => 3,
            ],
            [
                'question' => 'Man differs from other animals in having:',
                'options' => ['A brain', 'Speaking faculty', 'Thinking faculty', 'Eating faculty'],
                'correct_answer' => 2,
            ],
        ];
    }

    // ============================================================
    // PART 4: READING COMPREHENSION - Passage 3 (Questions 33-37)
    // ============================================================

    private function getPassage3Questions(): array
    {
        return [
            [
                'question' => 'Rights and duties according to the passage are:',
                'options' => ['Co-related', 'Two sides of the same coin', 'Neither of the above', 'Both (A) and (B)'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'According to the author, the moral duty is:',
                'options' => ['Enjoined upon animals', 'Helping the rich', 'More effective than the legal duty', 'Secondary to the legal duty'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'Where does the duty originate from?',
                'options' => [
                    'From responsibility but not from conscience',
                    'From responsibility which is related with conscience',
                    'From legal bondage',
                    'From hypocrisy and diplomacy',
                ],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Point out the incorrect statement.',
                'options' => [
                    'Hypocrisy and diplomacy do not support the sense of duty',
                    'Hypocrisy involves wickedness',
                    'Duty involves sincerity',
                    'Sense of duty is not important for the development of civilization',
                ],
                'correct_answer' => 3,
            ],
            [
                'question' => 'The author:',
                'options' => [
                    'Has sense of responsibility',
                    'Doesn\'t have sense of duty',
                    'Both (A) and (B)',
                    'Neither (A) nor (B)',
                ],
                'correct_answer' => 0,
            ],
        ];
    }

    // ============================================================
    // PART 4: READING COMPREHENSION - Passage 4 (Questions 38-40)
    // ============================================================

    private function getPassage4Questions(): array
    {
        return [
            [
                'question' => 'An appropriate title for the above passage would be:',
                'options' => ['The change of nature', 'Courage and panic', 'The will to fight', 'The miracle of confronting danger'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'The author names three different ways in which a man may react to sudden danger. What are they?',
                'options' => [
                    'He may be paralyzed with fear, or seized with panic, or as if by miracle, become possessed of the necessary courage, and face the danger',
                    'He may be paralyzed with fear, run away or fight',
                    'He may flee in panic, or fight back or stand still',
                    'He may be paralyzed with fear, seized with panic or act like an inferior animal',
                ],
                'correct_answer' => 0,
            ],
            [
                'question' => 'The distinction between \'inferior animals\' and \'rational beings\' is that:',
                'options' => [
                    'The latter are stronger',
                    'The latter are capable of reasoning things out whereas the former cannot do so',
                    'The former are incapable of fighting',
                    'The latter are clever',
                ],
                'correct_answer' => 1,
            ],
        ];
    }

    // ============================================================
    // PART 5: GRAMMAR AND USAGE (Questions 41-60)
    // ============================================================

    private function getGrammarQuestions(): array
    {
        return [
            [
                'question' => 'Student A: I am having a lot of trouble with this assignment. Student B: Please try and do it as _____ as you can.',
                'options' => ['Well', 'good', 'possible', 'soon'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'He should have taken more time _____ his essay.',
                'options' => ['to edit', 'editing', 'for edits', 'to editing'],
                'correct_answer' => 0,
            ],
            [
                'question' => "Student A: It's good news that Rashid passed his first-year exams, _____\nStudent B: Yes, let's hope he's _____ next year, too.",
                'options' => ["isn't it?; succeeded", "doesn't he?; succeed", "weren't they?; succeeded", "isn't it?; successful"],
                'correct_answer' => 3,
            ],
            [
                'question' => "_____ sure you adhere to all the ethical procedures when carrying _____ your medical research project.",
                'options' => ['To make; off', 'Making; up', 'Make; out', 'To make; out'],
                'correct_answer' => 2,
            ],
            [
                'question' => '"Have you altered the introduction to your essays?" Which word is most like altered?',
                'options' => ['Forgotten', 'selected', 'composed', 'amended'],
                'correct_answer' => 3,
            ],
            [
                'question' => '"I assume that the tutors will be able to help me with any essay problems." Which word is most like assume?',
                'options' => ['Suppose', 'know', 'doubt', 'deduce'],
                'correct_answer' => 0,
            ],
            [
                'question' => '"The sound coming from the speakers was intense." Which word is most often used with intense?',
                'options' => ['intense error', 'intense formula', 'intense funds', 'intense pain'],
                'correct_answer' => 3,
            ],
            [
                'question' => '"It was a great relief when we finished the task." Which word is most often used with relief?',
                'options' => ['breath of relief', 'sigh of relief', 'gasp of relief', 'noise of relief'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Is that _____ "8" or _____ "B"? I can\'t read it.',
                'options' => ['a; an', 'an; an', 'an; a', 'a; the'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'We huddled together for warmth _____ the blankets.',
                'options' => ['Along', 'besides', 'into', 'beneath'],
                'correct_answer' => 3,
            ],
            [
                'question' => 'There were very _____ people on the beach, so nobody saw the child drowning.',
                'options' => ['Much', 'a fewer', 'few', 'very little'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'I don\'t want my friends to have _____ to complain over this cake, so I will give it my best shot.',
                'options' => ['Much', 'some', 'many', 'little'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Would you like _____ bread?',
                'options' => ['a collection of', 'a bunch of', 'a loaf of', 'a can of'],
                'correct_answer' => 2,
            ],
            [
                'question' => 'There is _____ butter left. We need to buy more.',
                'options' => ['few, any', 'little, some', 'much, many', 'few, some'],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Which of the following sentences is CORRECT?',
                'options' => [
                    'All that glitters is not gold.',
                    'All these glitters is not gold.',
                    'All that glitters are not gold.',
                    'All glittering is not gold.',
                ],
                'correct_answer' => 0,
            ],
            [
                'question' => 'She has been _____ to music all day.',
                'options' => ['Listening', 'listened', 'listens', 'listen'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'When I came to this city, I _____ anyone.',
                'options' => ["haven't known", "didn't know", "wasn't knowing", "wouldn't knowing"],
                'correct_answer' => 1,
            ],
            [
                'question' => 'Which of the following sentences is CORRECT?',
                'options' => [
                    'One should keep oneself ready for emergency.',
                    'One should kept himself or herself ready for emergency.',
                    'One should be keeping himself ready for emergency.',
                    'One should keep himself to herself ready for emergency.',
                ],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Did you just _____ me a liar?',
                'options' => ['Call', 'called', 'have called', 'calling'],
                'correct_answer' => 0,
            ],
            [
                'question' => 'Those newspapers _____ in a big truck.',
                'options' => ['are delivering', 'is deliver', 'are delivered', 'had delivered'],
                'correct_answer' => 2,
            ],
        ];
    }
}
