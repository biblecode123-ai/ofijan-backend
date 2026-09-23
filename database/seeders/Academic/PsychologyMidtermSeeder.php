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

class PsychologyMidtermSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding General Psychology Final Examination questions...');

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
                ['topic_name' => 'General Psychology'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::where('exam_title', 'General Psychology Final Examination')->first();
            if (!$exam) {
                $exam = Exam::create([
                    'exam_title' => 'General Psychology Final Examination',
                    'category_id' => $category->id,
                    'course_id' => 13,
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
                foreach ($this->getTrueFalseQuestions() as $qData) {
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

                // ===== PART II: MATCHING =====
                foreach ($this->getMatchingData() as $pair) {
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

                // ===== PART III: MULTIPLE CHOICE =====
                foreach ($this->getMultipleChoiceQuestions() as $qData) {
                    $order++;
                    $answerText = $qData['options'][$qData['correct_answer']] ?? null;
                    $question = Question::create([
                                                'topic_id' => $topic->id,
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

                DB::commit();
                $total = $order;
                $this->command->info("General Psychology Final Examination seeded successfully with {$total} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Psychology Final Exam: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function getTrueFalseQuestions(): array
    {
        return [
            [
                'question_text' => 'Things most recently learned are less likely to be remembered.',
                'correct' => 'false',
                'answer' => 'False. Things most recently learned are more likely to be remembered due to the recency effect.',
            ],
            [
                'question_text' => 'Motivation that is due to factors inherent to the task is called intrinsic motivation.',
                'correct' => 'true',
                'answer' => 'True. Intrinsic motivation comes from internal factors inherent to the task itself.',
            ],
            [
                'question_text' => 'The pioneer who contributed the concept of punishment and reinforcement was B.F. Skinner.',
                'correct' => 'true',
                'answer' => 'True. B.F. Skinner is the pioneer of operant conditioning, introducing punishment and reinforcement.',
            ],
            [
                'question_text' => 'A drive that is mainly learned rather than basing on biological needs is known as primary drive.',
                'correct' => 'false',
                'answer' => 'False. A drive based on biological needs is a primary drive; learned drives are secondary drives.',
            ],
            [
                'question_text' => 'Cognitive learning theorists believe that thought processes have an important effect on learning.',
                'correct' => 'true',
                'answer' => 'True. Cognitive learning theory emphasizes the role of thought processes in learning.',
            ],
            [
                'question_text' => 'Students learn best and retain information longer when they have meaningful practice and exercise.',
                'correct' => 'true',
                'answer' => 'True. Meaningful practice enhances learning and retention.',
            ],
            [
                'question_text' => 'A student who completes learning tasks in order to earn stars on her paper is motivated by extrinsic factors.',
                'correct' => 'true',
                'answer' => 'True. Earning stars is an external reward, which is extrinsic motivation.',
            ],
            [
                'question_text' => 'So long as pain and extreme heat or cold are inherently punishing they are considered as secondary punishers.',
                'correct' => 'false',
                'answer' => 'False. Pain and extreme temperatures are primary punishers, not secondary punishers.',
            ],
            [
                'question_text' => 'According to Maslow, a person with no job, no home, and no friends is more likely to become self-actualized.',
                'correct' => 'false',
                'answer' => 'False. According to Maslow, lower-level needs must be satisfied before self-actualization.',
            ],
            [
                'question_text' => 'Shaping is a classical conditioning procedure in which successive approximations of desired response are reinforced.',
                'correct' => 'false',
                'answer' => 'False. Shaping is an operant conditioning procedure, not classical conditioning.',
            ],
            [
                'question_text' => 'Many psychologists believe that the internal drives work in a cycle with the external incentives to push and pull behavior respectively.',
                'correct' => 'true',
                'answer' => 'True. Internal drives push behavior while external incentives pull behavior.',
            ],
            [
                'question_text' => 'Learning is strengthened when accompanied by an unpleasant feeling, and that learning is weakened when associated with a pleasant feeling.',
                'correct' => 'false',
                'answer' => 'False. Learning is strengthened by pleasant feelings and weakened by unpleasant feelings.',
            ],
            [
                'question_text' => 'One of the principles of learning is that individuals are expected to have some skills and abilities to learn in their physical and social environment.',
                'correct' => 'true',
                'answer' => 'True. Readiness is a principle of learning stating learners need prerequisite skills and abilities.',
            ],
            [
                'question_text' => 'In the light of the meaning of the Latin word "Movere", motivation can be defined as an internal force that moves people to do the things they do.',
                'correct' => 'true',
                'answer' => 'True. "Movere" means "to move," and motivation is the internal force that moves people to act.',
            ],
            [
                'question_text' => 'Social cognitive theorists believe that in human beings, observational learning can be understood without taking into account the thought processes of the learner.',
                'correct' => 'false',
                'answer' => 'False. Social cognitive theorists emphasize cognitive processes in observational learning.',
            ],
        ];
    }

    private function getMatchingData(): array
    {
        return [
            [
                'left' => 'Producing different responses to two or more similar stimuli',
                'right' => 'Stimulus discrimination',
            ],
            [
                'left' => 'The reappearance of CR after a rest period of time',
                'right' => 'Spontaneous recovery',
            ],
            [
                'left' => 'Producing the same response to two similar but not identical stimuli',
                'right' => 'Stimulus generalization',
            ],
            [
                'left' => 'The diminishing of learned response when CS is not followed by UCS',
                'right' => 'Extinction',
            ],
        ];
    }

    private function getMultipleChoiceQuestions(): array
    {
        return [
            // Q20
            [
                'question_text' => 'In Pavlov\'s experiment the stimulus before conditioning that cannot elicit the response is _______ stimulus.',
                'options' => ['conditioned', 'unconditioned', 'natural', 'neutral'],
                'correct_answer' => 3,
            ],
            // Q21
            [
                'question_text' => 'Which one of the following is not a psychological motive? Need for:',
                'options' => ['conditioned', 'affection', 'belongingness', 'oxygen', 'achievement'],
                'correct_answer' => 3,
            ],
            // Q22
            [
                'question_text' => 'In the classical conditioning theory, the response during conditioning is _______ response.',
                'options' => ['unconditioned', 'conditioned', 'learned', 'acquired'],
                'correct_answer' => 1,
            ],
            // Q23
            [
                'question_text' => 'Flight and pugnacity, in approaches or theories of motivation, are examples of behaviors best explained in terms of:',
                'options' => ['drives', 'incentives', 'instincts', 'thoughts'],
                'correct_answer' => 2,
            ],
            // Q24
            [
                'question_text' => 'The principle of learning which describes students can learn more from a real thing than from a substitute is:',
                'options' => ['intensity', 'immediacy', 'consistency', 'freedom'],
                'correct_answer' => 0,
            ],
            // Q25
            [
                'question_text' => 'The second step in social learning theory is _______.',
                'options' => ['motivation', 'attention', 'motor reproduction', 'retention'],
                'correct_answer' => 3,
            ],
            // Q26
            [
                'question_text' => 'The physiological response to natural stimulus called is _______.',
                'options' => ['conditioned', 'learned', 'acquired', 'unconditioned'],
                'correct_answer' => 3,
            ],
            // Q27
            [
                'question_text' => 'Which theory of human motivation proposes that humans seek homeostasis and avoid state of imbalance?',
                'options' => ['cognitive', 'drive-reduction', 'incentive', 'instinct'],
                'correct_answer' => 1,
            ],
            // Q28
            [
                'question_text' => 'Unlike positive reinforcement, negative reinforcement _______.',
                'options' => [
                    'Weakens behavior by presenting unpleasant situations',
                    'Strengthens behavior by presenting unpleasant situations',
                    'Strengthens behavior by removing aversive events',
                    'Weakens behavior by removing aversive events',
                ],
                'correct_answer' => 2,
            ],
            // Q29
            [
                'question_text' => 'Ayele has bad attitude towards physics due to bad personality of his teacher at grade 9. Later on, he develop inappropriate attitude towards all quantitative subjects. This process is:',
                'options' => ['spontaneous recovery', 'stimulus generalization', 'stimulus discrimination', 'systematic desensitization'],
                'correct_answer' => 1,
            ],
            // Q30
            [
                'question_text' => 'Zelalem was bitten by a dog when he was a small child. Wherever he sees that particular dog, he becomes fearful and cries. Zelalem\'s behavior is a good example of:',
                'options' => ['Extinction', 'Generalization', 'Spontaneous recovery', 'Discrimination'],
                'correct_answer' => 3,
            ],
            // Q31
            [
                'question_text' => 'Solving three problems to get two marks is an example of _______ schedule of reinforcement.',
                'options' => ['fixed interval', 'variable interval', 'fixed ratio', 'variable ratio'],
                'correct_answer' => 2,
            ],
            // Q32
            [
                'question_text' => 'According to Maslow\'s hierarchy of needs, if a person\'s esteem needs have been satisfied, then it is safe to assume that all of the following needs have also been satisfied except:',
                'options' => ['belongingness needs', 'physiological needs', 'safety needs', 'self-actualization needs'],
                'correct_answer' => 3,
            ],
            // Q33
            [
                'question_text' => 'In classical conditioning, learning occurs through the pairing of a(an):',
                'options' => [
                    'Conditioned stimulus with a conditioned response',
                    'Conditioned stimulus with an unconditioned response',
                    'Conditioned stimulus with an unconditioned stimulus',
                    'Unconditioned response with unconditioned stimulus',
                ],
                'correct_answer' => 2,
            ],
            // Q34
            [
                'question_text' => 'Select the one that is true about extrinsic motivation.',
                'options' => [
                    'A motivation to engage in an activity as a means to achieve an end.',
                    'Based on the inherent satisfaction of a task or activity.',
                    'Influences the behavior of a person regardless of an immediate reward.',
                    'It is the motivation to engage in an activity for its own sake.',
                ],
                'correct_answer' => 0,
            ],
            // Q35
            [
                'question_text' => 'Which one of the following examples of reinforcement is different from others?',
                'options' => ['intimidating', 'praising', 'nagging', 'warning'],
                'correct_answer' => 1,
            ],
            // Q36
            [
                'question_text' => 'Which principle of classical conditioning occurs just before the occurrence of spontaneous recovery?',
                'options' => ['extinction', 'acquisition', 'generalization', 'discrimination'],
                'correct_answer' => 0,
            ],
            // Q37
            [
                'question_text' => 'A good feeling called an "aha" experience is related with _______ learning.',
                'options' => ['observational', 'latent', 'insight', 'trial and error'],
                'correct_answer' => 2,
            ],
            // Q38
            [
                'question_text' => '[Case Study] Mekdes fears any person wearing a white gown after seeing a teacher in a white gown punishing a child. The conditioned stimulus is:',
                'options' => ['School', 'Mekdes', 'Punishing with stick', 'White gown'],
                'correct_answer' => 3,
            ],
            // Q39
            [
                'question_text' => '[Case Study] What is the conditioned response?',
                'options' => ['Fear of punishment', 'Fear of white gown', 'Fear of Hawassa city', 'Fear of school'],
                'correct_answer' => 1,
            ],
            // Q40
            [
                'question_text' => '[Case Study] The unconditioned stimulus is:',
                'options' => ['White gown', 'Punishing with stick', 'Mekdes', 'School'],
                'correct_answer' => 1,
            ],
            // Q41
            [
                'question_text' => '[Case Study] The unconditioned response in the above case is:',
                'options' => ['Fear of teacher', 'Fear of punishment', 'Fear of white gown', 'Fear of stick'],
                'correct_answer' => 1,
            ],
            // Q42
            [
                'question_text' => '[Case Study] The learning theory concerned with such a situation is:',
                'options' => ['Operant conditioning', 'Observational learning', 'Classical conditioning', 'Social learning theory'],
                'correct_answer' => 2,
            ],
            // Q43
            [
                'question_text' => 'The proverb which says "He who is bitten by the snake fears the lizard" is related with which principle of classical conditioning?',
                'options' => ['extinction', 'acquisition', 'generalization', 'discrimination'],
                'correct_answer' => 2,
            ],
            // Q44
            [
                'question_text' => 'Observational learning theory refers to _______ learning theory.',
                'options' => ['cognitive', 'behaviorism', 'social', 'Insight'],
                'correct_answer' => 2,
            ],
            // Q45
            [
                'question_text' => 'Which theory of learning gives advice for teachers to use peers as models in their classroom?',
                'options' => ['cognitive', 'behavioral', 'observational / social', 'latent'],
                'correct_answer' => 2,
            ],
            // Q46
            [
                'question_text' => 'As latent learning is to cognitive theory, operant conditioning theory is to _______ theory.',
                'options' => ['social', 'observational', 'behavioral', 'humanistic'],
                'correct_answer' => 2,
            ],
            // Q47
            [
                'question_text' => 'Any consequence of behavior that strengthens responses or behavior by providing a pleasant stimulus is:',
                'options' => ['negative reinforcement', 'positive reinforcement', 'primary reinforcement', 'secondary reinforcement'],
                'correct_answer' => 1,
            ],
            // Q48
            [
                'question_text' => 'If Kayama becomes more motivated to participate in the classroom because of social approval from his teachers and classmates, the stimulus that changed his level of participation is:',
                'options' => ['positive reinforcement', 'negative reinforcement', 'positive punishment', 'negative punishment'],
                'correct_answer' => 0,
            ],
            // Q49
            [
                'question_text' => 'The salivation of Pavlov\'s dog before conditioning is termed as:',
                'options' => ['unconditioned stimulus', 'unconditioned response', 'conditioned stimulus', 'conditioned response'],
                'correct_answer' => 1,
            ],
            // Q50
            [
                'question_text' => 'Girma had been addicted to smoking cigarettes. He stopped smoking but suddenly smokes when he confronts people smoking. This is best related to:',
                'options' => ['discrimination', 'spontaneous recovery', 'acquisition', 'extinction'],
                'correct_answer' => 1,
            ],
            // Q51
            [
                'question_text' => 'Incentive approaches to motivation suggest that motivation:',
                'options' => [
                    'involves requirement of some material that is essential for survival.',
                    'is a result of people\'s thoughts, beliefs, expectations, and goals.',
                    'is governed by biologically determined and innate patterns.',
                    'stems from the desire to attain external rewards.',
                ],
                'correct_answer' => 3,
            ],
            // Q52
            [
                'question_text' => 'Changes resulting from fatigue and adaptation cannot be considered as learning. This concept shows us that:',
                'options' => [
                    'Learning is marked by behavioral or cognitive changes',
                    'Changes in learning are for better or worse',
                    'Changes in learning should be relatively permanent',
                    'Learning is a process',
                ],
                'correct_answer' => 2,
            ],
            // Q53
            [
                'question_text' => 'Select the most likely situation that would satisfy the belongingness and love need, according to Abraham Maslow.',
                'options' => ['Independence and prestige.', 'Receiving affection.', 'Protection from harm.', 'Sleep and rest.'],
                'correct_answer' => 1,
            ],
            // Q54
            [
                'question_text' => 'Positive reinforcement _______ the probability that a behavior will continue and negative reinforcement _______ the probability that a behavior will continue.',
                'options' => ['Increases; decreases', 'increases; increases', 'decreases; increases', 'decreases; decreases'],
                'correct_answer' => 1,
            ],
            // Q55
            [
                'question_text' => 'As Kohler is for insight theory, _______ is for _______ theory.',
                'options' => ['Bandura, latent', 'Pavlov, social', 'Skinner, operant', 'Tolman, classical'],
                'correct_answer' => 2,
            ],
            // Q56
            [
                'question_text' => 'The stimulus that triggers a reflex is the _______, the reflexive response is the _______, the new stimulus used to elicit a reflex is the _______, and the learned response is the _______.',
                'options' => ['CS; CR; UCS; UCR', 'CR; UCS; UCR; UCS', 'UCR; UCS; CR; CS', 'UCS; UCR; CS; CR'],
                'correct_answer' => 3,
            ],
            // Q57
            [
                'question_text' => 'When a person seeks to escape two unpleasant alternatives but cannot directly escape one without encountering the other, he is confronted with:',
                'options' => ['approach-approach conflict.', 'approach-avoidance conflict.', 'avoidance-avoidance conflict.', 'multiple approach-avoidance conflict.'],
                'correct_answer' => 2,
            ],
            // Q58
            [
                'question_text' => 'Changes resulting from growth and maturation cannot be considered as learning. This concept implies that:',
                'options' => [
                    'Learning is marked by behavioral or cognitive changes',
                    'Learning depends on practice',
                    'Changes in learning are for better or worse',
                    'Learning is a process',
                ],
                'correct_answer' => 1,
            ],
            // Q59
            [
                'question_text' => 'A young man wants to marry the girl he loves and also wants to complete an important course to get a good job. What type of conflict is he facing?',
                'options' => ['approach-approach conflict.', 'approach-avoidance conflict.', 'avoidance-avoidance conflict.', 'multiple approach-avoidance conflict.'],
                'correct_answer' => 0,
            ],
            // Q60
            [
                'question_text' => 'You start by reinforcing a tendency in the right direction, then gradually require responses more similar to the final desired response. This procedure applies to:',
                'options' => ['shaping', 'learning', 'conditioning', 'operant'],
                'correct_answer' => 0,
            ],
        ];
    }
}
