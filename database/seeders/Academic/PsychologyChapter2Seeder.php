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

class PsychologyChapter2Seeder extends Seeder
{
    private array $topicMap = [];
    private array $subtopicMap = [];

    public function run(): void
    {
        $this->topicMap = [
            'meanings' => 5006, 'thresholds' => 5007,
            'adaptation' => 5007, 'attention' => 5008,
        ];
        $this->subtopicMap = [
            'sensation' => 730, 'perception' => 731, 'transduction' => 732,
            'absolute_threshold' => 733, 'difference_threshold' => 734, 'sensory_adaptation' => 735,
            'attention' => 736, 'selective_attention' => 737,
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            $category = ExamCategory::firstOrCreate(
                ['slug' => 'freshman-exam'],
                ['name' => 'Freshman Exam', 'description' => 'Freshman Course Examinations', 'created_at' => now(), 'updated_at' => now()]
            );

            $topic = Topic::firstOrCreate(
                ['topic_name' => 'General Psychology'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            foreach ($this->topicMap as $slug => $id) {
                Topic::updateOrCreate(
                    ['id' => $id],
                    ['topic_name' => ucfirst($slug), 'created_at' => now(), 'updated_at' => now()]
                );
            }

            $exam = Exam::firstOrCreate(
                ['exam_title' => 'General Psychology Chapter 2: Sensation and Perception'],
                [
                    'category_id' => $category->id,
                    'course_id' => 13,
                    'total_time' => 180,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            DB::beginTransaction();
            try {
                $order = 0;

                foreach ($this->getMcqQuestions() as $q) {
                    $order++;
                    $this->createMcq($exam->id, $q, $order);
                }

                foreach ($this->getTrueFalseQuestions() as $q) {
                    $order++;
                    $this->createTrueFalse($exam->id, $q, $order);
                }

                foreach ($this->getMatchingQuestionSectionA() as $q) {
                    $order++;
                    $this->createMatching($exam->id, $q, $order);
                }

                foreach ($this->getMatchingQuestionSectionB() as $q) {
                    $order++;
                    $this->createMatching($exam->id, $q, $order);
                }

                foreach ($this->getBlankQuestions() as $q) {
                    $order++;
                    $this->createBlank($exam->id, $q, $order);
                }

                foreach ($this->getEssayQuestions() as $q) {
                    $order++;
                    $this->createEssay($exam->id, $q, $order);
                }

                DB::commit();
                $this->command->info("General Psychology Chapter 2 seeded successfully with {$order} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Psychology Chapter 2: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function createMcq(int $examId, array $q, int $order): void
    {
        $answerText = $q['options'][$q['correct']] ?? null;
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']],
            'sub_topic_id' => isset($q['subtopic']) ? ($this->subtopicMap[$q['subtopic']] ?? null) : null,
            'question_text' => $q['text'],
            'question_type' => 'multiple_choice',
            'answer' => $answerText,
            'points' => 1,
            'order_number' => $order,
            'created_by' => 1,
            'approved' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $question->id,
            'order_number' => $order,
            'points' => 1,
        ]);
        foreach ($q['options'] as $i => $opt) {
            QuestionOption::create([
                'question_id' => $question->id,
                'option_text' => $opt,
                'is_correct' => $i === $q['correct'],
            ]);
        }
    }

    private function createTrueFalse(int $examId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']],
            'sub_topic_id' => isset($q['subtopic']) ? ($this->subtopicMap[$q['subtopic']] ?? null) : null,
            'question_text' => $q['text'],
            'question_type' => 'true_false',
            'answer' => $q['answer'],
            'points' => 1,
            'order_number' => $order,
            'created_by' => 1,
            'approved' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $question->id,
            'order_number' => $order,
            'points' => 1,
        ]);
        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'True', 'is_correct' => $q['correct'] === 'true']);
        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'False', 'is_correct' => $q['correct'] === 'false']);
    }

    private function createBlank(int $examId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']],
            'question_text' => $q['text'],
            'question_type' => 'blank',
            'answer' => $q['answer'],
            'points' => 1,
            'order_number' => $order,
            'created_by' => 1,
            'approved' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $question->id,
            'order_number' => $order,
            'points' => 1,
        ]);
    }

    private function createMatching(int $examId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']],
            'question_text' => $q['text'],
            'question_type' => 'matching',
            'points' => count($q['pairs']),
            'order_number' => $order,
            'created_by' => 1,
            'approved' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $question->id,
            'order_number' => $order,
            'points' => 1,
        ]);
        foreach ($q['pairs'] as $pair) {
            MatchingPair::create([
                'question_id' => $question->id,
                'left_item' => $pair[0],
                'right_item' => $pair[1],
            ]);
        }
    }

    private function createEssay(int $examId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']],
            'question_text' => $q['text'],
            'question_type' => 'essay',
            'points' => 5,
            'order_number' => $order,
            'created_by' => 1,
            'approved' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $question->id,
            'order_number' => $order,
            'points' => 1,
        ]);
        DB::table('essay_answers')->insert([
            'question_id' => $question->id,
            'reference_answer' => $q['reference_answer'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function getMcqQuestions(): array
    {
        return [
            // Topic 2.1: Meanings and Differences of Sensation and Perception
            [
                'topic' => 'meanings', 'subtopic' => 'sensation',
                'text' => 'Psychological life begins with the activity of knowing what is happening around us through:',
                'options' => ['Memory and retrieval', 'Sensation and perception', 'Learning and reinforcement', 'Problem-solving and intelligence'],
                'correct' => 1,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'sensation',
                'text' => 'Which of the following acts as the "starting point" for all other psychological processes by supplying baseline data?',
                'options' => ['Sensation and perception', 'Emotion and motivation', 'Thinking and reasoning', 'Personality development'],
                'correct' => 0,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'sensation',
                'text' => 'Sensation is formally defined as the process whereby:',
                'options' => ['The brain organizes raw information into meaningful concepts', 'Stimulation of receptor cells sends nerve impulses to the brain', 'Hidden psychological traumas are brought to light', 'An individual completely ignores environmental changes'],
                'correct' => 1,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'sensation',
                'text' => 'Which of the following is considered a simple sensation rather than a complete perception?',
                'options' => ['Recognizing a song melody', 'Detecting a bright red color', 'Identifying a friend\'s face', 'Reading a word on a page'],
                'correct' => 1,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'sensation',
                'text' => 'The specific form of energy, such as light waves or sound waves, that directly affects a sensory organ is known as a:',
                'options' => ['Perception', 'Response', 'Stimulus', 'Adaptation'],
                'correct' => 2,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'perception',
                'text' => 'What is the primary role of perception in human psychological experience?',
                'options' => ['Simply receiving physical energy waves from the environment', 'Organizing raw sensations into meaningful patterns', 'Transporting electrochemical responses down an axon', 'Completely shutting off the nervous system during stress'],
                'correct' => 1,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'sensation',
                'text' => 'While seeing a pattern of black marks and curves on a white paper is a _________ process, understanding that those marks form words is a _________ process.',
                'options' => ['perceptual; sensory', 'sensory; perceptual', 'cognitive; biological', 'biological; physiological'],
                'correct' => 1,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'perception',
                'text' => 'Why do psychologists state that it is almost impossible to completely separate sensation from perception in daily life?',
                'options' => ['Because they happen days apart from one another', 'Because as soon as the brain receives sensations, it automatically interprets them', 'Because they occur in different bodies', 'Because sensations are purely imaginary events'],
                'correct' => 1,
            ],
            [
                'topic' => 'meanings', 'subtopic' => 'perception',
                'text' => 'In the case study presented by neurologist Oliver Sacks, the patient suffering from prosopagnosia was unable to:',
                'options' => ['Sense light or pick up small pins from the floor', 'Hear the voices of people around him', 'Organize facial features into recognizable human faces', 'Feel physical objects with his hands'],
                'correct' => 2,
            ],
            // Topic 2.2: Sensory Thresholds
            [
                'topic' => 'thresholds', 'subtopic' => 'absolute_threshold',
                'text' => 'The minimum point of intensity required for a sound or any stimulus to be detected at all is known as the:',
                'options' => ['Just noticeable difference', 'Sensory threshold', 'Sensory adaptation level', 'Attentional focus'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'absolute_threshold',
                'text' => 'The minimum amount of physical stimulation a person can detect is called the:',
                'options' => ['Difference threshold', 'Absolute threshold (or Limen)', 'Constant fraction', 'Response bias'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'absolute_threshold',
                'text' => 'Because human sensory detection varies, psychologists operationally define the absolute threshold as the minimum level of stimulation a person can detect:',
                'options' => ['100 percent of the time', '75 percent of the time', '50 percent of the time', '5 percent of the time'],
                'correct' => 2,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'absolute_threshold',
                'text' => 'If an investigator presents a participant with an extremely low-intensity tone 30 times, and the participant reports hearing it exactly 15 times, this specific intensity represents the participant\'s:',
                'options' => ['Difference threshold', 'Absolute threshold', 'Response bias', 'Sensory adaptation point'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'absolute_threshold',
                'text' => 'The psychological factor that describes how ready or predisposed a person is to report the presence of a vague stimulus is called:',
                'options' => ['Stimulus intensity', 'Physical state', 'Response bias', 'Just noticeable difference'],
                'correct' => 2,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'absolute_threshold',
                'text' => 'Walking down an unfamiliar dark street at night may lower your subjective threshold for hearing faint footsteps because of your high estimate of danger. This illustrates the effect of:',
                'options' => ['Weber\'s Law', 'Response bias based on expectation', 'Sensory adaptation', 'The margin of attention'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'difference_threshold',
                'text' => 'The minimum amount of change or difference between two existing stimuli that can be detected is called the:',
                'options' => ['Absolute threshold', 'Difference threshold', 'Limen', 'Sensory adjustment'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'difference_threshold',
                'text' => 'The difference threshold is formally referred to by psychologists as the:',
                'options' => ['Absolute limen', 'Just noticeable difference (jnd)', 'Response baseline', 'Unchanging stimulus'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'difference_threshold',
                'text' => 'According to Weber\'s Law, the amount of change in intensity required to produce a jnd is a:',
                'options' => ['Constantly changing fraction that cannot be predicted', 'Constant fraction of the original stimulus', 'Fixed weight regardless of the original intensity', 'Purely psychological myth'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'difference_threshold',
                'text' => 'If the jnd for weight is 2%, and you are holding a 50-ounce weight, you will notice a change if at least 1 ounce is added. However, if you are holding a 100-ounce weight, you will need a change of at least:',
                'options' => ['1 ounce', '2 ounces', '4 ounces', '50 ounces'],
                'correct' => 1,
            ],
            [
                'topic' => 'thresholds', 'subtopic' => 'difference_threshold',
                'text' => 'Research findings indicate that Weber\'s Law holds truest for stimuli that are of:',
                'options' => ['Extremely high intensity', 'Extremely low intensity', 'Moderate intensity', 'Fluctuating intensity'],
                'correct' => 2,
            ],
            // Topic 2.2: Sensory Adaptation
            [
                'topic' => 'adaptation', 'subtopic' => 'sensory_adaptation',
                'text' => 'The tendency of our sensory receptors to show decreasing responsiveness to an unchanging, constant stimulus is known as:',
                'options' => ['Sensitization', 'Response bias', 'Sensory adaptation', 'Perceptual selectivity'],
                'correct' => 2,
            ],
            [
                'topic' => 'adaptation', 'subtopic' => 'sensory_adaptation',
                'text' => 'Shivering immediately after diving into a pool but feeling perfectly comfortable a few minutes later is an example of:',
                'options' => ['Absolute threshold', 'Sensory adaptation', 'Perceptual illusion', 'Focus and margin'],
                'correct' => 1,
            ],
            [
                'topic' => 'adaptation', 'subtopic' => 'sensory_adaptation',
                'text' => 'Entering a room and noticing a terrible smell, only to find that you completely stop noticing the odor after fifteen minutes, demonstrates:',
                'options' => ['A high difference threshold', 'Sensory adaptation', 'Attention deficit', 'Weber\'s Law'],
                'correct' => 1,
            ],
            [
                'topic' => 'adaptation', 'subtopic' => 'sensory_adaptation',
                'text' => 'From an evolutionary perspective, sensory adaptation is highly beneficial because it allows us to:',
                'options' => ['Experience constant, unchanging pain without any relief', 'Detect potentially important changes in the environment while ignoring constants', 'Stop sensing anything around us completely', 'Turn all sensations directly into long-term memories'],
                'correct' => 1,
            ],
            [
                'topic' => 'adaptation', 'subtopic' => 'sensory_adaptation',
                'text' => 'Human sensory receptors will generally not adapt completely to which type of stimuli?',
                'options' => ['Unchanging light background hums', 'Extremely intense sensations like severe pain or freezing cold', 'Gentle vibrations from a smooth train ride', 'Faint background odors in a room'],
                'correct' => 1,
            ],
            // Topic 2.3: Selectivity of Perception (Attention)
            [
                'topic' => 'attention', 'subtopic' => 'attention',
                'text' => 'At any given moment, our sense organs are bombarded by hundreds of stimuli, yet we consciously perceive only a few. This selective perception is called:',
                'options' => ['Sensation', 'Sensory threshold', 'Attention', 'Adaptation'],
                'correct' => 2,
            ],
            [
                'topic' => 'attention', 'subtopic' => 'attention',
                'text' => 'The perceptual process that selects certain sensory inputs for inclusion in our conscious awareness while ignoring others is known as:',
                'options' => ['Sensory adaptation', 'Attention', 'Difference threshold', 'Absolute threshold'],
                'correct' => 1,
            ],
            [
                'topic' => 'attention', 'subtopic' => 'attention',
                'text' => 'The selectivity of perception implies that our subjective field of experience is structurally divided into:',
                'options' => ['Primary and secondary receptors', 'Focus and Margin', 'Sensation and Interpretation', 'High and low thresholds'],
                'correct' => 1,
            ],
            [
                'topic' => 'attention', 'subtopic' => 'attention',
                'text' => 'Stimuli or environmental events that you perceive clearly and vividly are located in the ________ of your experience.',
                'options' => ['Margin', 'Focus', 'Threshold', 'Illusory field'],
                'correct' => 1,
            ],
            [
                'topic' => 'attention', 'subtopic' => 'attention',
                'text' => 'Items or background noises that you perceive dimly, vaguely, or partially are considered to be in the:',
                'options' => ['Focus of attention', 'Center of consciousness', 'Margin of attention', 'Sensory baseline'],
                'correct' => 2,
            ],
        ];
    }

    private function getTrueFalseQuestions(): array
    {
        return [
            ['topic' => 'meanings', 'subtopic' => 'sensation', 'text' => 'Sensation and perception are completely independent, isolated processes that never interact in everyday life.', 'correct' => 'false', 'answer' => 'False. Sensation and perception are interdependent and continuously interact.'],
            ['topic' => 'meanings', 'subtopic' => 'sensation', 'text' => 'Psychological life begins with sensation and perception, which act as the baseline data for thinking, learning, and memory.', 'correct' => 'true', 'answer' => 'True. Sensation and perception provide the foundational data for higher mental processes.'],
            ['topic' => 'meanings', 'subtopic' => 'sensation', 'text' => 'Color, brightness, and the pitch of a tone are prime examples of complex perceptual patterns.', 'correct' => 'false', 'answer' => 'False. These are simple sensory inputs, not complex perceptual patterns.'],
            ['topic' => 'meanings', 'subtopic' => 'sensation', 'text' => 'Sensation is primarily a detection process that picks up signals from the body or environment.', 'correct' => 'true', 'answer' => 'True. Sensation involves detecting physical stimuli through sensory receptors.'],
            ['topic' => 'meanings', 'subtopic' => 'perception', 'text' => 'Perception is responsible for organizing and interpreting raw sensations to give them order and meaning.', 'correct' => 'true', 'answer' => 'True. Perception organizes raw sensory data into meaningful experiences.'],
            ['topic' => 'meanings', 'subtopic' => 'perception', 'text' => 'Hearing a raw sound is largely a perceptual process, while forming a beautiful melody out of those sounds is a sensory process.', 'correct' => 'false', 'answer' => 'False. Hearing a raw sound is sensory; forming a melody is perceptual.'],
            ['topic' => 'meanings', 'subtopic' => 'sensation', 'text' => 'Visual sensation is what allows a reader to detect the raw black marks on a printed page.', 'correct' => 'true', 'answer' => 'True. Visual sensation detects raw light patterns on the page.'],
            ['topic' => 'meanings', 'subtopic' => 'perception', 'text' => 'Visual perception is what enables a reader to organize black marks into letters and words.', 'correct' => 'true', 'answer' => 'True. Perception organizes raw visual input into meaningful symbols.'],
            ['topic' => 'meanings', 'subtopic' => 'perception', 'text' => 'The patient with prosopagnosia studied by Oliver Sacks was completely blind and could not see a pin on the floor.', 'correct' => 'false', 'answer' => 'False. The patient had intact vision but could not recognize faces.'],
            ['topic' => 'meanings', 'subtopic' => 'perception', 'text' => 'Prosopagnosia is characterized by the specific inability to recognize human faces, even when individual features are sensed.', 'correct' => 'true', 'answer' => 'True. Prosopagnosia is face blindness despite intact sensory capabilities.'],
            ['topic' => 'thresholds', 'text' => 'Sensory threshold and sensory adaptation represent two major general laws explaining how sensation functions.', 'correct' => 'true', 'answer' => 'True. These are two fundamental laws of sensory function.'],
            ['topic' => 'thresholds', 'subtopic' => 'absolute_threshold', 'text' => 'The absolute threshold is completely fixed and never varies from person to person or from day to day.', 'correct' => 'false', 'answer' => 'False. Absolute threshold varies across individuals and contexts.'],
            ['topic' => 'thresholds', 'subtopic' => 'absolute_threshold', 'text' => 'Psychologists operationally define the absolute threshold as the stimulus intensity detected exactly 50 percent of the time.', 'correct' => 'true', 'answer' => 'True. The 50% detection rate is the operational definition.'],
            ['topic' => 'thresholds', 'subtopic' => 'absolute_threshold', 'text' => 'The absolute threshold is entirely determined by stimulus intensity, and is completely unaffected by physical or psychological states.', 'correct' => 'false', 'answer' => 'False. Psychological and physical states influence the threshold.'],
            ['topic' => 'thresholds', 'subtopic' => 'absolute_threshold', 'text' => 'Response bias refers to how ready or eager a person is to report detecting a particular stimulus.', 'correct' => 'true', 'answer' => 'True. Response bias is the predisposition to report stimulus detection.'],
            ['topic' => 'thresholds', 'subtopic' => 'difference_threshold', 'text' => 'The difference threshold is the maximum amount of stimulation a person can tolerate before receiving bodily damage.', 'correct' => 'false', 'answer' => 'False. The difference threshold is the minimum detectable change between two stimuli.'],
            ['topic' => 'thresholds', 'subtopic' => 'difference_threshold', 'text' => 'The difference threshold is also known as the just noticeable difference (jnd).', 'correct' => 'true', 'answer' => 'True. JND is the formal term for the difference threshold.'],
            ['topic' => 'thresholds', 'subtopic' => 'difference_threshold', 'text' => 'Weber\'s Law states that the amount of change needed to detect a difference is a constant fraction of the original stimulus.', 'correct' => 'true', 'answer' => 'True. Weber\'s Law describes the constant proportion relationship.'],
            ['topic' => 'thresholds', 'subtopic' => 'difference_threshold', 'text' => 'Weber\'s Law works perfectly for extreme stimuli of exceptionally low or exceptionally high intensity.', 'correct' => 'false', 'answer' => 'False. Weber\'s Law holds truest for stimuli of moderate intensity.'],
            ['topic' => 'adaptation', 'subtopic' => 'sensory_adaptation', 'text' => 'If a stimulus remains perfectly constant and unchanging in its intensity, our receptors will gradually stop noticing it.', 'correct' => 'true', 'answer' => 'True. Constant stimulation leads to sensory adaptation.'],
            ['topic' => 'adaptation', 'subtopic' => 'sensory_adaptation', 'text' => 'Sensory adaptation allows humans to ignore unchanging aspects of their surroundings and focus on important environmental changes.', 'correct' => 'true', 'answer' => 'True. Adaptation frees attention to detect novel changes.'],
            ['topic' => 'adaptation', 'subtopic' => 'sensory_adaptation', 'text' => 'Humans adapt very quickly and completely to severe internal pain or freezing cold environments.', 'correct' => 'false', 'answer' => 'False. Humans do not adapt completely to severe pain or extreme cold.'],
            ['topic' => 'adaptation', 'subtopic' => 'sensory_adaptation', 'text' => 'Failing to completely adapt to extreme, life-threatening sensations is highly adaptive and protective for survival.', 'correct' => 'true', 'answer' => 'True. Maintaining sensitivity to threats ensures survival.'],
            ['topic' => 'attention', 'subtopic' => 'attention', 'text' => 'Attention is the term given to selective perception, where certain inputs are favored over others.', 'correct' => 'true', 'answer' => 'True. Attention is the selective aspect of perception.'],
            ['topic' => 'attention', 'subtopic' => 'attention', 'text' => 'Items that reside in the margin of your attention are perceived clearly, vividly, and with maximum awareness.', 'correct' => 'false', 'answer' => 'False. Margin items are perceived dimly and vaguely.'],
        ];
    }

    private function getMatchingQuestionSectionA(): array
    {
        return [
            [
                'topic' => 'meanings',
                'text' => 'Section A: Foundations and Laws of Sensation. Match the terms in Column A with their corresponding description or definition in Column B.',
                'pairs' => [
                    ['Sensation', 'The process of detecting physical stimuli and sending impulses to the brain.'],
                    ['Perception', 'The process of organizing and interpreting raw sensations into meaning.'],
                    ['Stimulus', 'A form of environmental energy (like light or sound waves) that affects organs.'],
                    ['Absolute Threshold', 'The minimum amount of stimulation a person can detect 50% of the time.'],
                    ['Difference Threshold', 'The minimum change in stimulation needed to notice a difference 50% of the time.'],
                    ['Sensory Adaptation', 'Decreasing responsiveness of receptor cells to an unchanging stimulus.'],
                    ['Response Bias', 'The psychological readiness or willingness of a person to report a stimulus.'],
                ],
            ],
        ];
    }

    private function getMatchingQuestionSectionB(): array
    {
        return [
            [
                'topic' => 'attention',
                'text' => 'Section B: Selectivity and Perceptual Features. Match the terms or case features in Column A with their correct description in Column B.',
                'pairs' => [
                    ['Prosopagnosia', 'The specific condition involving the inability to recognize human faces.'],
                    ['Attention', 'The selective aspect of perception that filters environmental inputs.'],
                    ['Focus of Experience', 'Stimuli or environmental events that are perceived clearly and vividly.'],
                    ['Margin of Attention', 'Stimuli that are perceived dimly, vaguely, or partially in the background.'],
                    ['Weber\'s Law', 'States that the JND is a constant proportion of the baseline stimulus.'],
                    ['Just Noticeable Difference', 'The alternative operational name given directly to the difference threshold.'],
                    ['Limen', 'The absolute baseline limit of detection, also known as the threshold.'],
                    ['Sensory Systems', 'Include the biological receptor assemblies of eyes, ears, nose, and skin.'],
                ],
            ],
        ];
    }

    private function getBlankQuestions(): array
    {
        return [
            ['topic' => 'meanings', 'text' => 'Sensation is the process that ________________ an environmental stimulus, while perception is the process that ________________ it.', 'answer' => 'Detects / Organizes'],
            ['topic' => 'meanings', 'text' => 'Simple sensory inputs include raw characteristics like color, brightness, and the ________________ of a tone.', 'answer' => 'Pitch'],
            ['topic' => 'meanings', 'text' => 'A form of energy such as a light wave or sound wave that impacts our sensory organs is called a ________________.', 'answer' => 'Stimulus'],
            ['topic' => 'meanings', 'text' => 'The clinical term used to describe the neurological inability to recognize human faces despite having intact vision is ________________.', 'answer' => 'Prosopagnosia'],
            ['topic' => 'thresholds', 'text' => 'The general law describing the minimum boundary lines of stimulus detection is called sensory ________________.', 'answer' => 'Threshold'],
            ['topic' => 'thresholds', 'text' => 'Another scientific term used by psychologists to refer to the absolute threshold is the ________________.', 'answer' => 'Limen'],
            ['topic' => 'thresholds', 'text' => 'Psychologists operationally define thresholds at a standard statistical rate of ________________ percent of the time.', 'answer' => '50'],
            ['topic' => 'thresholds', 'text' => 'Detection of any stimulus depends on its raw physical intensity and the current physical and ________________ state of the individual.', 'answer' => 'Psychological'],
            ['topic' => 'thresholds', 'text' => 'An individual\'s subjective predisposition or readiness to report a vague stimulus is called ________________.', 'answer' => 'Response Bias'],
            ['topic' => 'thresholds', 'text' => 'The minimum change in stimulation that can be detected by an individual is known as the ________________ threshold.', 'answer' => 'Difference'],
            ['topic' => 'thresholds', 'text' => 'The acronym "jnd" stands for ________________.', 'answer' => 'Just Noticeable Difference'],
            ['topic' => 'thresholds', 'text' => '________________ Law states that the change in intensity required to produce a jnd is a constant fraction of the original stimulus.', 'answer' => 'Weber\'s'],
            ['topic' => 'thresholds', 'text' => 'Weber\'s Law holds truest and functions best for stimuli of ________________ intensity.', 'answer' => 'Moderate'],
            ['topic' => 'adaptation', 'text' => 'Our sensory receptors display a tendency of decreasing responsiveness to an unchanging stimulus, a law called sensory ________________.', 'answer' => 'Adaptation'],
            ['topic' => 'adaptation', 'text' => 'Sensory adaptation allows us to ignore constant baseline inputs so that we can detect important ________________ in our environment.', 'answer' => 'Changes'],
            ['topic' => 'adaptation', 'text' => 'Human sensory receptors are biologically designed to resist adaptation when exposed to life-threatening stimuli such as severe ________________.', 'answer' => 'Pain'],
            ['topic' => 'attention', 'text' => 'The specific term given to the selective perception of filtering incoming environmental inputs is ________________.', 'answer' => 'Attention'],
            ['topic' => 'attention', 'text' => 'Attention divides our subjective field of experience into two distinct structural zones: the ________________ and the ________________.', 'answer' => 'Focus / Margin'],
            ['topic' => 'attention', 'text' => 'Background sounds or visual details that are perceived dimly or vaguely are located in the ________________ of our attention.', 'answer' => 'Margin'],
            ['topic' => 'attention', 'text' => 'Environmental elements that we consciously perceive with sharp clarity are situated inside the ________________ of attention.', 'answer' => 'Focus'],
        ];
    }

    private function getEssayQuestions(): array
    {
        return [
            [
                'topic' => 'meanings',
                'text' => 'Define sensation and perception. Explain their relationship and discuss why psychologists argue that it is virtually impossible to separate them completely in daily life.',
                'reference_answer' => 'Sensation is the biological process of detecting physical stimuli through sensory receptors and sending nerve impulses to the brain. Perception is the cognitive process of organizing and interpreting raw sensory data into meaningful patterns. They are inseparable because the brain automatically interprets raw sensory data immediately upon arrival — as soon as we detect a stimulus, we simultaneously perceive it within a meaningful context.',
            ],
            [
                'topic' => 'meanings',
                'text' => 'Using the printed marks on a textbook page as a practical example, contrast how visual sensation and visual perception handle this information differently.',
                'reference_answer' => 'Visual sensation tracks raw contrasting black shapes and light wavelengths reflected off the page — it detects dark marks on a white background without understanding. Visual perception synthesizes those shapes into coherent semantic concepts — letters, words, and sentences — allowing the reader to comprehend meaning. Sensation answers "what physical energy is present?" while perception answers "what does it mean?"',
            ],
            [
                'topic' => 'meanings',
                'text' => 'Describe the clinical features of prosopagnosia as illustrated by Oliver Sacks\' case study. What does this condition reveal about the separation of sensation and perception?',
                'reference_answer' => 'Prosopagnosia is "face blindness." Patients can sense individual facial features (eyes, nose, mouth) but cannot structurally perceive the whole configuration as a specific familiar face. This reveals that sensory data is structurally separate from perceptual organization — a person can have intact sensation (seeing features) but impaired perception (not recognizing whose face it is), proving the two processes involve different neural pathways.',
            ],
            [
                'topic' => 'thresholds',
                'text' => 'Explain the concept of the absolute threshold. Why must it be defined operationally using a 50 percent detection rate instead of a 100 percent detection rate?',
                'reference_answer' => 'The absolute threshold is the minimum baseline energy needed for detection — the boundary between sensing nothing and sensing something. It must be defined at 50% because human sensitivity fluctuates constantly due to neural noise, attention shifts, and internal states. A 100% detection rate would require a much stronger stimulus and would not capture the true boundary. The 50% midpoint is a statistically stable operational definition.',
            ],
            [
                'topic' => 'thresholds',
                'text' => 'Define response bias. Provide an original real-world example showing how a person\'s psychological state or expectations can alter their detection of a faint stimulus.',
                'reference_answer' => 'Response bias is the readiness to report a stimulus based on motivation, expectation, or psychological state rather than physical intensity alone. Example: A mother waiting for her child to return home late at night may hear faint footsteps outside and immediately report them because her anxiety lowers her subjective threshold. The same sound during a relaxed afternoon might go completely unnoticed, illustrating how expectation alters detection.',
            ],
            [
                'topic' => 'thresholds',
                'text' => 'Compare and contrast the absolute threshold (Limen) and the difference threshold (jnd). How do their core objectives differ?',
                'reference_answer' => 'The absolute threshold (Limen) finds the minimal line between sensing nothing versus sensing something — it establishes the baseline boundary of detection. The difference threshold (jnd) finds the minimal change needed between two already detectable stimuli — it measures sensitivity to change. Both involve detection limits, but the absolute threshold deals with initial detection from zero, while the difference threshold deals with discrimination between two existing stimuli.',
            ],
            [
                'topic' => 'thresholds',
                'text' => 'State Weber\'s Law. Provide a numerical example demonstrating how the required change to notice a difference scales up when an original stimulus increases in weight or volume.',
                'reference_answer' => 'Weber\'s Law states that the Just Noticeable Difference (jnd) is a constant proportion (fraction) of the original stimulus intensity. Example: If the jnd for weight is 2%, a person holding a 50-gram weight needs a 1-gram change (2% of 50) to notice a difference. However, holding a 200-gram weight requires a 4-gram change (2% of 200). The fraction stays constant, but the absolute change scales up with the base stimulus.',
            ],
            [
                'topic' => 'adaptation',
                'text' => 'What is sensory adaptation? Discuss its adaptive survival value and explain why our bodies refuse to adapt to severe pain or extreme cold.',
                'reference_answer' => 'Sensory adaptation is the decreased neural response to constant, unchanging stimulation over time. Its adaptive value is that it allows the brain to ignore steady-state background inputs and focus attention on novel environmental changes that may signal opportunities or threats. We do not adapt to severe pain or extreme cold because these signals indicate direct tissue damage or life-threatening conditions requiring immediate, sustained action.',
            ],
            [
                'topic' => 'attention',
                'text' => 'Define attention within the framework of selective perception. Explain how attention filters the sensory bombardment our bodies experience daily.',
                'reference_answer' => 'Attention is the selective aspect of perception that filters incoming environmental inputs, choosing which stimuli reach conscious awareness. At any moment, our sense organs receive hundreds of stimuli, but attention acts as a cognitive gatekeeper — enhancing relevant signals (e.g., a friend\'s voice in a crowd) while suppressing irrelevant background noise (e.g., traffic sounds), preventing sensory overload and focusing limited processing resources.',
            ],
            [
                'topic' => 'attention',
                'text' => 'Detail the concepts of "Focus" and "Margin" within the field of attention. Give an example of how a background stimulus can shift from the margin to the focus of experience.',
                'reference_answer' => 'Focus contains clear, high-resolution elements of active awareness — what we are consciously attending to right now (e.g., reading a book). Margin contains vague, low-resolution background inputs outside the spotlight of attention (e.g., the ticking of a clock). A margin stimulus can shift to focus when it changes or draws attention — for example, when the clock suddenly stops ticking, the silence shifts the clock from the margin into the focus of experience.',
            ],
        ];
    }
}
