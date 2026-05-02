<?php

/**
 * Robust script to generate separate, clean Laravel seeders for 12 Exit Exams.
 * Uses advanced parsing to handle various SQL formats and TXT files.
 */

ini_set('memory_limit', '-1');

function cleanText($text) {
    if ($text === null || $text === 'NULL') return '';
    $text = trim($text);
    $text = trim($text, "'\"");
    // Remove escaped quotes
    $text = str_replace(["\\'", "''"], "'", $text);
    // Normalize whitespace
    $text = preg_replace('/\s+/', ' ', $text);
    // Strip HTML tags
    $text = strip_tags($text);
    return trim($text);
}

/**
 * Extract tuples like (1, 2, 'text', 'more text') from a string.
 * Handles nested parentheses and escaped quotes.
 */
function extractTuples($str) {
    $tuples = [];
    $len = strlen($str);
    $depth = 0;
    $current = '';
    $inQuote = false;
    $escNext = false;

    for ($i = 0; $i < $len; $i++) {
        $ch = $str[$i];
        
        if ($escNext) {
            $current .= $ch;
            $escNext = false;
            continue;
        }
        
        if ($ch === '\\') {
            $current .= $ch;
            $escNext = true;
            continue;
        }
        
        if ($ch === "'") {
            $inQuote = !$inQuote;
            $current .= $ch;
            continue;
        }
        
        if (!$inQuote) {
            if ($ch === '(') {
                $depth++;
                if ($depth === 1) {
                    $current = '';
                    continue;
                }
            } elseif ($ch === ')') {
                $depth--;
                if ($depth === 0) {
                    $tuples[] = splitValues($current);
                    $current = '';
                    continue;
                }
            }
        }
        
        if ($depth > 0) {
            $current .= $ch;
        }
    }
    return $tuples;
}

function splitValues($str) {
    $values = [];
    $current = '';
    $inQuote = false;
    $escNext = false;
    $depth = 0;

    for ($i = 0; $i < strlen($str); $i++) {
        $ch = $str[$i];
        if ($escNext) { $current .= $ch; $escNext = false; continue; }
        if ($ch === '\\') { $current .= $ch; $escNext = true; continue; }
        if ($ch === "'") { $inQuote = !$inQuote; $current .= $ch; continue; }
        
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
 * Parse SQL files that use variable-based IDs (@question_id or @q_id)
 */
function parseVariableBasedSql($content) {
    $questions = [];
    $currentQuestion = null;
    $lines = explode("\n", $content);

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '--') === 0) continue;

        // Match question INSERT
        // Matches: INSERT INTO questions (...) VALUES (@exam_id, (SELECT...), 'text', 'exp', 'ans', ...)
        if (preg_match("/INSERT INTO questions\s*\(.*?\)\s*VALUES\s*\(/i", $line)) {
            // Find the VALUES part - it might be multi-line but we assume the regex finds the start
            // We'll extract the first tuple from this line and following lines if needed
            // But usually these files have one INSERT per line
            $block = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
            $tuples = extractTuples($block);
            if (!empty($tuples)) {
                $vals = $tuples[0];
                // Mapping depends on the columns. Standard: (exam_id, topic_id, question_text, answer, explanation, ...)
                // We need to find question_text, answer, explanation.
                // In Biology: (exam_id, topic_id, question_text, answer, explanation, question_type, approved, points, ...)
                // Text is at index 2, answer at index 3, explanation at index 4
                $qText = cleanText($vals[2] ?? '');
                $ans = cleanText($vals[3] ?? '');
                $exp = cleanText($vals[4] ?? '');
                
                if ($qText) {
                    if ($currentQuestion !== null) $questions[] = $currentQuestion;
                    $currentQuestion = [
                        'text' => $qText,
                        'answer' => $ans ?: 'a',
                        'explanation' => $exp,
                        'options' => []
                    ];
                }
            }
        }

        // Match option INSERT referencing @question_id or @q_id
        if ($currentQuestion !== null && preg_match("/INSERT INTO question_options\s*\(.*?\)\s*VALUES\s*(.*)/i", $line, $m)) {
            $tuples = extractTuples($m[1]);
            foreach ($tuples as $vals) {
                // Option tuple: (question_id, label, text, is_correct)
                if (count($vals) >= 4) {
                    $currentQuestion['options'][] = [
                        'label' => cleanText($vals[1]),
                        'text' => cleanText($vals[2]),
                        'is_correct' => (int)trim($vals[3], "' ")
                    ];
                }
            }
        }
    }

    if ($currentQuestion !== null) $questions[] = $currentQuestion;
    return $questions;
}

/**
 * Parse SQL files that use numeric IDs
 */
function parseIdBasedSql($content) {
    $questionsMap = [];
    $questionsList = [];

    // Extract questions
    preg_match_all("/INSERT INTO questions\s*\(.*?\)\s*VALUES\s*(.*?);/si", $content, $qBlocks);
    foreach ($qBlocks[1] as $block) {
        $tuples = extractTuples($block);
        foreach ($tuples as $vals) {
            // (id, exam_id, topic_id, question_text, answer, explanation, ...)
            if (count($vals) >= 6) {
                $id = trim($vals[0], "' ");
                $qObj = [
                    'text' => cleanText($vals[3]),
                    'answer' => cleanText($vals[4]),
                    'explanation' => cleanText($vals[5]),
                    'options' => []
                ];
                $questionsMap[$id] = count($questionsList);
                $questionsList[] = $qObj;
            }
        }
    }

    // Extract options
    preg_match_all("/INSERT INTO question_options\s*\(.*?\)\s*VALUES\s*(.*?);/si", $content, $oBlocks);
    foreach ($oBlocks[1] as $block) {
        $tuples = extractTuples($block);
        foreach ($tuples as $vals) {
            // (question_id, label, text, is_correct)
            if (count($vals) >= 4) {
                $qId = trim($vals[0], "' ");
                if (isset($questionsMap[$qId])) {
                    $idx = $questionsMap[$qId];
                    $questionsList[$idx]['options'][] = [
                        'label' => cleanText($vals[1]),
                        'text' => cleanText($vals[2]),
                        'is_correct' => (int)trim($vals[3], "' ")
                    ];
                }
            }
        }
    }

    return $questionsList;
}

function parseSqlFile($content) {
    if (strpos($content, '@question_id') !== false || strpos($content, '@q_id') !== false) {
        return parseVariableBasedSql($content);
    }
    return parseIdBasedSql($content);
}

function parseTxtFile($content) {
    if (strpos($content, 'INSERT INTO') !== false) {
        return parseSqlFile($content);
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
        
        if (strpos($content, 'INSERT INTO') !== false) {
            $data = parseSqlFile($content);
        } else {
            $data = parseTxtFile($content);
        }
        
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
            // If already seen, but this one has options and the previous didn't, replace it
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
    
    $output = "<?php\n\nnamespace Database\\Seeders\\Academic;\n\nuse Illuminate\\Database\\Seeder;\nuse Illuminate\\Support\\Facades\\DB;\n\nclass $className extends Seeder\n{\n    public function run(): void\n    {\n        \$examId = $examId;\n        \$categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');\n\n        DB::table('exams')->updateOrInsert(['id' => \$examId], [\n            'exam_title' => '" . addslashes($examTitle) . "', 'category_id' => \$categoryId, 'department_id' => $deptId,\n            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),\n        ]);\n\n        DB::table('questions')->where('exam_id', \$examId)->delete();\n\n        \$questions = [\n";
    
    foreach ($finalQuestions as $q) {
        $text = str_replace('$', '\\$', addslashes($q['text']));
        $ans = str_replace('$', '\\$', addslashes($q['answer']));
        $exp = str_replace('$', '\\$', addslashes($q['explanation'] ?? ''));
        $output .= "            [\n                'question_text' => \"$text\", 'answer' => \"$ans\", 'explanation' => \"$exp\",\n                'options' => [\n";
        foreach ($q['options'] as $o) {
            $oLabel = addslashes($o['label']);
            $oText = str_replace('$', '\\$', addslashes($o['text']));
            $output .= "                    ['label' => '$oLabel', 'text' => \"$oText\", 'is_correct' => {$o['is_correct']}],\n";
        }
        $output .= "                ]\n            ],\n";
    }
    
    $output .= "        ];\n\n        foreach (\$questions as \$q) {\n            \$qId = DB::table('questions')->insertGetId([\n                'exam_id' => \$examId, 'question_text' => \$q['question_text'], 'answer' => \$q['answer'], 'explanation' => \$q['explanation'],\n                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),\n            ]);\n            foreach (\$q['options'] as \$o) {\n                DB::table('question_options')->insert([\n                    'question_id' => \$qId, 'option_label' => \$o['label'], 'option_text' => \$o['text'], 'is_correct' => \$o['is_correct'],\n                ]);\n            }\n        }\n    }\n}\n";
    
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
    ['ITExitExamSeeder', 'IT Exit Exam 2018', 7, 10013, []],
    ['InformationSystemExitExamSeeder', 'Information System Exit Exam 2018', 9, 10014, []],
];

echo "=== Exit Exam Seeder Generator ===\n\n";

foreach ($exams as $e) {
    echo "--- {$e[0]} ---\n";
    generateSeeder($e[0], $e[1], $e[2], $e[4], $e[3]);
}

echo "\n=== Generation Complete ===\n";
