<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6KolfeEnglish2017QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ኮልፌ ቀራንዮ ክፍለ ከተማ የ6ኛ ክፍል እንግሊዝኛ ሞዴል ፈተና (2017 ዓ.ም)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6KolfeEnglish2017ExamSeeder first.");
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
            ['text' => 'Trees help us by giving us _________________.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'fruit', 'B' => 'wood', 'C' => 'fruit, wood, flowers and fuel', 'D' => 'fuel']],
            ['text' => 'Which months are suitable for planting trees ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'September and November', 'B' => 'February and March', 'C' => 'April and May', 'D' => 'June and July']],
            ['text' => 'Trees are beneficial to us in numerous ways. Numerous means ________________.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'some', 'B' => 'many', 'C' => 'little', 'D' => 'few']],
            ['text' => 'Which one of the following is grouped under national disaster ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'storms', 'B' => 'floods', 'C' => 'drought', 'D' => 'All']],
            ['text' => 'They ......(paragraph 1, line 3) refers to______________.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Trees', 'B' => 'Fruit', 'C' => 'Flowers', 'D' => 'Fuel']],
            ['text' => 'We can save our environment by ________________________.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'planting more trees', 'B' => 'cutting more trees', 'C' => 'using them excessively', 'D' => 'clearing Forest']],
            ['text' => 'Trees can be planted around ___________________.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'pounds', 'B' => 'riverbanks', 'C' => 'hillside', 'D' => 'All']],
            ['text' => 'What is tree plantation ? It is ____________________.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'planting a large number of trees', 'B' => 'cutting a large number of trees', 'C' => 'Reducing the amount of trees', 'D' => 'Clearing forests without reasons']],
            ['text' => 'I drink______________of water after having physical exercises.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'many', 'B' => 'few', 'C' => 'a few', 'D' => 'plenty']],
            ['text' => 'Farmers ____________crops.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'cultivate', 'B' => 'buys', 'C' => 'are', 'D' => 'has']],
            ['text' => 'A hazard is a safety hazard. Hazard means______________. (Note: Typo in original item 11)', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'risk', 'B' => 'safe', 'C' => 'relax', 'D' => 'honey']],
            ['text' => 'Drivers and pedestrians must obey traffic rules. Obey means_______________.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'refuse', 'B' => 'reject', 'C' => 'respect', 'D' => 'ignore']],
            ['text' => 'Ethiopia has a huge livestock population in Africa. Huge means____________.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'largest', 'B' => 'least', 'C' => 'lowest', 'D' => 'fewest']],
            ['text' => 'Plants__________us oxygen.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'gives', 'B' => 'gave', 'C' => 'give', 'D' => 'given']],
            ['text' => 'Hassen is as__________as his brother.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'strong', 'B' => 'stronger', 'C' => 'strongest', 'D' => 'stronger']],
            ['text' => 'She___________a newspaper now.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'is read', 'B' => 'is reading', 'C' => 'are reading', 'D' => 'read']],
            ['text' => 'Our teacher _____________gives us home work.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Can', 'B' => 'often', 'C' => 'could', 'D' => 'will']],
            ['text' => 'I____________to play with toy when I was child.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'use to', 'B' => 'use', 'C' => 'uses', 'D' => 'used to']],
            ['text' => 'He_________________for his exam.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'isn\'t studying', 'B' => 'is studying not', 'C' => 'not studying', 'D' => 'not is studding']],
            ['text' => 'She____________manage this problem easily.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'will', 'B' => 'is', 'C' => 'are', 'D' => 'have']],
            ['text' => 'Wheat is grown in many parts of Ethiopia. The underlined verb is_________________', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'active', 'B' => 'passive', 'C' => 'past', 'D' => 'perfect']],
            ['text' => 'You_____________put medicines in reach of children.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'must', 'B' => 'can', 'C' => 'mustn\'t', 'D' => 'might']],
            ['text' => 'She_______________in a bank.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'work', 'B' => 'works', 'C' => 'working', 'D' => 'is work']],
            ['text' => 'This is the____________weather I have ever experienced.', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'worse', 'B' => 'worst', 'C' => 'worser', 'D' => 'bad']],
            ['text' => 'How ______________ hours do you study every day?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'many', 'B' => 'much', 'C' => 'often', 'D' => 'little']],
            ['text' => 'You_____________practice if you want to be fluent in English.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'mustn’t', 'B' => 'haven\'t', 'C' => 'has to', 'D' => 'have to']],
            ['text' => '_____________are students.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'They', 'B' => 'Jemila', 'C' => 'He', 'D' => 'She']],
            ['text' => 'A : Hello, may I speak to Alem? B : ___________________________', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Yes, speaking.', 'B' => 'How are things?', 'C' => 'I\'m fine', 'D' => 'Good bye.']],
            ['text' => 'A:___________________________ B: Not bad.', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'See you later.', 'B' => 'It\'s a pleasure.', 'C' => 'Where are you from?', 'D' => 'How are things?']],
            ['text' => 'A : Do you like riding a bike? B : Yes, I __________riding a bike.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'likes', 'B' => 'don\'t like', 'C' => 'like', 'D' => 'dislike']],
            ['text' => 'A : Which animal do you like? B : I like Birds. Most of them have_____________________________________________', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'beautiful feathers and long tails.', 'B' => 'What are birds?', 'C' => 'I like birds.', 'D' => 'birds can fly.']],
            ['text' => 'A : Excuse me. How do I get the bus station? B : __________________________________________', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'I like travel by bus.', 'B' => 'Go along this road then turn left.', 'C' => 'I go to by bus.', 'D' => 'All']],
            ['text' => 'A : Would you rather eat pizza or a hamburger? B : ____________________________________________', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'I like bread.', 'B' => 'I eat Injera.', 'C' => 'I enjoy eating pasta.', 'D' => 'I \'d rather eat pizza than hamburger.']],
            ['text' => 'A : What are you doing now? B : _______________________________________', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'I\'m wash clothes.', 'B' => 'I washes clothes.', 'C' => 'I\'m washing my clothes.', 'D' => 'I washing clothes.']],
            ['text' => 'Choose the best rearrangement. effective/team/are/Honeybees/workers', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'Honeybees are effective team workers.', 'B' => 'team are Honeybees worker’s effective', 'C' => 'Honeybees effective are workers teams.', 'D' => 'Honeybees teams worker effective are.']],
            ['text' => 'Choose the best rearrangement. must/seatbelt/a/wear/you', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'You seatbelt a must wear.', 'B' => 'You must wear a seatbelt.', 'C' => 'You wear must a seatbelt.', 'D' => 'You seatbelt must a wear.']],
            ['text' => 'June , July_____________August are the summer seasons.', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'but', 'B' => 'is', 'C' => 'and', 'D' => 'or']],
            ['text' => 'Which do you like better, August__________October ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'or', 'B' => 'and', 'C' => 'but', 'D' => 'then']],
            ['text' => 'Choose the word which is spelt correctly.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'celebration', 'B' => 'calibration', 'C' => 'calabration', 'D' => 'celbration']],
            ['text' => 'Choose the word which is spelt correctly.', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct answer following standard English language conventions.', 'options' => ['A' => 'mountain', 'B' => 'mountin', 'C' => 'mountan', 'D' => 'mntain']],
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
