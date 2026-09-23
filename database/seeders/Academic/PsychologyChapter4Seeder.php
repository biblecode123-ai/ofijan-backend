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

class PsychologyChapter4Seeder extends Seeder
{
    private array $topicMap = [];
    private array $subtopicMap = [];

    public function run(): void
    {
        $this->topicMap = [
            'processes' => 5016, 'structure' => 5017,
            'forgetting' => 5018, 'improving' => 5019,
        ];
        $this->subtopicMap = [
            'encoding' => 767, 'storage' => 768, 'retrieval' => 769,
            'sensory' => 770, 'stm' => 771, 'ltm' => 772,
            'decay' => 773, 'proactive' => 774, 'retroactive' => 775,
            'motivated' => 776, 'retrieval_failure' => 777,
            'mnemonics' => 778, 'chunking' => 779, 'rehearsal' => 780, 'spaced' => 781,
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

            // Create topics referenced in topicMap if they don't exist
            foreach ($this->topicMap as $slug => $id) {
                Topic::updateOrCreate(
                    ['id' => $id],
                    ['topic_name' => ucfirst($slug), 'created_at' => now(), 'updated_at' => now()]
                );
            }

            // Create subtopics referenced in subtopicMap if they don't exist
            $topicNames = [
                'encoding' => 'Encoding', 'storage' => 'Storage', 'retrieval' => 'Retrieval',
                'sensory' => 'Sensory Memory', 'stm' => 'Short-term Memory', 'ltm' => 'Long-term Memory',
                'decay' => 'Decay', 'proactive' => 'Proactive Interference', 'retroactive' => 'Retroactive Interference',
                'motivated' => 'Motivated Forgetting', 'retrieval_failure' => 'Retrieval Failure',
                'mnemonics' => 'Mnemonics', 'chunking' => 'Chunking', 'rehearsal' => 'Rehearsal', 'spaced' => 'Spaced Practice',
            ];
            foreach ($this->subtopicMap as $slug => $id) {
                $parentTopicId = match ($slug) {
                    'encoding', 'storage', 'retrieval' => $this->topicMap['processes'],
                    'sensory', 'stm', 'ltm' => $this->topicMap['structure'],
                    'decay', 'proactive', 'retroactive', 'motivated', 'retrieval_failure' => $this->topicMap['forgetting'],
                    'mnemonics', 'chunking', 'rehearsal', 'spaced' => $this->topicMap['improving'],
                    default => $topic->id,
                };
                DB::table('sub_topics')->updateOrInsert(
                    ['id' => $id],
                    ['topic_id' => $parentTopicId, 'name' => $topicNames[$slug] ?? ucfirst($slug), 'created_at' => now(), 'updated_at' => now()]
                );
            }

            $exam = Exam::firstOrCreate(
                ['exam_title' => 'General Psychology Chapter 4: Memory and Forgetting'],
                [
                    'category_id' => $category->id,
                    'course_id' => 13,
                    'total_time' => 120,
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
                    $this->createMcq($exam->id, $topic->id, $q, $order);
                }

                foreach ($this->getTrueFalseQuestions() as $q) {
                    $order++;
                    $this->createTrueFalse($exam->id, $topic->id, $q, $order);
                }

                foreach ($this->getBlankQuestions() as $q) {
                    $order++;
                    $this->createBlank($exam->id, $topic->id, $q, $order);
                }

                foreach ($this->getMatchingQuestions() as $q) {
                    $order++;
                    $this->createMatching($exam->id, $topic->id, $q, $order);
                }

                foreach ($this->getShortAnswerQuestions() as $q) {
                    $order++;
                    $this->createQuestion($exam->id, $topic->id, $q, $order);
                }

                DB::commit();
                $this->command->info("Psychology Chapter 4 seeded successfully with {$order} questions!");
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            $this->command->error('Error seeding Psychology Chapter 4: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function createMcq(int $examId, int $topicId, array $q, int $order): void
    {
        $answerText = $q['options'][$q['correct']] ?? null;
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']] ?? $topicId,
            'sub_topic_id' => $this->subtopicMap[$q['subtopic']] ?? null,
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

    private function createTrueFalse(int $examId, int $topicId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']] ?? $topicId,
            'sub_topic_id' => $this->subtopicMap[$q['subtopic']] ?? null,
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

    private function createBlank(int $examId, int $topicId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']] ?? $topicId,
            'sub_topic_id' => $this->subtopicMap[$q['subtopic']] ?? null,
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

    private function createMatching(int $examId, int $topicId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']] ?? $topicId,
            'sub_topic_id' => $this->subtopicMap[$q['subtopic']] ?? null,
            'question_text' => $q['text'],
            'question_type' => 'matching',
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
        foreach ($q['pairs'] as $pair) {
            MatchingPair::create([
                'question_id' => $question->id,
                'left_item' => $pair['left'],
                'right_item' => $pair['right'],
            ]);
        }
    }

    private function createQuestion(int $examId, int $topicId, array $q, int $order): void
    {
        $question = Question::create([
            'topic_id' => $this->topicMap[$q['topic']] ?? $topicId,
            'sub_topic_id' => $this->subtopicMap[$q['subtopic']] ?? null,
            'question_text' => $q['text'],
            'question_type' => 'short_answer',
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

    private function getMcqQuestions(): array
    {
        return [
            // ===== Subtopic 4.1: Meaning and Processes of Memory =====
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'Which process is responsible for initially recording information in a form usable to memory?', 'options' => ['Storage', 'Retrieval', 'Encoding', 'Decay'], 'correct' => 2],
            ['topic' => 'processes', 'subtopic' => 'storage', 'text' => 'In the memory process, the persistence of information over time is referred to as:', 'options' => ['Encoding', 'Storage', 'Retrieval', 'Chunking'], 'correct' => 1],
            ['topic' => 'processes', 'subtopic' => 'retrieval', 'text' => 'Bringing stored material into conscious awareness so it can be used is called:', 'options' => ['Encoding', 'Rehearsal', 'Storage', 'Retrieval'], 'correct' => 3],
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'If you encode an item of information only as a sound pattern and cannot recall its meaning later, where did the breakdown primarily occur?', 'options' => ['Storage phase', 'Encoding phase', 'Displacement phase', 'Retrieval phase'], 'correct' => 1],
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'Which analogy is frequently used by cognitive psychologists to describe information processing in human memory?', 'options' => ['A video camera recording events continuously', 'A digital computer processing data in steps', 'A tape recorder capturing raw audio traces', 'A physical filing cabinet with rigid folders'], 'correct' => 1],
            ['topic' => 'processes', 'subtopic' => 'retrieval', 'text' => 'An interesting series of events must occur before a person can consciously state:', 'options' => ['"I am forgetting"', '"I am learning"', '"I remember"', '"I am sensing"'], 'correct' => 2],

            // ===== Subtopic 4.2: Stages and Structures of Memory =====
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Who developed the highly influential three-stage model of memory in 1968?', 'options' => ['Hermann Ebbinghaus', 'George Miller', 'Sigmund Freud', 'Richard Atkinson and Richard Shiffrin'], 'correct' => 3],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'Which memory structure acts as the temporary entryway to the memory system, retaining a brief replica of environmental stimuli?', 'options' => ['Short-term memory', 'Long-term memory', 'Sensory memory', 'Semantic memory'], 'correct' => 2],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'Visual images stored briefly within the sensory register are known as:', 'options' => ['Echoic memory', 'Iconic memory', 'Episodic memory', 'Implicit memory'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'What is the maximum estimated duration for visual images to remain in iconic memory?', 'options' => ['1 second', '2 seconds', '5 seconds', '30 seconds'], 'correct' => 0],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'Auditory images remain in the echoic memory system for a maximum duration of approximately:', 'options' => ['1 second', '2 seconds', '7 seconds', '30 seconds'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'Information stored in the sensory register can best be described as:', 'options' => ['Highly processed and organized', 'Completely independent of environmental contexts', 'A fairly accurate but unprocessed representation of environmental stimuli', 'Permanent mental traces that never decay'], 'correct' => 2],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Which stage of memory holds the immediate contents of our conscious attention?', 'options' => ['Sensory memory', 'Short-term memory', 'Semantic memory', 'Episodic memory'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'George Miller (1956) estimated the limited capacity of short-term memory to be approximately:', 'options' => ['3 pieces of information, plus or minus 1', '7 pieces of information, plus or minus 2', '12 pieces of information, plus or minus 3', 'Unlimited chunks of data'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'chunking', 'text' => 'What is the process of grouping or packing small bits of information into larger, higher-order manageable units called?', 'options' => ['Rehearsal', 'Encoding', 'Chunking', 'Retrieval'], 'correct' => 2],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'By most estimates, what is the maximum baseline duration that short-term memory can hold un-rehearsed information?', 'options' => ['1 to 2 seconds', 'Up to 30 seconds', 'Exactly 5 minutes', 'Indefinitely'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'rehearsal', 'text' => 'Conscious repetition of information designed to prolong its existence in short-term memory is known as:', 'options' => ['Displacement', 'Chunking', 'Rehearsal', 'Proactive coding'], 'correct' => 2],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Which memory structure has no practical limits on its storage capacity and holds information for indefinite periods?', 'options' => ['Iconic memory', 'Sensory register', 'Short-term memory', 'Long-term memory'], 'correct' => 3],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Factual knowledge, such as mathematical rules and word meanings, is contained within which subsystem of explicit memory?', 'options' => ['Episodic memory', 'Semantic memory', 'Procedural memory', 'Non-declarative memory'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Internal representations of personally experienced events and specific situations are classified as:', 'options' => ['Semantic memory', 'Echoic memory', 'Episodic memory', 'Implicit memory'], 'correct' => 2],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Knowing "how to" perform specific skills or procedures, like combing your hair or swimming, relies on:', 'options' => ['Semantic memory', 'Episodic memory', 'Procedural memory', 'Declarative memory'], 'correct' => 2],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'When a list of items is recalled immediately, the tendency for retention to be highest at the beginning of the list is called the:', 'options' => ['Recency effect', 'Primacy effect', 'Interference effect', 'Decay effect'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'According to the three-box model, the recency effect occurs because the last few items on a list:', 'options' => ['Have already been transferred to long-term memory', 'Are thoroughly processed due to low competition', 'Are still sitting in short-term memory at the time of recall', 'Have successfully faded from the sensory register'], 'correct' => 2],

            // ===== Subtopic 4.3: Factors & Theories of Forgetting =====
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Which of the following is an internal factor that strengthens memory connections in the brain immediately after learning?', 'options' => ['Overlearning', 'Sleep or rest', 'Speed of learning', 'Material meaningfulness'], 'correct' => 1],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'The systematic study of forgetting was first pioneered by which German psychologist using nonsense syllables?', 'options' => ['Richard Shiffrin', 'George Miller', 'Hermann Ebbinghaus', 'Sigmund Freud'], 'correct' => 2],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Ebbinghaus discovered that the most rapid rate of forgetting occurs:', 'options' => ['After many days have passed', 'Slowly over a period of weeks', 'In the first hours, particularly the first hour', 'Only when new memories displace old ones'], 'correct' => 2],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Which theory proposes that memory engrams physically fade away over time due to a lack of access?', 'options' => ['Interference theory', 'Displacement theory', 'Decay theory', 'Cue-dependent theory'], 'correct' => 2],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'An actual, physical change in the brain that occurs when new material is learned is called a memory trace or an:', 'options' => ['Icon', 'Engram', 'Chunk', 'Echo'], 'correct' => 1],
            ['topic' => 'forgetting', 'subtopic' => 'proactive', 'text' => 'When information learned earlier interferes with your ability to recall newer material, you are experiencing:', 'options' => ['Retroactive interference', 'Proactive interference', 'Memory displacement', 'Cue-dependent decay'], 'correct' => 1],
            ['topic' => 'forgetting', 'subtopic' => 'retroactive', 'text' => 'If a student fails to remember their old phone number because their new phone number keeps coming to mind, this is an example of:', 'options' => ['Proactive interference', 'Retroactive interference', 'Motivated forgetting', 'Repression'], 'correct' => 1],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Displacement theory explains forgetting by stating that incoming information wipes out old items. This occurs primarily in:', 'options' => ['Sensory memory', 'Short-term memory', 'Long-term memory', 'Semantic memory'], 'correct' => 1],
            ['topic' => 'forgetting', 'subtopic' => 'motivated', 'text' => 'Sigmund Freud used the term "Repression" to describe which self-protective forgetting mechanism?', 'options' => ['Cue-dependent forgetting', 'Proactive interference', 'Motivated forgetting', 'Trace decay'], 'correct' => 2],

            // ===== Subtopic 4.4: Improving Memory =====
            ['topic' => 'improving', 'subtopic' => 'mnemonics', 'text' => 'Failing to remember something because you did not properly focus on it during exposure means you failed to perform which process?', 'options' => ['Storage', 'Retrieval', 'Encoding', 'Displacement'], 'correct' => 2],
            ['topic' => 'improving', 'subtopic' => 'mnemonics', 'text' => 'Studying information even after you think you already thoroughly know it is an excellent memory improvement strategy known as:', 'options' => ['Chunking', 'Overlearning', 'Elaborate encoding', 'State-dependent retrieval'], 'correct' => 1],
            ['topic' => 'improving', 'subtopic' => 'spaced', 'text' => 'What is the ultimate way to minimize mental interference and reduce memory loss during study breaks?', 'options' => ['High emotional arousal', 'Non-consonant syllables', 'Sleep', 'Rapid active rehearsal'], 'correct' => 2],
        ];
    }

    private function getTrueFalseQuestions(): array
    {
        return [
            // Subtopic 4.1: Processes
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'Learning refers to the later storage and retrieval of information, while memory refers to the initial acquisition phase.', 'correct' => 'false', 'answer' => 'False. Learning refers to the initial acquisition/encoding; memory refers to later storage and retrieval.'],
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'Memory is like a rigid tape recorder or video camera, preserving events exactly as they happened without change.', 'correct' => 'false', 'answer' => 'False. Memory is not like a tape recorder; memories change as they are stored and retrieved.'],
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'Psychologists use the comprehensive term "learning/memory process" to incorporate encoding, storage, and retrieval together.', 'correct' => 'true', 'answer' => 'True. Psychologists use the combined term to encompass encoding, storage, and retrieval.'],
            ['topic' => 'processes', 'subtopic' => 'retrieval', 'text' => 'Misfiling an item in your memory storehouse leads directly to an encoding failure rather than a retrieval failure.', 'correct' => 'false', 'answer' => 'False. Misfiling an item in storage results in a retrieval failure.'],

            // Subtopic 4.2: Structure
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Models of memory that compare the human mind to a digital computer are known as information-processing theories.', 'correct' => 'true', 'answer' => 'True. Information-processing theories explicitly equate the mind to a digital computer.'],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'Sensory memory acts as a temporary holding bin, keeping information until we can select specific items for attention.', 'correct' => 'true', 'answer' => 'True. Sensory memory acts as a holding bin until attention selects items.'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Unlike sensory memories, short-term memories consist of the end results or by-products of perceptual analysis.', 'correct' => 'true', 'answer' => 'True. STM consists of the end results/by-products of perceptual analysis.'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Short-term memory is also widely known as working memory, immediate memory, active memory, or primary memory.', 'correct' => 'true', 'answer' => 'True. These are all valid alternate terms listed for short-term memory.'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Information in short-term memory requires extensive searching through a file drawer before it can be rapidly accessed.', 'correct' => 'false', 'answer' => 'False. STM features rapid accessibility, comparable to an open file on a desk top.'],
            ['topic' => 'structure', 'subtopic' => 'chunking', 'text' => 'A single "chunk" of information in working memory can be a word, a phrase, a sentence, or even a visual image.', 'correct' => 'true', 'answer' => 'True. A chunk can be a single word, phrase, sentence, or even a visual image.'],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'The capacity of long-term memory is restricted to a magical number of seven plus or minus two pieces of data.', 'correct' => 'false', 'answer' => 'False. Long-term memory has no practical limits; STM is limited to seven plus or minus two.'],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Non-declarative or implicit memory involves behavioral changes from past experience without conscious recollection.', 'correct' => 'true', 'answer' => 'True. Non-declarative/implicit memory affects behavior without conscious recollection.'],

            // Subtopic 4.3: Forgetting
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Quicker learning of material generally leads to a lower rate of long-term mental retention.', 'correct' => 'false', 'answer' => 'False. Quicker learning leads to better retention.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Meaningful materials remain in human memory for significantly longer periods than nonsense materials.', 'correct' => 'true', 'answer' => 'True. Meaningful material remains in memory longer than nonsense material.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Psychologists define forgetting as the apparent loss of information that was already encoded and stored in long-term memory.', 'correct' => 'true', 'answer' => 'True. Forgetting refers to the apparent loss of previously encoded and stored LTM data.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Relearning previously mastered academic material or motor skills takes just as long as starting to learn it completely from scratch.', 'correct' => 'false', 'answer' => 'False. Relearning previously mastered material is almost always faster than starting from scratch.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'According to decay theory, memory traces will stay perfectly intact over time even if they are never accessed.', 'correct' => 'false', 'answer' => 'False. Decay theory states that traces fade away if they are not accessed over time.'],
            ['topic' => 'forgetting', 'subtopic' => 'proactive', 'text' => 'Interference theory argues that forgetting happens because similar items of information get confused in storage or retrieval.', 'correct' => 'true', 'answer' => 'True. Interference theory states items get confused with one another in storage or retrieval.'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Displacement theory can be easily applied to long-term memory because long-term memory has a strictly limited storage size.', 'correct' => 'false', 'answer' => 'False. Displacement applies to STM due to limited capacity; LTM capacity is virtually unlimited.'],
            ['topic' => 'forgetting', 'subtopic' => 'retrieval_failure', 'text' => 'Remembering is often easier when you are in the same physical environment as you were when the original event occurred.', 'correct' => 'true', 'answer' => 'True. Cues in the current physical environment match cues from the past, easing recall.'],
            ['topic' => 'forgetting', 'subtopic' => 'retrieval_failure', 'text' => 'State-dependent memory indicates that being in a matching emotional or physical state acts as an effective retrieval cue.', 'correct' => 'true', 'answer' => 'True. Matching physical/emotional states act as retrieval cues for state-dependent memory.'],

            // Subtopic 4.4: Improving Memory
            ['topic' => 'improving', 'subtopic' => 'mnemonics', 'text' => 'The more elaborate the encoding of information, the more memorable it will ultimately be.', 'correct' => 'true', 'answer' => 'True. More elaborate encoding makes information inherently more memorable.'],
            ['topic' => 'improving', 'subtopic' => 'mnemonics', 'text' => 'Complex and highly complicated mnemonics are always the most efficient way for students to improve daily memory performance.', 'correct' => 'false', 'answer' => 'False. Complicated mnemonics are often more bothersome than they are worth.'],
            ['topic' => 'improving', 'subtopic' => 'rehearsal', 'text' => 'Testing yourself frequently, rehearsing thoroughly, and reviewing periodically allow you to monitor your learning effectively.', 'correct' => 'true', 'answer' => 'True. Periodic testing, thorough rehearsal, and review allow successful learning monitoring.'],
        ];
    }

    private function getBlankQuestions(): array
    {
        return [
            // Subtopic 4.1: Processes
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'The process by which information is initially transformed into a memory code usable to the system is called _______________.', 'answer' => 'Encoding'],
            ['topic' => 'processes', 'subtopic' => 'storage', 'text' => 'The location in the memory system where material is saved and held in an enduring form is referred to as _______________.', 'answer' => 'Storage'],
            ['topic' => 'processes', 'subtopic' => 'retrieval', 'text' => 'The process of locating, bringing into conscious awareness, and utilizing material from memory storage is called _______________.', 'answer' => 'Retrieval'],

            // Subtopic 4.2: Structure
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Atkinson and Shiffrin proposed three distinct memory structures: Sensory memory, Short-term memory, and _______________ memory.', 'answer' => 'Long-term'],
            ['topic' => 'structure', 'subtopic' => 'sensory', 'text' => 'Visual sensory memory is technically termed iconic memory, while auditory sensory memory is known as _______________ memory.', 'answer' => 'Echoic'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Short-term memory usually preserves the _______________ sequence of information to keep it organized temporarily.', 'answer' => 'Temporal'],
            ['topic' => 'structure', 'subtopic' => 'chunking', 'text' => 'The capacity of short-term memory can be effectively expanded by grouping small units of data into higher-order units called _______________.', 'answer' => 'Chunks'],
            ['topic' => 'structure', 'subtopic' => 'ltm', 'text' => 'Declarative memory is explicitly divided into two major subdivisions: episodic memory and _______________ memory.', 'answer' => 'Semantic'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'The U-shaped curve that illustrates how retention depends heavily on an items position in a list is called the _______________ effect.', 'answer' => 'Serial position'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'The tendency to remember items at the very end of a list because they are still sitting in short-term memory is known as the _______________ effect.', 'answer' => 'Recency'],

            // Subtopic 4.3: Forgetting
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'An individual with good _______________ can retain learned materials much better than someone suffering from poor physical wellness.', 'answer' => 'Health'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Hermann Ebbinghaus conducted pioneering research on memory drop-off by testing himself using lists of three-letter _______________.', 'answer' => 'Nonsense syllables'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'A physical change in the nervous system that forms a memory record is called an engram or a memory _______________.', 'answer' => 'Trace'],
            ['topic' => 'forgetting', 'subtopic' => 'proactive', 'text' => 'When older information interferes directly with our ability to recall newly acquired material, _______________ interference is occurring.', 'answer' => 'Proactive'],
            ['topic' => 'forgetting', 'subtopic' => 'retroactive', 'text' => 'When newly acquired information blocks our ability to remember previously stored material, _______________ interference is occurring.', 'answer' => 'Retroactive'],
            ['topic' => 'forgetting', 'subtopic' => 'motivated', 'text' => 'The self-protective process identified by Freud where threatening or painful memories are blocked from consciousness is called _______________.', 'answer' => 'Repression'],
            ['topic' => 'forgetting', 'subtopic' => 'retrieval_failure', 'text' => 'Items of information that help us navigate our minds library to locate specific stored data are called retrieval _______________.', 'answer' => 'Cues'],
            ['topic' => 'forgetting', 'subtopic' => 'retrieval_failure', 'text' => 'Memories evoked because an individuals current emotional or biological state matches their state during encoding are called _______________-dependent memories.', 'answer' => 'State'],

            // Subtopic 4.4: Improving Memory
            ['topic' => 'improving', 'subtopic' => 'mnemonics', 'text' => 'Adding _______________ to your study material makes it more likely to link up with information already residing in long-term memory.', 'answer' => 'Meaning'],
            ['topic' => 'processes', 'subtopic' => 'retrieval', 'text' => 'Stored memory can be successfully retrieved from our storage systems using three main methods: recognition, recall, and _______________.', 'answer' => 'Relearning'],
        ];
    }

    private function getMatchingQuestions(): array
    {
        return [
            [
                'topic' => 'structure', 'subtopic' => 'sensory',
                'text' => 'Match the memory structure with its correct description.',
                'answer' => 'See matching pairs',
                'pairs' => [
                    ['left' => 'Sensory Memory', 'right' => 'The entryway to memory that holds raw environmental stimuli for a few seconds or less'],
                    ['left' => 'Short-term Memory', 'right' => 'Holds the contents of our conscious attention for about 30 seconds without rehearsal'],
                    ['left' => 'Semantic Memory', 'right' => 'Factual knowledge like meanings of words, concepts, and math rules'],
                    ['left' => 'Episodic Memory', 'right' => 'Internal representations of personally experienced events from your own history'],
                    ['left' => 'Procedural Memory', 'right' => '"How to" knowledge of procedural skills like riding a bike or combing hair'],
                ],
            ],
            [
                'topic' => 'forgetting', 'subtopic' => 'decay',
                'text' => 'Match the forgetting theory with its correct description.',
                'answer' => 'See matching pairs',
                'pairs' => [
                    ['left' => 'Trace Decay Theory', 'right' => 'Physical memory engrams naturally fade away over time due to disuse'],
                    ['left' => 'Proactive Interference', 'right' => 'Previously learned information actively blocks the retrieval of newer information'],
                    ['left' => 'Displacement Theory', 'right' => 'New items entering a restricted storage space force out older items'],
                    ['left' => 'Cue-Dependent Forgetting', 'right' => 'Forgetting caused by a complete lack of helpful retrieval aids or contextual clues'],
                    ['left' => 'Primacy Effect', 'right' => 'Enhanced recall for items located at the very beginning of a presented list'],
                ],
            ],
        ];
    }

    private function getShortAnswerQuestions(): array
    {
        return [
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'Identify the three basic sequential phases that comprise the human memory process.', 'answer' => 'Encoding, Storage, and Retrieval.'],
            ['topic' => 'processes', 'subtopic' => 'encoding', 'text' => 'State the primary difference between how cognitive psychologists define "learning" versus how they define "memory."', 'answer' => 'Learning refers to the initial acquisition or encoding of information, whereas memory refers to the later storage and retrieval of that information.'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'List the four distinctive characteristics that differentiate short-term memory from other stages.', 'answer' => '1) It is active, 2) It features rapid accessibility, 3) It preserves the temporal sequence of information, and 4) It has limited capacity.'],
            ['topic' => 'structure', 'subtopic' => 'stm', 'text' => 'Why are items situated in the middle of a list remembered worst according to the information-processing model?', 'answer' => 'By the time middle items enter STM, the workspace is already crowded. As a result, many items drop out due to displacement before they can be processed into LTM.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Name four distinct human factors listed in the text that directly influence an individuals memory retention or performance.', 'answer' => 'Any four of: Ability to retain, Good health, Age of the learner, Maturity, Will to remember, Intelligence, Interest, Overlearning, Speed of learning, Meaningfulness of the material, or Sleep/rest.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Briefly summarize the primary trend observed in Hermann Ebbinghaus classic forgetting curve.', 'answer' => 'There is a strong, rapid initial decline in memory within the first hours (especially the first hour), followed by a more gradual, flattening drop over time.'],
            ['topic' => 'forgetting', 'subtopic' => 'decay', 'text' => 'Identify the five distinct psychological mechanisms proposed by specialists to account for forgetting.', 'answer' => 'Decay, Replacement/Displacement, Interference, Motivated Forgetting, and Cue-Dependent Forgetting.'],
            ['topic' => 'forgetting', 'subtopic' => 'proactive', 'text' => 'Distinguish clearly between proactive interference and retroactive interference.', 'answer' => 'In proactive interference, older information disrupts the recall of newer material. In retroactive interference, newer information disrupts the recall of older material.'],
            ['topic' => 'forgetting', 'subtopic' => 'motivated', 'text' => 'What is "motivated forgetting" and what historical term did Sigmund Freud assign to its self-protective form?', 'answer' => 'Motivated forgetting is the intentional or subconscious blocking of threatening or painful memories from awareness. Freud named this self-protective process Repression.'],
            ['topic' => 'improving', 'subtopic' => 'mnemonics', 'text' => 'List four distinct mental strategies recommended in the chapter text to improve human memory performance.', 'answer' => 'Any four of: Pay attention, Encode information in more than one way, Add meaning, Take your time (use study breaks/sleep), Overlearn, or Monitor your learning.'],
            ['topic' => 'processes', 'subtopic' => 'retrieval', 'text' => 'Name the three specific methods mentioned through which stored memory can be retrieved by an individual.', 'answer' => 'Recognition, recall, and relearning.'],
        ];
    }
}
