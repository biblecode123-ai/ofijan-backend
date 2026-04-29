<?php

/**
 * Script to parse exam SQL files and generate Laravel Seeders.
 */

function parseSqlFile($filePath) {
    $content = file_get_contents($filePath);
    $data = [
        'exam' => null,
        'questions' => []
    ];

    // Find Exam Title
    if (preg_match("/INSERT INTO exams \(exam_title,.*VALUES \('([^']+)'/i", $content, $matches)) {
        $data['exam'] = $matches[1];
    }

    // Find Department ID if available
    $deptId = null;
    if (preg_match("/INSERT INTO exams \(.*department_id,.*VALUES \(.*, (\d+),/i", $content, $matches)) {
        $deptId = $matches[1];
    }

    // Split by questions
    // Pattern: INSERT INTO questions ... VALUES ... ;
    // This is tricky because questions can span multiple lines.
    // We'll look for SET @question_id or SET @q_id or just the INSERT statements.
    
    // Let's use a simpler approach: Extract all question inserts and option inserts
    $questions = [];
    
    // Match question inserts
    // INSERT INTO questions (exam_id, topic_id, question_text, explanation, answer, question_type, approved, points, created_by, created_at, updated_at) 
    // VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name = 'General Marketing' LIMIT 1), '...', '...', 'd', 'multiple_choice', 1, 1, 1, NOW(), NOW());
    
    $re = "/INSERT INTO questions\s*\([^)]+\)\s*VALUES\s*\(@exam_id,\s*\((?:SELECT id FROM topics WHERE topic_name\s*=\s*'([^']+)'|(\d+))\s*(?:LIMIT 1)?\),\s*'((?:[^']|'')*)',\s*(?:'((?:[^']|'')*)'|NULL),\s*'([^']+)',\s*'multiple_choice',\s*1,\s*1,\s*1,\s*NOW\(\),\s*NOW\(\)\);/is";
    
    // Biology Batch format:
    // INSERT INTO questions (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, created_by, created_at, updated_at)
    // VALUES (@exam_id, (SELECT id FROM topics WHERE topic_name='Molecular Biology' LIMIT 1), '...', 'b', '...', 'multiple_choice', 1, 1, 1, NOW(), NOW());
    $re_bio = "/INSERT INTO questions\s*\([^)]+\)\s*VALUES\s*\(@exam_id,\s*\(SELECT id FROM topics WHERE topic_name\s*=\s*'([^']+)'\s*(?:LIMIT 1)?\),\s*'((?:[^']|'')*)',\s*'([^']*)',\s*(?:'((?:[^']|'')*)'|NULL),\s*'multiple_choice',\s*1,\s*1,\s*1,\s*NOW\(\),\s*NOW\(\)\);/is";

    // We'll just read the file line by line or block by block manually to be more robust.
    return processSqlManually($content);
}

function processSqlManually($content) {
    $lines = explode("\n", $content);
    $examTitle = null;
    $deptId = null;
    $questions = [];
    $currentQuestion = null;

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;

        // Exam Title
        if (preg_match("/INSERT INTO exams\s*\(exam_title/i", $line)) {
            if (preg_match("/VALUES\s*\('([^']+)'/i", $line, $m)) {
                $examTitle = $m[1];
            }
            if (preg_match("/,\s*(\d+),\s*1,\s*1,\s*NOW\(\)/i", $line, $m)) {
                $deptId = $m[1];
            }
        }

        // Question
        if (preg_match("/INSERT INTO questions/i", $line)) {
            // Find the VALUES part
            $valuesPart = "";
            $foundValues = false;
            // It might be on the same line or next
            if (preg_match("/VALUES\s*\((.*)\);/is", $line, $m)) {
                $valuesPart = $m[1];
                $foundValues = true;
            } else {
                // Peek ahead or wait for next lines? Let's assume it's often multi-line in these dumps
                // For simplicity, let's just use a block-based regex on the whole content for questions
                continue; 
            }
        }
    }

    // Better: Regex on the whole content
    if (preg_match("/INSERT INTO exams\s*\([^)]+\)\s*VALUES\s*\('([^']+)'/i", $content, $m)) {
        $examTitle = $m[1];
    }
    
    // Generic Question Extractor
    // It captures the topic name, question text, and optionally answer/explanation
    $q_pattern = "/INSERT INTO questions\s*\([^)]+\)\s*VALUES\s*\(@exam_id,\s*(?:\(SELECT id FROM topics WHERE topic_name\s*=\s*'([^']+)'\s*(?:LIMIT 1)?\)|(\d+)),\s*'((?:[^']|'')*)'/is";
    
    preg_match_all($q_pattern, $content, $q_matches, PREG_OFFSET_CAPTURE);
    
    for ($i = 0; $i < count($q_matches[0]); $i++) {
        $fullMatch = $q_matches[0][$i][0];
        $offset = $q_matches[0][$i][1];
        
        $topic = $q_matches[1][$i][0] ?: $q_matches[2][$i][0];
        $text = str_replace("''", "'", $q_matches[3][$i][0]);
        
        // Find answer and explanation in the rest of the VALUES string
        // We need to find where this INSERT ends
        $endPos = strpos($content, ");", $offset);
        $valuesStr = substr($content, $offset, $endPos - $offset + 2);
        
        // Extract answer: it's usually a single char in quotes like 'a', 'b', 'c', 'd'
        $answer = 'a';
        if (preg_match("/,\s*'([a-d])',\s*/i", $valuesStr, $m)) {
            $answer = $m[1];
        }
        
        // Explanation
        $explanation = "";
        // This is tricky as it's often the long string
        // Let's look for strings in the values after the question text
        preg_match_all("/'((?:[^']|'')*)'/s", $valuesStr, $str_matches);
        // $str_matches[1][0] is question text
        // Usually, explanation is the next long string
        if (count($str_matches[1]) > 2) {
            foreach ($str_matches[1] as $idx => $s) {
                if ($idx == 0) continue; // skip question
                if (strlen($s) > 5 && $s != $answer) {
                    $explanation = str_replace("''", "'", $s);
                    break;
                }
            }
        }

        $question = [
            'topic' => $topic,
            'text' => $text,
            'answer' => $answer,
            'explanation' => $explanation,
            'options' => []
        ];

        // Find Options for this question
        // They follow the question insert
        $nextQuestionOffset = ($i + 1 < count($q_matches[0])) ? $q_matches[0][$i+1][1] : strlen($content);
        $optionsBlock = substr($content, $endPos, $nextQuestionOffset - $endPos);
        
        $opt_pattern = "/INSERT INTO question_options\s*\([^)]+\)\s*VALUES\s*\(@(?:question_id|q_id),\s*'([a-d])',\s*'((?:[^']|'')*)',\s*([01])\)/i";
        preg_match_all($opt_pattern, $optionsBlock, $opt_matches);
        
        for ($j = 0; $j < count($opt_matches[0]); $j++) {
            $question['options'][] = [
                'label' => $opt_matches[1][$j],
                'text' => str_replace("''", "'", $opt_matches[2][$j]),
                'is_correct' => $opt_matches[3][$j]
            ];
        }
        
        // Alternative option format (comma separated)
        $opt_pattern_multi = "/\(@(?:question_id|q_id),\s*'([a-d])',\s*'((?:[^']|'')*)',\s*([01])\)/i";
        if (empty($question['options'])) {
             preg_match_all($opt_pattern_multi, $optionsBlock, $opt_matches);
             for ($j = 0; $j < count($opt_matches[0]); $j++) {
                $question['options'][] = [
                    'label' => $opt_matches[1][$j],
                    'text' => str_replace("''", "'", $opt_matches[2][$j]),
                    'is_correct' => $opt_matches[3][$j]
                ];
            }
        }

        $questions[] = $question;
    }

    return [
        'exam' => $examTitle,
        'deptId' => $deptId,
        'questions' => $questions
    ];
}

function generateSeeder($className, $data) {
    $examTitle = $data['exam'];
    $questions = $data['questions'];
    $deptId = $data['deptId'] ?? 'null';

    $questionsPhp = "";
    foreach ($questions as $q) {
        $text = addcslashes($q['text'], "'\\");
        $explanation = addcslashes($q['explanation'], "'\\");
        $answer = $q['answer'];
        $topic = addcslashes($q['topic'], "'\\");
        
        $optionsPhp = "";
        foreach ($q['options'] as $o) {
            $optText = addcslashes($o['text'], "'\\");
            $isCorrect = $o['is_correct'] ? 'true' : 'false';
            $optionsPhp .= "                ['label' => '{$o['label']}', 'text' => '{$optText}', 'is_correct' => {$isCorrect}],\n";
        }

        $questionsPhp .= "            [\n";
        $questionsPhp .= "                'topic' => '{$topic}',\n";
        $questionsPhp .= "                'text' => '{$text}',\n";
        $questionsPhp .= "                'explanation' => '{$explanation}',\n";
        $questionsPhp .= "                'answer' => '{$answer}',\n";
        $questionsPhp .= "                'options' => [\n{$optionsPhp}                ]\n";
        $questionsPhp .= "            ],\n";
    }

    $template = <<<PHP
<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class {$className} extends Seeder
{
    public function run(): void
    {
        \$now = Carbon::now();
        \$examTitle = '{$examTitle}';
        
        // 1. Get or Create Category
        \$categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!\$categoryId) {
            \$categoryId = DB::table('exam_categories')->insertGetId([
                'category_name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => \$now,
                'updated_at' => \$now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', \$examTitle)->delete();
        \$examId = DB::table('exams')->insertGetId([
            'exam_title' => \$examTitle,
            'category_id' => \$categoryId,
            'department_id' => {$deptId},
            'is_active' => 1,
            'total_time' => 120,
            'created_by' => 1,
            'created_at' => \$now,
            'updated_at' => \$now
        ]);

        // 3. Questions Data
        \$questions = [
{$questionsPhp}        ];

        // 4. Insert Questions and Options
        foreach (\$questions as \$qData) {
            \$topicId = DB::table('topics')->where('topic_name', \$qData['topic'])->value('id');
            if (!\$topicId) {
                \$topicId = DB::table('topics')->insertGetId([
                    'topic_name' => \$qData['topic'],
                    'created_at' => \$now,
                    'updated_at' => \$now
                ]);
            }

            \$questionId = DB::table('questions')->insertGetId([
                'exam_id' => \$examId,
                'topic_id' => \$topicId,
                'question_text' => \$qData['text'],
                'explanation' => \$qData['explanation'],
                'answer' => \$qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => \$now,
                'updated_at' => \$now
            ]);

            foreach (\$qData['options'] as \$opt) {
                DB::table('question_options')->insert([
                    'question_id' => \$questionId,
                    'option_label' => \$opt['label'],
                    'option_text' => \$opt['text'],
                    'is_correct' => \$opt['is_correct'],
                    'created_at' => \$now,
                    'updated_at' => \$now
                ]);
            }
        }
    }
}
PHP;

    return $template;
}

// MAIN
$exams = [
    'Biology' => ['biology_exam_seeder.sql', 'biology_batch2.sql', 'biology_batch3.sql', 'biology_batch4.sql', 'biology_batch5.sql'],
    'CS' => ['cs_exam_seeder.sql'],
    'Econ' => ['econ_exam_seeder.sql', 'econ_batch1.sql', 'econ_batch2.sql', 'econ_batch3.sql', 'econ_batch4.sql', 'econ_batch5.sql'],
    'GIS' => ['gis_exam_seeder.sql', 'gis_batch1.sql', 'gis_batch2.sql', 'gis_batch3.sql', 'gis_batch4.sql', 'gis_batch5.sql'],
    'Management' => ['management_exam_seeder.sql', 'management_batch1.sql', 'management_batch2.sql', 'management_batch3.sql', 'management_batch4.sql', 'management_batch5.sql'],
    'Marketing' => ['marketing_exam_seeder.sql']
];

foreach ($exams as $type => $files) {
    $allData = ['exam' => '', 'deptId' => null, 'questions' => []];
    foreach ($files as $file) {
        if (!file_exists($file)) continue;
        echo "Processing $file...\\n";
        $fileData = parseSqlFile($file);
        if ($fileData['exam']) $allData['exam'] = $fileData['exam'];
        if ($fileData['deptId']) $allData['deptId'] = $fileData['deptId'];
        $allData['questions'] = array_merge($allData['questions'], $fileData['questions']);
    }

    if (empty($allData['exam'])) {
        $allData['exam'] = "$type Exit Exam 2018";
    }

    $className = "{$type}ExamSeeder";
    $seederContent = generateSeeder($className, $allData);
    $targetPath = "database/seeders/Academic/{$className}.php";
    file_put_contents($targetPath, $seederContent);
    echo "Generated $targetPath\\n";
}
