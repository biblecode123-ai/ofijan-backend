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

class GATExamSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding GAT Full Exam (100 questions)...');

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
            $problemSolvingTopic = Topic::firstOrCreate(
                ['topic_name' => 'Problem Solving'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $quantCompTopic = Topic::firstOrCreate(
                ['topic_name' => 'Quantitative Comparison'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $analyticalTopic = Topic::firstOrCreate(
                ['topic_name' => 'Analytical Reasoning'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $logicalTopic = Topic::firstOrCreate(
                ['topic_name' => 'Logical Reasoning'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'GAT Self Test Paper')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'GAT Self Test Paper',
                    'description' => 'Graduate Admission Test - Full Self Test Paper with 100 MCQs across Verbal Ability (40), Quantitative Ability (30), and Analytical Ability (30). Time Allowed: 2 Hours.',
                    'category_id' => $category->id,
                    'total_time' => 7200,
                    'created_by' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::beginTransaction();
            try {
                $order = 0;

                $generalInstruction = Instruction::create([
                    'content' => "CANDIDATES MUST read and follow instructions given on the reverse of answer sheet before attempting the question paper.\n\nAll answers are required to be written on the answer sheet and NOT on this question paper.\n\nAttempt all questions which carry equal marks.\n\nTime Allowed: 2 Hours (120 Minutes)\nTotal MCQs: 100\nTotal Marks: 100",
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 0,
                    'is_active' => true,
                ]);

                // ================================================================
                // SECTION 1: VERBAL ABILITY (Questions 1-40, NO. OF QUESTIONS = 40)
                // ================================================================

                Instruction::create([
                    'content' => 'SECTION I. VERBAL ABILITY - NO. OF QUESTIONS = 40',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 1,
                    'is_active' => true,
                ]);

                // --- SENTENCE COMPLETION (Questions 1-9) ---
                Instruction::create([
                    'content' => 'SENTENCE COMPLETION: In this part of test, you have 9 MCQs about English. Each sentence below has one or two blanks, each blank shows that something has been omitted. Choose the correct answer from the four answer choices given with each question, numbered (A), (B), (C), (D).',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 2,
                    'is_active' => true,
                ]);

                foreach ($this->getSentenceCompletionQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $sentenceCompTopic->id, $qData, $order);
                }

                // --- ANTONYMS (Questions 10-18) ---
                Instruction::create([
                    'content' => 'ANTONYMS: In each of the following antonym questions, a word printed in capital letters precedes four or five lettered words or phrases. From these five lettered words or phrases, pick the one most nearly opposite in meaning to the capitalized word.',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 3,
                    'is_active' => true,
                ]);

                foreach ($this->getAntonymQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $antonymsTopic->id, $qData, $order);
                }

                // --- ANALOGIES (Questions 19-27) ---
                Instruction::create([
                    'content' => 'ANALOGIES: Each of the following analogy questions presents a related pair of words linked by a colon. Four or five lettered pairs of words follow the linked pair. Choose the lettered pair of words whose relationship is most like the relationship expressed in the original linked pair.',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 4,
                    'is_active' => true,
                ]);

                foreach ($this->getAnalogyQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $analogiesTopic->id, $qData, $order);
                }

                // --- READING COMPREHENSION (Questions 28-40) ---
                Instruction::create([
                    'content' => 'READING COMPREHENSION: Read the passage carefully once and detect its theme. Note what the questions are about. Answer the questions.',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 5,
                    'is_active' => true,
                ]);

                $passage1 = Passage::create([
                    'title' => 'The Purpose of Education',
                    'content' => $this->getPassage1Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 28-30)',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $passage1->id,
                    'order_index' => 1,
                    'is_active' => true,
                ]);
                foreach ($this->getPassage1Questions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $readingCompTopic->id, $qData, $order, $passage1->id);
                }

                $passage2 = Passage::create([
                    'title' => 'Aristotle on Happiness',
                    'content' => $this->getPassage2Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 31-32)',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $passage2->id,
                    'order_index' => 2,
                    'is_active' => true,
                ]);
                foreach ($this->getPassage2Questions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $readingCompTopic->id, $qData, $order, $passage2->id);
                }

                $passage3 = Passage::create([
                    'title' => 'Rights and Duties',
                    'content' => $this->getPassage3Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 33-37)',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $passage3->id,
                    'order_index' => 3,
                    'is_active' => true,
                ]);
                foreach ($this->getPassage3Questions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $readingCompTopic->id, $qData, $order, $passage3->id);
                }

                $passage4 = Passage::create([
                    'title' => 'Confronting Danger',
                    'content' => $this->getPassage4Content(),
                ]);
                Instruction::create([
                    'content' => 'Passage (Questions 38-40)',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $passage4->id,
                    'order_index' => 4,
                    'is_active' => true,
                ]);
                foreach ($this->getPassage4Questions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $readingCompTopic->id, $qData, $order, $passage4->id);
                }

                // ================================================================
                // SECTION 2: QUANTITATIVE ABILITY (Questions 41-70, NO. OF QUESTIONS = 30)
                // ================================================================

                Instruction::create([
                    'content' => 'SECTION 2. QUANTITATIVE ABILITY - NO. OF QUESTIONS = 30',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 6,
                    'is_active' => true,
                ]);

                // --- PROBLEM SOLVING (Questions 41-64) ---
                Instruction::create([
                    'content' => 'PROBLEM SOLVING: In the following questions, five possible answers are given, choose the best answer from the five choices listed below each question.',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 7,
                    'is_active' => true,
                ]);

                foreach ($this->getProblemSolvingQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $problemSolvingTopic->id, $qData, $order);
                }

                // --- QUANTITATIVE COMPARISON (Questions 65-70) ---
                Instruction::create([
                    'content' => "QUANTITATIVE COMPARISON: Each consists of two quantities, one in column A and one in column B. You must compare two quantities and on the answer sheet fill in:\n\nA if the quantity in column A is greater.\nB if the quantity in column B is greater.\nC if the two quantities are equal.\nD if the relationship cannot be determined from the information given.",
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 8,
                    'is_active' => true,
                ]);

                foreach ($this->getQuantCompQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $quantCompTopic->id, $qData, $order);
                }

                // ================================================================
                // SECTION 3: ANALYTICAL ABILITY (Questions 71-100, NO. OF QUESTIONS = 30)
                // ================================================================

                Instruction::create([
                    'content' => 'SECTION 3. ANALYTICAL ABILITY - NO. OF QUESTIONS = 30',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 9,
                    'is_active' => true,
                ]);

                // --- ANALYTICAL REASONING (Questions 71-92) ---
                Instruction::create([
                    'content' => 'ANALYTICAL REASONING: Read the scenarios and rules carefully, then answer the questions that follow.',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 10,
                    'is_active' => true,
                ]);

                // --- Scenario: Computer Account Classification (Q71-75) ---
                $accountPassage = Passage::create([
                    'title' => 'Computer Account Classification',
                    'content' => $this->getAccountClassificationPassage(),
                ]);
                Instruction::create([
                    'content' => 'Questions 71-75: Computer Account Classification',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $accountPassage->id,
                    'order_index' => 5,
                    'is_active' => true,
                ]);
                foreach ($this->getAccountQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $analyticalTopic->id, $qData, $order, $accountPassage->id);
                }

                // --- Scenario: Books Binding (Q76-81) ---
                $booksPassage = Passage::create([
                    'title' => 'Books Binding Arrangement',
                    'content' => $this->getBooksPassage(),
                ]);
                Instruction::create([
                    'content' => 'Questions 76-81: Books Binding Arrangement',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $booksPassage->id,
                    'order_index' => 6,
                    'is_active' => true,
                ]);
                foreach ($this->getBooksQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $analyticalTopic->id, $qData, $order, $booksPassage->id);
                }

                // --- Scenario: Dignitaries Seating (Q82-86) ---
                $dignitariesPassage = Passage::create([
                    'title' => 'Dignitaries Seating',
                    'content' => $this->getDignitariesPassage(),
                ]);
                Instruction::create([
                    'content' => 'Questions 82-86: Dignitaries Seating',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $dignitariesPassage->id,
                    'order_index' => 7,
                    'is_active' => true,
                ]);
                foreach ($this->getDignitariesQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $analyticalTopic->id, $qData, $order, $dignitariesPassage->id);
                }

                // --- Scenario: Art Show Sculptures (Q87-92) ---
                $sculpturesPassage = Passage::create([
                    'title' => 'Art Show Sculptures',
                    'content' => $this->getSculpturesPassage(),
                ]);
                Instruction::create([
                    'content' => 'Questions 87-92: Art Show Sculptures',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $sculpturesPassage->id,
                    'order_index' => 8,
                    'is_active' => true,
                ]);
                foreach ($this->getSculpturesQuestions() as $qData) {
                    $order++;
                    $this->createQuestion($exam, $analyticalTopic->id, $qData, $order, $sculpturesPassage->id);
                }

                // --- LOGICAL REASONING (Questions 93-100) ---
                Instruction::create([
                    'content' => 'LOGICAL REASONING: Read the passages and arguments carefully, then answer the questions that follow.',
                    'type' => 'exam',
                    'context_type' => Exam::class,
                    'context_id' => $exam->id,
                    'order_index' => 11,
                    'is_active' => true,
                ]);

                $selfishnessPassage = Passage::create([
                    'title' => 'Selfishness in Society',
                    'content' => "Selfishness is a principal evil in our society. Every person is concerned with only himself. Personal advancement is the only motivating force in the world today. This does not mean that individuals are not willing to help one another, on the contrary, _______. However, these are only short-term occurrences, which ultimately serve our long-term goal of personal gain.",
                ]);
                Instruction::create([
                    'content' => 'Questions 93-94: Refer to the above paragraph about selfishness.',
                    'type' => 'passage',
                    'context_type' => Passage::class,
                    'context_id' => $selfishnessPassage->id,
                    'order_index' => 9,
                    'is_active' => true,
                ]);

                foreach ($this->getLogicalReasoningQuestions() as $qData) {
                    $order++;
                    $passageId = $qData['passage_id'] ?? null;
                    $this->createQuestion($exam, $logicalTopic->id, $qData, $order, $passageId);
                }

                DB::commit();
                $this->command->info("GAT Full Exam seeded successfully with {$order} questions across 3 sections!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding GAT Exam: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function createQuestion(Exam $exam, int $topicId, array $qData, int $order, ?int $passageId = null): void
    {
        $answerText = $qData['options'][$qData['correct_answer']] ?? null;
        $question = Question::create([
                        'topic_id' => $topicId,
            'passage_id' => $passageId,
            'question_text' => $qData['question_text'],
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

            DB::table('exam_questions')->insert([
                'question_id' => $question->id,
                'exam_id' => $exam->id,
                'order_number' => $order,
                'points' => 1,
            ]);
    }

    // ================================================================
    // PASSAGES
    // ================================================================

    private function getPassage1Content(): string
    {
        return 'The purpose of education is to make the student an expert in his subject. This must be clearly understood, and mere muddling through lessons and lectures and books and passing examinations are relegated to secondary importance as means to end- which is excellence in the field chosen. But there are so many fields, and no man can become an expert in all the fields. It is necessary to decide which fields are the important ones that a man should know well. It is clear that one\'s own work is the most important. This has been realized and modern civilization has accordingly provided vocational education. It is now possible to acquire high professional skill in the various fields, medicine, engineering production, commerce and so on-but with good and bad mixed together, and no standard for guidance.';
    }

    private function getPassage2Content(): string
    {
        return 'According to Aristotle, the most important question in the physical world was the search for happiness. He was not an idealist preaching impossible ideals and counsels of perfection. His scientific training made him a realist who believed that happiness was the aim of life and every activity, even ethics, was subordinate to it. He tries to explore the nature of happiness and explains it by differentiating man from other animals in that he possesses the thinking faculty by which he masters the earth and surpasses all living beings and its development will give him fulfilment and happiness.';
    }

    private function getPassage3Content(): string
    {
        return 'A duty is an obligation. It is something we owe to others as social beings when we live together. We must let others live with us. May right of living implies my duty to my fellowmen to allow them the same conditions of life. Infact, rights and duties are co-related. What is a right in regard to one is a duty in regard to others. Rights and duties are two sides of the same coin. We should always observe from the stand point of others. Thus they are duties. Moral duty is more effective than the legal. A moral duty is that which is upon the people on moral grounds. It is my moral duty to help the poor because of being a member of the society. I must try to create these conditions which contribute to the welfare of humanity. Similarly, I owe a duty to my parents-to be obedient and respectful to them. This duty originates from the sense of responsibility which is directly related with our conscience. So this maxim is concerned with a moral duty which a man should owe without the legal bondage. Sense of duty is paramount for the proper development of civilization in the 20th century. Hypocrisy and diplomacy are quite reverse to the sense of duty. Hypocrisy involves wickedness duty involves sincerity and faithfulness.';
    }

    private function getPassage4Content(): string
    {
        return 'When we are suddenly confronted with any terrible danger, the change of nature we undergo is equally great. In some cases, fear paralyses us. Like animals, we stand still, powerless to move a step in fright or to lift a hand in defence of our lives, and sometimes we are seized with panic, and again, act more like the inferior animals than rational beings. On the other hand, frequently in cases of sudden extreme peril, which cannot be escaped by fright, and must be instantly faced, even the most timid men at once as if by miracle, become possessed of the necessary courage, sharp quick apprehension, and swift decision. This is a miracle very common in nature. Man and the inferior animals alike, when confronted with almost certain death \'gather resolution from despair\' but there can really be no trace of so debilitating a feeling in the person fighting, or prepared to fight for dear life. At such times, the mind is clearer than it has ever been; the nerves are steel, there is nothing felt but a wonderful strength and daring. Looking back at certain perilous moments in my own life, I remember them with a kind of joy, not that there was any joyful excitement then; but because they brought me a new experience, a new nature, as it were and lifted me for a time above myself.';
    }

    private function getAccountClassificationPassage(): string
    {
        return 'Because of a computer malfunction, an accountant cannot directly determine the classification of certain accounts. Each account falls into one of five classifications: type 1, type 2, type 3, type 4, or type 5. The accountant hopes to be able to determine the classification of these accounts by tracing which operations the computer has performed on them. There are exactly four operations: W, X, Y and Z. No operation can be performed more than once on a given account, and the operations were performed, without exception, according to the following rules:\n\n- If an account is a type 1, the computer performs either operation W or, alternatively, operation X.\n- If the account is a type 2, the computer performs either operation X alone or, alternatively, operation X and any one of the remaining operations except W.\n- If an account is a type 3, the computer performs either operation Y alone or, alternatively, operation Y and any one of the remaining operations.\n- If an account is a type 4, the computer performs exactly two operations in any combination except that X cannot be one of the two operations.\n- If an account is a type 5, the computer performs exactly three operations in any combination drawn from the four operations.';
    }

    private function getBooksPassage(): string
    {
        return 'A librarian must arrange nine books on a shelf, numbered 1 to 9 from left to right. The books consist of three paperback books, three clothbound books, and three leather-bound books. The arrangement must conform to the following rules:\n\n- The three clothbound books must be in three consecutive positions.\n- The leather-bound books cannot be in positions 1 or 9.\n- The paperback books must be in positions that are not adjacent to each other.\n- Position 5 must be occupied by either a clothbound book or a leather-bound book.';
    }

    private function getDignitariesPassage(): string
    {
        return 'Seven dignitaries F, G, H, I, N, O, and P are to be seated together at a diplomatic ceremony. They will be seated in a row of seven chairs, numbered from 1 to 7, from front to back. Any seating is acceptable as long as all seven dignitaries are seated, one in each chair, and the seating conforms to the following rules:\n\n- F must sit in the chair immediately behind O\'s chair.\n- G cannot sit in the chair immediately in front of N\'s chair, and G cannot sit in the chair immediately behind N\'s chair.\n- There must be exactly two chairs between the chairs of H and P.\n- There must be at least one chair between the chairs of I and P.\n- N must sit in chair 3.';
    }

    private function getSculpturesPassage(): string
    {
        return 'At an art show, exactly five sculptures are to be displayed in a room with exactly five stands, arranged along a single wall and numbered consecutively 1 through 5. The sculptures are to be selected from a total of eight sculptures: M, N, P, Q, R, S, T, and U, and displayed, one sculpture on each stand, according to the following conditions:\n\n- Either M or U or both must be selected.\n- If M is selected, M must be on stand 1.\n- Either R or S must be on stand 3.\n- If T is selected, P must also be selected, and T and P must then be on stands that are immediately adjacent to one another.';
    }

    // ================================================================
    // SECTION 1: VERBAL ABILITY
    // ================================================================

    private function getSentenceCompletionQuestions(): array
    {
        return [
            [
                'question_text' => 'Viruses are invisible through the _____ microscope; but we know that they are there because we can see the _____ they cause.',
                'options' => ['Cheap; Damage', 'Elementary; Harm', 'Simple; Danger', 'Ordinary; Havoc'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'The sea was coming after me as high as a great hill and _____ as a _____ enemy.',
                'options' => ['Furious; Charging', 'Dreadful; Advancing', 'Terrible; Charging', 'Angry; Attacking'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'Although its publicity has been _____, the film itself is intelligent, well-acted, handsomely produced and altogether _____.',
                'options' => ['Tasteless; Respectable', 'Extensive; Moderate', 'Sophisticated; Moderate', 'Risqué; Crude'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'It takes _____ character to _____ the extremities of the arctic region.',
                'options' => ['An unflappable; Sustain', 'A dictatorial; Brook', 'A Spartan; Negotiate', 'An inimitable; Resist'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'As a journalist who works to overturn erroneous convictions, Griffin Nicholson was opposed to the court ruling _____ appeals for inmates who might be _____.',
                'options' => ['Barring; Culpable', 'Curbing; Exonerated', 'Encouraging; Innocent', 'Scrutinizing; Eligible'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'Their conversation was unsettling, for the gravity of their topic contrasted so oddly with the _____ of their tone.',
                'options' => ['Uniqueness', 'Rapidity', 'Lightness', 'Precision'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'The driver suddenly applied the brakes when he saw a _____ truck ahead of him.',
                'options' => ['Stationary', 'Moving', 'Static', 'Immobile'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'Salma is much too _____ to have anything to do with that obnoxious affair.',
                'options' => ['Noble', 'Proud', 'Happy', 'Difficult'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'Roberto Clement was seen as _____ during his life because of both his selflessness on the baseball field and his humanitarian work in his native Nicaragua.',
                'options' => ['An individualist', 'A grandstander', 'A sybarite', 'An altruist'],
                'correct_answer' => 1,
            ],
        ];
    }

    private function getAntonymQuestions(): array
    {
        return [
            ['question_text' => 'ABBREVIATE:', 'options' => ['abridge', 'expand', 'achieve', 'accept'], 'correct_answer' => 1],
            ['question_text' => 'ABJURE:', 'options' => ['acknowledge', 'disown', 'deny', 'hate'], 'correct_answer' => 0],
            ['question_text' => 'ABSURD:', 'options' => ['scarcity', 'adorn', 'rational', 'flourish'], 'correct_answer' => 2],
            ['question_text' => 'ABUNDANT:', 'options' => ['ample', 'enough', 'great', 'scant'], 'correct_answer' => 3],
            ['question_text' => 'ACERBITY:', 'options' => ['sweat', 'gentleness', 'tasty', 'account'], 'correct_answer' => 1],
            ['question_text' => 'BLOOMING:', 'options' => ['fading', 'flowering', 'quiet', 'mild'], 'correct_answer' => 0],
            ['question_text' => 'BLISS:', 'options' => ['merge', 'disseminate', 'dull', 'suffering'], 'correct_answer' => 3],
            ['question_text' => 'BEWITCH:', 'options' => ['disenchant', 'rapture', 'profit', 'avail'], 'correct_answer' => 0],
            ['question_text' => 'BAUBLE:', 'options' => ['plaything', 'valuable', 'modest', 'besiege'], 'correct_answer' => 1],
        ];
    }

    private function getAnalogyQuestions(): array
    {
        return [
            ['question_text' => 'BOOK : READ', 'options' => ['Ointment : Apply', 'Bat : Ball', 'Watch : Time', 'Marriage : Home'], 'correct_answer' => 0],
            ['question_text' => 'SUSPICION : FAITH', 'options' => ['Prisoner : Punishment', 'Court : Justice', 'Rule : Serve', 'Dawn : Morning'], 'correct_answer' => 1],
            ['question_text' => 'ENGINE : COMPARTMENT', 'options' => ['Gear : Car', 'Heart : Lungs', 'Needle : Thread', 'Pen : Write'], 'correct_answer' => 2],
            ['question_text' => 'EDUCATION : SCHOOL', 'options' => ['Medicine : Hospital', 'Production : Factory', 'Wood : Furniture', 'Milk : Cow'], 'correct_answer' => 1],
            ['question_text' => 'RENOVATION : RENEWAL', 'options' => ['Fail : Examination', 'Tumble : Topple', 'Poor : Poverty', 'Up : Climb'], 'correct_answer' => 1],
            ['question_text' => 'BUSH : FLORA', 'options' => ['Plant : Fauna', 'Horse : Carriage', 'Fish : Water', 'Blue : Colour'], 'correct_answer' => 3],
            ['question_text' => 'HEAVY : LIGHT', 'options' => ['Loophole : Proof', 'Weight : Bulb', 'Dark : Night', 'Water : Fire'], 'correct_answer' => 0],
            ['question_text' => 'BOOK : PAGE', 'options' => ['Parliament : Minister', 'Rope : Fibre', 'Ship : Wood', 'Star : Space'], 'correct_answer' => 1],
            ['question_text' => 'EXAMINATION : DEGREE', 'options' => ['Doctor : Ph.D', 'Music : Instrument', 'Interview : Selection', 'Sports : Medal'], 'correct_answer' => 2],
        ];
    }

    private function getPassage1Questions(): array
    {
        return [
            ['question_text' => 'The purpose of education is to make the student:', 'options' => ['An expert in all fields', 'An expert in his subject', 'Only capable of earning', 'Confident only'], 'correct_answer' => 1],
            ['question_text' => 'What, according to the writer, is the end?', 'options' => ['Excellence in the field chosen', 'Passing the examination', 'Earning more and more money', 'Cramming lectures and books'], 'correct_answer' => 0],
            ['question_text' => 'The modern civilization has provided:', 'options' => ['Vocational education', 'Art of conversation', 'Adult education', 'Higher education'], 'correct_answer' => 0],
        ];
    }

    private function getPassage2Questions(): array
    {
        return [
            ['question_text' => 'In the given paragraph:', 'options' => ['Aristotle surpasses the earth and all living beings', 'Aristotle tries to explore the nature of physical world', 'Aristotle speaks about all living beings', 'Aristotle tries to explore the nature of happiness'], 'correct_answer' => 3],
            ['question_text' => 'Man differs from other animals in having:', 'options' => ['A brain', 'Speaking faculty', 'Thinking faculty', 'Eating faculty'], 'correct_answer' => 2],
        ];
    }

    private function getPassage3Questions(): array
    {
        return [
            ['question_text' => 'Rights and duties according to the passage are:', 'options' => ['Co-related', 'Two sides of the same coin', 'Neither of the above', 'Both (A) and (B)'], 'correct_answer' => 3],
            ['question_text' => 'According to the author, the moral duty is:', 'options' => ['Enjoined upon animals', 'Helping the rich', 'More effective than the legal duty', 'Secondary to the legal duty'], 'correct_answer' => 2],
            ['question_text' => 'Where does the duty originate from?', 'options' => ['From responsibility but not from conscience', 'From responsibility which is related with conscience', 'From legal bondage', 'From hypocrisy and diplomacy'], 'correct_answer' => 1],
            ['question_text' => 'Point out the incorrect statement.', 'options' => ['Hypocrisy and diplomacy do not support the sense of duty', 'Hypocrisy involves wickedness', 'Duty involves sincerity', 'Sense of duty is not important for the development of civilization'], 'correct_answer' => 3],
            ['question_text' => 'The author:', 'options' => ['Has sense of responsibility', 'Doesn\'t have sense of duty', 'Both (A) and (B)', 'Neither (A) nor (B)'], 'correct_answer' => 0],
        ];
    }

    private function getPassage4Questions(): array
    {
        return [
            ['question_text' => 'An appropriate title for the above passage would be:', 'options' => ['The change of nature', 'Courage and panic', 'The will to fight', 'The miracle of confronting danger'], 'correct_answer' => 3],
            ['question_text' => 'The author names three different ways in which a man may react to sudden danger. What are they?', 'options' => ['He may be paralysed with fear, or seized with panic, or as if by miracle, become possessed of the necessary courage, and face the danger', 'He may be paralysed with fear, run away or fight', 'He may flee in panic, or fight back or stand still', 'He may be paralysed with fear, seized with panic or act like an inferior animal'], 'correct_answer' => 0],
            ['question_text' => 'The distinction between \'inferior animals\' and \'rational beings\' is that:', 'options' => ['The latter are stronger', 'The latter are capable of reasoning things out whereas the former cannot do so', 'The former are incapable of fighting', 'The latter are clever'], 'correct_answer' => 1],
        ];
    }

    // ================================================================
    // SECTION 2: QUANTITATIVE ABILITY
    // ================================================================

    private function getProblemSolvingQuestions(): array
    {
        return [
            [
                'question_text' => 'The sum of a number and its reciprocals is thrice the difference of the number and its reciprocal. The number is:',
                'options' => ['+/- sqrt(2)', '+/- 2', '+/- sqrt(3)', '+/- 3'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'When the integer k is divided by 17, the quotient is p and the remainder is 5. When k is divided by 23, the quotient is q and the remainder is 14. Which of the following is true?',
                'options' => ['23p + 17q = 19', '14p + 5q = 6', '17p - 23q = 9', '5p - 14q = 6'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'What is the area of a circle whose radius is the diagonal of a square whose area is 9?',
                'options' => ['8pi', '18pi', '3pi', '9pi'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'The circumference of a circle is x*pi units, and the area of the circle is y*pi square units. If x = y, then the radius of the circle is:',
                'options' => ['1', '2', '3pi', '2pi'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'A cylindrical silo (container for storing grain) has a diameter of 14 inches and a height of approximately 6 inches. Since one gallon equals 231 cubic inches, the capacity of the silo is:',
                'options' => ['4 gallons', '1 gallons', '2 gallons', '3 gallons'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'What is the volume of a cube whose surface area is 294?',
                'options' => ['125', '216', '294', '343'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'The ratio of boys to girls in a certain classroom was 2 : 3. If boys represented five more than one-third of the class, how many people were in the classroom?',
                'options' => ['15', '23', '21', '27'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'What is the average of 530, 560, 517, 513 and 590?',
                'options' => ['542', '520.9', '542.2', '520.5'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If p + 1 < 3p + 5, then:',
                'options' => ['p < -2', 'p > -2', 'p = 0', 'p > 2'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'Which of the following numbers cannot be represented by a repeating decimal?',
                'options' => ['1/3', '1/7', '7', 'sqrt(2)'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'If an equilateral triangle and a square have the same perimeter, what is the ratio of the lengths of the sides of the equilateral triangle to the lengths of the sides of the square?',
                'options' => ['3 : 4', '4 : 3', '1 : 2', '1 : 3'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If 1/x + 1/y + 1/z = 12, then x =',
                'options' => ['1/4', '1/3', '1/2', '1/6'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If a + 2b = x and a - 2b = y, which of the following expressions is equal to ab?',
                'options' => ['(x + y) / 2', 'x - y', '(x^2 - y^2) / 4', '(x^2 - y^2) / 8'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'If the sum of the two integers is 42 and their difference is 22, then the greater of the two integers is:',
                'options' => ['25', '32', '8', '10'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'Each of Nazir\'s buckets has a capacity of 11 gallons, while each of Osama\'s buckets can hold 8 gallons. How much more water in gallons can 7 of Nazir\'s buckets hold compared to 7 of Osama\'s buckets?',
                'options' => ['7 gallons', '9 gallons', '21 gallons', '24 gallons'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'Three equal circles of radius 3 cm each touch each other. The area of the shaded portion enclosed between them is:',
                'options' => ['(9sqrt(3) - 3pi) cm2', '(9sqrt(3) + 3pi) cm2', '(9sqrt(3) - 9pi/2) cm2', '(18sqrt(3) - 3pi) cm2'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If two circles touch each other externally at C and AB is a common tangent to the circles, then angle ACB is:',
                'options' => ['greater than 120 degrees', 'greater than 90 degrees', 'less than 90 degrees', 'equal to 90 degrees'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'A train running between two towns arrives at its destination 10 minutes late when it goes 40 miles per hour and 16 minutes late when it goes 30 miles per hour. The distance between two towns is:',
                'options' => ['12 miles', '720 miles', '8 miles', '12.8 miles'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'What is the value of t in the given figure where angles are 30, 80 and t forms a triangle?',
                'options' => ['45', '30', '40', '55'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'Two trains 132 meters and 108 meters in length are running towards each other on parallel lines, one at the rate of 32 km per hour and another at 40 km per hour. In what time will they be clear of each other from the moment they meet?',
                'options' => ['20 sec', '15 sec', '12 sec', '29 sec'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If 2^a = x and 2^b = y, then xy =',
                'options' => ['9^(a+b)', '2^(ab)', '4^(a+b)', '2^(a+b)'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'If the average (arithmetic mean) of three consecutive integers is M, then which of the following must be true?\nI. Any one of the three numbers is M\nII. The average of two of the three numbers is M\nIII. M is also an integer',
                'options' => ['I only', 'II only', 'III only', 'I, II and III'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'If a^2 = 17, then (a + 1)(a - 1) = ?',
                'options' => ['15', '12', '17', '16'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'Which of the following cannot be expressed as the sum of three consecutive integers?',
                'options' => ['27', '26', '21', '42'],
                'correct_answer' => 1,
            ],
        ];
    }

    private function getQuantCompQuestions(): array
    {
        return [
            [
                'question_text' => "QUANTITATIVE COMPARISON\n\nColumn A: 7 x 7 x 7 x 7\nColumn B: 7^4",
                'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => "QUANTITATIVE COMPARISON\n\nN is a positive integer.\n\nColumn A: (2)^N\nColumn B: (-2)^(N+1)",
                'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => "QUANTITATIVE COMPARISON\n\nColumn A: 2^5 - 1\nColumn B: 2^5 - 1",
                'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => "QUANTITATIVE COMPARISON\n\nColumn A: (30)(91)\nColumn B: 27^3",
                'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => "QUANTITATIVE COMPARISON\n\nx > 1, x != y\n\nColumn A: y^x\nColumn B: x^x",
                'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => "QUANTITATIVE COMPARISON\n\nThe sum of 5 consecutive integers is 0.\n\nColumn A: The product of the integers\nColumn B: The average of the integers",
                'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                'correct_answer' => 0,
            ],
        ];
    }

    // ================================================================
    // SECTION 3: ANALYTICAL ABILITY
    // ================================================================

    private function getAccountQuestions(): array
    {
        return [
            [
                'question_text' => 'If the accountant knows that the computer has performed exactly one operation on an account, which of the following must be true?',
                'options' => ['The account is either a type 1 or a type 2', 'The account is either a type 1, a type 2, or a type 3', 'The account is either a type 2, a type 3, or a type 5', 'The account is either a type 2, a type 4, or a type 5', 'The account is either a type 3, a type 4, or a type 5'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If the accountant knows that the computer has performed operation Z on an account but cannot determine solely from traces on the account whether any other operation has been performed, the account could be any one of the five types EXCEPT type:',
                'options' => ['1', '2', '3', '4', '5'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'Which type of account, if operated on by the computer, must have operation X performed on it?',
                'options' => ['Type 1', 'Type 2', 'Type 3', 'Type 4', 'Type 5'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If the accountant knows that operations X and Z are the only operations that have been performed on an account, the account must be a type:',
                'options' => ['1', '2', '3', '4', '5'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If the accountant knows that the computer has performed exactly two operations on a given account, and operation Y was not one of the two, which of the following must be true?',
                'options' => ['The account is either a type 1 or a type 2', 'The account is either a type 2 or a type 3', 'The account is either a type 2 or a type 4', 'The account is either a type 3 or a type 4', 'The account is either a type 3 or a type 5'],
                'correct_answer' => 2,
            ],
        ];
    }

    private function getBooksQuestions(): array
    {
        return [
            [
                'question_text' => 'If the sixth book is a leather-bound book and the eighth book is a clothbound book, which of the following must be a paperback book?',
                'options' => ['The first', 'The second', 'The third', 'The fourth', 'The ninth'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'The clothbound books must be next to each other if a paperback book is in which of the following positions?',
                'options' => ['The first', 'The third', 'The fifth', 'The seventh', 'The ninth'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If the second book is a clothbound book and the third book is a paperback book, which of the following can be a clothbound book?',
                'options' => ['The fourth', 'The sixth', 'The seventh', 'The eighth', 'The ninth'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'If no clothbound book is next to another clothbound book, any of the following could be paperback books EXCEPT the:',
                'options' => ['Second', 'Third', 'Fifth', 'Seventh', 'Eighth'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If the first and seventh books have the same kind of binding, which of the following must be a leather-bound book?',
                'options' => ['The first', 'The second', 'The fourth', 'The sixth', 'The eighth'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If a clothbound book is in the fifth position and a leather-bound book is in the ninth position, which of the following pairs of books must have different kinds of binding?',
                'options' => ['The first and the second', 'The second and the third', 'The second and the fourth', 'The third and the fourth', 'The third and the fifth'],
                'correct_answer' => 2,
            ],
        ];
    }

    private function getDignitariesQuestions(): array
    {
        return [
            [
                'question_text' => 'Which of the following seating arrangements, from chair 1 through chair 7, conforms to the rules?',
                'options' => ['E, I, N, P, G, O, H', 'G, P, N, I, H, O, F', 'I, G, N, P, O, F, H', 'I, H, N, P, O, F, G', 'O, F, H, N, I, P, G'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If F sits in chair 6 and H sits in chair 7, which of the following dignitaries must sit in chair 2?',
                'options' => ['G', 'I', 'N', 'O', 'P'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If the seating arrangement, from chair 1 through chair 7, is G, I, N, H, O, F, P, which of the following pairs of dignitaries can exchange seats without violating the rules?',
                'options' => ['F and G', 'G and H', 'G and I', 'H and P', 'I and P'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'If O sits in chair 1 and H sits in chair 7, then the number of chairs between F\'s chair and I\'s chair must be:',
                'options' => ['Zero', 'One', 'Two', 'Three', 'Four'],
                'correct_answer' => 3,
            ],
            [
                'question_text' => 'If H sits in chair 4 and F sits in chair 6, then the dignitaries in chairs 1 and 7, respectively, must be:',
                'options' => ['G and O', 'G and P', 'I and P', 'O and I', 'P and O'],
                'correct_answer' => 1,
            ],
        ];
    }

    private function getSculpturesQuestions(): array
    {
        return [
            [
                'question_text' => 'Which of the following is an acceptable selection of sculptures to be displayed on stands 1 through 5?\n\nStand: 1   2   3   4   5',
                'options' => ['M  R  T  P  Q', 'N  T  S  U  Q', 'P  T  S  R  U', 'T  P  R  S  M', 'U  N  Q  P  T'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => 'If S is on stand 1, which of the following must be true?',
                'options' => ['P is on stand 4', 'R is on stand 3', 'T is on stand 2', 'T is on stand 4', 'U is on stand 5'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => 'If T is on stand 5, which of the following pairs of sculptures can be on stands that are immediately adjacent to each other?',
                'options' => ['M and P', 'Q and N', 'Q and P', 'R and T', 'U and R'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'If U is on stand 4, any of the following can be on stand 5 EXCEPT:',
                'options' => ['N', 'P', 'Q', 'R', 'T'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'If T is on stand 2, which of the following sculptures must be selected?',
                'options' => ['M', 'N', 'R', 'S', 'U'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'If P is not selected and R is on stand 1, which of the following lists, in alphabetical order, those sculptures that must also be selected?',
                'options' => ['M, Q, T, and U', 'N, Q, S, and T', 'N, Q, S, and U', 'N, S, T, and U', 'Q, S, T, and U'],
                'correct_answer' => 2,
            ],
        ];
    }

    private function getLogicalReasoningQuestions(): array
    {
        return [
            [
                'question_text' => 'To fill in the blank in the passage about selfishness, select one of the options:\n\n"Selfishness is a principal evil in our society... This does not mean that individuals are not willing to help one another, on the contrary, _______. However, these are only short-term occurrences, which ultimately serve our long-term goal of personal gain."',
                'options' => ['We are always trying to undermine others\' endeavours', 'People always deceive one another', 'Even close friends are not trustworthy', 'People want power to control others', 'There are many occasions when we graciously offer our assistance'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'Which among the following options would most strongly contradict the author\'s attitude towards society?',
                'options' => ['The greatest strength of society is altruism', 'We must all learn the art of love', 'Our short-term actions may contradict our long-term goals', 'Morality is the bedrock of a growing community', 'The forces of goodwill ultimately triumph over evil'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'Many people do not read the books they purchase. For example, seventeen percent of college students in Pakistan have textbooks, but only forty-five percent of them read more than once a year, and only seventeen percent read more than once a week. Which of the following, if true, casts doubt on the claim that most people read the books they purchase?',
                'options' => ['Readers often exaggerate about their book reading', 'The sale of novels is more than that of other types', 'Many people buy books to pretend themselves as a scholar', 'Regular book readers are most susceptible to eye diseases', 'Reading speed is increased by frequent readings'],
                'correct_answer' => 2,
            ],
            [
                'question_text' => '"The value of a close examination of the circumstances of an aircraft accident lies not only in fixing blame but in learning lessons." The above statement fits most logically into which of the following types of passages?',
                'options' => ['A survey of the "scapegoat phenomenon" in modern society', 'An argument in favour of including specific details in any academic essay', 'An argument against the usefulness of the National Transportation Safety Board', 'A brief history of aeronautics', 'A description of the causes of a particular aircraft accident'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'In the first message to Congress, Harry Truman said, "The responsibility of the United States is to serve and not dominate the world." Which of the following is one basic assumption underlying Truman\'s statement?',
                'options' => ['The United States is capable of dominating the world', 'The United States chooses to serve rather than dominate the world', 'World domination is a virtue', 'One must be decisive when facing a legislative body for the first time', 'The United States, preceding Truman\'s administration, had been irresponsible'],
                'correct_answer' => 0,
            ],
            [
                'question_text' => 'A researcher has concluded that women are just as capable as men in math but that their skills are not developed because society expects them to develop other and more diverse abilities. Which of the following is a basic assumption of the researcher?',
                'options' => ['Ability in math is more important than ability in more diverse subjects', 'Ability in math is less important than ability in more diverse subjects', 'Women and men should be equally capable in math', 'Women might be more capable than men in math', 'Women tend to conform to social expectations'],
                'correct_answer' => 4,
            ],
            [
                'question_text' => 'Researchers have found an inactive virus in dry bread. In previous experiments, researchers found that inactivated viruses could convert healthy cells into cancer cells. It can be concluded that the use of dry bread can cause cancer. Which one of the following, if true, most seriously weakens the argument?',
                'options' => ['The result of many studies about the same topic were consistent', 'Many other ingredients in dry bread can neutralize the effect of inactive virus', 'Many cancer patients confirmed the use of dry bread', 'Ten percent of rural population use dry bread', 'Inactive virus cannot be killed by any medicine'],
                'correct_answer' => 1,
            ],
            [
                'question_text' => '"The sum of behaviour is to retain a man\'s dignity without intruding upon the liberty of others," stated Sir Francis Bacon. If this is the case, then not intruding upon another\'s liberty is impossible.\n\nThe conclusion strongly implied by the author\'s arguments is that:',
                'options' => ['Retaining one\'s dignity is impossible without intruding upon another\'s liberty', 'Retaining dignity never involves robbing others of liberty', 'Dignity and liberty are naturally exclusive', 'There is always the possibility of a "dignified intrusion"', 'None of the above'],
                'correct_answer' => 0,
            ],
        ];
    }
}
