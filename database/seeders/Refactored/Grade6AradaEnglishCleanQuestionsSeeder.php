<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaEnglishCleanQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል እንግሊዝኛ ሞዴል ፈተና (ንጹህ ስሪት)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6AradaEnglishCleanExamSeeder first.");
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
            ['text' => 'It is truly amazing what a guide dog can do. The meaning of the word “amazing” is ______.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Surprise', 'B' => 'Stupid', 'C' => 'Boring', 'D' => 'Senseless']],
            ['text' => 'Which one of the following is the importance of a guide dog?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'To help people who are able to see', 'B' => 'To help people who hear', 'C' => 'To help people who are unable to see', 'D' => 'To help people who fly']],
            ['text' => 'Paragraph 1 mainly focuses on ______.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'The importance of guide dogs', 'B' => 'Where the guide dog spends its time', 'C' => 'The feeding habits of guide dogs', 'D' => 'All are possible answers']],
            ['text' => '“Its job is to help people…” The word “Its” in paragraph 1 refers to ______.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'People', 'B' => 'Pet dogs', 'C' => 'A guide dog', 'D' => 'Animals']],
            ['text' => 'Which dogs are special kinds of dogs?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Pet dogs', 'B' => 'Guide dogs', 'C' => 'A guide dog', 'D' => 'Animals']],
            ['text' => 'A guide dog usually wears ______.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Cotton clothes', 'B' => 'Harness', 'C' => 'Different clothes', 'D' => 'Jacket']],
            ['text' => 'What is the main idea of paragraph 1?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'A guide dog is a special kind of pet that walks.', 'B' => 'A guide dog usually wears a harness.', 'C' => 'Others might bark or pull their owner’s hand towards the telephone.', 'D' => 'The harness fits around the dog.']],
            ['text' => 'My sister needs to look at the huge picture here. The meaning of “huge” is ______.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Extremely large', 'B' => 'Short', 'C' => 'Young', 'D' => 'Tiny']],
            ['text' => 'I would have plenty of time to get home before my parents arrived.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Minimal', 'B' => 'A lot of', 'C' => 'Inadequacy', 'D' => 'Insufficiency']],
            ['text' => 'The students must obey the rules and regulations of the school.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Refuse', 'B' => 'Disobey', 'C' => 'Respect', 'D' => 'Disagree']],
            ['text' => 'Most farmers in our country cultivate yields such as wheat, teff and maize.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Uncultivate', 'B' => 'Harvest', 'C' => 'Till', 'D' => 'Watered']],
            ['text' => 'The busy traffic entrance was a hazard to pedestrians.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Risk', 'B' => 'Keep safe', 'C' => 'Protection', 'D' => 'Guard']],
            ['text' => 'Which sentence is written in the simple present tense to describe a general truth?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Where do you work?', 'B' => 'I play Gebet’a and Genna.', 'C' => 'My friend learns at elementary school.', 'D' => 'The sun rises in the east.']],
            ['text' => 'Dire Dawa is as ______ as Jijiga.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Hottest', 'B' => 'Hotter', 'C' => 'Than hotter', 'D' => 'Hot']],
            ['text' => 'The student ______ on the board right now.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Are writing', 'B' => 'Is writing', 'C' => 'Writes', 'D' => 'Write']],
            ['text' => 'Lemessa speaks English now, but he ______ it when he was young.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Didn’t used to speak', 'B' => 'Not used to speak', 'C' => 'Didn’t use to speak', 'D' => 'Didn’t uses to speak']],
            ['text' => 'What is the negative form of: He is cleaning the compound.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'He do not cleaning the compound.', 'B' => 'He is not cleaning the compound.', 'C' => 'Is he cleaning the compound?', 'D' => 'He is cleaning the compound.']],
            ['text' => 'The athlete ______ with the college track team next month.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Trains', 'B' => 'Train', 'C' => 'Trained', 'D' => 'Will train']],
            ['text' => 'Mr. Mogos always gets to class on time. He is ______ late for lessons.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Never', 'B' => 'Often', 'C' => 'Usually', 'D' => 'Always']],
            ['text' => 'If she won a lot of money, she ______ build a big house.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'My', 'B' => 'Will', 'C' => 'Can', 'D' => 'Would']],
            ['text' => 'Passive voice: Sifan writes the letter. The letter ______ by Sifan.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Is written', 'B' => 'Are written', 'C' => 'Is writing', 'D' => 'Is writing']],
            ['text' => 'When driving a car, you ______ drink alcohol.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Must', 'B' => 'Must not', 'C' => 'May', 'D' => 'Might']],
            ['text' => '______ was someone who became a champion in basketball.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'He', 'B' => 'His', 'C' => 'Him', 'D' => 'He’s']],
            ['text' => 'The Commercial Bank of Ethiopia building in Addis Ababa is the ______ building in Ethiopia.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'More taller', 'B' => 'Most tallest', 'C' => 'Tallest', 'D' => 'The tallest']],
            ['text' => 'How ______ books do you have on your shelf?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Much', 'B' => 'Many', 'C' => 'A little', 'D' => 'Any']],
            ['text' => 'Students ______ respect traffic rules while crossing.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'May', 'B' => 'Have to', 'C' => 'Can', 'D' => 'Will']],
            ['text' => 'Fatuma is a farmer; ______ has a little lamb.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Her', 'B' => 'Her’s', 'C' => 'She', 'D' => 'He']],
            ['text' => 'Teacher: What does your father do for a living? Student: ______', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'He is a merchant.', 'B' => 'He lives in Adama.', 'C' => 'He works very hard.', 'D' => 'He is in a cafe.']],
            ['text' => 'Meaza: Do you like chocolate? Robel: ______', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Yes, I don\'t.', 'B' => 'No, I do.', 'C' => 'Yes, I do.', 'D' => 'No, I didn’t.']],
            ['text' => 'Beni: I’m trying to find the museum. Can you give me directions? Nati: ______', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Go ahead on this street and take a turn left.', 'B' => 'I\'m going to Mallory Street.', 'C' => 'Where is the city park?', 'D' => 'You\'re welcome.']],
            ['text' => 'Mother: ______ Son: I prefer milk better than tea.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Can I take your order?', 'B' => 'What do you want to eat?', 'C' => 'Which do you prefer, milk or tea?', 'D' => 'What do you eat today?']],
            ['text' => 'Awol: What are you doing? Yared: I ______ to the supermarket.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Going', 'B' => 'Go', 'C' => 'Are going', 'D' => 'Am going']],
            ['text' => 'Teacher: Have you done your homework? Student: ______', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Yes, I haven’t.', 'B' => 'No, I have.', 'C' => 'Yes, I have.', 'D' => 'No, I hadn’t.']],
            ['text' => 'Dad: What time is it now? Son: ______', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'It is costly.', 'B' => 'It is made up of gold.', 'C' => 'It is ten to ten.', 'D' => 'It costs 3500 birr.']],
            ['text' => 'Arrange the words correctly: make / did / coffee / she ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'She did make coffee?', 'B' => 'Did she make coffee?', 'C' => 'She coffee did make?', 'D' => 'She make coffee did?']],
            ['text' => 'Arrange the words correctly: Has / she / hair / brown / long.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'She has long brown hair.', 'B' => 'She has brown long hair.', 'C' => 'Has she long brown hair.', 'D' => 'Has she brown long hair.']],
            ['text' => 'Many people think advertisements are harmful, ______ sometimes they can be very helpful.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'And', 'B' => 'But', 'C' => 'Or', 'D' => 'So']],
            ['text' => 'Should we go swimming at the beach ______ the pool?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'But', 'B' => 'And', 'C' => 'Or', 'D' => 'So']],
            ['text' => 'Choose the correctly spelled word.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Environment', 'B' => 'Envirronment', 'C' => 'Enviroment', 'D' => 'Envirement']],
            ['text' => 'Choose the correctly spelled word.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Libery', 'B' => 'Library', 'C' => 'Libary', 'D' => 'Librerye']],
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

            // Fix the answer to be the text, not the option identifier
            $correctOption = DB::table('question_options')
                ->where('question_id', $questionId)
                ->where('is_correct', 1)
                ->value('option_text');
            DB::table('questions')->where('id', $questionId)->update(['answer' => $correctOption]);

            $order++;
        }

        $this->command->info("Seeded " . count($questions) . " questions for '$examTitle'.");
    }
}
