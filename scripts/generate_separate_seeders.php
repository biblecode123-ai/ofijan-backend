<?php

/**
 * Robust script to generate separate, clean Laravel seeders for 12 Exit Exams.
 * Uses a sequential parser to correctly link questions and options.
 */

ini_set('memory_limit', '-1');

function cleanText($text) {
    if ($text === null || $text === 'NULL') return '';
    $text = trim($text);
    
    // Specifically handle the weird \'text\' format in some source files
    if (strpos($text, "\\'") === 0 && substr($text, -2) === "\\'") {
        $text = substr($text, 2, -2);
    }
    
    $text = trim($text, "'\"");
    // Remove escaped quotes and backslashes
    $text = str_replace(["\\'", "''"], "'", $text);
    $text = str_replace("\\", "", $text); // Remove remaining backslashes
    
    // Normalize whitespace
    $text = preg_replace('/\s+/', ' ', $text);
    // Strip HTML tags
    $text = strip_tags($text);
    return trim($text);
}

function stripComments($str) {
    $str = preg_replace("/--.*?\n/", "\n", $str);
    $str = preg_replace("/\/\*.*?\*\//s", "", $str);
    return $str;
}

/**
 * Extract tuples like (1, 2, 'text', 'more text') from a string.
 * Handles nested parentheses and escaped quotes.
 */
function extractTuples($sql) {
    $sql = stripComments($sql);
    $tuples = [];
    $len = strlen($sql);
    $depth = 0;
    $start = -1;
    $inString = false;
    $quoteChar = '';

    for ($i = 0; $i < $len; $i++) {
        $char = $sql[$i];
        
        // Handle strings to ignore parens inside them
        if ($char === "'") {
            if ($inString && isset($sql[$i+1]) && $sql[$i+1] === "'") {
                // Double quote '', skip
                $i++;
                continue;
            }
            if ($i > 0 && $sql[$i-1] === '\\') {
                // Escaped \', skip
            } else {
                if (!$inString) {
                    $inString = true;
                    $quoteChar = $char;
                } else {
                    $inString = false;
                }
            }
        }

        if (!$inString) {
            if ($char === '(') {
                if ($depth === 0) $start = $i;
                $depth++;
            } elseif ($char === ')') {
                $depth--;
                if ($depth === 0 && $start !== -1) {
                    $tuples[] = splitValues(substr($sql, $start + 1, $i - $start - 1));
                    $start = -1;
                }
            }
        }
    }
    return $tuples;
}

function splitValues($str) {
    $values = [];
    $current = '';
    $inQuote = false;
    $depth = 0;

    for ($i = 0; $i < strlen($str); $i++) {
        $ch = $str[$i];
        
        // Handle escaped quotes in SQL: '' or \'
        if ($ch === "'") {
            if ($inQuote && isset($str[$i+1]) && $str[$i+1] === "'") {
                // It's a doubled quote '', keep as part of string
                $current .= "''";
                $i++;
                continue;
            }
            // Count preceding backslashes
            $backslashes = 0;
            $j = $i - 1;
            while ($j >= 0 && $str[$j] === '\\') {
                $backslashes++;
                $j--;
            }
            
            if ($backslashes % 2 !== 0) {
                // It's an escaped quote \', already handled by current .= $ch
            } else {
                $inQuote = !$inQuote;
            }
        }
        
        if (!$inQuote) {
            if ($ch === '(') $depth++;
            if ($ch === ')') $depth--;
            if ($ch === ',' && $depth === 0) {
                $values[] = trim($current);
                $current = '';
                continue;
            }
        }
        $current .= $ch;
    }
    if (trim($current) !== '') $values[] = trim($current);
    return $values;
}

/**
 * Sequential SQL parser to handle both variable-based and ID-based SQL.
 */
function parseSequentialSql($content) {
    $questions = [];
    $idMap = [];
    $lastQ = null;
    
    // Split into statements by semicolon, but carefully
    // Using preg_split with a lookahead for common SQL start tokens
    $parts = preg_split("/(?:\r?\n|^)(?=INSERT INTO|SET @q_id|SET @question_id|START TRANSACTION|COMMIT|SET FOREIGN_KEY_CHECKS)/i", $content);
    
    foreach ($parts as $part) {
        $part = trim($part);
        if (empty($part)) continue;
        
        if (preg_match("/INSERT INTO questions/i", $part)) {
            $vPos = stripos($part, 'VALUES');
            if ($vPos === false) continue;
            $valuesPart = substr($part, $vPos + 6);
            $tuples = extractTuples($valuesPart);
            foreach ($tuples as $t) {
                if (count($t) < 3) continue;
                
                if (strpos($t[0], '@') !== false) {
                    // Variable-based: (exam_id, topic_id, question_text, answer, explanation, ...)
                    $q = [
                        'text' => cleanText($t[2] ?? ''),
                        'answer' => cleanText($t[3] ?? ''),
                        'explanation' => cleanText($t[4] ?? ''),
                        'options' => []
                    ];
                    $questions[] = $q;
                    $lastQ = &$questions[count($questions) - 1];
                } else {
                    // ID-based: (id, exam_id, topic_id, question_text, answer, explanation, ...)
                    $id = trim($t[0], "' ");
                    $q = [
                        'text' => cleanText($t[3] ?? ''),
                        'answer' => cleanText($t[4] ?? ''), // This is often a label like 'a'
                        'explanation' => cleanText($t[5] ?? ''),
                        'options' => []
                    ];
                    $questions[] = $q;
                    $idx = count($questions) - 1;
                    $idMap[$id] = &$questions[$idx];
                    $lastQ = &$questions[$idx];
                }
            }
        } elseif (preg_match("/INSERT INTO question_options/i", $part)) {
            $vPos = stripos($part, 'VALUES');
            if ($vPos === false) continue;
            $valuesPart = substr($part, $vPos + 6);
            $tuples = extractTuples($valuesPart);
            foreach ($tuples as $t) {
                if (count($t) < 4) continue;
                $qRef = trim($t[0], "' ");
                if ($qRef === '@q_id' || $qRef === '@question_id') {
                    if ($lastQ !== null) {
                        $lastQ['options'][] = [
                            'label' => substr(cleanText($t[1]), 0, 1),
                            'text' => cleanText($t[2]),
                            'is_correct' => (int)trim($t[3], "' ")
                        ];
                    }
                } elseif (isset($idMap[$qRef])) {
                    $label = cleanText($t[1]);
                    $idMap[$qRef]['options'][] = [
                        'label' => substr($label, 0, 1),
                        'text' => cleanText($t[2]),
                        'is_correct' => (int)trim($t[3], "' ")
                    ];
                }
            }
        }
    }
    
    // Return copy to break references if needed, though not strictly necessary in PHP
    return $questions;
}

function parseTxtFile($content) {
    if (strpos($content, 'INSERT INTO') !== false) {
        return parseSequentialSql($content);
    }
    
    // Fallback for simple tuple format
    $questionsMap = [];
    $qPattern = "/\((\d+),\s*(\d+),\s*(\d+),\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*'([^']*)',\s*(\d+)\)/s";
    preg_match_all($qPattern, $content, $qMatches, PREG_SET_ORDER);
    
    $oPattern = "/\((\d+),\s*'([^']*)',\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*(\d+)\)/s";
    preg_match_all($oPattern, $content, $oMatches, PREG_SET_ORDER);
    
    if (count($qMatches) > 0) {
        foreach ($qMatches as $m) {
            $questionsMap[$m[1]] = [
                'text' => cleanText($m[4]),
                'answer' => cleanText($m[5]),
                'explanation' => cleanText($m[6]),
                'options' => []
            ];
        }
        foreach ($oMatches as $m) {
            if (isset($questionsMap[$m[1]])) {
                $questionsMap[$m[1]]['options'][] = [
                    'label' => cleanText($m[2]),
                    'text' => cleanText($m[3]),
                    'is_correct' => (int)$m[4]
                ];
            }
        }
        return array_values($questionsMap);
    }
    return [];
}

function generateSeeder($className, $examTitle, $deptId, $sourceFiles, $examId) {
    $allQuestions = [];
    foreach ($sourceFiles as $path) {
        if (!file_exists($path)) {
            echo "  WARNING: Source file not found: $path\n";
            continue;
        }
        $content = file_get_contents($path);
        
        $data = (strpos($content, 'INSERT INTO') !== false) 
            ? parseSequentialSql($content) 
            : parseTxtFile($content);
        
        echo "  Parsed $path: " . count($data) . " questions";
        $withOpts = count(array_filter($data, fn($q) => count($q['options']) > 0));
        echo " ($withOpts with options)\n";
        
        foreach ($data as $q) {
            $allQuestions[] = $q;
        }
    }
    
    // Deduplicate by question text
    $finalQuestions = []; $seenTexts = [];
    foreach ($allQuestions as $q) {
        if (empty($q['text'])) continue;
        $key = md5(strtolower(trim($q['text'])));
        if (!isset($seenTexts[$key])) {
            $finalQuestions[] = $q;
            $seenTexts[$key] = true;
        } else {
            // Keep the one with more options
            foreach ($finalQuestions as &$fq) {
                if (md5(strtolower(trim($fq['text']))) === $key) {
                    if (count($q['options']) > count($fq['options'])) {
                        $fq = $q;
                    }
                    break;
                }
            }
        }
    }
    
    // Limit to 100
    $finalQuestions = array_slice($finalQuestions, 0, 100);
    $withOptions = count(array_filter($finalQuestions, fn($q) => count($q['options']) > 0));
    
    $output = "<?php\n\nnamespace Database\\Seeders\\Academic;\n\nuse Illuminate\\Database\\Seeder;\n\nuse Illuminate\\Support\\Facades\\DB;\n\nclass $className extends Seeder\n{\n    public function run(): void\n    {\n        \$examId = $examId;\n        \$categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');\n\n        DB::table('exams')->updateOrInsert(['id' => \$examId], [\n            'exam_title' => '" . addslashes($examTitle) . "', 'category_id' => \$categoryId, 'department_id' => $deptId,\n            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),\n        ]);\n\n        DB::table('questions')->where('exam_id', $examId)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();

        \$questions = [
";
    
    foreach ($finalQuestions as $q) {
        // Find the correct option text for the answer field if it's just a label
        $correctText = $q['answer'];
        foreach ($q['options'] as $o) {
            if ($o['is_correct']) {
                $correctText = $o['text'];
                break;
            }
        }

        $text = var_export($q['text'], true);
        $ans = var_export($correctText, true);
        $exp = var_export($q['explanation'] ?? '', true);
        
        $output .= "            [
                'question_text' => $text, 'answer' => $ans, 'explanation' => $exp,
                'options' => [
";
        foreach ($q['options'] as $o) {
            $oLabel = var_export($o['label'], true);
            $oText = var_export($o['text'], true);
            $output .= "                    ['label' => $oLabel, 'text' => $oText, 'is_correct' => {$o['is_correct']}],
";
        }
        $output .= "                ]
            ],
";
    }
    
    $output .= "        ];

        \$order = 1;
        foreach (\$questions as \$q) {
            \$qId = DB::table('questions')->insertGetId([
                'exam_id' => \$examId, 'topic_id' => 1, 'question_text' => \$q['question_text'], 'answer' => \$q['answer'], 'explanation' => \$q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => \$examId,
                'question_id' => \$qId,
                'order_number' => \$order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach (\$q['options'] as \$o) {
                DB::table('question_options')->insert([
                    'question_id' => \$qId, 'option_label' => \$o['label'], 'option_text' => \$o['text'], 'is_correct' => \$o['is_correct'],
                ]);
            }
        }
    }
}
";
    
    file_put_contents("database/seeders/Academic/$className.php", $output);
    echo "Generated $className: " . count($finalQuestions) . " questions ($withOptions with options)\n\n";
}

$exams = [
    ['BiologyExitExamSeeder', 'Biology Exit Exam 2018', 20, 10001, [
        'rawdat/biology_exam_seeder.sql', 'rawdat/biology_batch2.sql', 'rawdat/biology_batch3.sql',
        'rawdat/biology_batch4.sql', 'rawdat/biology_batch5.sql'
    ]],
    ['EconomicsExitExamSeeder', 'Economics Exit Exam 2018', 30, 10002, [
        'rawdat/econ_batch1.sql', 'rawdat/econ_batch2.sql', 'rawdat/econ_batch3.sql',
        'rawdat/econ_batch4.sql', 'rawdat/econ_batch5.sql', 'rawdat/econ_batch6.sql',
        'rawdat/econ_batch7.sql', 'rawdat/econ_batch8.sql', 'rawdat/econ_batch9.sql'
    ]],
    ['GISExitExamSeeder', 'GIS Exit Exam 2018', 31, 10003, [
        'rawdat/gis_exam_seeder.sql', 'rawdat/gis_batch2.sql', 'rawdat/gis_batch4.sql',
        'rawdat/gis_batch5.sql', 'rawdat/gis_batch6.sql', 'rawdat/gis_batch7.sql',
        'rawdat/gis_batch8.sql', 'rawdat/gis_batch9.sql', 'rawdat/gis_batch10.sql', 'rawdat/gis_batch11.sql'
    ]],
    ['ManagementExitExamSeeder', 'Management Exit Exam 2018', 32, 10004, [
        'rawdat/management_exam_seeder.sql', 'rawdat/management_batch2.sql', 'rawdat/management_batch3.sql',
        'rawdat/management_batch4.sql', 'rawdat/management_batch5.sql', 'rawdat/management_batch6.sql',
        'rawdat/management_batch7.sql', 'rawdat/management_batch8.sql', 'rawdat/management_batch9.sql',
        'rawdat/management_batch10.sql'
    ]],
    ['MarketingExitExamSeeder', 'Marketing Exit Exam 2018', 33, 10005, [
        'rawdat/marketing_exam_seeder.sql'
    ]],
    ['ComputerScienceExitExamSeeder', 'Computer Science Exit Exam 2018', 10, 10006, [
        'rawdat/cs_exam_seeder.sql'
    ]],
    ['ITBedExitExamSeeder', 'IT Bed Exit Exam 2018', 7, 10009, [
        'rawdat/IT-bed-exitexam 2018.txt'
    ]],
    ['AgroEconomicsExitExamSeeder', 'Agro-Economics Exit Exam 2018', 22, 10010, [
        'rawdat/Agro-Economics 2018.txt'
    ]],
    ['AfaanOromoExitExamSeeder', 'Afaan Oromo Exit Exam 2018', 34, 10011, [
        'database/seeders/Refactored/AfaanOromoExit2018Data.sql'
    ]],
    ['AfaanOromoBedExitExamSeeder', 'Afaan Oromo Bed Exit Exam 2018', 34, 10012, [
        'database/seeders/Refactored/AfaanOromoBedExit2018Data.sql'
    ]],
    ['ITExitExamSeeder', 'IT Exit Exam 2018', 7, 10013, [
        'rawdat/IT-EXIT EXAM-2018.txt'
    ]],
    ['InformationSystemExitExamSeeder', 'Information System Exit Exam 2018', 9, 10014, [
        'rawdat/infromation system 2018.txt'
    ]],
];

echo "=== Exit Exam Seeder Generator ===\n\n";

foreach ($exams as $e) {
    echo "--- {$e[0]} ---\n";
    generateSeeder($e[0], $e[1], $e[2], $e[4], $e[3]);
}

echo "\n=== Generation Complete ===\n";
