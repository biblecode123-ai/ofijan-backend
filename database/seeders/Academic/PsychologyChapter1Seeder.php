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

class PsychologyChapter1Seeder extends Seeder
{
    private array $topicMap = [];
    private array $subtopicMap = [];

    public function run(): void
    {
        $this->topicMap = [
            'definition' => 5001, 'goals' => 5002,
            'historical' => 5003, 'branches' => 5004, 'methods' => 5005,
        ];
        $this->subtopicMap = [
            'science' => 701, 'behavior' => 702, 'mental_processes' => 703,
            'description' => 704, 'explanation' => 705, 'prediction' => 706, 'control' => 707,
            'structuralism' => 708, 'functionalism' => 709, 'gestalt' => 710, 'psychoanalysis' => 711,
            'behaviorism' => 712, 'psychodynamic' => 713, 'behavioral' => 714, 'humanistic' => 715,
            'cognitive' => 716, 'biological' => 717, 'sociocultural' => 718,
            'clinical' => 719, 'counseling' => 720, 'educational' => 721, 'developmental' => 722,
            'io' => 723, 'social' => 724,
            'observation' => 725, 'case_study' => 726, 'survey' => 727, 'correlational' => 728, 'experimental' => 729,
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
                ['exam_title' => 'General Psychology Chapter 1: Essence of Psychology'],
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
                $this->command->info("General Psychology Chapter 1 seeded successfully with {$order} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Psychology Chapter 1: ' . $e->getMessage());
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
            // Topic 1.1: Definition of Psychology and Related Concepts
            [
                'topic' => 'definition', 'subtopic' => 'mental_processes',
                'text' => 'The word "psychology" is derived from two Greek words: "psyche" and "logos". What does "psyche" literally mean?',
                'options' => ['Study or study of', 'Soul, mind, or spirit', 'Science of body', 'Observable actions'],
                'correct' => 1,
            ],
            [
                'topic' => 'definition', 'subtopic' => 'science',
                'text' => 'Why is psychology considered a "science"?',
                'options' => ['Because it relies completely on common sense and intuition', 'Because it uses systematic, empirical, and objective scientific methods', 'Because it only studies physical phenomena in laboratories', 'Because its findings are never modified or challenged'],
                'correct' => 1,
            ],
            [
                'topic' => 'definition', 'subtopic' => 'behavior',
                'text' => 'In the scientific definition of psychology, "behavior" refers to:',
                'options' => ['Internal, hidden mental actions that cannot be seen', 'Only negative actions performed by individuals', 'Any observable and measurable action or reaction of an organism', 'Thoughts and emotions that cannot be measured directly'],
                'correct' => 2,
            ],
            [
                'topic' => 'definition', 'subtopic' => 'mental_processes',
                'text' => 'Which of the following is an example of a "mental process"?',
                'options' => ['Smiling at a friend', 'Remembering a childhood event', 'Pressing a key on a keyboard', 'Running a marathon'],
                'correct' => 1,
            ],
            // Topic 1.2: Goals of Psychology
            [
                'topic' => 'goals', 'subtopic' => 'description',
                'text' => 'A psychologist observes a classroom and notes down how many times a student gets out of their seat without permission. Which goal of psychology does this fulfill?',
                'options' => ['Explanation', 'Prediction', 'Control', 'Description'],
                'correct' => 3,
            ],
            [
                'topic' => 'goals', 'subtopic' => 'explanation',
                'text' => 'When a psychologist attempts to identify why a certain behavior occurs by finding its underlying causes, they are focusing on which goal?',
                'options' => ['Explanation', 'Description', 'Control', 'Prediction'],
                'correct' => 0,
            ],
            [
                'topic' => 'goals', 'subtopic' => 'prediction',
                'text' => 'Based on past academic performance and study habits, an educational psychologist determines that a student is likely to pass the exit exam. This demonstrates the goal of:',
                'options' => ['Description', 'Explanation', 'Prediction', 'Control'],
                'correct' => 2,
            ],
            [
                'topic' => 'goals', 'subtopic' => 'control',
                'text' => 'Designing an intervention program to help individuals stop smoking modifies and influences behavior. This achieves which goal of psychology?',
                'options' => ['Description', 'Prediction', 'Control', 'Explanation'],
                'correct' => 2,
            ],
            // Topic 1.3.1: Early Schools of Psychology
            [
                'topic' => 'historical', 'subtopic' => 'structuralism',
                'text' => 'Which early school of psychology used the method of introspection to analyze the basic elements of the conscious human mind?',
                'options' => ['Functionalism', 'Structuralism', 'Behaviorism', 'Gestalt Psychology'],
                'correct' => 1,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'structuralism',
                'text' => 'Who is considered the founder of Structuralism and established the first formal psychology laboratory in Leipzig, Germany?',
                'options' => ['William James', 'John B. Watson', 'Wilhelm Wundt', 'Sigmund Freud'],
                'correct' => 2,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'functionalism',
                'text' => 'Which school of psychology was heavily influenced by Charles Darwin\'s theory of evolution and focused on how the mind helps individuals adapt to their environment?',
                'options' => ['Structuralism', 'Functionalism', 'Psychoanalysis', 'Gestalt Psychology'],
                'correct' => 1,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'gestalt',
                'text' => '"The whole is greater than the sum of its parts" is a core guiding principle of which early psychological school of thought?',
                'options' => ['Behaviorism', 'Structuralism', 'Gestalt Psychology', 'Functionalism'],
                'correct' => 2,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'behaviorism',
                'text' => 'John B. Watson argued that psychology should completely reject the study of consciousness and focus solely on observable actions. His school of thought is known as:',
                'options' => ['Psychoanalysis', 'Functionalism', 'Behaviorism', 'Structuralism'],
                'correct' => 2,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'psychoanalysis',
                'text' => 'Which early school of thought was founded by Sigmund Freud and emphasized the role of unconscious conflicts and childhood experiences?',
                'options' => ['Psychoanalysis', 'Gestalt Psychology', 'Behaviorism', 'Functionalism'],
                'correct' => 0,
            ],
            // Topic 1.3.2: Modern Perspectives in Psychology
            [
                'topic' => 'historical', 'subtopic' => 'psychodynamic',
                'text' => 'A psychologist explains a patient\'s aggressive behavior by looking at hidden inner conflicts, repressed childhood traumas, and unconscious impulses. This psychologist is practicing from the:',
                'options' => ['Behavioral perspective', 'Biological perspective', 'Psychodynamic perspective', 'Cognitive perspective'],
                'correct' => 2,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'behavioral',
                'text' => 'The modern perspective that focuses entirely on how environmental rewards, punishments, and stimuli shape our observable habits is the:',
                'options' => ['Humanistic perspective', 'Behavioral perspective', 'Cognitive perspective', 'Biological perspective'],
                'correct' => 1,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'humanistic',
                'text' => 'Often called the "third force" in psychology, the ______________ perspective emphasizes free will, personal growth, self-actualization, and human potential.',
                'options' => ['Humanistic perspective', 'Psychodynamic perspective', 'Sociocultural perspective', 'Cognitive perspective'],
                'correct' => 0,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'cognitive',
                'text' => 'Which modern perspective focuses on mental processes such as reasoning, memory, language, problem-solving, and information processing?',
                'options' => ['Biological perspective', 'Cognitive perspective', 'Psychodynamic perspective', 'Behavioral perspective'],
                'correct' => 1,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'biological',
                'text' => 'If a researcher studies how neurotransmitters, brain structures, and genetic traits influence clinical depression, they are working within the:',
                'options' => ['Cognitive perspective', 'Biological perspective', 'Sociocultural perspective', 'Humanistic perspective'],
                'correct' => 1,
            ],
            [
                'topic' => 'historical', 'subtopic' => 'sociocultural',
                'text' => 'A psychologist wants to understand how cultural norms, ethnicity, and gender roles affect conversational patterns in public spaces. They are utilizing the:',
                'options' => ['Psychodynamic perspective', 'Behavioral perspective', 'Sociocultural perspective', 'Biological perspective'],
                'correct' => 2,
            ],
            // Topic 1.4: Branches/Sub Fields of Psychology
            [
                'topic' => 'branches', 'subtopic' => 'clinical',
                'text' => 'Which branch of psychology specializes in the diagnosis, assessment, and treatment of severe psychological disorders?',
                'options' => ['Educational Psychology', 'Industrial/Organizational Psychology', 'Clinical Psychology', 'Developmental Psychology'],
                'correct' => 2,
            ],
            [
                'topic' => 'branches', 'subtopic' => 'counseling',
                'text' => 'Dr. Kebede works in a university where he helps healthy individuals deal with mild adjustment difficulties, career choices, and relationship challenges. Dr. Kebede is most likely a:',
                'options' => ['Clinical Psychologist', 'Counseling Psychologist', 'Social Psychologist', 'Forensic Psychologist'],
                'correct' => 1,
            ],
            [
                'topic' => 'branches', 'subtopic' => 'developmental',
                'text' => 'A psychologist is studying how a child\'s thinking, language skills, and social abilities transform from infancy through adolescence and into old age. This field is:',
                'options' => ['Cognitive Psychology', 'Developmental Psychology', 'School Psychology', 'Health Psychology'],
                'correct' => 1,
            ],
            [
                'topic' => 'branches', 'subtopic' => 'io',
                'text' => 'An expert is hired by a major corporation to design a better employee evaluation tool and improve workplace productivity. This expert is working in:',
                'options' => ['Social Psychology', 'Experimental Psychology', 'Industrial/Organizational Psychology', 'Counseling Psychology'],
                'correct' => 2,
            ],
            // Topic 1.5: Research Methods in Psychology
            [
                'topic' => 'methods', 'subtopic' => 'observation',
                'text' => 'A researcher stands unobtrusively at a busy traffic intersection to record how many drivers run red lights without modifying the scene. This method is called:',
                'options' => ['Survey method', 'Case study', 'Naturalistic observation', 'Laboratory experiment'],
                'correct' => 2,
            ],
            [
                'topic' => 'methods', 'subtopic' => 'case_study',
                'text' => 'If a researcher wants to study an extremely rare neurological condition by conducting an in-depth, long-term investigation of a single unique individual, they should use a:',
                'options' => ['Survey', 'Case study', 'Correlational study', 'Controlled experiment'],
                'correct' => 1,
            ],
            [
                'topic' => 'methods', 'subtopic' => 'correlational',
                'text' => 'A researcher finds that as a student\'s hours spent watching television increase, their exam grades decrease. This type of relationship is a:',
                'options' => ['Positive correlation', 'Negative correlation', 'Zero correlation', 'Causal relationship'],
                'correct' => 1,
            ],
            [
                'topic' => 'methods', 'subtopic' => 'correlational',
                'text' => 'Which of the following correlation coefficients indicates the strongest mathematical relationship between two variables?',
                'options' => ['+0.15', '-0.85', '+0.70', '0.00'],
                'correct' => 1,
            ],
            [
                'topic' => 'methods', 'subtopic' => 'experimental',
                'text' => 'In an experiment testing whether a new drug reduces anxiety, the anxiety level of the participants is the:',
                'options' => ['Independent variable', 'Dependent variable', 'Control variable', 'Extraneous variable'],
                'correct' => 1,
            ],
            [
                'topic' => 'methods', 'subtopic' => 'experimental',
                'text' => 'To test the effects of a new study technique, a researcher divides participants into two groups: Group A uses the technique, and Group B uses standard study routines. Group B is the:',
                'options' => ['Experimental group', 'Control group', 'Independent group', 'Confounding group'],
                'correct' => 1,
            ],
        ];
    }

    private function getTrueFalseQuestions(): array
    {
        return [
            // Topic 1.1
            ['topic' => 'definition', 'subtopic' => 'behavior', 'text' => 'Psychology is limited strictly to the study of human behavior and does not investigate animal behavior.', 'correct' => 'false', 'answer' => 'False. Psychology studies both human and animal behavior.'],
            ['topic' => 'definition', 'subtopic' => 'mental_processes', 'text' => 'Mental processes are directly observable actions such as talking, running, and writing.', 'correct' => 'false', 'answer' => 'False. Mental processes are internal and not directly observable.'],
            ['topic' => 'definition', 'subtopic' => 'science', 'text' => 'Common sense and intuition provide the same degree of accuracy and empirical evidence as scientific psychology.', 'correct' => 'false', 'answer' => 'False. Scientific psychology uses systematic, empirical methods unlike common sense.'],
            // Topic 1.2
            ['topic' => 'goals', 'text' => 'The four major goals of psychology are description, explanation, prediction, and control.', 'correct' => 'true', 'answer' => 'True. These are the four primary goals of psychology.'],
            ['topic' => 'goals', 'subtopic' => 'explanation', 'text' => 'Explaining a behavior involves stating what is happening, while describing a behavior looks at why it is happening.', 'correct' => 'false', 'answer' => 'False. Description states what is happening; explanation looks at why.'],
            // Topic 1.3
            ['topic' => 'historical', 'subtopic' => 'structuralism', 'text' => 'Structuralism relied heavily on objective mechanical tools and completely rejected introspection.', 'correct' => 'false', 'answer' => 'False. Structuralism relied on introspection as its primary method.'],
            ['topic' => 'historical', 'subtopic' => 'structuralism', 'text' => 'William James founded Structuralism and developed the first psychological research lab.', 'correct' => 'false', 'answer' => 'False. Wilhelm Wundt founded Structuralism and the first lab.'],
            ['topic' => 'historical', 'subtopic' => 'functionalism', 'text' => 'Functionalism focused on the practical, adaptive utilities of consciousness rather than its internal composition.', 'correct' => 'true', 'answer' => 'True. Functionalism studied how the mind helps people adapt to environments.'],
            ['topic' => 'historical', 'subtopic' => 'gestalt', 'text' => 'Gestalt psychologists believed that breaking consciousness down into small individual sensations destroys its true meaning.', 'correct' => 'true', 'answer' => 'True. Gestalt psychology emphasized that the whole is greater than the sum of its parts.'],
            ['topic' => 'historical', 'subtopic' => 'behaviorism', 'text' => 'John B. Watson and B.F. Skinner were major figures associated with the early development of behaviorism.', 'correct' => 'true', 'answer' => 'True. Both were key figures in behaviorism.'],
            ['topic' => 'historical', 'subtopic' => 'behaviorism', 'text' => 'According to behaviorism, a significant portion of human behavior is inherited genetically from parents.', 'correct' => 'false', 'answer' => 'False. Behaviorism emphasizes environmental factors, not genetic inheritance.'],
            // Topic 1.3.2
            ['topic' => 'historical', 'subtopic' => 'psychodynamic', 'text' => 'The psychodynamic perspective emphasizes the powerful influence of the conscious mind and free will over human actions.', 'correct' => 'false', 'answer' => 'False. The psychodynamic perspective emphasizes unconscious influences.'],
            ['topic' => 'historical', 'subtopic' => 'humanistic', 'text' => 'The humanistic perspective view rejects deterministic views and emphasizes that individuals have the free will to choose their destiny.', 'correct' => 'true', 'answer' => 'True. Humanistic psychology emphasizes free will and self-actualization.'],
            ['topic' => 'historical', 'subtopic' => 'cognitive', 'text' => 'Cognitive psychology treats the human mind as an information-processing system similar to a computer.', 'correct' => 'true', 'answer' => 'True. Cognitive psychology uses the information-processing model.'],
            ['topic' => 'historical', 'subtopic' => 'biological', 'text' => 'The biological perspective examines how biochemical events, hormones, and nervous system activities influence behavior.', 'correct' => 'true', 'answer' => 'True. The biological perspective focuses on physiological processes.'],
            ['topic' => 'historical', 'subtopic' => 'sociocultural', 'text' => 'The sociocultural perspective argues that psychological principles are identical and unchanging across all cultures around the world.', 'correct' => 'false', 'answer' => 'False. The sociocultural perspective emphasizes cultural differences.'],
            // Topic 1.4
            ['topic' => 'branches', 'text' => 'Clinical psychology and psychiatry are identical fields that require the exact same educational and medical degree tracks.', 'correct' => 'false', 'answer' => 'False. Psychiatry requires a medical degree; clinical psychology does not.'],
            ['topic' => 'branches', 'subtopic' => 'educational', 'text' => 'Educational psychologists focus specifically on refining teaching techniques, curriculum design, and learning efficiencies in schools.', 'correct' => 'true', 'answer' => 'True. Educational psychology applies psychological principles to education.'],
            ['topic' => 'branches', 'subtopic' => 'io', 'text' => 'Industrial/Organizational psychology applies psychological principles to enhance performance and safety in the workplace.', 'correct' => 'true', 'answer' => 'True. I/O psychology focuses on workplace behavior and performance.'],
            // Topic 1.5
            ['topic' => 'methods', 'subtopic' => 'observation', 'text' => 'Naturalistic observation allows researchers to confidently determine cause-and-effect relationships between variables.', 'correct' => 'false', 'answer' => 'False. Naturalistic observation cannot establish cause-and-effect.'],
            ['topic' => 'methods', 'subtopic' => 'observation', 'text' => 'A major drawback of naturalistic observation is the observer effect, where subjects act unnaturally because they know they are being watched.', 'correct' => 'true', 'answer' => 'True. The observer effect is a key limitation of naturalistic observation.'],
            ['topic' => 'methods', 'subtopic' => 'correlational', 'text' => 'Correlation does not imply or prove causation between two variables.', 'correct' => 'true', 'answer' => 'True. Correlation indicates a relationship but does not prove causation.'],
            ['topic' => 'methods', 'subtopic' => 'experimental', 'text' => 'The independent variable is the variable that is directly manipulated by the experimenter.', 'correct' => 'true', 'answer' => 'True. The independent variable is manipulated to observe its effects.'],
            ['topic' => 'methods', 'subtopic' => 'experimental', 'text' => 'The experimental group in an empirical study receives the actual active treatment or manipulation being tested.', 'correct' => 'true', 'answer' => 'True. The experimental group receives the treatment being tested.'],
            ['topic' => 'methods', 'subtopic' => 'experimental', 'text' => 'The very first step in conducting scientific psychological research is formulating an empirical hypothesis.', 'correct' => 'false', 'answer' => 'False. The first step is defining the problem.'],
        ];
    }

    private function getMatchingQuestionSectionA(): array
    {
        return [
            [
                'topic' => 'historical',
                'text' => 'Section A: Match the schools/perspectives in Column A with their corresponding description or key feature in Column B.',
                'pairs' => [
                    ['Structuralism', 'Uses introspection to isolate the basic elements of the mind.'],
                    ['Functionalism', 'Focuses on the adaptive purposes and functions of conscious awareness.'],
                    ['Gestalt Psychology', 'Studies the mind as a holistic entity; "the whole is greater than the sum".'],
                    ['Behaviorism', 'Focuses on observable, learned behavior and environmental stimuli.'],
                    ['Psychodynamic', 'Traces behaviors back to unconscious urges, conflicts, and basic instincts.'],
                    ['Humanistic', 'Emphasizes free will, human potential, and self-actualization.'],
                    ['Cognitive', 'Studies mental operations like memory, reasoning, and perception.'],
                    ['Biological', 'Explains behavior through brain chemistry, hormones, and genetics.'],
                ],
            ],
        ];
    }

    private function getMatchingQuestionSectionB(): array
    {
        return [
            [
                'topic' => 'methods',
                'text' => 'Section B: Match the terms in Column A with their corresponding definition in Column B.',
                'pairs' => [
                    ['Clinical Psychology', 'Focuses on diagnosing and treating severe emotional and mental disorders.'],
                    ['Developmental Psychology', 'Studies physical, cognitive, and social changes across the human lifespan.'],
                    ['Case Study', 'In-depth, exhaustive analysis of a single individual or participant.'],
                    ['Survey Method', 'Systematic questioning of a large sample of people via questionnaires.'],
                    ['Independent Variable', 'The factor manipulated by an experimenter to see its direct effects.'],
                    ['Dependent Variable', 'The variable that is measured to check the impact of the manipulation.'],
                    ['Correlational Research', 'A research approach determining the strength of a relationship between variables.'],
                ],
            ],
        ];
    }

    private function getBlankQuestions(): array
    {
        return [
            ['topic' => 'definition', 'text' => 'Psychology is formally defined as the scientific study of ________________ and ________________.', 'answer' => 'Behavior / Mental Processes'],
            ['topic' => 'goals', 'text' => 'The four primary goals of scientific psychology are description, explanation, ________________, and ________________.', 'answer' => 'Prediction / Control'],
            ['topic' => 'goals', 'text' => 'The research goal of ________________ involves changing, modifying, or steering behavior to improve human life.', 'answer' => 'Control'],
            ['topic' => 'historical', 'text' => 'The formal birth year of psychology as an independent laboratory science is ________________.', 'answer' => '1879'],
            ['topic' => 'historical', 'text' => '________________ was the structuralist method that required participants to look inward and report conscious experiences.', 'answer' => 'Introspection'],
            ['topic' => 'historical', 'text' => 'William James developed the early school of thought known as ________________.', 'answer' => 'Functionalism'],
            ['topic' => 'historical', 'text' => 'Max Wertheimer, Kurt Koffka, and Wolfgang Köhler were the pioneering founders of ________________ psychology.', 'answer' => 'Gestalt'],
            ['topic' => 'historical', 'text' => 'The behavioral school asserts that human actions are heavily shaped by environmental factors rather than internal ________________.', 'answer' => 'Inherited factors'],
            ['topic' => 'historical', 'text' => 'Sigmund Freud compared the human mind to an ________________, highlighting that the largest part is hidden in the unconscious.', 'answer' => 'Iceberg'],
            ['topic' => 'historical', 'text' => 'The modern ________________ perspective views people as inherently good and motivated to achieve self-actualization.', 'answer' => 'Humanistic'],
            ['topic' => 'historical', 'text' => 'A psychologist tracking brain chemistry and electrical impulses is using the ________________ perspective.', 'answer' => 'Biological'],
            ['topic' => 'historical', 'text' => 'The ________________ perspective studies how social environments and distinct cultural traditions alter human behavior.', 'answer' => 'Sociocultural'],
            ['topic' => 'branches', 'text' => 'The subfield of psychology that handles work performance, organizational design, and employee motivation is ________________ psychology.', 'answer' => 'Industrial/Organizational'],
            ['topic' => 'branches', 'text' => '________________ psychologists assist students with academic difficulties and emotional problems directly within school settings.', 'answer' => 'School'],
            ['topic' => 'methods', 'text' => 'Observation of subjects in their natural environments without any experimenter interference is called ________________.', 'answer' => 'Naturalistic Observation'],
            ['topic' => 'methods', 'text' => 'A correlation coefficient ranges strictly between the mathematical values of ________________ and ________________.', 'answer' => '-1.00 / +1.00'],
            ['topic' => 'methods', 'text' => 'If two variables move in opposite directions, it represents a ________________ correlation.', 'answer' => 'Negative'],
            ['topic' => 'methods', 'text' => 'The only research design capable of establishing unambiguous cause-and-effect conclusions is the ________________ method.', 'answer' => 'Experimental'],
            ['topic' => 'methods', 'text' => 'In a formal experiment, the group that does not receive the active experimental treatment is the ________________ group.', 'answer' => 'Control'],
            ['topic' => 'methods', 'text' => 'The five-step scientific research process begins with defining the problem and ends with ________________.', 'answer' => 'Drawing Conclusions'],
        ];
    }

    private function getEssayQuestions(): array
    {
        return [
            [
                'topic' => 'definition',
                'text' => 'Define psychology. Break down its definition into its three core constituent parts (science, behavior, and mental processes) and explain each with an example.',
                'reference_answer' => 'Psychology is the scientific study of behavior and mental processes. (1) Science: uses systematic observation and data collection rather than intuition (e.g., controlled experiments). (2) Behavior: any observable and measurable action (e.g., speaking, walking). (3) Mental processes: internal experiences like thoughts, feelings, and memories (e.g., remembering a childhood event).',
            ],
            [
                'topic' => 'goals',
                'text' => 'Contrast the psychological goals of description and explanation. How does a psychologist move from describing a behavioral problem to explaining it?',
                'reference_answer' => 'Description involves observing and recording what is happening (e.g., noting a child hits others 5 times per day). Explanation involves identifying underlying causes (e.g., the child hits because they lack verbal communication skills). The psychologist moves from description to explanation by forming hypotheses, analyzing patterns and environmental factors, and testing causal relationships.',
            ],
            [
                'topic' => 'historical',
                'text' => 'Compare and contrast Structuralism and Functionalism regarding their subject matter, historical founders, and primary methods of investigation.',
                'reference_answer' => 'Structuralism (Wundt/Titchener) focused on analyzing the basic elements of conscious experience using introspection. Functionalism (William James) focused on the adaptive functions and purposes of consciousness, influenced by Darwin. Both studied consciousness but differed: Structuralism broke it into parts; Functionalism studied its practical utility. Methods: Structuralism used introspection; Functionalism used broader observation and mental testing.',
            ],
            [
                'topic' => 'historical',
                'text' => 'Explain the main argument of Gestalt Psychology and discuss why its founders strongly opposed the structuralist approach to human consciousness.',
                'reference_answer' => 'Gestalt psychology argued that "the whole is greater than the sum of its parts." Its founders (Wertheimer, Koffka, Köhler) opposed structuralism because they believed breaking consciousness down into isolated elements destroyed the true meaning of perceptual experience. They argued that perception is organized into meaningful wholes that cannot be understood by analyzing individual components in isolation.',
            ],
            [
                'topic' => 'historical',
                'text' => 'Discuss how the Behavioral perspective completely redefined the study of psychology in the early 20th century compared to Psychoanalysis.',
                'reference_answer' => 'Psychoanalysis (Freud) focused on unconscious conflicts, repressed memories, and internal mental dynamics that are not directly observable. Behaviorism (Watson, Skinner) completely rejected the study of consciousness and mental processes, arguing psychology must focus only on observable, measurable behavior. It redefined psychology as the science of behavior rather than the science of the mind, emphasizing environmental stimuli and learned responses.',
            ],
            [
                'topic' => 'historical',
                'text' => 'Choose any three modern perspectives in psychology (e.g., Cognitive, Biological, Humanistic) and explain how each would approach and explain an individual suffering from severe aggression.',
                'reference_answer' => '(1) Cognitive perspective would examine maladaptive thought patterns, hostile interpretations, and biased information processing that lead to aggressive responses. (2) Biological perspective would investigate brain structure abnormalities, neurotransmitter imbalances (e.g., low serotonin, high testosterone), and genetic predispositions. (3) Humanistic perspective would focus on blocked personal growth, unmet needs for self-actualization, lack of unconditional positive regard, and environmental conditions preventing authentic self-expression.',
            ],
            [
                'topic' => 'branches',
                'text' => 'Differentiate clearly between Clinical Psychology and Counseling Psychology. In what ways do their professional scopes overlap, and how do they differ?',
                'reference_answer' => 'Clinical psychology specializes in diagnosing and treating severe, chronic psychological disorders (e.g., schizophrenia, major depression). Counseling psychology helps healthy individuals with everyday adjustment problems (e.g., career choices, relationship issues, mild anxiety). Overlap: both use therapeutic techniques, assessment tools, and aim to improve mental well-being. Difference: clinical deals with severe psychopathology; counseling focuses on normal developmental and situational challenges.',
            ],
            [
                'topic' => 'methods',
                'text' => 'What is Correlational Research? Discuss its main strengths and absolute limitations, explaining why a high correlation coefficient can never prove causation.',
                'reference_answer' => 'Correlational research measures the strength and direction of the relationship between two variables (ranging from -1.00 to +1.00). Strengths: can study variables that cannot be manipulated experimentally, useful for prediction, and can suggest relationships worth investigating experimentally. Limitations: cannot establish causation due to (1) directionality problem (which variable causes which?) and (2) third variable problem (a hidden variable may cause both). Even a perfect correlation (±1.00) does not prove causation.',
            ],
            [
                'topic' => 'methods',
                'text' => 'Outline a hypothetical psychological experiment to test the effect of "sleep duration" on "exam scores". Clearly label your Independent Variable, Dependent Variable, Experimental Group, and Control Group.',
                'reference_answer' => 'IV: Sleep duration (manipulated by the researcher). DV: Exam scores (measured outcome). Experimental group: Participants who get 4 hours of sleep. Control group: Participants who get 8 hours of sleep (standard amount). Procedure: Randomly assign participants to two groups, control their sleep duration for one night, then administer the same exam to both groups and compare average scores. The control group provides a baseline for comparison.',
            ],
            [
                'topic' => 'methods',
                'text' => 'Identify and discuss the five essential steps required to systematically plan and execute a scientific research project in psychology.',
                'reference_answer' => 'Step 1: Define the problem — identify the research question or issue to be studied. Step 2: Formulate a hypothesis — propose a testable prediction based on theory. Step 3: Select a research method and design the study — choose between experimental, correlational, observational, etc., and plan procedures. Step 4: Collect and analyze data — gather observations/measurements and use statistical techniques to interpret results. Step 5: Draw conclusions and report findings — interpret what the data means, relate to the hypothesis, and share results with the scientific community.',
            ],
        ];
    }
}
