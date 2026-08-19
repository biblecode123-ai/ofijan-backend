<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\EssayAnswer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FreshmanQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role_id', 1)->first()?->id ?? User::first()?->id ?? 1;

        $data = [
            // --- Communicative English (FLEn 1011) ---
            [
                'course_code' => 'FLEn 1011',
                'chapter_title' => 'Unit 1: Study Skills',
                'topic_title' => '1.1 Listening',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A student is listening to a lecture and finds they are unable to keep up with the speed of the speaker. According to the module, which behavior is the most likely cause of this failure?', 'options' => [['text' => 'Using unique symbols.', 'is_correct' => false], ['text' => 'Attempting to record verbatim.', 'is_correct' => true], ['text' => 'Sitting in the front row.', 'is_correct' => false], ['text' => 'Focusing on introduction.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'Explain why a "listening-only" strategy is flawed.', 'answer' => 'Listening without active note-taking leads to rapid forgetting.', 'points' => 5, 'domain' => 'Communication Skills', 'bloom' => 'Applying'],
                ]
            ],
            // --- Physics (Phys 1011) ---
            [
                'course_code' => 'Phys 1011',
                'chapter_title' => 'Chapter 1: Preliminaries',
                'topic_title' => '1.1 Physical Quantities & Measurement',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'How many significant figures are in 1.50 meters?', 'options' => [['text' => 'Two', 'is_correct' => false], ['text' => 'Three', 'is_correct' => true], ['text' => 'One', 'is_correct' => false], ['text' => 'Zero', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Applying'],
                    ['type' => 'essay', 'text' => 'Explain why physics is considered the base for science.', 'answer' => 'Physics provides fundamental laws governing all matter and energy, verifiable through measurement.', 'points' => 5, 'domain' => 'Physics', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- Logic (PHIL 1011) ---
            [
                'course_code' => 'PHIL 1011',
                'chapter_title' => 'Chapter 1: Introducing Philosophy',
                'topic_title' => 'Lesson 1–2',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Why is the chef in the scenario not yet a philosopher?', 'options' => [['text' => 'Technical skill vs. critical habit.', 'is_correct' => true], ['text' => 'Lack of history.', 'is_correct' => false], ['text' => 'Culinary language.', 'is_correct' => false], ['text' => 'Kitchen setting.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Philosophy', 'bloom' => 'Analyzing'],
                    ['type' => 'essay', 'text' => 'Contrast Rationalism and Empiricism.', 'answer' => 'Rationalism relies on reason; Empiricism on sensory experience.', 'points' => 5, 'domain' => 'Philosophy', 'bloom' => 'Evaluating'],
                ]
            ],
            // --- Psychology (Psyc 1011) ---
            [
                'course_code' => 'Psyc 1011',
                'chapter_title' => 'Chapter 1: Essence of Psychology',
                'topic_title' => '1.1-1.3 Overview/History',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Which core aspect does palmistry ignore in psychology?', 'options' => [['text' => 'Soul', 'is_correct' => false], ['text' => 'Scientific methods.', 'is_correct' => true], ['text' => 'Overt behavior.', 'is_correct' => false], ['text' => 'History.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Psychology', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'Distinguish Behavior vs. Mental Processes.', 'answer' => 'Behavior is overt/observable; Mental processes are covert/internal.', 'points' => 5, 'domain' => 'Psychology', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- Math (MATH 1011) ---
            [
                'course_code' => 'MATH 1011',
                'chapter_title' => 'Chapter 1: Logic & Sets',
                'topic_title' => '1.1 Propositional Logic',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Why is "Emperor Menelik ate chicken soup..." a proposition?', 'options' => [['text' => 'It is a scroll.', 'is_correct' => false], ['text' => 'It is an exclamation.', 'is_correct' => false], ['text' => 'It has a truth value.', 'is_correct' => true], ['text' => 'Command.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Mathematics', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'Why is "What is your name?" not a proposition?', 'answer' => 'Propositions must be declarative statements with a truth value, not interrogative.', 'points' => 5, 'domain' => 'Mathematics', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- Physical Fitness (SpSc 1011) ---
            [
                'course_code' => 'SpSc 1011',
                'chapter_title' => 'Unit 1: Concepts',
                'topic_title' => '1.1 Terminology',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Plowing a field all day is:', 'options' => [['text' => 'Exercise', 'is_correct' => false], ['text' => 'Physical Activity', 'is_correct' => true], ['text' => 'Sport', 'is_correct' => false], ['text' => 'Fitness', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physical Education', 'bloom' => 'Applying'],
                    ['type' => 'essay', 'text' => 'Why is walking to the bus not exercise?', 'answer' => 'Exercise must be planned, structured, and repetitive, not just incidental physical activity.', 'points' => 5, 'domain' => 'Physical Education', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- Geography (GeES 1011) ---
            [
                'course_code' => 'GeES 1011',
                'chapter_title' => 'Chapter 1: Introduction',
                'topic_title' => '1.1 Geography Basics',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Studying coffee farm distribution is:', 'options' => [['text' => 'Regional', 'is_correct' => false], ['text' => 'Topical', 'is_correct' => true], ['text' => 'Historical', 'is_correct' => false], ['text' => 'Political', 'is_correct' => false]], 'points' => 1, 'domain' => 'Geography', 'bloom' => 'Applying'],
                    ['type' => 'essay', 'text' => 'Compare Topical vs. Regional Geography.', 'answer' => 'Topical focuses on a theme; Regional focuses on an area.', 'points' => 5, 'domain' => 'Geography', 'bloom' => 'Analyzing'],
                ]
            ]
        ];

        DB::transaction(function () use ($data, $adminId) {
            foreach ($data as $entry) {
                $topic = DB::table('topics')
                    ->join('chapters', 'topics.chapter_id', '=', 'chapters.id')
                    ->join('courses', 'chapters.course_id', '=', 'courses.id')
                    ->where('courses.code', $entry['course_code'])
                    ->where('chapters.name', $entry['chapter_title'])
                    ->where('topics.topic_name', $entry['topic_title'])
                    ->select('topics.id')
                    ->first();

                if (!$topic) continue;

                foreach ($entry['questions'] as $qData) {
                    $question = Question::create([
                        'question_text' => $qData['text'],
                        'question_type' => $qData['type'] === 'mcq' ? 'multiple_choice' : 'essay',
                        'topic_id'      => $topic->id,
                        'created_by'    => $adminId,
                        'approved'      => true,
                        'points'        => $qData['points'],
                        'domain'        => $qData['domain'] ?? 'General',
                        'bloom_level'   => $qData['bloom'] ?? 'Remembering',
                    ]);

                    if ($qData['type'] === 'mcq') {
                        foreach ($qData['options'] as $option) {
                            QuestionOption::create([
                                'question_id' => $question->id,
                                'option_text' => $option['text'],
                                'is_correct'  => $option['is_correct'],
                            ]);
                        }
                    } else {
                        EssayAnswer::create([
                            'question_id' => $question->id,
                            'answer_text' => $qData['answer'],
                        ]);
                    }
                }
            }
        });
    }
}
