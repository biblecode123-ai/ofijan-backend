<?php

/**
 * Robust script to generate separate, clean Laravel seeders for 12 Exit Exams.
 * Uses line-by-line parsing to correctly link questions and options via @question_id.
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
 * Parse SQL files that use the @question_id pattern (cs_exam_seeder.sql, etc.)
 * Each question INSERT is followed by SET @question_id = LAST_INSERT_ID();
 * Then option INSERTs reference @question_id.
 */
function parseVariableBasedSql($content) {
    $questions = [];
    $currentQuestion = null;
    $lines = explode("\n", $content);

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '--') === 0) continue;

        // Match question INSERT
        if (preg_match("/INSERT INTO questions\s*\(.*?\)\s*VALUES\s*\(/i", $line)) {
            // Extract question text and answer from the VALUES part
            // The format is: ... VALUES (@exam_id, (SELECT...), 'question_text', 'explanation', 'answer', ...
            // We need to extract question_text, explanation, and answer
            if (preg_match("/VALUES\s*\(.*?,\s*\(SELECT.*?\),\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*'([^']*)'/s", $line, $m)) {
                $qText = cleanText($m[1]);
                $explanation = cleanText($m[2]);
                $answer = cleanText($m[3]);

                // Handle multi-line question text by checking if there are continuation lines
                if ($qText) {
                    if ($currentQuestion !== null) {
                        $questions[] = $currentQuestion;
                    }
                    $currentQuestion = [
                        'text' => $qText,
                        'answer' => $answer ?: 'a',
                        'explanation' => $explanation,
                        'options' => []
                    ];
                }
            }
        }

        // Match option INSERT referencing @question_id
        if ($currentQuestion !== null && preg_match("/INSERT INTO question_options\s*\(.*?\)\s*VALUES\s*\(@question_id,\s*'([^']*)',\s*'((?:[^'\\\\]|\\\\.|'')*)',\s*(\d+)\)/i", $line, $m)) {
            $currentQuestion['options'][] = [
                'label' => cleanText($m[1]),
                'text' => cleanText($m[2]),
                'is_correct' => (int)$m[3]
            ];
        }
    }

    // Don't forget the last question
    if ($currentQuestion !== null) {
        $questions[] = $currentQuestion;
    }

    return $questions;
}

/**
 * Parse SQL files that use numeric IDs (AfaanOromoExit2018Data.sql, etc.)
 * Questions have explicit IDs and options reference those IDs.
 */
function parseIdBasedSql($content) {
    $questionsMap = [];
    $questionsList = [];

    // Extract questions with numeric IDs
    // Format: INSERT INTO questions (id, exam_id, topic_id, question_text, answer, explanation, question_type, points) VALUES (id, exam, topic, 'text', 'ans', 'exp', 'type', pts), ...;
    preg_match_all("/INSERT INTO questions\s*\(.*?\)\s*VALUES\s*(.*?);/si", $content, $qBlocks);
    
    foreach ($qBlocks[1] as $block) {
        // Split into individual value tuples
        $depth = 0; $current = ''; $inQuote = false; $escNext = false;
        for ($i = 0; $i < strlen($block); $i++) {
            $ch = $block[$i];
            if ($escNext) { $current .= $ch; $escNext = false; continue; }
            if ($ch === '\\') { $current .= $ch; $escNext = true; continue; }
            if ($ch === "'" && !$escNext) { $inQuote = !$inQuote; $current .= $ch; continue; }
            if (!$inQuote) {
                if ($ch === '(') { $depth++; if ($depth === 1) { $current = ''; continue; } }
                if ($ch === ')') {
                    $depth--;
                    if ($depth === 0) {
                        // Parse the tuple
                        $vals = splitValues($current);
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
                        $current = '';
                        continue;
                    }
                }
            }
            if ($depth > 0) $current .= $ch;
        }
    }

    // Extract options with numeric question_id references
    preg_match_all("/INSERT INTO question_options\s*\(.*?\)\s*VALUES\s*(.*?);/si", $content, $oBlocks);
    
    foreach ($oBlocks[1] as $block) {
        $depth = 0; $current = ''; $inQuote = false; $escNext = false;
        for ($i = 0; $i < strlen($block); $i++) {
            $ch = $block[$i];
            if ($escNext) { $current .= $ch; $escNext = false; continue; }
            if ($ch === '\\') { $current .= $ch; $escNext = true; continue; }
            if ($ch === "'" && !$escNext) { $inQuote = !$inQuote; $current .= $ch; continue; }
            if (!$inQuote) {
                if ($ch === '(') { $depth++; if ($depth === 1) { $current = ''; continue; } }
                if ($ch === ')') {
                    $depth--;
                    if ($depth === 0) {
                        $vals = splitValues($current);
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
                        $current = '';
                        continue;
                    }
                }
            }
            if ($depth > 0) $current .= $ch;
        }
    }

    return $questionsList;
}

function splitValues($str) {
    $values = []; $current = ''; $inQuote = false; $escNext = false;
    for ($i = 0; $i < strlen($str); $i++) {
        $ch = $str[$i];
        if ($escNext) { $current .= $ch; $escNext = false; continue; }
        if ($ch === '\\') { $current .= $ch; $escNext = true; continue; }
        if ($ch === "'") { $inQuote = !$inQuote; $current .= $ch; continue; }
        if ($ch === ',' && !$inQuote) { $values[] = trim($current); $current = ''; continue; }
        $current .= $ch;
    }
    if (trim($current) !== '') $values[] = trim($current);
    return $values;
}

/**
 * Parse TXT files (IT-bed-exitexam, Agro-Economics, etc.)
 * Format: (id, exam_id, topic_id, 'question_text', 'answer', 'explanation', 'type', points) for questions
 *         (question_id, 'label', 'option_text', is_correct) for options
 */
function parseTxtFile($content) {
    $questionsMap = [];
    
    // Check if it contains INSERT INTO statements (SQL-like TXT)
    if (strpos($content, 'INSERT INTO questions') !== false) {
        // It's actually SQL format
        if (strpos($content, '@question_id') !== false || strpos($content, '@exam_id') !== false) {
            return parseVariableBasedSql($content);
        }
        return parseIdBasedSql($content);
    }
    
    // Try tuple-based format: (id, exam_id, topic_id, 'text', 'answer', 'explanation', 'type', points)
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

function parseSqlFile($content) {
    // Determine the SQL format
    if (strpos($content, '@question_id') !== false || strpos($content, 'SET @question_id') !== false) {
        return parseVariableBasedSql($content);
    }
    return parseIdBasedSql($content);
}

function generateSeeder($className, $examTitle, $deptId, $sourceFiles, $examId) {
    $allQuestions = [];
    foreach ($sourceFiles as $path) {
        if (!file_exists($path)) {
            echo "  WARNING: Source file not found: $path\n";
            continue;
        }
        $content = file_get_contents($path);
        
        // Determine parser based on content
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
        $key = md5(strtolower(trim($q['text'])));
        if (!isset($seenTexts[$key]) && !empty($q['text'])) {
            // Prefer questions with options
            $finalQuestions[] = $q;
            $seenTexts[$key] = true;
        }
    }
    
    // Limit to 100
    $finalQuestions = array_slice($finalQuestions, 0, 100);
    
    // Count questions with options
    $withOptions = count(array_filter($finalQuestions, fn($q) => count($q['options']) > 0));
    
    // Generate PHP seeder
    $output = "<?php\n\nnamespace Database\\Seeders\\Academic;\n\nuse Illuminate\\Database\\Seeder;\nuse Illuminate\\Support\\Facades\\DB;\n\nclass $className extends Seeder\n{\n    public function run(): void\n    {\n        \$examId = $examId;\n        \$categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');\n\n        DB::table('exams')->updateOrInsert(['id' => \$examId], [\n            'exam_title' => '$examTitle', 'category_id' => \$categoryId, 'department_id' => $deptId,\n            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),\n        ]);\n\n        DB::table('questions')->where('exam_id', \$examId)->delete();\n\n        \$questions = [\n";
    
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

// ============================================================
// EXAM DEFINITIONS
// [ClassName, ExamTitle, DeptId, ExamId, [sourceFiles]]
// ============================================================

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
    ['ITExitExamSeeder', 'IT Exit Exam 2018', 7, 10013, []],  // No source data
    ['InformationSystemExitExamSeeder', 'Information System Exit Exam 2018', 9, 10014, []], // No source data
];

echo "=== Exit Exam Seeder Generator ===\n\n";

foreach ($exams as $e) {
    echo "--- {$e[0]} ---\n";
    if (empty($e[4])) {
        echo "  No source files configured. Generating empty seeder.\n\n";
    }
    generateSeeder($e[0], $e[1], $e[2], $e[4], $e[3]);
}

echo "\n=== Generation Complete ===\n";
