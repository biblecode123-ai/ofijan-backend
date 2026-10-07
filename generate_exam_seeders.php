<?php

// Script to generate two seeder files from the provided exam data
// Part 1: Questions 1-100
// Part 2: Questions 101-200

$inputFile = 'combined_exam_data.txt';
$content = file_get_contents($inputFile);

// Parse questions
preg_match_all('/(\d+)\.\s+(.*?)(?=\n\d+\.\s|\Z)/s', $content, $matches, PREG_SET_ORDER);

$questions = [];
foreach ($matches as $match) {
    $qNum = (int)$match[1];
    $block = $match[2];
    
    // Extract question text (everything before first option)
    if (preg_match('/(.*?)(?:A\.|a\.)/s', $block, $qm)) {
        $qText = trim($qm[1]);
    } else {
        $qText = '';
    }
    
    // Extract options
    $options = [];
    foreach (['A', 'B', 'C', 'D'] as $letter) {
        if (preg_match('/' . $letter . '\.\s*(.*?)(?:' . chr(ord($letter) + 1) . '\.|\Z)/s', $block, $om)) {
            $options[] = trim($om[1]);
        }
    }
    
    // Extract answer
    if (preg_match('/Answer:\s*([A-D])/i', $block, $am)) {
        $answer = strtoupper(trim($am[1]));
    } else {
        $answer = '';
    }
    
    // Extract explanation
    if (preg_match('/Explanation:\s*(.*?)(?:\n\n|\Z)/s', $block, $em)) {
        $explanation = trim($em[1]);
    } else {
        $explanation = '';
    }
    
    $questions[] = [
        'id' => $qNum,
        'question' => $qText,
        'options' => $options,
        'answer' => $answer,
        'explanation' => $explanation,
    ];
}

echo "Total questions parsed: " . count($questions) . "\n";

// Split into two parts
$part1 = array_slice($questions, 0, 100);
$part2 = array_slice($questions, 100, 100);

echo "Part 1: " . count($part1) . " questions\n";
echo "Part 2: " . count($part2) . " questions\n";

// Generate Part 1 seeder
$php1 = '<?php

namespace Database\\Seeders\\Academic;

use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\DB;

class PharmacyExamPart1Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10040;
        $deptId = DB::table(\'departments\')->where(\'name\', \'Pharmacy\')->value(\'id\');
        $categoryId = DB::table(\'exam_categories\')->where(\'slug\', 'exit-exam')->value(\'id\');

        if (!$deptId) {
            $this->command->error(\'Pharmacy department not found.\');
            return;
        }

        DB::table(\'courses\')->insertOrIgnore([
            [\'id\' => 240, \'code\' => \'PHRM-503\', \'name\' => \'Pharmacy Exam Part 1 (Q1-100)\', \'is_active\' => 1, \'created_at\' => now(), \'updated_at\' => now()],
        ]);

        DB::table(\'course_department\')->insertOrIgnore([
            [\'course_id\' => 240, \'department_id\' => $deptId, \'created_at\' => now(), \'updated_at\' => now()],
        ]);

        $this->command->info(\'Created/verified course: Pharmacy Exam Part 1 (Q1-100).\');

        DB::table(\'exams\')->updateOrInsert([\'id\' => $examId], [
            \'exam_title\' => \'Pharmacy Exam Part 1 (Questions 1-100)\',
            \'description\' => \'Pharmacy examination covering basic pharmaceutical sciences, ethics, and practice (Questions 1-100).\',
            \'category_id\' => $categoryId,
            \'department_id\' => $deptId,
            \'course_id\' => 240,
            \'total_time\' => 180,
            \'passing_percentage\' => 50,
            \'is_active\' => 1,
            \'created_by\' => 1,
            \'created_at\' => now(),
            \'updated_at\' => now(),
        ]);

        $questionIds = DB::table(\'exam_questions\')->where(\'exam_id\', $examId)->pluck(\'question_id\');
        DB::table(\'exam_questions\')->where(\'exam_id\', $examId)->delete();
        DB::table(\'questions\')->whereIn(\'id\', $questionIds)->delete();

        $questions = [
';

foreach ($part1 as $q) {
    $answerText = $q['options'][ord($q['answer']) - ord('A')];
    $php1 .= "            [\n";
    $php1 .= "                'question_text' => '" . addcslashes($q['question'], "'") . "',\n";
    $php1 .= "                'answer' => '" . addcslashes($answerText, "'") . "',\n";
    $php1 .= "                'explanation' => '" . addcslashes($q['explanation'], "'") . "',\n";
    $php1 .= "                'bloom_level' => 'understanding',\n";
    $php1 .= "                'options' => [\n";
    foreach ($q['options'] as $j => $opt) {
        $label = chr(ord('a') + $j);
        $isCorrect = ($label === strtolower($q['answer'])) ? 1 : 0;
        $php1 .= "                    ['option_label' => '$label', 'option_text' => '" . addcslashes($opt, "'") . "', 'is_correct' => $isCorrect],\n";
    }
    $php1 .= "                ]\n";
    $php1 .= "            ],\n";
}

$php1 .= '        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table(\'questions\')->insertGetId([
                \'question_text\' => $q[\'question_text\'],
                \'question_type\' => \'multiple_choice\',
                \'answer\' => $q[\'answer\'],
                \'explanation\' => $q[\'explanation\'],
                \'bloom_level\' => $q[\'bloom_level\'],
                \'approved\' => 1,
                \'points\' => 1,
                \'created_by\' => 1,
                \'created_at\' => now(),
                \'updated_at\' => now(),
            ]);

            foreach ($q[\'options\'] as $opt) {
                DB::table(\'question_options\')->insert([
                    \'question_id\' => $questionId,
                    \'option_label\' => $opt[\'option_label\'],
                    \'option_text\' => $opt[\'option_text\'],
                    \'is_correct\' => $opt[\'is_correct\'],
                    \'created_at\' => now(),
                    \'updated_at\' => now(),
                ]);
            }

            DB::table(\'exam_questions\')->insert([
                \'exam_id\' => $examId,
                \'question_id\' => $questionId,
                \'order_number\' => $order,
                \'points\' => 1,
                \'created_at\' => now(),
                \'updated_at\' => now(),
            ]);

            $order++;
        }

        $this->command->info("Seeded {$order} questions with options for Pharmacy Exam Part 1 (Q1-100).");
    }
}
';

file_put_contents('database/seeders/Academic/PharmacyExamPart1Seeder.php', $php1);
echo "Generated PharmacyExamPart1Seeder.php\n";

// Generate Part 2 seeder
$php2 = '<?php

namespace Database\\Seeders\\Academic;

use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\DB;

class PharmacyExamPart2Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10041;
        $deptId = DB::table(\'departments\')->where(\'name\', \'Pharmacy\')->value(\'id\');
        $categoryId = DB::table(\'exam_categories\')->where(\'slug\', 'exit-exam')->value(\'id\');

        if (!$deptId) {
            $this->command->error(\'Pharmacy department not found.\');
            return;
        }

        DB::table(\'courses\')->insertOrIgnore([
            [\'id\' => 241, \'code\' => \'PHRM-504\', \'name\' => \'Pharmacy Exam Part 2 (Q101-200)\', \'is_active\' => 1, \'created_at\' => now(), \'updated_at\' => now()],
        ]);

        DB::table(\'course_department\')->insertOrIgnore([
            [\'course_id\' => 241, \'department_id\' => $deptId, \'created_at\' => now(), \'updated_at\' => now()],
        ]);

        $this->command->info(\'Created/verified course: Pharmacy Exam Part 2 (Q101-200).\');

        DB::table(\'exams\')->updateOrInsert([\'id\' => $examId], [
            \'exam_title\' => \'Pharmacy Exam Part 2 (Questions 101-200)\',
            \'description\' => \'Pharmacy examination covering advanced pharmaceutical sciences, clinical pharmacy, and practice (Questions 101-200).\',
            \'category_id\' => $categoryId,
            \'department_id\' => $deptId,
            \'course_id\' => 241,
            \'total_time\' => 180,
            \'passing_percentage\' => 50,
            \'is_active\' => 1,
            \'created_by\' => 1,
            \'created_at\' => now(),
            \'updated_at\' => now(),
        ]);

        $questionIds = DB::table(\'exam_questions\')->where(\'exam_id\', $examId)->pluck(\'question_id\');
        DB::table(\'exam_questions\')->where(\'exam_id\', $examId)->delete();
        DB::table(\'questions\')->whereIn(\'id\', $questionIds)->delete();

        $questions = [
';

foreach ($part2 as $q) {
    $answerText = $q['options'][ord($q['answer']) - ord('A')];
    $php2 .= "            [\n";
    $php2 .= "                'question_text' => '" . addcslashes($q['question'], "'") . "',\n";
    $php2 .= "                'answer' => '" . addcslashes($answerText, "'") . "',\n";
    $php2 .= "                'explanation' => '" . addcslashes($q['explanation'], "'") . "',\n";
    $php2 .= "                'bloom_level' => 'understanding',\n";
    $php2 .= "                'options' => [\n";
    foreach ($q['options'] as $j => $opt) {
        $label = chr(ord('a') + $j);
        $isCorrect = ($label === strtolower($q['answer'])) ? 1 : 0;
        $php2 .= "                    ['option_label' => '$label', 'option_text' => '" . addcslashes($opt, "'") . "', 'is_correct' => $isCorrect],\n";
    }
    $php2 .= "                ]\n";
    $php2 .= "            ],\n";
}

$php2 .= '        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table(\'questions\')->insertGetId([
                \'question_text\' => $q[\'question_text\'],
                \'question_type\' => \'multiple_choice\',
                \'answer\' => $q[\'answer\'],
                \'explanation\' => $q[\'explanation\'],
                \'bloom_level\' => $q[\'bloom_level\'],
                \'approved\' => 1,
                \'points\' => 1,
                \'created_by\' => 1,
                \'created_at\' => now(),
                \'updated_at\' => now(),
            ]);

            foreach ($q[\'options\'] as $opt) {
                DB::table(\'question_options\')->insert([
                    \'question_id\' => $questionId,
                    \'option_label\' => $opt[\'option_label\'],
                    \'option_text\' => $opt[\'option_text\'],
                    \'is_correct\' => $opt[\'is_correct\'],
                    \'created_at\' => now(),
                    \'updated_at\' => now(),
                ]);
            }

            DB::table(\'exam_questions\')->insert([
                \'exam_id\' => $examId,
                \'question_id\' => $questionId,
                \'order_number\' => $order,
                \'points\' => 1,
                \'created_at\' => now(),
                \'updated_at\' => now(),
            ]);

            $order++;
        }

        $this->command->info("Seeded {$order} questions with options for Pharmacy Exam Part 2 (Q101-200).");
    }
}
';

file_put_contents('database/seeders/Academic/PharmacyExamPart2Seeder.php', $php2);
echo "Generated PharmacyExamPart2Seeder.php\n";
