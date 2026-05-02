<?php

/**
 * Advanced script to generate separate, clean Laravel seeders for 12 Exit Exams.
 * It parses the various SQL formats in rawdat/ and produces hardcoded PHP seeders.
 */

require __DIR__ . '/../vendor/autoload.php';

function cleanText($text) {
    if ($text === null) return null;
    $text = trim($text, "'");
    $text = str_replace(["\\'", "''"], "'", $text);
    // Remove extra whitespace
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

function parseSqlFile($content) {
    $questions = [];
    $options = [];
    
    // Pattern 1: INSERT INTO questions (...) VALUES (...)
    // We look for the VALUES part specifically.
    // This is tricky because of possible commas inside quotes.
    $qPattern = "/INSERT INTO questions\s*\((.*?)\)\s*VALUES\s*\((.*?)\);/si";
    preg_match_all($qPattern, $content, $qMatches, PREG_SET_ORDER);

    foreach ($qMatches as $m) {
        $cols = array_map('trim', explode(',', $m[1]));
        $valsRaw = $m[2];
        
        // Simple CSV parser for SQL values (handles single quotes)
        $vals = str_getcsv($valsRaw, ',', "'");
        
        $qData = array_combine($cols, $vals);
        $questions[] = [
            'text' => cleanText($qData['question_text'] ?? ''),
            'answer' => cleanText($qData['answer'] ?? ''),
            'explanation' => cleanText($qData['explanation'] ?? null),
            'topic' => $qData['topic_id'] ?? 'General', // We'll handle mapping later
            'raw_topic' => $qData['topic_id'] ?? null
        ];
    }

    // Pattern 2: INSERT INTO question_options (...) VALUES (...)
    $oPattern = "/INSERT INTO question_options\s*\((.*?)\)\s*VALUES\s*(.*?);/si";
    preg_match_all($oPattern, $content, $oMatches, PREG_SET_ORDER);

    foreach ($oMatches as $m) {
        $cols = array_map('trim', explode(',', $m[1]));
        $valsBlock = $m[2];
        
        // Options often come in batches: (...), (...), (...)
        preg_match_all("/\((.*?)\)/s", $valsBlock, $vMatches);
        foreach ($vMatches[1] as $vRow) {
            $vals = str_getcsv($vRow, ',', "'");
            $oData = array_combine($cols, $vals);
            $options[] = [
                'label' => cleanText($oData['option_label'] ?? ''),
                'text' => cleanText($oData['option_text'] ?? ''),
                'is_correct' => trim($oData['is_correct'] ?? '0')
            ];
        }
    }

    return ['questions' => $questions, 'options' => $options];
}

// Special parser for TXT/Alternative SQL formats
function parseTxtFile($content) {
    // Format: (id, exam_id, topic_id, question_text, answer, explanation, question_type, points)
    $qPattern = "/\((\d+),\s*(\d+),\s*(\d+),\s*'(.*?)',\s*'(.*?)',\s*'(.*?)',\s*'(.*?)',\s*(\d+)\)/s";
    preg_match_all($qPattern, $content, $qMatches, PREG_SET_ORDER);
    
    // Format: (question_id, option_label, option_text, is_correct)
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
    $allTopics = ['General'];

    foreach ($sourceFiles as $file) {
        $path = "rawdat/$file";
        if (!file_exists($path)) continue;
        
        $content = file_get_contents($path);
        
        if (strpos($content, 'INSERT INTO') !== false) {
            $data = parseSqlFile($content);
        } else {
            $data = parseTxtFile($content);
        }
        
        if (isset($data['is_indexed'])) {
            // Group options by question ID for TXT files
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
        } else {
            // SQL files usually have questions followed by options
            // Since we parse them separately, we assume they are in order (4 options per question)
            // or we use some other heuristic. 
            // In biology/econ/etc, they are often 1 question -> 4 options.
            $qCount = count($data['questions']);
            $oCount = count($data['options']);
            
            for ($i = 0; $i < $qCount; $i++) {
                $q = $data['questions'][$i];
                $q['options'] = [];
                // Take 4 options for this question
                for ($j = 0; $j < 4; $j++) {
                    $idx = $i * 4 + $j;
                    if (isset($data['options'][$idx])) {
                        $q['options'][] = $data['options'][$idx];
                    }
                }
                $allQuestions[] = $q;
            }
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
        $topic = $q['topic'] ?? 'General';
        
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
