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

        // Data structure matching the database schema and curriculum coverage
        $data = [
            // --- FLEn 1011 (Communicative English Language Skills I) ---
            [
                'course_code' => 'FLEn 1011',
                'chapter_title' => 'Unit 1: Study Skills',
                'topic_title' => '1.1 Listening',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A student is listening to a lecture and finds they are unable to keep up with the speed of the speaker. According to the module, which behavior is the most likely cause of this failure?', 'options' => [['text' => 'Using unique symbols.', 'is_correct' => false], ['text' => 'Attempting to record verbatim.', 'is_correct' => true], ['text' => 'Sitting in the front row.', 'is_correct' => false], ['text' => 'Focusing on introduction.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Understanding'],
                    ['type' => 'mcq', 'text' => 'Which study strategy helps a student "get an indication of the structure" of a lecture?', 'options' => [['text' => 'Reviewing notes as soon as possible after class.', 'is_correct' => false], ['text' => 'Listening carefully to the introduction.', 'is_correct' => true], ['text' => 'Looking for cues from the lecturer\'s body language.', 'is_correct' => false], ['text' => 'Reading the subject material after the lecture is over.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Understanding'],
                ]
            ],
            // --- Phys 1011 (General Physics) ---
            [
                'course_code' => 'Phys 1011',
                'chapter_title' => 'Chapter 2: Kinematics and Dynamics of Particles',
                'topic_title' => '2.1 Kinematics in One and Two Dimensions',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A car travels from point A to B and back to A. If the distance between A and B is 5 km, what is the car\'s total displacement?', 'options' => [['text' => '10 km.', 'is_correct' => false], ['text' => '5 km.', 'is_correct' => false], ['text' => '0 km.', 'is_correct' => true], ['text' => '-5 km.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Applying'],
                    ['type' => 'mcq', 'text' => 'In a velocity-time graph, the area under the curve represents:', 'options' => [['text' => 'Acceleration.', 'is_correct' => false], ['text' => 'Displacement.', 'is_correct' => true], ['text' => 'Force.', 'is_correct' => false], ['text' => 'Momentum.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Understanding'],
                ]
            ],
            // --- PHIL 1011 (Logic and Critical Thinking) ---
            [
                'course_code' => 'PHIL 1011',
                'chapter_title' => 'Chapter 2: Basic Concepts of Logic',
                'topic_title' => 'Lesson 1-2 Arguments',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'According to the module, what is the "primary goal" of an argumentative passage that distinguishes it from other types of discourse?', 'options' => [['text' => 'To entertain the audience.', 'is_correct' => false], ['text' => 'To provide historical facts.', 'is_correct' => false], ['text' => 'To prove or justify a specific claim.', 'is_correct' => true], ['text' => 'To express strong personal emotions.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Logic', 'bloom' => 'Remembering'],
                    ['type' => 'mcq', 'text' => 'In logic, a Proposition (or statement) is defined as a sentence that:', 'options' => [['text' => 'Is always factually true.', 'is_correct' => false], ['text' => 'Asks a meaningful philosophical question.', 'is_correct' => false], ['text' => 'Has a truth value (it is either true or false).', 'is_correct' => true], ['text' => 'Commands someone to perform an action.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Logic', 'bloom' => 'Remembering'],
                ]
            ],
            // --- GeES 1011 (Geography) ---
            [
                'course_code' => 'GeES 1011',
                'chapter_title' => 'Chapter 2: The Geology of Ethiopia and the Horn',
                'topic_title' => '2.2 Processes',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A geologist studying the formation of the Ethiopian Rift Valley focuses on "Endogenic forces." According to the module, what is the primary source of energy for these forces?', 'options' => [['text' => 'Solar radiation warming the crust.', 'is_correct' => false], ['text' => 'The internal heat of the earth.', 'is_correct' => true], ['text' => 'Atmospheric pressure changes.', 'is_correct' => false], ['text' => 'Tidal gravitational pull from the moon.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Geography', 'bloom' => 'Understanding'],
                    ['type' => 'mcq', 'text' => 'Which specific event during the Mesozoic Era led to the initial deposition of the Adigrat Sandstone?', 'options' => [['text' => 'The retreat (regression) of the sea from the highlands.', 'is_correct' => false], ['text' => 'The transgression (advancement) of the sea from the southeast.', 'is_correct' => true], ['text' => 'Massive volcanic eruptions.', 'is_correct' => false], ['text' => 'The total denudation of the Arabo-Ethiopian swell.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Geography', 'bloom' => 'Remembering'],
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
