<?php

/**
 * Robust script to generate separate, clean Laravel seeders for 12 Exit Exams.
 */

require __DIR__ . '/../vendor/autoload.php';

function cleanText($text) {
    if ($text === null) return '';
    $text = trim($text);
    $text = trim($text, "'");
    $text = str_replace(["\\'", "''"], "'", $text);
    // Remove extra whitespace and newlines for "clean" look
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

/**
 * Splits a SQL VALUES (...) string into individual values, handling quotes and subqueries.
 */
function splitSqlValues($valuesString) {
    $values = [];
    $current = '';
    $inQuote = false;
    $quoteChar = '';
    $parenLevel = 0;
    
    for ($i = 0; $i < strlen($valuesString); $i++) {
        $char = $valuesString[$i];
        
        if ($inQuote) {
            if ($char === $quoteChar && ($i === 0 || $valuesString[$i-1] !== '\\')) {
                // Check for doubled quotes (SQL escape)
                if ($i + 1 < strlen($valuesString) && $valuesString[$i+1] === $quoteChar) {
                    $current .= $char;
                    $i++; // Skip next quote
                } else {
                    $inQuote = false;
                }
            }
            $current .= $char;
        } else {
            if ($char === "'" || $char === '"') {
                $inQuote = true;
                $quoteChar = $char;
                $current .= $char;
            } elseif ($char === '(') {
                $parenLevel++;
                $current .= $char;
            } elseif ($char === ')') {
                $parenLevel--;
                $current .= $char;
            } elseif ($char === ',' && $parenLevel === 0) {
                $values[] = trim($current);
                $current = '';
            } else {
                $current .= $char;
            }
        }
    }
    $values[] = trim($current);
    return $values;
}

function parseSqlFile($content) {
    $questions = [];
    $options = [];
    
    // Find all INSERT INTO questions
    preg_match_all("/INSERT INTO questions\s*\((.*?)\)\s*VALUES\s*\((.*?)\);/si", $content, $qMatches, PREG_SET_ORDER);
    foreach ($qMatches as $m) {
        $cols = array_map('trim', explode(',', $m[1]));
        $vals = splitSqlValues($m[2]);
        
        if (count($cols) !== count($vals)) {
            // Fallback for some weird formats
            continue;
        }
        
        $qData = array_combine($cols, $vals);
        $questions[] = [
            'text' => cleanText($qData['question_text'] ?? ''),
            'answer' => cleanText($qData['answer'] ?? ''),
            'explanation' => cleanText($qData['explanation'] ?? null),
            'topic' => 'General'
        ];
    }

    // Find all INSERT INTO question_options
    // They can be single or multiple values
    preg_match_all("/INSERT INTO question_options\s*\((.*?)\)\s*VALUES\s*(.*?);/si", $content, $oMatches, PREG_SET_ORDER);
    foreach ($oMatches as $m) {
        $cols = array_map('trim', explode(',', $m[1]));
        $valsBlock = $m[2];
        
        // Extract each (...) block
        $parenLevel = 0;
        $currentBlock = '';
        $inQuote = false;
        for ($i = 0; $i < strlen($valsBlock); $i++) {
            $char = $valsBlock[$i];
            if ($char === "'" && ($i === 0 || $valsBlock[$i-1] !== '\\')) $inQuote = !$inQuote;
            
            if (!$inQuote) {
                if ($char === '(') $parenLevel++;
                if ($parenLevel > 0) $currentBlock .= $char;
                if ($char === ')') {
                    $parenLevel--;
                    if ($parenLevel === 0) {
                        $vRow = trim($currentBlock, '()');
                        $vals = splitSqlValues($vRow);
                        if (count($cols) === count($vals)) {
                            $oData = array_combine($cols, $vals);
                            $options[] = [
                                'label' => cleanText($oData['option_label'] ?? ''),
                                'text' => cleanText($oData['option_text'] ?? ''),
                                'is_correct' => trim($oData['is_correct'] ?? '0', "' ")
                            ];
                        }
                        $currentBlock = '';
                    }
                }
            } else {
                $currentBlock .= $char;
            }
        }
    }

    return ['questions' => $questions, 'options' => $options];
}

function parseTxtFile($content) {
    $qPattern = "/\((\d+),\s*(\d+),\s*(\d+),\s*'(.*?)',\s*'(.*?)',\s*'(.*?)',\s*'(.*?)',\s*(\d+)\)/s";
    preg_match_all($qPattern, $content, $qMatches, PREG_SET_ORDER);
    
    $oPattern = "/\((\d+),\s*'(.*?)',\s*'(.*?)',\s*(\d+)\)/s";
    preg_match_all($oPattern, $content, $oMatches, PREG_SET_ORDER);
    
    $questions = [];
    $options = [];
    
    foreach ($qMatches as $m) {
        $questions[] = [
            'id' => $m[1],
            'text' => cleanText($m[4]),
            'answer' => cleanText($m[5]),
            'explanation' => cleanText($m[6]),
            'topic' => 'General'
        ];
    }
    
    foreach ($oMatches as $m) {
        $options[] = [
            'q_id' => $m[1],
            'label' => cleanText($m[2]),
            'text' => cleanText($m[3]),
            'is_correct' => $m[4]
        ];
    }
    
    return ['questions' => $questions, 'options' => $options, 'is_indexed' => true];
}

function generateSeeder($className, $examTitle, $deptId, $sourceFiles, $examId) {
    $allQuestions = [];

    foreach ($sourceFiles as $file) {
        $path = "rawdat/$file";
        if (!file_exists($path)) continue;
        
        $content = file_get_contents($path);
        
        if (strpos($content, 'INSERT INTO') !== false) {
            $data = parseSqlFile($content);
            
            $qCount = count($data['questions']);
            $oCount = count($data['options']);
            
            // Heuristic: If we have 4 options per question, match them
            // Otherwise, we might need a more complex way to link them
            for ($i = 0; $i < $qCount; $i++) {
                $q = $data['questions'][$i];
                $q['options'] = [];
                for ($j = 0; $j < 4; $j++) {
                    $idx = $i * 4 + $j;
                    if (isset($data['options'][$idx])) {
                        $q['options'][] = $data['options'][$idx];
                    }
                }
                $allQuestions[] = $q;
            }
        } else {
            $data = parseTxtFile($content);
            $qMap = [];
            foreach ($data['questions'] as $q) {
                $q['options'] = [];
                $qMap[$q['id']] = $q;
            }
            foreach ($data['options'] as $o) {
                if (isset($qMap[$o['q_id']])) {
                    $qMap[$o['q_id']]['options'][] = [
                        'label' => $o['label'],
                        'text' => $o['text'],
                        'is_correct' => $o['is_correct']
                    ];
                }
            }
            foreach ($qMap as $q) $allQuestions[] = $q;
        }
    }

    $output = "<?php\n\nnamespace Database\Seeders\Academic;\n\n";
    $output .= "use Illuminate\Database\Seeder;\n";
    $output .= "use Illuminate\Support\Facades\DB;\n\n";
    $output .= "class $className extends Seeder\n{\n";
    $output .= "    public function run(): void\n    {\n";
    $output .= "        \$examId = $examId;\n";
    $output .= "        \$categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');\n\n";
    
    $output .= "        // Create Exam\n";
    $output .= "        DB::table('exams')->updateOrInsert(['id' => \$examId], [\n";
    $output .= "            'exam_title' => '$examTitle',\n";
    $output .= "            'category_id' => \$categoryId,\n";
    $output .= "            'department_id' => $deptId,\n";
    $output .= "            'is_active' => 1,\n";
    $output .= "            'created_by' => 1,\n";
    $output .= "            'created_at' => now(),\n";
    $output .= "            'updated_at' => now(),\n";
    $output .= "        ]);\n\n";

    $output .= "        // Clean existing questions\n";
    $output .= "        DB::table('questions')->where('exam_id', \$examId)->delete();\n\n";

    $output .= "        \$questions = [\n";
    foreach ($allQuestions as $q) {
        $text = addslashes($q['text']);
        $ans = addslashes($q['answer']);
        $exp = addslashes($q['explanation'] ?? '');
        
        $output .= "            [\n";
        $output .= "                'question_text' => \"$text\",\n";
        $output .= "                'answer' => \"$ans\",\n";
        $output .= "                'explanation' => \"$exp\",\n";
        $output .= "                'options' => [\n";
        foreach ($q['options'] as $o) {
            $oText = addslashes($o['text']);
            $output .= "                    ['label' => '{$o['label']}', 'text' => \"$oText\", 'is_correct' => {$o['is_correct']}],\n";
        }
        $output .= "                ]\n";
        $output .= "            ],\n";
    }
    $output .= "        ];\n\n";

    $output .= "        foreach (\$questions as \$q) {\n";
    $output .= "            \$qId = DB::table('questions')->insertGetId([\n";
    $output .= "                'exam_id' => \$examId,\n";
    $output .= "                'question_text' => \$q['question_text'],\n";
    $output .= "                'answer' => \$q['answer'],\n";
    $output .= "                'explanation' => \$q['explanation'],\n";
    $output .= "                'question_type' => 'multiple_choice',\n";
    $output .= "                'points' => 1,\n";
    $output .= "                'created_by' => 1,\n";
    $output .= "                'created_at' => now(),\n";
    $output .= "                'updated_at' => now(),\n";
    $output .= "            ]);\n\n";
    $output .= "            foreach (\$q['options'] as \$o) {\n";
    $output .= "                DB::table('question_options')->insert([\n";
    $output .= "                    'question_id' => \$qId,\n";
    $output .= "                    'option_label' => \$o['label'],\n";
    $output .= "                    'option_text' => \$o['text'],\n";
    $output .= "                    'is_correct' => \$o['is_correct'],\n";
    $output .= "                ]);\n";
    $output .= "            }\n";
    $output .= "        }\n";

    $output .= "    }\n}\n";
    
    $targetPath = "database/seeders/Academic/$className.php";
    file_put_contents($targetPath, $output);
    echo "Generated $targetPath\n";
}

$examsToGenerate = [
    [
        'class' => 'BiologyExitExamSeeder',
        'title' => 'Biology Exit Exam 2018',
        'dept' => 20,
        'id' => 10001,
        'files' => ['biology_exam_seeder.sql', 'biology_batch2.sql', 'biology_batch3.sql', 'biology_batch4.sql', 'biology_batch5.sql']
    ],
    [
        'class' => 'EconomicsExitExamSeeder',
        'title' => 'Economics Exit Exam 2018',
        'dept' => 30,
        'id' => 10002,
        'files' => ['econ_exam_seeder.sql', 'econ_batch1.sql', 'econ_batch2.sql', 'econ_batch3.sql', 'econ_batch4.sql', 'econ_batch5.sql', 'econ_batch6.sql', 'econ_batch7.sql', 'econ_batch8.sql', 'econ_batch9.sql']
    ],
    [
        'class' => 'GISExitExamSeeder',
        'title' => 'GIS Exit Exam 2018',
        'dept' => 31,
        'id' => 10003,
        'files' => ['gis_exam_seeder.sql', 'gis_batch2.sql', 'gis_batch4.sql', 'gis_batch5.sql', 'gis_batch6.sql', 'gis_batch7.sql', 'gis_batch8.sql', 'gis_batch9.sql', 'gis_batch10.sql', 'gis_batch11.sql']
    ],
    [
        'class' => 'ManagementExitExamSeeder',
        'title' => 'Management Exit Exam 2018',
        'dept' => 32,
        'id' => 10004,
        'files' => ['management_exam_seeder.sql', 'management_batch2.sql', 'management_batch3.sql', 'management_batch4.sql', 'management_batch5.sql', 'management_batch6.sql', 'management_batch7.sql', 'management_batch8.sql', 'management_batch9.sql', 'management_batch10.sql']
    ],
    [
        'class' => 'MarketingExitExamSeeder',
        'title' => 'Marketing Exit Exam 2018',
        'dept' => 33,
        'id' => 10005,
        'files' => ['marketing_exam_seeder.sql']
    ],
    [
        'class' => 'ComputerScienceExitExamSeeder',
        'title' => 'Computer Science Exit Exam 2018',
        'dept' => 10,
        'id' => 10006,
        'files' => ['cs_exam_seeder.sql']
    ],
    [
        'class' => 'ITBedExitExamSeeder',
        'title' => 'IT Bed Exit Exam 2018',
        'dept' => 7,
        'id' => 10009,
        'files' => ['IT-bed-exitexam 2018.txt']
    ],
    [
        'class' => 'AgroEconomicsExitExamSeeder',
        'title' => 'Agro-Economics Exit Exam 2018',
        'dept' => 22,
        'id' => 10010,
        'files' => ['Agro-Economics 2018.txt']
    ],
    [
        'class' => 'AfaanOromoExitExamSeeder',
        'title' => 'Afaan Oromo Exit Exam 2018',
        'dept' => 34,
        'id' => 10011,
        'files' => ['AfaanOromoExit2018Data.sql']
    ],
    [
        'class' => 'AfaanOromoBedExitExamSeeder',
        'title' => 'Afaan Oromo Bed Exit Exam 2018',
        'dept' => 34,
        'id' => 10012,
        'files' => ['AfaanOromoBedExit2018Data.sql']
    ],
    [
        'class' => 'ITExitExamSeeder',
        'title' => 'IT Exit Exam 2018',
        'dept' => 7,
        'id' => 10013,
        'files' => ['IT-EXIT EXAM-2018.txt']
    ],
    [
        'class' => 'InformationSystemExitExamSeeder',
        'title' => 'Information System Exit Exam 2018',
        'dept' => 9,
        'id' => 10014,
        'files' => ['infromation system 2018.txt']
    ]
];

foreach ($examsToGenerate as $exam) {
    generateSeeder($exam['class'], $exam['title'], $exam['dept'], $exam['files'], $exam['id']);
}
