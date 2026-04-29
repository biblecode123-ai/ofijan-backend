<?php
/**
 * TXT Exam to Laravel Seeder Generator
 * 
 * Parses the provided SQL-formatted TXT files and creates 
 * specialized Laravel Seeders.
 */

function generateSeeder($filePath, $className, $targetFile) {
    $content = file_get_contents($filePath);
    
    // Regex for questions
    // Format: (id, exam_id, topic_id, question_text, answer, explanation, question_type, points)
    $qPattern = "/\((\d+),\s*(\d+),\s*(\d+),\s*'(.*?)',\s*'(.*?)',\s*'(.*?)',\s*'(.*?)',\s*(\d+)\)/s";
    preg_match_all($qPattern, $content, $qMatches, PREG_SET_ORDER);
    
    // Regex for options
    // Format: (question_id, option_label, option_text, is_correct)
    $oPattern = "/\((\d+),\s*'(.*?)',\s*'(.*?)',\s*(\d+)\)/s";
    preg_match_all($oPattern, $content, $oMatches, PREG_SET_ORDER);
    
    $questions = [];
    $topics = [];
    
    foreach ($qMatches as $m) {
        $id = $m[1];
        $examId = $m[2];
        $text = str_replace("''", "'", $m[4]);
        $answer = $m[5];
        $explanation = str_replace("''", "'", $m[6]);
        $type = $m[7];
        $points = $m[8];
        
        // Try to extract topic name from explanation
        $topicName = 'General';
        if (preg_match("/Topic:\s*([^.]+)/", $explanation, $topicMatch)) {
            $topicName = trim($topicMatch[1]);
        }
        
        $questions[$id] = [
            'exam_id' => $examId,
            'topic_name' => $topicName,
            'question_text' => $text,
            'answer' => $answer,
            'explanation' => $explanation,
            'question_type' => $type,
            'points' => $points,
            'options' => []
        ];
        
        if (!in_array($topicName, $topics)) {
            $topics[] = $topicName;
        }
    }
    
    foreach ($oMatches as $m) {
        $qId = $m[1];
        $label = $m[2];
        $text = str_replace("''", "'", $m[3]);
        $isCorrect = $m[4];
        
        if (isset($questions[$qId])) {
            $questions[$qId]['options'][] = [
                'option_label' => $label,
                'option_text' => $text,
                'is_correct' => $isCorrect
            ];
        }
    }
    
    // Start building the seeder content
    $output = "<?php\n\nnamespace Database\Seeders\Academic;\n\n";
    $output .= "use Illuminate\Database\Seeder;\n";
    $output .= "use Illuminate\Support\Facades\DB;\n\n";
    $output .= "class $className extends Seeder\n{\n";
    $output .= "    public function run(): void\n    {\n";
    $output .= "        // Topic Mapping\n";
    $output .= "        \$topicIds = [];\n";
    $output .= "        \$topics = " . var_export($topics, true) . ";\n\n";
    $output .= "        foreach (\$topics as \$name) {\n";
    $output .= "            \$topicIds[\$name] = DB::table('topics')->updateOrInsert(\n";
    $output .= "                ['topic_name' => \$name],\n";
    $output .= "                ['is_active' => 1, 'created_at' => now(), 'updated_at' => now()]\n";
    $output .= "            );\n";
    $output .= "            \$topicIds[\$name] = DB::table('topics')->where('topic_name', \$name)->value('id');\n";
    $output .= "        }\n\n";
    
    $output .= "        // Seeding Questions and Options\n";
    foreach ($questions as $q) {
        $qData = [
            'exam_id' => $q['exam_id'],
            'question_text' => $q['question_text'],
            'answer' => $q['answer'],
            'explanation' => $q['explanation'],
            'question_type' => $q['question_type'],
            'points' => $q['points'],
        ];
        
        $output .= "        \$qId = DB::table('questions')->insertGetId([\n";
        foreach ($qData as $k => $v) {
            $val = var_export($v, true);
            $output .= "            '$k' => $val,\n";
        }
        $output .= "            'topic_id' => \$topicIds[" . var_export($q['topic_name'], true) . "],\n";
        $output .= "            'created_at' => now(),\n";
        $output .= "            'updated_at' => now(),\n";
        $output .= "        ]);\n\n";
        
        if (!empty($q['options'])) {
            $output .= "        DB::table('question_options')->insert([\n";
            foreach ($q['options'] as $o) {
                $output .= "            [\n";
                $output .= "                'question_id' => \$qId,\n";
                $output .= "                'option_label' => " . var_export($o['option_label'], true) . ",\n";
                $output .= "                'option_text' => " . var_export($o['option_text'], true) . ",\n";
                $output .= "                'is_correct' => " . $o['is_correct'] . ",\n";
                $output .= "            ],\n";
            }
            $output .= "        ]);\n\n";
        }
    }
    
    $output .= "    }\n}\n";
    
    file_put_contents($targetFile, $output);
    echo "Generated $targetFile\n";
}

// Ensure target directory exists
if (!is_dir('database/seeders/Academic')) {
    mkdir('database/seeders/Academic', 0777, true);
}

generateSeeder(
    'infromation system 2018.txt', 
    'InformationSystemExamSeeder', 
    'database/seeders/Academic/InformationSystemExamSeeder.php'
);

generateSeeder(
    'IT-EXIT EXAM-2018.txt', 
    'ITExamSeeder', 
    'database/seeders/Academic/ITExamSeeder.php'
);
