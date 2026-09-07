<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaEnglishQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል እንግሊዝኛ ሞዴል ፈተና (ጥር 2017)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6AradaEnglishExamSeeder first.");
            return;
        }

        // Idempotency: skip if questions already exist for this exam
        $existingCount = DB::table('exam_questions')->where('exam_id', $examId)->count();
        if ($existingCount > 0) {
            $this->command->info("Questions for '$examTitle' already exist (" . $existingCount . ' questions). Skipping.');
            return;
        }

        $createdBy = 1;
        $now = now();

        $topicId = DB::table('topics')->where('topic_name', 'English')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'English',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            ['text' => 'It is truly amazing what a guide dog can do. The meaning of the underlined word is _____ .', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Surprise', 'B' => 'stupid', 'C' => 'boring', 'D' => 'senseless']],
            ['text' => 'Which one of the following is the importance of the guide dog?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'To help people who are able to see.', 'B' => 'To help people who hear.', 'C' => 'To help people who are unable to see.', 'D' => 'To help people who fly.']],
            ['text' => 'Paragraph "1" mainly focuses on ___________ .', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'The importance of guide dogs', 'B' => 'Where does the guide dog spend its time', 'C' => 'The feeding habits of guide dogs', 'D' => 'All are possible answers.']],
            ['text' => '"Its job is to help people…" "Its" in paragraph 1 refers to __________.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'People', 'B' => 'pet dogs', 'C' => 'a guide dog', 'D' => 'animals']],
            ['text' => 'Which dogs are kinds of dogs that are special?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Pet dogs', 'B' => 'guide dogs', 'C' => 'a guide dog', 'D' => 'animals']],
            ['text' => 'A guide dog usually wears _____________.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Cotton clothes', 'B' => 'harness', 'C' => 'different clothes', 'D' => 'Jacket']],
            ['text' => 'What is the main idea of paragraph 1?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'A guide dog is a special kind of pet that walks.', 'B' => 'A guide dog usually wears a harness.', 'C' => 'Others might bark or pull their owner’s hand towards the telephone.', 'D' => 'The harness fits around the dog.']],
            ['text' => 'My sister needs to look at the huge picture here.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'extremely large', 'B' => 'short', 'C' => 'young', 'D' => 'tiny']],
            ['text' => 'I would have plenty of time to get home before my parents arrived.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'minimal', 'B' => 'a lot of', 'C' => 'inadequacy', 'D' => 'insufficiency']],
            ['text' => 'The students must obey the rules and regulations of the school.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'refuse', 'B' => 'disobey', 'C' => 'respect', 'D' => 'disagree']],
            ['text' => 'Most farmers in our country cultivate yields such as wheat, teff and maize to grow the production.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'uncultivate', 'B' => 'harvest', 'C' => 'till', 'D' => 'watered']],
            ['text' => 'The busy traffic entrance was a hazard to pedestrians.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'risk', 'B' => 'keep safe', 'C' => 'protection', 'D' => 'guard']],
            ['text' => 'Which of the following sentences is written in the simple present tense to describe a general truth?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Where do you work?', 'B' => 'I play Gebet\'a and Genna.', 'C' => 'My friend learns at elementary school.', 'D' => 'The sun rises in the east.']],
            ['text' => 'Dire Dawa is as _________________ as Jijiga.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'hottest', 'B' => 'hotter', 'C' => 'than hotter', 'D' => 'hot']],
            ['text' => 'The student ______________ on the board right now.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'are writing', 'B' => 'is writing', 'C' => 'writes', 'D' => 'write']],
            ['text' => 'Lemessa speaks English now, but he ____________ it when he was young.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'didn’t used to speak', 'B' => 'not used to speak', 'C' => 'didn\'t use to speak', 'D' => 'didn\'t uses to speak']],
            ['text' => 'Which one is the negative form of the following sentence? He is cleaning the compound.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'He do not cleaning the compound.', 'B' => 'He is not cleaning the compound.', 'C' => 'Is he cleaning the compound?', 'D' => 'He is cleaning the compound.']],
            ['text' => 'The athlete __________________ with the college track team next month.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'trains', 'B' => 'train', 'C' => 'trained', 'D' => 'will train']],
            ['text' => 'Mr. Mogos always gets to the class on time. He is _________ late for lesson.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'never', 'B' => 'often', 'C' => 'usually', 'D' => 'always']],
            ['text' => 'If she won a lot of money, she ––––––––––– build a big house for her family.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'my', 'B' => 'will', 'C' => 'can', 'D' => 'would']],
            ['text' => 'Active voice: Sifan writes the letter. Passive voice: The letter ________________ by Sifan.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'is written', 'B' => 'are written', 'C' => 'is writing', 'D' => 'is writing']],
            ['text' => 'When driving a car, you_______________ drink alcohol.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'must', 'B' => 'must not', 'C' => 'may', 'D' => 'might']],
            ['text' => '___________ was someone who became a champion in basket.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'He', 'B' => 'His', 'C' => 'Him', 'D' => 'He\'s']],
            ['text' => 'The Commercial Bank of Ethiopia building in Addis Ababa is the _____________________ building in Ethiopia.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'more taller', 'B' => 'most tallest', 'C' => 'tallest', 'D' => 'the tallest']],
            ['text' => 'Wow! Look at that! How ________________ books do you have on your shelf?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'much', 'B' => 'many', 'C' => 'a little', 'D' => 'any']],
            ['text' => 'Students ________________ respect traffic rules while crossing roads.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'may', 'B' => 'have to', 'C' => 'can', 'D' => 'will']],
            ['text' => 'Fatuma is a farmer; ______________ have a little lamb and get a good tax deduction.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'her', 'B' => 'her\'s', 'C' => 'She', 'D' => 'He']],
            ['text' => 'Teacher: What does your father do for a living? Student: ------------------------------------', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'He is a merchant.', 'B' => 'He lives in Adama.', 'C' => 'He works very hard.', 'D' => 'He is in a cafe.']],
            ['text' => 'Meaza: Do you like chocolate? Robel: ---------------------------------', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Yes, I don\'t.', 'B' => 'No, I do.', 'C' => 'Yes, I do.', 'D' => 'No, I didn\'t.']],
            ['text' => 'Beni: Hi, excuse me! I\'m trying to find the museum. Can you give me directions? Nati: ____________________', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Go ahead this street and take turn left.', 'B' => 'I\'m going to Mallory street.', 'C' => 'Where is the city park?', 'D' => 'You\'re welcome.']],
            ['text' => 'Mother: ------------------------------------ Son: I prefer milk better than tea.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Can I take your order?', 'B' => 'What do you want to eat?', 'C' => 'Which do you prefer, milk or tea?', 'D' => 'What do you eat today?']],
            ['text' => 'Awol: Hi, Yared! What are you doing? Yared: I __________________________ to the supermarket.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'going', 'B' => 'go', 'C' => 'are going', 'D' => 'am going']],
            ['text' => 'Teacher: Have you done your homework? Student: _______________________', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Yes, I haven’t.', 'B' => 'No, I have.', 'C' => 'Yes, I have.', 'D' => 'No, I hadn’t.']],
            ['text' => 'Dad: What time is it now? Son: --------------------------', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'It is costly.', 'B' => 'It is made up of gold.', 'C' => 'It is ten to ten.', 'D' => 'It costs 3500 birr.']],
            ['text' => 'Choose the best rearrangement of the jumbled words. make / did / coffee / she ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'She did make coffee?', 'B' => 'Did she make coffee?', 'C' => 'She coffee did make?', 'D' => 'She make coffee did?']],
            ['text' => 'Choose the best rearrangement of the jumbled words. Has / she / hair / brown / long.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'She has long brown hair.', 'B' => 'She has brown long hair.', 'C' => 'Has she long brown hair.', 'D' => 'Has she brown long hair.']],
            ['text' => 'Many people think advertisements are harmful, _______ sometimes they can be very helpful.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'and', 'B' => 'but', 'C' => 'or', 'D' => 'so']],
            ['text' => 'Should we go swimming at the beach __________ the pool?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'but', 'B' => 'and', 'C' => 'or', 'D' => 'so']],
            ['text' => 'Choose the word which is spelt correctly.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Environment', 'B' => 'Envirronment', 'C' => 'Enviroment', 'D' => 'Envirement']],
            ['text' => 'Choose the word which is spelt correctly.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Libery', 'B' => 'Library', 'C' => 'Libary', 'D' => 'Librerye']],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'answer' => $q['answer'],
                'bloom_level' => 'apply',
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => $createdBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('exam_questions')->insertOrIgnore([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($q['options'] as $key => $optText) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $optText,
                    'is_correct' => ($key == $q['answer']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
