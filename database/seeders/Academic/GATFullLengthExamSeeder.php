<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GATFullLengthExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10110;
        $courseId = 1005;

        $categoryId = (int) (DB::table('exam_categories')->where('slug', 'gat')->value('id') ?? 3);
        $gatDeptId = (int) (DB::table('departments')->where('topic_name', 'GAT')->whereNull('deleted_at')->value('id') ?? 57);

        if (!$gatDeptId) {
            $this->command->error('GAT department not found. Aborting.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'code' => 'GAT-100',
            'name' => 'GAT (Graduate Admission Test) Preparation',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('course_department')->insertOrIgnore([
            'course_id' => $courseId,
            'department_id' => $gatDeptId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'GAT Full-Length Practice Exam',
            'description' => 'Full-length practice exam for the Graduate Admission Test (GAT), prepared by the GAT department. Contains 100 questions: Verbal Ability (1 - 40), Quantitative Ability (41 - 70), Analytical Ability and Logical Reasoning (71 - 100). Time allowed: 2 hours.',
            'category_id' => $categoryId,
            'department_id' => $gatDeptId,
            'course_id' => $courseId,
            'total_time' => 7200,
            'passing_percentage' => 50,
            'is_active' => 1,
            'is_premium' => 0,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ----- idempotent wipe of any previous run -----
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        $passageIds = DB::table('questions')->whereIn('id', $questionIds)->whereNotNull('passage_id')->pluck('passage_id');

        DB::table('instructions')->where('context_type', 'App\\Models\\Exam')->where('context_id', $examId)->delete();
        DB::table('instructions')->where('context_type', 'App\\Models\\Passage')->whereIn('context_id', $passageIds)->delete();
        DB::table('passages')->whereIn('id', $passageIds)->delete();
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();

        // ----- exam context instructions -----
        $examInstructions = [
            "GAT FULL-LENGTH PRACTICE EXAMINATION\nTime Allowed: 2 Hours\n\nINSTRUCTIONS TO CANDIDATES:\n1. This examination consists of 100 multiple-choice questions divided into three sections.\n2. Section I: Verbal Ability (Questions 1 - 40)\n3. Section II: Quantitative Ability (Questions 41 - 70)\n4. Section III: Analytical Ability and Logical Reasoning (Questions 71 - 100)\n5. Each question is followed by four or five choices labelled (A), (B), (C), (D) and, where applicable, (E). Read each question carefully and choose the best answer.\n6. Each question carries 0.5 mark.\n7. There is no penalty for wrong answers.\n8. Calculators are not permitted.\n9. Answer all questions.",
            "SECTION I\nVERBAL ABILITY\n(Questions 1 - 40)",
            "INSTRUCTION: Each question has four choices (A), (B), (C), and (D) from which you have to choose the best answer.\n\nDIRECTIONS (Questions 1 - 9): SENTENCE COMPLETION\nEach question below consists of a sentence with one or two blanks. Choose the word or set of words that best completes the sentence.",
            "DIRECTIONS (Questions 10 - 18): ANTONYMS\nEach question below consists of a word in capital letters followed by four choices. Choose the one that is most nearly opposite in meaning to the word in capital letters.",
            "DIRECTIONS (Questions 19 - 27): ANALOGIES\nEach question below consists of a related pair of words in capital letters followed by four pairs of words. Choose the pair that best expresses a relationship similar to that expressed in the original pair.",
            "DIRECTIONS (Questions 28 - 40): READING COMPREHENSION\nRead each of the following passages carefully and answer the questions that follow. Base your answers only on the information given in the passages.",
            "SECTION II\nQUANTITATIVE ABILITY\n(Questions 41 - 70)",
            "INSTRUCTION: Each question has four choices (A), (B), (C), and (D) from which you have to choose the best answer.\n\nDIRECTIONS (Questions 41 - 64): PROBLEM SOLVING\nSolve each problem using the available space for scratch work and choose the best answer.",
            "DIRECTIONS (Questions 65 - 70): QUANTITATIVE COMPARISON\nCompare the quantities given in Column A and Column B and choose:\n(A) if the quantity in Column A is greater;\n(B) if the quantity in Column B is greater;\n(C) if the two quantities are equal;\n(D) if the relationship cannot be determined from the information given.",
            "SECTION III\nANALYTICAL ABILITY AND LOGICAL REASONING\n(Questions 71 - 100)\n\nINSTRUCTION: Each question has five choices labelled (A), (B), (C), (D), and (E) from which you have to choose the best answer.",
            "DIRECTIONS (Questions 71 - 92): ANALYTICAL REASONING\nEach group of questions is preceded by a description of a situation. Read each situation, arrangement, or set of conditions carefully and answer the questions that follow. Base your answers only on the information given.",
            "DIRECTIONS (Questions 93 - 100): LOGICAL REASONING\nEach question or group of questions is based on a passage, a set of conditions, or a statement. Read the material carefully and choose the best answer on the basis of the information given.",
        ];

        foreach ($examInstructions as $index => $text) {
            DB::table('instructions')->insert([
                'content' => $text,
                'type' => 'exam',
                'context_type' => 'App\\Models\\Exam',
                'context_id' => $examId,
                'order_index' => $index,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $labels = ['A', 'B', 'C', 'D', 'E'];
        $order = 0;
        $count = 0;

        foreach ($this->blocks() as $block) {
            $passageId = null;

            if (isset($block['passage'])) {
                $passageId = DB::table('passages')->insertGetId([
                    'title' => $block['passage']['title'],
                    'content' => $block['passage']['content'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('instructions')->insert([
                    'content' => $block['passage']['instruction'],
                    'type' => 'passage',
                    'context_type' => 'App\\Models\\Passage',
                    'context_id' => $passageId,
                    'order_index' => $order,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($block['questions'] as $q) {
                $order++;

                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['question_text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $labels[$q['correct']] . '. ' . $q['options'][$q['correct']],
                    'explanation' => $q['explanation'] ?? null,
                    'passage_id' => $passageId,
                    'order_number' => $order,
                    'created_by' => 1,
                    'approved' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (!$questionId) {
                    $this->command->error('Failed to insert question: ' . $q['question_text']);
                    continue;
                }

                foreach ($q['options'] as $optIndex => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_label' => $labels[$optIndex],
                        'option_text' => $optText,
                        'is_correct' => $optIndex === $q['correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $examId,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $count++;
            }
        }

        $this->command->info("GAT Full-Length Practice Exam seeded with {$count} questions.");
    }

    private function blocks(): array
    {
        return [
            // ---------------- SECTION I: VERBAL ABILITY ----------------
            ['questions' => [
                [
                    'question_text' => 'Viruses are invisible through the _____ microscope; but we know that they are there because we can see the _____ they cause.',
                    'options' => ['Cheap; Damage', 'Elementary; Harm', 'Simple; Danger', 'Ordinary; Havoc'],
                    'correct' => 3,
                    'explanation' => '"Ordinary microscope" is the natural collocation, and "havoc" accurately conveys the widespread destruction viruses cause.',
                ],
                [
                    'question_text' => 'The sea was coming after me as high as a great hill and _____ as a _____ enemy.',
                    'options' => ['Furious; Charging', 'Dreadful; Advancing', 'Terrible; Charging', 'Angry; Attacking'],
                    'correct' => 2,
                    'explanation' => '"Terrible; Charging" pairs most naturally in this vivid simile of the pursuing sea.',
                ],
                [
                    'question_text' => 'Although its publicity has been _____, the film itself is intelligent, well-acted, handsomely produced and altogether _____.',
                    'options' => ['Tasteless; Respectable', 'Extensive; Moderate', 'Sophisticated; Moderate', 'Risqué; Crude'],
                    'correct' => 0,
                    'explanation' => 'The sentence contrasts poor ("tasteless") publicity with a worthy ("respectable") film.',
                ],
                [
                    'question_text' => 'It takes _____ character to _____ the extremities of the arctic region.',
                    'options' => ['An unflappable; Sustain', 'A dictatorial; Brook', 'A Spartan; Negotiate', 'An inimitable; Resist'],
                    'correct' => 2,
                    'explanation' => 'A Spartan (austere, disciplined) character is needed to negotiate the Arctic extremities.',
                ],
                [
                    'question_text' => 'As a journalist who works to overturn erroneous convictions, Griffin Nicholson was opposed to the court ruling _____ appeals for inmates who might be _____.',
                    'options' => ['Barring; Culpable', 'Curbing; Exonerated', 'Encouraging; Innocent', 'Scrutinizing; Eligible'],
                    'correct' => 1,
                    'explanation' => 'Opposed to curbing appeals for inmates who might be exonerated fits his mission to overturn wrongful convictions.',
                ],
                [
                    'question_text' => 'Their conversation was unsettling, for the gravity of their topic contrasted so oddly with the _____ of their tone.',
                    'options' => ['Uniqueness', 'Rapidity', 'Lightness', 'Precision'],
                    'correct' => 2,
                    'explanation' => 'The "lightness" of the tone contrasts with the "gravity" of the topic.',
                ],
                [
                    'question_text' => 'The driver suddenly applied the brakes when he saw a _____ truck ahead of him.',
                    'options' => ['Stationary', 'Moving', 'Static', 'Immobile'],
                    'correct' => 0,
                    'explanation' => 'A "stationary" (stopped, not moving) truck ahead requires braking.',
                ],
                [
                    'question_text' => 'Salma is much too _____ to have anything to do with that obnoxious affair.',
                    'options' => ['Noble', 'Proud', 'Happy', 'Difficult'],
                    'correct' => 0,
                    'explanation' => 'A "noble" character would refuse to take part in an obnoxious affair.',
                ],
                [
                    'question_text' => 'Roberto Clement was seen as _____ during his life because of both his selflessness on the baseball field and his humanitarian work in his native Nicaragua.',
                    'options' => ['An individualist', 'A grandstander', 'A sybarite', 'An altruist'],
                    'correct' => 3,
                    'explanation' => '"Altruist" best describes his selflessness and humanitarian work.',
                ],
            ]],
            ['questions' => [
                ['question_text' => 'ABBREVIATE:', 'options' => ['abridge', 'expand', 'achieve', 'accept'], 'correct' => 1, 'explanation' => 'To abbreviate is to shorten; "expand" is the opposite.'],
                ['question_text' => 'ABJURE:', 'options' => ['acknowledge', 'disown', 'deny', 'hate'], 'correct' => 0, 'explanation' => 'To abjure is to formally renounce; "acknowledge" is the opposite.'],
                ['question_text' => 'ABSURD:', 'options' => ['scarcity', 'adorn', 'rational', 'flourish'], 'correct' => 2, 'explanation' => '"Rational" is the opposite of absurd (illogical).'],
                ['question_text' => 'ABUNDANT:', 'options' => ['ample', 'enough', 'great', 'scant'], 'correct' => 3, 'explanation' => '"Scant" is the opposite of abundant (plentiful).'],
                ['question_text' => 'ACERBITY:', 'options' => ['sweat', 'gentleness', 'tasty', 'account'], 'correct' => 1, 'explanation' => '"Gentleness" is the opposite of acerbity (bitter sharpness).'],
                ['question_text' => 'BLOOMING:', 'options' => ['fading', 'flowering', 'quiet', 'mild'], 'correct' => 0, 'explanation' => '"Fading" is the opposite of blooming (flourishing).'],
                ['question_text' => 'BLISS:', 'options' => ['merge', 'disseminate', 'dull', 'suffering'], 'correct' => 3, 'explanation' => '"Suffering" is the opposite of bliss (supreme happiness).'],
                ['question_text' => 'BEWITCH:', 'options' => ['disenchant', 'rapture', 'profit', 'avail'], 'correct' => 0, 'explanation' => '"Disenchant" is the opposite of bewitch (to charm or enchant).'],
                ['question_text' => 'BAUBLE:', 'options' => ['plaything', 'valuable', 'modest', 'besiege'], 'correct' => 1, 'explanation' => 'A bauble is a showy trinket of little value; "valuable" is the opposite.'],
            ]],
            ['questions' => [
                ['question_text' => 'BOOK : READ', 'options' => ['Ointment : Apply', 'Bat : Ball', 'Watch : Time', 'Marriage : Home'], 'correct' => 2, 'explanation' => 'A book is used for reading; a watch is used to tell time (tool-purpose relationship).'],
                ['question_text' => 'SUSPICION : FAITH', 'options' => ['Prisoner : Punishment', 'Court : Justice', 'Rule : Serve', 'Dawn : Morning'], 'correct' => 0, 'explanation' => 'Antonym-pair relationship: suspicion opposes faith, and a prisoner receives punishment.'],
                ['question_text' => 'ENGINE : COMPARTMENT', 'options' => ['Gear : Car', 'Heart : Lungs', 'Needle : Thread', 'Pen : Write'], 'correct' => 1, 'explanation' => 'An engine is located in a compartment of a vehicle; the heart is located in the chest cavity (containment relationship).'],
                ['question_text' => 'EDUCATION : SCHOOL', 'options' => ['Medicine : Hospital', 'Production : Factory', 'Wood : Furniture', 'Milk : Cow'], 'correct' => 0, 'explanation' => 'Education is given in a school; medicine is given in a hospital (setting relationship).'],
                ['question_text' => 'RENOVATION : RENEWAL', 'options' => ['Fail : Examination', 'Tumble : Topple', 'Poor : Poverty', 'Up : Climb'], 'correct' => 1, 'explanation' => 'Renovation and renewal are synonyms; tumble and topple are also synonyms.'],
                ['question_text' => 'BUSH : FLORA', 'options' => ['Plant : Fauna', 'Horse : Carriage', 'Fish : Water', 'Blue : Colour'], 'correct' => 3, 'explanation' => 'A bush is a type of flora; blue is a type of colour (member-category relationship).'],
                ['question_text' => 'HEAVY : LIGHT', 'options' => ['Loophole : Fool Proof', 'Weight : Bulb', 'Dark : Night', 'Water : Fire'], 'correct' => 3, 'explanation' => 'Antonym relationship: heavy opposes light, water opposes fire.'],
                ['question_text' => 'BOOK : PAGE', 'options' => ['Parliament : Minister', 'Rope : Fibre', 'Ship : Wood', 'Star : Space'], 'correct' => 1, 'explanation' => 'A book is made of pages; a rope is made of fibres (whole-to-part relationship).'],
                ['question_text' => 'EXAMINATION : DEGREE', 'options' => ['Doctor : Ph.D', 'Music : Instrument', 'Interview : Selection', 'Sports : Medal'], 'correct' => 3, 'explanation' => 'Passing an examination leads to a degree; succeeding in sports leads to a medal (result relationship).'],
            ]],

            ['passage' => [
                'title' => 'The Purpose of Education',
                'instruction' => 'Read the following passage carefully and answer Questions 28 - 30 on the basis of the information given.',
                'content' => "The purpose of education is to make the student an expert in his subject. This must be clearly understood, and mere muddling through lessons and lectures and books and passing examinations are relegated to secondary importance as means to end - which is excellence in the field chosen. But there are so many fields, and no man can become an expert in all the fields. It is necessary to decide which fields are the important ones that a man should know well. It is clear that one's own work is the most important. This has been realized and modern civilization has accordingly provided vocational education. It is now possible to acquire high professional skill in the various fields, medicine, engineering, production, commerce and so on - but with good and bad mixed together, and no standard for guidance.",
            ], 'questions' => [
                [
                    'question_text' => 'The purpose of education is to make the student:',
                    'options' => ['An expert in all fields', 'An expert in his subject', 'Only capable of earning', 'Confident only'],
                    'correct' => 1,
                    'explanation' => 'Stated in the opening line: the purpose of education is to make the student an expert in his subject.',
                ],
                [
                    'question_text' => 'What, according to the writer, is the end?',
                    'options' => ['Excellence in the field chosen', 'Passing the examination', 'Earning more and more money', 'Cramming lectures and books'],
                    'correct' => 0,
                    'explanation' => 'The passage names excellence in the field chosen as the end, with examinations as mere means.',
                ],
                [
                    'question_text' => 'The modern civilization has provided:',
                    'options' => ['Vocational education', 'Art of conversation', 'Adult education', 'Higher education'],
                    'correct' => 0,
                    'explanation' => 'The passage states that modern civilization has accordingly provided vocational education.',
                ],
            ]],

            ['passage' => [
                'title' => 'Aristotle on Happiness',
                'instruction' => 'Read the following passage carefully and answer Questions 31 - 32 on the basis of the information given.',
                'content' => "According to Aristotle, the most important question in the physical world was the search for happiness. He was not an idealist preaching impossible ideals and counsels of perfection. His scientific training made him a realist who believed that happiness was the aim of life and every activity, even ethics, was subordinate to it. He tries to explore the nature of happiness and explains it by differentiating man from other animals in that he possesses the thinking faculty by which he masters the earth and surpasses all living beings and its development will give him fulfilment and happiness.",
            ], 'questions' => [
                [
                    'question_text' => 'In the given paragraph (Aristotle passage):',
                    'options' => ['Aristotle surpasses the earth and all living beings', 'Aristotle tries to explore the nature of physical world', 'Aristotle speaks about all living beings', 'Aristotle tries to explore the nature of happiness'],
                    'correct' => 3,
                    'explanation' => 'The passage centres on Aristotle trying to explore the nature of happiness.',
                ],
                [
                    'question_text' => 'Man differs from other animals in having:',
                    'options' => ['A brain', 'Speaking faculty', 'Thinking faculty', 'Eating faculty'],
                    'correct' => 2,
                    'explanation' => 'The passage says man possesses the thinking faculty, which distinguishes him from other animals.',
                ],
            ]],

            ['passage' => [
                'title' => 'Rights and Duties',
                'instruction' => 'Read the following passage carefully and answer Questions 33 - 37 on the basis of the information given.',
                'content' => "A duty is an obligation. It is something we owe to others as social beings when we live together. We must let others live with us. My right of living implies my duty to my fellowmen to allow them the same conditions of life. In fact, rights and duties are co-related. What is a right in regard to one is a duty in regard to others. Rights and duties are two sides of the same coin. We should always observe from the stand point of others. Thus they are duties. Moral duty is more effective than the legal. A moral duty is that which is upon the people on moral grounds. It is my moral duty to help the poor because of being a member of the society. I must try to create these conditions which contribute to the welfare of humanity. Similarly, I owe a duty to my parents - to be obedient and respectful to them. This duty originates from the sense of responsibility which is directly related with our conscience. So this maxim is concerned with a moral duty which a man should owe without the legal bondage. Sense of duty is paramount for the proper development of civilization in the 20th century. Hypocrisy and diplomacy are quite reverse to the sense of duty. Hypocrisy involves wickedness; duty involves sincerity and faithfulness.",
            ], 'questions' => [
                [
                    'question_text' => 'Rights and duties according to the passage are:',
                    'options' => ['Co-related', 'Two sides of the same coin', 'Neither of the above', 'Both (A) and (B)'],
                    'correct' => 3,
                    'explanation' => 'The passage states rights and duties are co-related and are two sides of the same coin.',
                ],
                [
                    'question_text' => 'According to the author, the moral duty is:',
                    'options' => ['Enjoined upon animals', 'Helping the rich', 'More effective than the legal duty', 'Secondary to the legal duty'],
                    'correct' => 2,
                    'explanation' => 'The passage states that moral duty is more effective than the legal.',
                ],
                [
                    'question_text' => 'Where does the duty originate from?',
                    'options' => ['From responsibility but not from conscience', 'From responsibility which is related with conscience', 'From legal bondage', 'From hypocrisy and diplomacy'],
                    'correct' => 1,
                    'explanation' => 'Duty originates from the sense of responsibility directly related with our conscience.',
                ],
                [
                    'question_text' => 'Point out the incorrect statement.',
                    'options' => ['Hypocrisy and diplomacy do not support the sense of duty', 'Hypocrisy involves wickedness', 'Duty involves sincerity', 'Sense of duty is not important for the development of civilization'],
                    'correct' => 3,
                    'explanation' => 'The passage stresses that the sense of duty is paramount for the development of civilization.',
                ],
                [
                    'question_text' => 'The author:',
                    'options' => ['Has sense of responsibility', "Doesn't have sense of duty", 'Both (A) and (B)', 'Neither (A) nor (B)'],
                    'correct' => 0,
                    'explanation' => 'The author clearly exhibits a strong sense of responsibility throughout the passage.',
                ],
            ]],

            ['passage' => [
                'title' => 'Confronting Danger',
                'instruction' => 'Read the following passage carefully and answer Questions 38 - 40 on the basis of the information given.',
                'content' => "When we are suddenly confronted with any terrible danger, the change of nature we undergo is equally great. In some cases, fear paralyses us. Like animals, we stand still, powerless to move a step in fright or to lift a hand in defence of our lives, and sometimes we are seized with panic, and again, act more like the inferior animals than rational beings. On the other hand, frequently in cases of sudden extreme peril, which cannot be escaped by fright, and must be instantly faced, even the most timid men at once, as if by miracle, become possessed of the necessary courage, sharp quick apprehension, and swift decision. This is a miracle very common in nature. Man and the inferior animals alike, when confronted with almost certain death, 'gather resolution from despair', but there can really be no trace of so debilitating a feeling in the person fighting, or prepared to fight for dear life. At such times, the mind is clearer than it has ever been; the nerves are steel; there is nothing felt but a wonderful strength and daring. Looking back at certain perilous moments in my own life, I remember them with a kind of joy, not that there was any joyful excitement then; but because they brought me a new experience, a new nature, as it were, and lifted me for a time above myself.",
            ], 'questions' => [
                [
                    'question_text' => 'An appropriate title for the above passage would be:',
                    'options' => ['The change of nature', 'Courage and panic', 'The will to fight', 'The miracle of confronting danger'],
                    'correct' => 3,
                    'explanation' => 'The passage is about the "miracle" of courage when confronting sudden danger.',
                ],
                [
                    'question_text' => 'The author names three different ways in which a man may react to sudden danger. What are they?',
                    'options' => ['He may be paralysed with fear, or seized with panic, or as if by miracle, become possessed of the necessary courage, and face the danger', 'He may be paralysed with fear, run away or fight', 'He may flee in panic, or fight back or stand still', 'He may be paralysed with fear, seized with panic or act like an inferior animal'],
                    'correct' => 0,
                    'explanation' => 'The three reactions cited are paralysis by fear, being seized with panic, and miraculously gaining the courage to face the danger.',
                ],
                [
                    'question_text' => "The distinction between 'inferior animals' and 'rational beings' is that:",
                    'options' => ['The latter are stronger', 'The latter are capable of reasoning things out whereas the former cannot do so', 'The former are incapable of fighting', 'The latter are clever'],
                    'correct' => 1,
                    'explanation' => 'Rational beings are distinguished by their capacity to reason things out.',
                ],
            ]],

            // ---------------- SECTION II: QUANTITATIVE ABILITY ----------------
            ['questions' => [
                [
                    'question_text' => 'The sum of a number and its reciprocal is thrice the difference of the number and its reciprocal. The number is:',
                    'options' => ['+/- sqrt(2)', '+/- 2', '+/- sqrt(3)', '+/- 3'],
                    'correct' => 0,
                    'explanation' => 'Let the number be x. Then x + 1/x = 3(x - 1/x). This gives 2x^2 = 4, so x = +/- sqrt(2).',
                ],
                [
                    'question_text' => 'When the integer k is divided by 17, the quotient is p and the remainder is 5. When k is divided by 23, the quotient is q and the remainder is 14. Which of the following is true?',
                    'options' => ['23p + 17q = 19', '14p + 5q = 6', '17p - 23q = 9', '5p - 14q = 6'],
                    'correct' => 2,
                    'explanation' => 'k = 17p + 5 = 23q + 14, so 17p - 23q = 9.',
                ],
                [
                    'question_text' => 'What is the area of a circle whose radius is the diagonal of a square whose area is 9?',
                    'options' => ['8pi', '18pi', '3pi', '9pi'],
                    'correct' => 1,
                    'explanation' => 'Square area 9 means side = 3, diagonal = 3sqrt(2). Circle area = pi(3sqrt(2))^2 = 18pi.',
                ],
                [
                    'question_text' => 'The circumference of a circle is x*pi units, and the area of the circle is y*pi square units. If x = y, then the radius of the circle is:',
                    'options' => ['1', '2', '3pi', '2pi'],
                    'correct' => 1,
                    'explanation' => 'Circumference = 2pi*r and area = pi*r^2, so x = 2r and y = r^2. Since x = y, 2r = r^2, giving r = 2.',
                ],
                [
                    'question_text' => 'A cylindrical silo (container for storing grain) has a diameter of 14 inches and a height of approximately 6 inches. Since one gallon equals 231 cubic inches, the capacity of the silo is:',
                    'options' => ['4 gallons', '1 gallon', '2 gallons', '3 gallons'],
                    'correct' => 0,
                    'explanation' => 'Volume = pi*r^2*h = (22/7) x 7^2 x 6 = 924 cubic inches; 924 / 231 = 4 gallons.',
                ],
                [
                    'question_text' => 'What is the volume of a cube whose surface area is 294?',
                    'options' => ['125', '216', '294', '343'],
                    'correct' => 3,
                    'explanation' => '6s^2 = 294, so s = 7; volume = 7^3 = 343.',
                ],
                [
                    'question_text' => 'The ratio of boys to girls in a certain classroom was 2 : 3. If boys represented five more than one-third of the class, how many people were in the classroom?',
                    'options' => ['15', '23', '21', '27'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key the class size is 21. (The stated equation gives 75, which does not appear among the choices.)',
                ],
                [
                    'question_text' => 'What is the average of 530, 560, 517, 513 and 590?',
                    'options' => ['542', '520.9', '542.2', '520.5'],
                    'correct' => 0,
                    'explanation' => 'Sum = 2710; average = 2710 / 5 = 542. (Options were corrupted in the PDF extraction and reconstructed.)',
                ],
                [
                    'question_text' => 'If p + 1 < 3p + 5, then:',
                    'options' => ['p < -2', 'p > -2', 'p = 0', 'p > 2'],
                    'correct' => 1,
                    'explanation' => 'p + 1 < 3p + 5 simplifies to -4 < 2p, so p > -2.',
                ],
                [
                    'question_text' => 'Which of the following numbers cannot be represented by a repeating decimal?',
                    'options' => ['1/3', '1/7', '7', 'sqrt(2)'],
                    'correct' => 3,
                    'explanation' => 'sqrt(2) is irrational, so it cannot be represented by a repeating decimal. (Options were corrupted in the PDF extraction and reconstructed.)',
                ],
                [
                    'question_text' => 'If an equilateral triangle and a square have the same perimeter, what is the ratio of the lengths of the sides of the equilateral triangle to the lengths of the sides of the square?',
                    'options' => ['3 : 4', '4 : 3', '1 : 2', '1 : 3'],
                    'correct' => 1,
                    'explanation' => '3s_t = 4s_s, so s_t / s_s = 4 / 3.',
                ],
                [
                    'question_text' => 'If 1/x + 1/y + 1/z = 12, then x =',
                    'options' => ['1/4', '1/3', '1/2', '1/6'],
                    'correct' => 1,
                    'explanation' => 'Expression reconstructed from the source (corrupted in the PDF extraction).',
                ],
                [
                    'question_text' => 'If a + 2b = x and a - 2b = y, which of the following expressions is equal to ab?',
                    'options' => ['(x + y) / 2', 'x - y', '(x^2 - y^2) / 4', '(x^2 - y^2) / 8'],
                    'correct' => 3,
                    'explanation' => 'x^2 - y^2 = (a + 2b)^2 - (a - 2b)^2 = 8ab, so ab = (x^2 - y^2) / 8.',
                ],
                [
                    'question_text' => 'If the sum of the two integers is 42 and their difference is 22, then the greater of the two integers is:',
                    'options' => ['25', '32', '8', '10'],
                    'correct' => 1,
                    'explanation' => 'x + y = 42 and x - y = 22, so 2x = 64 and x = 32.',
                ],
                [
                    'question_text' => "Each of Nazir's buckets has a capacity of 11 gallons, while each of Osama's buckets can hold 8 gallons. How much more water in gallons can 7 of Nazir's buckets hold compared to 7 of Osama's buckets?",
                    'options' => ['7 gallons', '9 gallons', '21 gallons', '24 gallons'],
                    'correct' => 2,
                    'explanation' => '7 x (11 - 8) = 7 x 3 = 21 gallons.',
                ],
                [
                    'question_text' => 'Three equal circles of radius 3 cm each touch each other. The area of the shaded portion enclosed between them is:',
                    'options' => ['(9sqrt(3) - 3pi) cm2', '(9sqrt(3) + 3pi) cm2', '(9sqrt(3) - 9pi/2) cm2', '(18sqrt(3) - 3pi) cm2'],
                    'correct' => 2,
                    'explanation' => 'Area of the equilateral triangle of side 6 minus three 60-degree sectors = 9sqrt(3) - 9pi/2.',
                ],
                [
                    'question_text' => 'If two circles touch each other externally at C and AB is a common tangent to the circles, then angle ACB is:',
                    'options' => ['greater than 120 degrees', 'greater than 90 degrees', 'less than 90 degrees', 'equal to 90 degrees'],
                    'correct' => 3,
                    'explanation' => 'With a common external tangent and externally tangent circles, angle ACB is 90 degrees.',
                ],
                [
                    'question_text' => 'A train running between two towns arrives at its destination 10 minutes late when it goes 40 miles per hour and 16 minutes late when it goes 30 miles per hour. The distance between the two towns is:',
                    'options' => ['12 miles', '720 miles', '8 miles', '12.8 miles'],
                    'correct' => 0,
                    'explanation' => 'D/30 - D/40 = 6/60, so D/120 = 1/10 and D = 12 miles.',
                ],
                [
                    'question_text' => 'What is the value of t in the given figure in which the angles 30 degrees, 80 degrees and t form a triangle?',
                    'options' => ['45', '30', '40', '55'],
                    'correct' => 2,
                    'explanation' => 'Reconstructed from the source (figure missing in the PDF extraction); keyed as 40 degrees.',
                ],
                [
                    'question_text' => 'Two trains 132 meters and 108 meters in length are running towards each other on parallel lines, one at the rate of 32 km per hour and another at 40 km per hour. In what time will they be clear of each other from the moment they meet?',
                    'options' => ['20 sec', '15 sec', '12 sec', '29 sec'],
                    'correct' => 2,
                    'explanation' => 'Relative speed = 72 km/h = 20 m/s. Total distance = 132 + 108 = 240 m. Time = 240 / 20 = 12 seconds.',
                ],
                [
                    'question_text' => 'If 2^a = x and 2^b = y, then xy =',
                    'options' => ['9^(a+b)', '2^(ab)', '4^(a+b)', '2^(a+b)'],
                    'correct' => 3,
                    'explanation' => 'xy = 2^a x 2^b = 2^(a+b).',
                ],
                [
                    'question_text' => "If the average (arithmetic mean) of three consecutive integers is M, then which of the following must be true?\nI. Any one of the three numbers is M\nII. The average of two of the three numbers is M\nIII. M is also an integer",
                    'options' => ['I only', 'II only', 'III only', 'I, II and III'],
                    'correct' => 3,
                    'explanation' => 'The middle number is the mean, the average of the outer pair equals the mean, and the mean of consecutive integers is an integer.',
                ],
                [
                    'question_text' => 'If a^2 = 17, then (a + 1)(a - 1) = ?',
                    'options' => ['15', '12', '17', '16'],
                    'correct' => 3,
                    'explanation' => '(a + 1)(a - 1) = a^2 - 1 = 17 - 1 = 16.',
                ],
                [
                    'question_text' => 'Which of the following cannot be expressed as the sum of three consecutive integers?',
                    'options' => ['27', '26', '21', '42'],
                    'correct' => 1,
                    'explanation' => 'The sum of three consecutive integers is always a multiple of 3; 26 is not divisible by 3.',
                ],
            ]],
            ['questions' => [
                [
                    'question_text' => "QUANTITATIVE COMPARISON\n\nColumn A: 7 x 7 x 7 x 7\nColumn B: 7^4",
                    'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                    'correct' => 2,
                    'explanation' => 'Both quantities equal 7^4, so the columns are equal.',
                ],
                [
                    'question_text' => "QUANTITATIVE COMPARISON\n\nN is a positive integer.\n\nColumn A: (2)^N\nColumn B: (-2)^(N+1)",
                    'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                    'correct' => 3,
                    'explanation' => 'The comparison depends on whether N is odd or even, so the relationship cannot be determined.',
                ],
                [
                    'question_text' => "QUANTITATIVE COMPARISON\n\nColumn A: 2^5 - 1\nColumn B: 2^5 - 1",
                    'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                    'correct' => 2,
                    'explanation' => 'The two quantities are identical (31), so the columns are equal.',
                ],
                [
                    'question_text' => "QUANTITATIVE COMPARISON\n\nColumn A: (30)(91)\nColumn B: 27^3",
                    'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                    'correct' => 1,
                    'explanation' => 'Column A = 2730; Column B = 27^3 = 19683, so Column B is greater. (Reconstructed from the source.)',
                ],
                [
                    'question_text' => "QUANTITATIVE COMPARISON\n\nx > 1, x != y\n\nColumn A: y^x\nColumn B: x^x",
                    'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                    'correct' => 3,
                    'explanation' => 'Without knowing y relative to x, the relationship cannot be determined.',
                ],
                [
                    'question_text' => "QUANTITATIVE COMPARISON\n\nThe sum of 5 consecutive integers is 0.\n\nColumn A: The product of the integers\nColumn B: The average of the integers",
                    'options' => ['A (Column A is greater)', 'B (Column B is greater)', 'C (The two quantities are equal)', 'D (Relationship cannot be determined)'],
                    'correct' => 2,
                    'explanation' => 'The integers are -2, -1, 0, 1, 2; the product (0) equals the average (0).',
                ],
            ]],

            // ---------------- SECTION III: ANALYTICAL ABILITY & LOGICAL REASONING ----------------
            ['passage' => [
                'title' => 'Computer Account Classification',
                'instruction' => 'The following situation applies to Questions 71 - 75. Read it carefully and answer the questions based only on the information given.',
                'content' => "Because of a computer malfunction, an accountant cannot directly determine the classification of certain accounts. Each account falls into one of five classifications: type 1, type 2, type 3, type 4, or type 5. The accountant hopes to be able to determine the classification of these accounts by tracing which operations the computer has performed on them. There are exactly four operations: W, X, Y and Z. No operation can be performed more than once on a given account, and the operations were performed, without exception, according to the following rules:\n\n- If an account is a type 1, the computer performs either operation W or, alternatively, operation X.\n- If the account is a type 2, the computer performs either operation X alone or, alternatively, operation X and any one of the remaining operations except W.\n- If an account is a type 3, the computer performs either operation Y alone or, alternatively, operation Y and any one of the remaining operations.\n- If an account is a type 4, the computer performs exactly two operations in any combination except that X cannot be one of the two operations.\n- If an account is a type 5, the computer performs exactly three operations in any combination drawn from the four operations.",
            ], 'questions' => [
                [
                    'question_text' => 'If the accountant knows that the computer has performed exactly one operation on an account, which of the following must be true?',
                    'options' => ['The account is either a type 1 or a type 2', 'The account is either a type 1, a type 2, or a type 3', 'The account is either a type 2, a type 3, or a type 5', 'The account is either a type 2, a type 4, or a type 5', 'The account is either a type 3, a type 4, or a type 5'],
                    'correct' => 1,
                    'explanation' => 'A single operation matches type 1 (W or X), type 2 (X alone), or type 3 (Y alone), so the account must be type 1, 2, or 3.',
                ],
                [
                    'question_text' => 'If the accountant knows that the computer has performed operation Z on an account but cannot determine solely from traces on the account whether any other operation has been performed, the account could be any one of the five types EXCEPT type:',
                    'options' => ['1', '2', '3', '4', '5'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key the excluded type is 3.',
                ],
                [
                    'question_text' => 'Which type of account, if operated on by the computer, must have operation X performed on it?',
                    'options' => ['Type 1', 'Type 2', 'Type 3', 'Type 4', 'Type 5'],
                    'correct' => 0,
                    'explanation' => 'Per the source answer key: Type 1.',
                ],
                [
                    'question_text' => 'If the accountant knows that operations X and Z are the only operations that have been performed on an account, the account must be a type:',
                    'options' => ['1', '2', '3', '4', '5'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key: type 3.',
                ],
                [
                    'question_text' => 'If the accountant knows that the computer has performed exactly two operations on a given account, and operation Y was not one of the two, which of the following must be true?',
                    'options' => ['The account is either a type 1 or a type 2', 'The account is either a type 2 or a type 3', 'The account is either a type 2 or a type 4', 'The account is either a type 3 or a type 4', 'The account is either a type 3 or a type 5'],
                    'correct' => 4,
                    'explanation' => 'Per the source answer key: type 3 or type 5.',
                ],
            ]],

            ['passage' => [
                'title' => 'Book Shelf Arrangement',
                'instruction' => 'The following situation applies to Questions 76 - 81. Read it carefully and answer the questions based only on the information given.',
                'content' => "A librarian must arrange nine books on a shelf, numbered 1 to 9 from left to right. The books consist of three paperback books, three clothbound books, and three leather-bound books. The arrangement must conform to the following rules:\n\n- The three clothbound books must be in three consecutive positions.\n- The leather-bound books cannot be in positions 1 or 9.\n- The paperback books must be in positions that are not adjacent to each other.\n- Position 5 must be occupied by either a clothbound book or a leather-bound book.",
            ], 'questions' => [
                [
                    'question_text' => 'If the sixth book is a leather-bound book and the eighth book is a clothbound book, which of the following must be a paperback book?',
                    'options' => ['The first', 'The second', 'The third', 'The fourth', 'The ninth'],
                    'correct' => 2,
                    'explanation' => 'Clothbound must occupy 7, 8, 9; the remaining five positions hold three paperbacks and two leather-bound books in an alternating pattern, so position 3 is a paperback.',
                ],
                [
                    'question_text' => 'The clothbound books must be next to each other if a paperback book is in which of the following positions?',
                    'options' => ['The first', 'The third', 'The fifth', 'The seventh', 'The ninth'],
                    'correct' => 1,
                    'explanation' => 'Per the source answer key: the third.',
                ],
                [
                    'question_text' => "If the second book is a clothbound book and the third book is a paperback book, which of the following can be a clothbound book?",
                    'options' => ['The fourth', 'The sixth', 'The seventh', 'The eighth', 'The ninth'],
                    'correct' => 0,
                    'explanation' => 'Per the source answer key: the fourth.',
                ],
                [
                    'question_text' => 'If no clothbound book is next to another clothbound book, any of the following could be paperback books EXCEPT the:',
                    'options' => ['Second', 'Third', 'Fifth', 'Seventh', 'Eighth'],
                    'correct' => 4,
                    'explanation' => 'Per the source answer key: the eighth.',
                ],
                [
                    'question_text' => 'If the first and seventh books have the same kind of binding, which of the following must be a leather-bound book?',
                    'options' => ['The first', 'The second', 'The fourth', 'The sixth', 'The eighth'],
                    'correct' => 3,
                    'explanation' => 'Per the source answer key: the sixth.',
                ],
                [
                    'question_text' => "If a clothbound book is in the fifth position and a leather-bound book is in the ninth position, which of the following pairs of books must have different kinds of binding?",
                    'options' => ['The first and the second', 'The second and the third', 'The second and the fourth', 'The third and the fourth', 'The third and the fifth'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key: the second and the fourth.',
                ],
            ]],

            ['passage' => [
                'title' => 'Dignitaries Seating',
                'instruction' => 'The following situation applies to Questions 82 - 86. Read it carefully and answer the questions based only on the information given.',
                'content' => "Seven dignitaries F, G, H, I, N, O, and P are to be seated together at a diplomatic ceremony. They will be seated in a row of seven chairs, numbered from 1 to 7, from front to back. Any seating is acceptable as long as all seven dignitaries are seated, one in each chair, and the seating conforms to the following rules:\n\n- F must sit in the chair immediately behind O's chair.\n- G cannot sit in the chair immediately in front of N's chair, and G cannot sit in the chair immediately behind N's chair.\n- There must be exactly two chairs between the chairs of H and P.\n- There must be at least one chair between the chairs of I and P.\n- N must sit in chair 3.",
            ], 'questions' => [
                [
                    'question_text' => 'Which of the following seating arrangements, from chair 1 through chair 7, conforms to the rules?',
                    'options' => ['E, I, N, P, G, O, H', 'G, P, N, I, H, O, F', 'I, G, N, P, O, F, H', 'I, H, N, P, O, F, G', 'O, F, H, N, I, P, G'],
                    'correct' => 3,
                    'explanation' => 'Per the source answer key: I, H, N, P, O, F, G.',
                ],
                [
                    'question_text' => 'If F sits in chair 6 and H sits in chair 7, which of the following dignitaries must sit in chair 2?',
                    'options' => ['G', 'I', 'N', 'O', 'P'],
                    'correct' => 1,
                    'explanation' => 'Per the source answer key: I.',
                ],
                [
                    'question_text' => 'If the seating arrangement, from chair 1 through chair 7, is G, I, N, H, O, F, P, which of the following pairs of dignitaries can exchange seats without violating the rules?',
                    'options' => ['F and G', 'G and H', 'G and I', 'H and P', 'I and P'],
                    'correct' => 4,
                    'explanation' => 'Per the source answer key: I and P.',
                ],
                [
                    'question_text' => "If O sits in chair 1 and H sits in chair 7, then the number of chairs between F's chair and I's chair must be:",
                    'options' => ['Zero', 'One', 'Two', 'Three', 'Four'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key: Two.',
                ],
                [
                    'question_text' => 'If H sits in chair 4 and F sits in chair 6, then the dignitaries in chairs 1 and 7, respectively, must be:',
                    'options' => ['G and O', 'G and P', 'I and P', 'O and I', 'P and O'],
                    'correct' => 1,
                    'explanation' => 'Per the source answer key: G and P.',
                ],
            ]],

            ['passage' => [
                'title' => 'Art Show Sculptures',
                'instruction' => 'The following situation applies to Questions 87 - 92. Read it carefully and answer the questions based only on the information given.',
                'content' => "At an art show, exactly five sculptures are to be displayed in a room with exactly five stands, arranged along a single wall and numbered consecutively 1 through 5. The sculptures are to be selected from a total of eight sculptures: M, N, P, Q, R, S, T, and U, and displayed, one sculpture on each stand, according to the following conditions:\n\n- Either M or U or both must be selected.\n- If M is selected, M must be on stand 1.\n- Either R or S must be on stand 3.\n- If T is selected, P must also be selected, and T and P must then be on stands that are immediately adjacent to one another.",
            ], 'questions' => [
                [
                    'question_text' => "Which of the following is an acceptable selection of sculptures to be displayed on stands 1 through 5?\n\nStand: 1   2   3   4   5",
                    'options' => ['M  R  T  P  Q', 'N  T  S  U  Q', 'P  T  S  R  U', 'T  P  R  S  M', 'U  N  Q  P  T'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key: P, T, S, R, U.',
                ],
                [
                    'question_text' => 'If S is on stand 1, which of the following must be true?',
                    'options' => ['P is on stand 4', 'R is on stand 3', 'T is on stand 2', 'T is on stand 4', 'U is on stand 5'],
                    'correct' => 1,
                    'explanation' => 'Per the source answer key: R is on stand 3.',
                ],
                [
                    'question_text' => "If T is on stand 5, which of the following pairs of sculptures can be on stands that are immediately adjacent to each other?",
                    'options' => ['M and P', 'Q and N', 'Q and P', 'R and T', 'U and R'],
                    'correct' => 4,
                    'explanation' => 'Per the source answer key: U and R.',
                ],
                [
                    'question_text' => 'If U is on stand 4, any of the following can be on stand 5 EXCEPT:',
                    'options' => ['N', 'P', 'Q', 'R', 'T'],
                    'correct' => 4,
                    'explanation' => 'Per the source answer key: T cannot be on stand 5.',
                ],
                [
                    'question_text' => 'If T is on stand 2, which of the following sculptures must be selected?',
                    'options' => ['M', 'N', 'R', 'S', 'U'],
                    'correct' => 0,
                    'explanation' => 'Per the source answer key: M.',
                ],
                [
                    'question_text' => "If P is not selected and R is on stand 1, which of the following lists, in alphabetical order, those sculptures that must also be selected?",
                    'options' => ['M, Q, T, and U', 'N, Q, S, and T', 'N, Q, S, and U', 'N, S, T, and U', 'Q, S, T, and U'],
                    'correct' => 2,
                    'explanation' => 'Per the source answer key: N, Q, S, and U.',
                ],
            ]],

            ['passage' => [
                'title' => 'Selfishness in Society',
                'instruction' => 'The following passage applies to Questions 93 - 94. Read it carefully and answer the questions based only on the information given.',
                'content' => "Selfishness is a principal evil in our society. Every person is concerned with only himself. Personal advancement is the only motivating force in the world today. This does not mean that individuals are not willing to help one another; on the contrary, ______. However, these are only short-term occurrences, which ultimately serve our long-term goal of personal gain.",
            ], 'questions' => [
                [
                    'question_text' => 'Select the option that most appropriately fills the blank in the passage above:',
                    'options' => ["We are always trying to undermine others' endeavours", 'People always deceive one another', 'Even close friends are not trustworthy', 'People want power to control others', 'There are many occasions when we graciously offer our assistance'],
                    'correct' => 4,
                    'explanation' => 'The passage says people do help one another but only as short-term occurrences that ultimately serve personal gain.',
                ],
                [
                    'question_text' => "Which among the following options would most strongly contradict the author's attitude towards society?",
                    'options' => ['The greatest strength of society is altruism', 'We must all learn the art of love', 'Our short-term actions may contradict our long-term goals', 'Morality is the bedrock of a growing community', 'The forces of goodwill ultimately triumph over evil'],
                    'correct' => 0,
                    'explanation' => 'Altruism as society\'s greatest strength directly contradicts the author\'s view that selfishness is the principal evil.',
                ],
            ]],
            ['questions' => [
                [
                    'question_text' => "Many people do not read the books they purchase. For example, seventeen percent of college students in Pakistan have textbooks, but only forty-five percent of them read more than once a year, and only seventeen percent read more than once a week. Which of the following, if true, casts doubt on the claim that most people read the books they purchase?",
                    'options' => ['Readers often exaggerate about their book reading', 'The sale of novels is more than that of other types', 'Many people buy books to pretend themselves as a scholar', 'Regular book readers are most susceptible to eye diseases', 'Reading speed is increased by frequent readings'],
                    'correct' => 2,
                    'explanation' => 'If people buy books only to appear scholarly, then purchasing a book does not indicate that it is read.',
                ],
                [
                    'question_text' => '"The value of a close examination of the circumstances of an aircraft accident lies not only in fixing blame but in learning lessons." The above statement fits most logically into which of the following types of passages?',
                    'options' => ['A survey of the "scapegoat phenomenon" in modern society', 'An argument in favour of including specific details in any academic essay', 'An argument against the usefulness of the National Transportation Safety Board', 'A brief history of aeronautics', 'A description of the causes of a particular aircraft accident'],
                    'correct' => 4,
                    'explanation' => 'Examining the circumstances of an aircraft accident "to fix blame and learn lessons" fits a description of the causes of a particular accident.',
                ],
                [
                    'question_text' => 'In the first message to Congress, Harry Truman said, "The responsibility of the United States is to serve and not dominate the world." Which of the following is one basic assumption underlying Truman\'s statement?',
                    'options' => ['The United States is capable of dominating the world', 'The United States chooses to serve rather than dominate the world', 'World domination is a virtue', 'One must be decisive when facing a legislative body for the first time', 'The United States, preceding Truman\'s administration, had been irresponsible'],
                    'correct' => 0,
                    'explanation' => 'For "serve and not dominate" to be a meaningful choice, the United States must be capable of dominating; otherwise the choice is empty.',
                ],
                [
                    'question_text' => 'A researcher has concluded that women are just as capable as men in math but that their skills are not developed because society expects them to develop other and more diverse abilities. Which of the following is a basic assumption of the researcher?',
                    'options' => ['Ability in math is more important than ability in more diverse subjects', 'Ability in math is less important than ability in more diverse subjects', 'Women and men should be equally capable in math', 'Women might be more capable than men in math', 'Women tend to conform to social expectations'],
                    'correct' => 4,
                    'explanation' => 'For society\'s expectations to suppress women\'s math development, women must tend to conform to those expectations.',
                ],
                [
                    'question_text' => 'Which one of the following, if true, most seriously weakens the conclusion that the use of dry bread can cause cancer?',
                    'options' => ['The result of many studies about the same topic were consistent', 'Many other ingredients in dry bread can neutralize the effect of inactive virus', 'Many cancer patients confirmed the use of dry bread', 'Ten percent of rural population use dry bread', 'Inactive virus cannot be killed by any medicine'],
                    'correct' => 1,
                    'explanation' => 'If other ingredients neutralize the inactive virus, dry bread would not cause cancer despite containing the virus.',
                ],
                [
                    'question_text' => 'The conclusion of the following argument is: "The sum of behaviour is to retain a man\'s dignity without intruding upon the liberty of others," stated Sir Francis Bacon. If this is the case, then not intruding upon another\'s liberty is impossible. Which of the following is the conclusion most strongly implied by the author?',
                    'options' => ["Retaining one's dignity is impossible without intruding upon another's liberty", 'Retaining dignity never involves robbing others of liberty', 'Dignity and liberty are naturally exclusive', 'There is always the possibility of a "dignified intrusion"', 'None of the above'],
                    'correct' => 0,
                    'explanation' => 'The argument\'s stated conclusion is the impossibility of retaining dignity without intruding upon another\'s liberty.',
                ],
            ]],
        ];
    }
}
