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
            // --- FLEn 1012 (English II) ---
            [
                'course_code' => 'FLEn 1012',
                'chapter_title' => 'Unit 1',
                'topic_title' => 'Reading',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A European tourist decides to visit the Mursi people to understand their unique traditions first-hand. According to the unit, this specific type of travel is categorized as:', 'options' => [['text' => 'The Grand Tour.', 'is_correct' => false], ['text' => 'Eco-tourism.', 'is_correct' => false], ['text' => 'Cultural tourism.', 'is_correct' => true], ['text' => 'Advance guarding.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Remembering'],
                    ['type' => 'mcq', 'text' => 'In the lecture on tourism, the term "advance guards" refers to:', 'options' => [['text' => 'Military personnel.', 'is_correct' => false], ['text' => 'The first travelers who explore new cultural destinations.', 'is_correct' => true], ['text' => 'Tour guides.', 'is_correct' => false], ['text' => 'Digital maps.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Understanding'],
                    ['type' => 'mcq', 'text' => 'Which of the following sentences correctly demonstrates the Past Perfect tense?', 'options' => [['text' => 'Larry saw the film.', 'is_correct' => false], ['text' => 'Larry has seen the film.', 'is_correct' => false], ['text' => 'After Larry had seen the film, he decided to buy the book.', 'is_correct' => true], ['text' => 'Larry sees the film after.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Communication Skills', 'bloom' => 'Applying'],
                ]
            ],
            // --- Phys 1011 (Physics Chapter 3) ---
            [
                'course_code' => 'Phys 1011',
                'chapter_title' => 'Chapter 3: Fluid Mechanics',
                'topic_title' => '3.1 Bulk Matter',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A steel wire is stretched by a heavy load. The ratio of the force magnitude to the cross-sectional area is defined as:', 'options' => [['text' => 'Strain.', 'is_correct' => false], ['text' => 'Stress.', 'is_correct' => true], ['text' => 'Modulus.', 'is_correct' => false], ['text' => 'Density.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Remembering'],
                    ['type' => 'mcq', 'text' => 'Pascal’s Principle states that pressure applied to a confined fluid is:', 'options' => [['text' => 'Lost over distance.', 'is_correct' => false], ['text' => 'Transmitted equally to all regions of the fluid and the container walls.', 'is_correct' => true], ['text' => 'Dependent on container shape.', 'is_correct' => false], ['text' => 'Only effective in vertical pipes.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Understanding'],
                    ['type' => 'mcq', 'text' => 'Archimedes’ Principle states that the buoyant force on an object is equal to:', 'options' => [['text' => 'The weight of the object itself.', 'is_correct' => false], ['text' => 'The weight of the fluid displaced by the object.', 'is_correct' => true], ['text' => 'The density of the object.', 'is_correct' => false], ['text' => 'The atmospheric pressure.', 'is_correct' => false]], 'points' => 1, 'domain' => 'Physics', 'bloom' => 'Understanding'],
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
