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
            // --- FLEn 1011 (Natural) ---
            [
                'course_code' => 'FLEn 1011',
                'chapter_title' => 'Unit 1: Study Skills',
                'topic_title' => '1.1 Listening',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A student is listening to a lecture and finds they are unable to keep up with the speed of the speaker. According to the module, which behavior is the most likely cause of this failure?', 'options' => [['text' => 'Using unique symbols to represent complex terms.', 'is_correct' => false], ['text' => 'Attempting to record the speaker\'s words verbatim.', 'is_correct' => true], ['text' => 'Sitting in the front row to avoid visual distractions.', 'is_correct' => false], ['text' => 'Focusing on the lecture\'s introduction to identify the structure.', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Scenario Analysis: Your friend, Kedir, complains that he understands everything during the physics lecture but fails his exams because he "can\'t remember the details." Based on Unit 1, explain why his "listening-only" strategy is flawed and suggest three specific note-taking techniques to help him.', 'answer' => 'His strategy is flawed because listening without active note-taking leads to rapid forgetting. Techniques: (1) Use symbols/abbreviations, (2) Listen for lecture cues, (3) Review notes post-lecture.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'Which study strategy helps a student "get an indication of the structure" of a lecture?', 'options' => [['text' => 'Reviewing notes as soon as possible after class.', 'is_correct' => false], ['text' => 'Listening carefully to the introduction.', 'is_correct' => true], ['text' => 'Looking for cues from the lecturer\'s body language.', 'is_correct' => false], ['text' => 'Reading the subject material after the lecture is over.', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Reflective Critique: The module mentions that reading is a skill "often taken for granted." Explain why a university student might struggle if they continue to use the same reading "repertoire" they had in high school.', 'answer' => 'University-level reading requires deeper analysis and critical thinking rather than just superficial understanding used in high school.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'The word "transient" in the context of a lecture implies that:', 'options' => [['text' => 'The information is permanent and recorded for you.', 'is_correct' => false], ['text' => 'The spoken word disappears quickly and cannot be "re-heard" easily.', 'is_correct' => true], ['text' => 'The lecturer is moving from one room to another.', 'is_correct' => false], ['text' => 'The lecture material is extremely difficult to understand.', 'is_correct' => false]], 'points' => 1],
                ]
            ],
            // --- Phys 1011 (Natural) ---
            [
                'course_code' => 'Phys 1011',
                'chapter_title' => 'Chapter 1: Preliminaries',
                'topic_title' => '1.1 Physical Quantities & Measurement',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A researcher measures the length of a lab table as 1.50 meters. How many significant figures are in this measurement, and what does the final zero signify?', 'options' => [['text' => 'Two; the zero is just a placeholder.', 'is_correct' => false], ['text' => 'Three; the zero indicates the precision of the measuring tool.', 'is_correct' => true], ['text' => 'One; only the "1" is certain.', 'is_correct' => false], ['text' => 'Three; the zero is non-significant because it is to the right of the decimal.', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Analytical Thinking: Explain why physics is considered the "base for science." How does the act of "accurate measurement" distinguish physics from purely qualitative fields of study?', 'answer' => 'Physics provides the fundamental laws governing all matter and energy. Accurate measurement allows for mathematical verification and reproducibility, unlike qualitative fields.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'Which of the following is a "Basic Physical Quantity" that cannot be expressed in terms of any other quantity?', 'options' => [['text' => 'Force', 'is_correct' => false], ['text' => 'Temperature', 'is_correct' => true], ['text' => 'Energy', 'is_correct' => false], ['text' => 'Pressure', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Measurement Scenario: You are using a meter stick (analog) to measure a piece of wood. You record the length as 5.7 cm. Explain why this measurement implies an uncertainty of 0.05 cm and how you would state this in the "preferred form."', 'answer' => 'Analog uncertainty is typically half the smallest division. With a 0.1 cm scale, uncertainty is 0.05 cm. Stated as (5.7 ± 0.05) cm.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'You are asked to convert the speed of a car from 72 km/hr to m/s. What is the correct result?', 'options' => [['text' => '20 m/s', 'is_correct' => true], ['text' => '25 m/s', 'is_correct' => false], ['text' => '15 m/s', 'is_correct' => false], ['text' => '30 m/s', 'is_correct' => false]], 'points' => 1],
                ]
            ],
            // --- MATH 1011 (Social/Natural common) ---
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
            // --- SpSc 1011 ---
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
            // --- GeES 1011 ---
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
            ],
            // --- PHIL 1011 (Logic & Critical Thinking) ---
            [
                'course_code' => 'PHIL 1011',
                'chapter_title' => 'Chapter 1: Introducing Philosophy',
                'topic_title' => 'Lesson 1–2',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A professional chef is highly skilled at creating new recipes but has never questioned why certain flavor profiles are considered "good" or whether "taste" is objective. According to the Socratic understanding of wisdom, why is this chef not yet a philosopher?', 'options' => [['text' => 'They lack an encyclopedic knowledge of food history.', 'is_correct' => false], ['text' => 'They are an expert in a technical skill rather than a seeker of a "critical habit" and "reverence for truth."', 'is_correct' => true], ['text' => 'They have not mastered the "lektón" of culinary language.', 'is_correct' => false], ['text' => 'Wisdom is only found in academic settings, not kitchens.', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Scenario Analysis: You meet a student who says, "I don\'t need philosophy because I have common sense." Using the "Basic Features of Philosophy" section, explain why "having" a philosophy (informal sense) is insufficient for "doing" philosophy (formal sense).', 'answer' => 'Informal "common sense" philosophy is unexamined and often contradictory. Formal "doing" philosophy involves rigorous, structured, and critical analysis of our beliefs to ensure they are rationally defensible.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'If a student argues that "we cannot know anything for certain because our senses are often undependable," which specific epistemological position are they adopting?', 'options' => [['text' => 'Rationalism', 'is_correct' => false], ['text' => 'Empiricism', 'is_correct' => false], ['text' => 'Skepticism', 'is_correct' => true], ['text' => 'Axiology', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Contrast Rationalism and Empiricism. Provide a real-life example of a truth that a Rationalist would claim we know "independently of sensory experience."', 'answer' => 'Rationalism claims knowledge comes from reason/logic (e.g., "A triangle has three sides" is known by definition of a triangle). Empiricism claims knowledge comes from sensory experience (e.g., "The wall is white" is known by observing it).', 'points' => 5],
                ]
            ],
            // --- Psyc 1011 (General Psychology) ---
            [
                'course_code' => 'Psyc 1011',
                'chapter_title' => 'Chapter 1: Essence of Psychology',
                'topic_title' => '1.1-1.3 Overview/History',
                'questions' => [
                    ['type' => 'mcq', 'text' => 'A freshman student believes a psychologist is "someone who reads palms and tells the future." According to the "Scientific Definition" in the module, which core aspect of psychology is this student ignoring?', 'options' => [['text' => 'The study of the soul.', 'is_correct' => false], ['text' => 'The use of scientific methods and empirical data.', 'is_correct' => true], ['text' => 'The focus on overt behavior only.', 'is_correct' => false], ['text' => 'The historical roots in palmistry.', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Distinguish between Behavior and Mental Processes. Why does the module specify that "Talking" is an overt behavior while "Thinking" is a covert process?', 'answer' => 'Overt behaviors are directly observable (e.g., talking). Covert processes are internal, private experiences (e.g., thinking) that must be inferred from behavior.', 'points' => 5],
                    ['type' => 'mcq', 'text' => 'Who is officially considered the "Father of Modern Psychology" due to his establishment of the first psychology lab in 1879?', 'options' => [['text' => 'Sigmund Freud', 'is_correct' => false], ['text' => 'William James', 'is_correct' => false], ['text' => 'Wilhelm Wundt', 'is_correct' => true], ['text' => 'John B. Watson', 'is_correct' => false]], 'points' => 1],
                    ['type' => 'essay', 'text' => 'Imagine you are a counselor working with a student who is failing their classes. Describe how you would apply the four goals of psychology (Description, Explanation, Prediction, and Control) to help them.', 'answer' => 'Description: Observe the failing grades/habits. Explanation: Interview them to find out they are addicted to social media. Prediction: Without intervention, they will fail the semester. Control: Implement a time-management plan to change the outcome.', 'points' => 5],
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
