<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaMath2017QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል ሂሳብ ሞዴል ፈተና (ጥር 2017)';
        $examId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if (! $examId) {
            $this->command->error("Exam '$examTitle' not found. Run Grade6AradaMath2017ExamSeeder first.");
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

        $topicId = DB::table('topics')->where('topic_name', 'Mathematics')->value('id');
        if (! $topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => 'Mathematics',
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $questions = [
            ['text' => 'ከሚከተለው የመለኪያ ምድቦች መካከል ዝቅተኛ መለኪያ ምድብ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => 'ኪሎ ሜትር', 'B' => 'ሳንቲ ሜትር', 'C' => 'ሚሊ ሜትር', 'D' => 'ሜትር']],
            ['text' => 'የይዘት ልኬት የሚገለጸው ምድብ የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => 'ካሬ', 'B' => 'ሄክታር', 'C' => 'ኪቢክ ሜትር', 'D' => 'ሜትር ካሬ']],
            ['text' => '9 ሜ² ወደ ሳንቲ ሜ² ሲቀየር መልሱ ስንት ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '30,000', 'B' => '90,000', 'C' => '9,000', 'D' => '0.00009']],
            ['text' => 'የለስሊሳ መጠጥ ሳጥኖች ርዝመታቸው 8 ሳጥን፣ ወርዳቸው 9 ሳጥን እና ከፍታቸው 5 ሳጥን ቢሆን በአጠቃላይ ስንት ሳጥኖች አሉ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '22', 'B' => '226', 'C' => '260', 'D' => '360']],
            ['text' => 'ህገወጥ ክፍልፋይ የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '120/231', 'B' => '234/123', 'C' => '105/145', 'D' => '130/209']],
            ['text' => '2 4/9 = ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '12/9', 'B' => '22/9', 'C' => '4/19', 'D' => '8/3']],
            ['text' => '13/6 + 23/3 እኩል ምን ይሆናል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '59/6', 'B' => '50/18', 'C' => '33/6', 'D' => '23/6']],
            ['text' => '2 3/12 − 3/4 = ?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '4/6', 'B' => '6/5', 'C' => '3/2', 'D' => '-1/2']],
            ['text' => '40/9 × 15/4 = ?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '35/36', 'B' => '15/18', 'C' => '25/3', 'D' => '50/3']],
            ['text' => '8/10 = ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '0.4', 'B' => '0.8', 'C' => '25/3', 'D' => '50/3']],
            ['text' => 'በታች የታዘዘው “1.5” የሚያመለክተው ፊደል የቱ ነው? 0 — ሸ — 1 — ቀ — 2 — በ — 3 — ተ', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => 'በ', 'B' => 'ሸ', 'C' => 'ተ', 'D' => 'ቀ']],
            ['text' => '2.234 + 0.36 = ?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '2.594', 'B' => '0.594', 'C' => '3.559', 'D' => '6.450']],
            ['text' => '5.23 × 2.43 = ?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '12.345', 'B' => '12.7089', 'C' => '14.23', 'D' => '15.6034']],
            ['text' => '3125/1000 በአስርዮሽ ሲገለፅ ከየቱ ጋር እኩል ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '2.34', 'B' => '5.123', 'C' => '3.125', 'D' => '2.125']],
            ['text' => '0.65 በክፍልፋይ ሲገለፅ ከየቱ ጋር እኩል ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '65/1000', 'B' => '65/10', 'C' => '65/10,000', 'D' => '65/100']],
            ['text' => 'ከሚከተሉት ቁጥሮች መካከል ትንሹ ኢ-ተጋማሽ ቁጥር ማን ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '9', 'B' => '1', 'C' => '3', 'D' => '5']],
            ['text' => 'ከሚከተሉት ሙሉ ቁጥሮች መካከል በ7 የሚካፈለው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '421', 'B' => '1,340', 'C' => '1,141', 'D' => '157']],
            ['text' => 'ከሚከተሉት ዓረፍተ ነገሮች መካከል ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '13 የ169 አካፋይ ነው', 'B' => '9 የ169 አካፋይ ነው', 'C' => '11 የ121 አካፋይ ነው', 'D' => '7 የ147 አካፋይ ነው']],
            ['text' => '136 በብቸኛ ትንታኔ ሲገለፅ ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '2³ × 17', 'B' => '17 × 2²', 'C' => '2² × 7²', 'D' => '2² × 7']],
            ['text' => 'ከተሰጡት አማራጮች ውስጥ ብቸኛ እና ተተንታኝ ቁጥር ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '4', 'B' => '1', 'C' => '2', 'D' => '3']],
            ['text' => 'የሁለት ቁጥሮች ውጤት 2,880 ቢሆን እና ትንሹ የጋራ ብዜታቸው 240 ቢሆን ትልቁ የጋራ አካፋያቸው ስንት ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '24', 'B' => '32', 'C' => '30', 'D' => '12']],
            ['text' => '81/45 በዝቅተኛ ሂሳባዊ ቃል ሲገለፅ ምን ይሆናል?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '5/9', 'B' => '9/4', 'C' => '4/9', 'D' => '9/5']],
            ['text' => 'ከሚከተለው ውስጥ ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '3 2/5 = 3.4', 'B' => '5 3/4 = 6.75', 'C' => '4 1/5 = 4.45', 'D' => '7 3/4 = 7.25']],
            ['text' => 'ከሚከተለው ውስጥ ትክክል የሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'D', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '0.23 = 23%', 'B' => '0.431 = 431%', 'C' => '2.35 = 35%', 'D' => '0.53 = 53%']],
            ['text' => 'ከተሰጡት አማራጮች ውስጥ ትክክል ያልሆነው የቱ ነው?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '9/10 < 8/10', 'B' => '7/6 > 8/7', 'C' => '9/5 > 6/4', 'D' => '5/7 > 3/5']],
            ['text' => 'በአራዳ ከተማ በ2016 ዓ.ም 2,500,000 ችግኞች ተተከሉ። ከዚህ 1,900,000 ችግኞች ቢፀድቁ ፐርሰንቱ ስንት ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '80%', 'B' => '85%', 'C' => '76%', 'D' => '90%']],
            ['text' => 'ሜሮን ለጓደኞቿ 3 1/2 ኪ.ግ ብርቱኳን፣ 4.50 ኪ.ግ ማንጎ እና 3.25 ኪ.ግ ሙዝ ሰጠች። በጠቅላላ ስንት ኪ.ግ ፍራፍሬ ሰጠች?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '11.25 ኪ.ግ', 'B' => '8.25 ኪ.ግ', 'C' => '10.25 ኪ.ግ', 'D' => '11.50 ኪ.ግ']],
            ['text' => 'አለሙ 120/7 ሜትር ርዝመት ያለውን የኤሌክትሪክ ገመድ ሁለት ቆረጣቸው። የአንደኛው ቁራጭ ርዝመት 10.39 ሜትር ቢሆን ሁለተኛው ቁራጭ ገመድ ምን ያህል ርዝመት ይኖረዋል?', 'type' => 'multiple_choice', 'answer' => 'B', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '5.85 ሜትር', 'B' => '6.75 ሜትር', 'C' => '4.58 ሜትር', 'D' => '7.65 ሜትር']],
            ['text' => 'የ6/9 እና 0.65 ውጤት ስንት ነው?', 'type' => 'multiple_choice', 'answer' => 'C', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '39/3', 'B' => '3/39', 'C' => '13/30', 'D' => '3/13']],
            ['text' => 'ሙሉ ቁጥር 3,030,000 በአስር ርቢ ሲገለፅ ምን ይሆናል?', 'type' => 'multiple_choice', 'answer' => 'A', 'explanation' => 'This is the correct mathematical answer.', 'options' => ['A' => '3.03 × 10⁶', 'B' => '3.03 × 10⁵', 'C' => '3.03 × 10⁵', 'D' => '3 × 10⁶']],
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
