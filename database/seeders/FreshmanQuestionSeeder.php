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

        // Data including Domain and Bloom's Level
        $data = [
            // --- FLEn 1011 (English) ---
            [
                'course_code' => 'FLEn 1011',
                'chapter_title' => 'Unit 1: Study Skills',
                'topic_title' => '1.1 Listening',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A student is listening to a lecture and finds they are unable to keep up with the speed of the speaker. According to the module, which behavior is the most likely cause of this failure?', 'options' => [['text' => 'Using unique symbols to represent complex terms.', 'is_correct' => false], ['text' => 'Attempting to record the speaker\'s words verbatim.', 'is_correct' => true], ['text' => 'Sitting in the front row to avoid visual distractions.', 'is_correct' => false], ['text' => 'Focusing on the lecture\'s introduction to identify the structure.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'Scenario Analysis: Kedir fails his physics exams because he "can\'t remember the details" despite understanding during the lecture. Explain why his "listening-only" strategy is flawed and suggest three note-taking techniques.', 'answer' => 'His strategy is flawed because listening without active note-taking leads to rapid forgetting. Techniques: (1) Use symbols/abbreviations, (2) Listen for lecture cues, (3) Review notes post-lecture.', 'points' => 5, 'domain' => 'Communication Skills', 'bloom' => 'Applying'],
                ]
            ],
            // --- Phys 1011 (Physics) ---
            [
                'course_code' => 'Phys 1011',
                'chapter_title' => 'Chapter 1: Preliminaries',
                'topic_title' => '1.1 Physical Quantities & Measurement',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A researcher measures the length of a lab table as 1.50 meters. How many significant figures are in this measurement, and what does the final zero signify?', 'options' => [['text' => 'Two; the zero is just a placeholder.', 'is_correct' => false], ['text' => 'Three; the zero indicates the precision of the measuring tool.', 'is_correct' => true], ['text' => 'One; only the "1" is certain.', 'is_correct' => false], ['text' => 'Three; the zero is non-significant because it is to the right of the decimal.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Applying'],
                    ['type' => 'essay', 'text' => 'Explain why physics is considered the "base for science." How does "accurate measurement" distinguish physics from purely qualitative fields?', 'answer' => 'Physics provides fundamental laws. Accurate measurement allows for mathematical verification and reproducibility, unlike purely qualitative fields.', 'points' => 5, 'domain' => 'Physics', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- MATH 1011 (Math) ---
            [
                'course_code' => 'MATH 1011',
                'chapter_title' => 'Chapter 1: Logic & Sets',
                'topic_title' => '1.1 Propositional Logic',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A historian finds an ancient scroll stating, "Emperor Menelik ate chicken soup the night after the battle of Adwa." Why is this a proposition?', 'options' => [['text' => 'Because it is written in a scroll.', 'is_correct' => false], ['text' => 'Because it is an exclamation.', 'is_correct' => false], ['text' => 'Because it is either true or false by its very form.', 'is_correct' => true], ['text' => 'Because it is a historical command.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Mathematics', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'A student claims "What is your name?" is a proposition because they can answer it. Prove them wrong.', 'answer' => 'A proposition must be a declarative statement that can be assigned a truth value. Interrogative sentences cannot be true or false.', 'points' => 5, 'domain' => 'Mathematics', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- PHIL 1011 (Logic) ---
            [
                'course_code' => 'PHIL 1011',
                'chapter_title' => 'Chapter 1: Introducing Philosophy',
                'topic_title' => 'Lesson 1–2',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A professional chef creates new recipes but never questions if "taste" is objective. According to the Socratic understanding, why is this chef not yet a philosopher?', 'options' => [['text' => 'They lack culinary history knowledge.', 'is_correct' => false], ['text' => 'They are an expert in technical skill, not a seeker of critical habit.', 'is_correct' => true], ['text' => 'They haven\'t mastered culinary language.', 'is_correct' => false], ['text' => 'Wisdom is not found in kitchens.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Philosophy', 'bloom' => 'Analyzing'],
                    ['type' => 'essay', 'text' => 'Scenario: A student says, "I don\'t need philosophy because I have common sense." Explain why "having" a philosophy is insufficient for "doing" philosophy.', 'answer' => 'Common sense is unexamined and contradictory. "Doing" philosophy requires rigorous, structured, and critical analysis of beliefs.', 'points' => 5, 'domain' => 'Philosophy', 'bloom' => 'Evaluating'],
                ]
            ],
            // --- Psyc 1011 (Psychology) ---
            [
                'course_code' => 'Psyc 1011',
                'chapter_title' => 'Chapter 1: Essence of Psychology',
                'topic_title' => '1.1-1.3 Overview/History',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A freshman believes a psychologist reads palms. According to the module, which core aspect are they ignoring?', 'options' => [['text' => 'The study of the soul.', 'is_correct' => false], ['text' => 'The use of scientific methods.', 'is_correct' => true], ['text' => 'The focus on overt behavior.', 'is_correct' => false], ['text' => 'Historical roots.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Psychology', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'Distinguish Behavior vs. Mental Processes. Why is "Talking" overt, while "Thinking" is covert?', 'answer' => 'Overt behavior is directly observable; covert processes are internal/private and must be inferred.', 'points' => 5, 'domain' => 'Psychology', 'bloom' => 'Analyzing'],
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
                        'question_text'    => $qData['text'],
                        'question_type'    => $qData['type'] === 'mcq' ? 'multiple_choice' : 'essay',
                        'topic_id'         => $topic->id,
                        'created_by'       => $adminId,
                        'approved'         => true,
                        'points'           => $qData['points'],
                        'domain'           => $qData['domain'],    // Mapped Knowledge Domain
                        'bloom_level'      => $qData['bloom'],      // Mapped Bloom's Level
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
