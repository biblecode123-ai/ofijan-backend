<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\EssayAnswer;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FreshmanQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role_id', 1)->first()?->id ?? User::first()?->id ?? 1;

        $data = [
            // --- Mathematics for Natural Sciences ---
            [
                'course_code' => 'MATH 1011',
                'chapter_title' => 'Chapter 1: Logic & Sets',
                'topic_title' => '1.1 Propositional Logic',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A historian finds an ancient scroll stating, "Emperor Menelik ate chicken soup the night after the battle of Adwa." According to the module, why is this a proposition even if we cannot verify it?', 'options' => [['text' => 'Because it is written in a scroll.', 'is_correct' => false], ['text' => 'Because it is an exclamation.', 'is_correct' => false], ['text' => 'Because it is either true or false by its very form.', 'is_correct' => true], ['text' => 'Because it is a historical command.', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'A student claims that the sentence "What is your name?" is a proposition because they can answer it. Using Definition 1.1, prove them wrong.', 'answer' => 'A proposition must be a declarative statement that can be assigned a truth value (True or False). "What is your name?" is an interrogative sentence, not a declarative one, therefore it cannot be a proposition.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'Which law of logic allows you to rewrite ¬(p ∧ q) as ¬p ∨ ¬q?', 'options' => [['text' => 'Idempotent Law', 'is_correct' => false], ['text' => 'Commutative Law', 'is_correct' => false], ['text' => 'De Morgan’s Law', 'is_correct' => true], ['text' => 'Associative Law', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Explain why the implication "If 2+2=5, then the moon is made of cheese" is considered True in propositional logic.', 'answer' => 'In propositional logic, an implication (p → q) is defined to be True if the antecedent (p) is False, regardless of the truth value of the consequent (q). Since "2+2=5" is False, the entire statement is vacuously true.', 'points' => 5],
                ]
            ],
            // --- Physical Fitness ---
            [
                'course_code' => 'SpSc 1011',
                'chapter_title' => 'Unit 1: Concepts',
                'topic_title' => '1.1 Terminology',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A farmer plowing his field all day is performing:', 'options' => [['text' => 'Exercise', 'is_correct' => false], ['text' => 'Physical Activity (PA)', 'is_correct' => true], ['text' => 'Sport', 'is_correct' => false], ['text' => 'Skill-related fitness', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'An office worker walks 10 minutes to the bus every day. Explain why this is Physical Activity but not Exercise according to the module.', 'answer' => 'Physical activity refers to any bodily movement produced by skeletal muscles that results in energy expenditure. Exercise is a specific sub-category of physical activity that is planned, structured, and repetitive, aimed at improving physical fitness.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'The "Use it or lose it" concept refers to which principle?', 'options' => [['text' => 'Specificity', 'is_correct' => false], ['text' => 'Individual Differences', 'is_correct' => false], ['text' => 'Reversibility', 'is_correct' => true], ['text' => 'Periodization', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Why is "Rest" considered a fundamental principle of fitness training rather than just "laziness"?', 'answer' => 'Rest is essential for recovery, during which the body repairs tissues damaged by exercise and builds adaptation (gains) to the stress imposed, allowing for further improvement in future sessions.', 'points' => 5],
                ]
            ],
            // --- Geography ---
            [
                'course_code' => 'GeES 1011',
                'chapter_title' => 'Chapter 1: Introduction',
                'topic_title' => '1.1 Geography Basics',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A geographer studying how the distribution of coffee farms is spread across the Earth is using which approach?', 'options' => [['text' => 'Regional', 'is_correct' => false], ['text' => 'Topical (Systematic)', 'is_correct' => true], ['text' => 'Historical', 'is_correct' => false], ['text' => 'Political', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Explain the difference between studying "Ethiopian Agriculture" (Topical) versus studying "Geography of the Rift Valley" (Regional).', 'answer' => 'A topical approach focuses on a single phenomenon (like agriculture) and studies its distribution globally or across a larger area. A regional approach focuses on a specific geographic area (like the Rift Valley) and studies all aspects of its geography within that area.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'Which shape is generally considered the most ideal for national unity and defense, and is the category Ethiopia belongs to?', 'options' => [['text' => 'Elongated', 'is_correct' => false], ['text' => 'Fragmented', 'is_correct' => false], ['text' => 'Compact', 'is_correct' => true], ['text' => 'Perforated', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Analyze the socioeconomic and political advantages of Ethiopia’s "compact" shape compared to an "elongated" country.', 'answer' => 'A compact shape allows for easier administrative control, better transportation connectivity, and more efficient defense of borders, whereas an elongated country faces challenges with communication and unity across large distances.', 'points' => 5],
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

                if (!$topic) continue;

                foreach ($entry['questions'] as $qData) {
                    $question = Question::create([
                        'question_text' => $qData['text'],
                        'question_type' => $qData['type'] === 'mcq' ? 'multiple_choice' : 'essay',
                        'topic_id'      => $topic->id,
                        'created_by'    => $adminId,
                        'approved'      => true,
                        'points'        => $qData['points'],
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
