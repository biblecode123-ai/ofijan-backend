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

        // Data for all remaining questions grouped by course/chapter/topic
        $data = [
            // --- FLEn 1012 (English II) ---
            [
                'course_code' => 'FLEn 1012',
                'chapter_title' => 'Unit 1',
                'topic_title' => 'Reading',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Based on the unit introduction, what is the "integrated" goal of the listening activity about Zinedine Zidane?', 'options' => [['text' => 'To memorize the dates of his career.', 'is_correct' => false], ['text' => 'To practice taking notes from a story while listening.', 'is_correct' => true], ['text' => 'To improve your physical fitness by hearing about a star.', 'is_correct' => false], ['text' => 'To learn how to become a professional scout for Real Madrid.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Understanding'],
                    ['type' => 'essay', 'text' => 'In Unit 2, why is the activity of "Guessing meaning from context" considered a "building" skill?', 'answer' => 'It allows you to understand a text without constantly stopping to use a dictionary, thus building reading fluency and comprehension.', 'points' => 5, 'domain' => 'Communication Skills', 'bloom' => 'Applying'],
                ]
            ],
            // --- Phys 1011 (Physics Chapter 2) ---
            [
                'course_code' => 'Phys 1011',
                'chapter_title' => 'Chapter 2: Kinematics and Dynamics of Particles',
                'topic_title' => '2.1 Kinematics in One and Two Dimensions',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A car travels from point A to B and back to A. If the distance between A and B is 5 km, what is the car\'s total displacement?', 'options' => [['text' => '10 km.', 'is_correct' => false], ['text' => '5 km.', 'is_correct' => false], ['text' => '0 km.', 'is_correct' => true], ['text' => '-5 km.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Applying'],
                    ['type' => 'essay', 'text' => 'A ball is thrown vertically upward (Free Fall). At the peak of its flight, what is its instantaneous velocity and acceleration? Explain why.', 'answer' => 'Velocity is zero because it momentarily stops before changing direction. Acceleration is 9.8 m/s² downward due to constant gravity acting on it throughout the flight.', 'points' => 5, 'domain' => 'Physics', 'bloom' => 'Analyzing'],
                ]
            ],
            // --- PHIL 1011 (Logic & Critical Thinking) ---
            [
                'course_code' => 'PHIL 1011',
                'chapter_title' => 'Chapter 5: Informal Fallacies',
                'topic_title' => 'Lesson 1-5 Categories',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'If a politician uses highly emotional language to bypass an audience\'s logic, which tool best helps a citizen resist this?', 'options' => [['text' => 'Memorizing historical dates.', 'is_correct' => false], ['text' => 'Using logic to disengage value claims from emotive meaning.', 'is_correct' => true], ['text' => 'Accepting the politician\'s "Authoritative Knowledge."', 'is_correct' => false], ['text' => 'Adopting a position of full-blown skepticism.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Logic', 'bloom' => 'Applying'],
                    ['type' => 'essay', 'text' => 'Evaluate a "Persuasive Definition" of taxation as "a procedure used by bureaucrats to rip off the people." Why is this considered an "instrument of persuasion" rather than an "honest assignment of meaning"?', 'answer' => 'It uses emotionally charged, biased language to manipulate the listener\'s opinion rather than neutrally defining the function or legal status of taxation.', 'points' => 5, 'domain' => 'Logic', 'bloom' => 'Evaluating'],
                ]
            ],
            // --- Psyc 1011 (Psychology) ---
            [
                'course_code' => 'Psyc 1011',
                'chapter_title' => 'Chapter 3: Learning and Theories of Learning',
                'topic_title' => '3.3 Theories',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'Which modern perspective emphasizes "Self-actualization" and the individual\'s "Free Will"?', 'options' => [['text' => 'Biological Perspective', 'is_correct' => false], ['text' => 'Cognitive Perspective', 'is_correct' => false], ['text' => 'Humanistic Perspective', 'is_correct' => true], ['text' => 'Psychodynamic Perspective', 'is_correct' => false]], 'points' => 1, 'domain' => 'Psychology', 'bloom' => 'Remembering'],
                    ['type' => 'essay', 'text' => 'Critique the Behavioral Perspective. What are the dangers of treating the human mind as a "Black Box" that ignores internal processes?', 'answer' => 'Ignoring internal processes overlooks complex cognitive factors like reasoning, motivation, and emotion, which are essential to fully explaining human behavior beyond simple stimulus-response pairings.', 'points' => 5, 'domain' => 'Psychology', 'bloom' => 'Evaluating'],
                ]
            ]
        ];

        DB::transaction(function () use ($data, $adminId) {
            foreach ($data as $entry) {
                // Precise lookup: Course -> Chapter -> Topic
                $topic = DB::table('topics')
                    ->join('chapters', 'topics.chapter_id', '=', 'chapters.id')
                    ->join('courses', 'chapters.course_id', '=', 'courses.id')
                    ->where('courses.code', $entry['course_code'])
                    ->where('chapters.name', $entry['chapter_title'])
                    ->where('topics.topic_name', $entry['topic_title'])
                    ->select('topics.id')
                    ->first();

                if (!$topic) {
                    \Log::warning("Topic not found for: {$entry['course_code']} - {$entry['chapter_title']} - {$entry['topic_title']}");
                    continue;
                }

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
