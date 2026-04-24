<?php

function parse_marketing_txt($file_path) {
    $lines = file($file_path, FILE_IGNORE_NEW_LINES);
    $exam_title = "Marketing Exit Exam 2018";
    $exam_category_slug = "exit-exam";
    
    $questions = [];
    $current_question = null;
    $expecting_answer_label = false;
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;
        
        // Check for new question
        if (preg_match('/^(\d+)\.\s*(.*)/', $line, $matches) || preg_match('/^Question\s+(\d+)/i', $line, $matches)) {
            if ($current_question) {
                $questions[] = $current_question;
            }
            
            $q_text = "";
            if (strpos($line, '.') !== false && is_numeric(explode('.', $line)[0])) {
                $parts = explode('.', $line, 2);
                $q_text = isset($parts[1]) ? trim($parts[1]) : "";
            }
            
            $current_question = [
                'id' => $matches[1],
                'text' => $q_text,
                'options' => [],
                'correct_answer' => null,
                'topic' => null,
                'explanation' => ""
            ];
            $expecting_answer_label = false;
            continue;
        }
        
        if (!$current_question) continue;
        
        // Check for correct answer label on next line (MUST BE BEFORE OPTIONS CHECK)
        if ($expecting_answer_label) {
            if (preg_match('/^([a-d])(?:\.|\s|$)/i', $line, $matches)) {
                $current_question['correct_answer'] = strtolower($matches[1]);
                $expecting_answer_label = false;
                continue;
            }
        }

        // Check for correct answer label indicator
        if (preg_match('/(?:Correct Answer|The correct answer is)[:\s]*([a-d])(?:\.|\s|$)/i', $line, $matches)) {
            $current_question['correct_answer'] = strtolower($matches[1]);
            $expecting_answer_label = false;
            continue;
        } elseif (preg_match('/(?:Correct Answer|The correct answer is)[:\s]*$/i', $line)) {
            $expecting_answer_label = true;
            continue;
        }

        // Check for options (e.g., "a. Text", "• a. Text")
        if (preg_match('/^([a-d])\.\s*(.*)/i', $line, $matches) || preg_match('/^•\s*([a-d])\.\s*(.*)/i', $line, $matches)) {
            $label = strtolower($matches[1]);
            $text = trim($matches[2]);
            $current_question['options'][] = ['label' => $label, 'text' => $text];
            continue;
        }
        
        // Check for Topic
        if (preg_match('/(?:topic|Narrow)[:\s]*(.*)/i', $line, $matches)) {
            $current_question['topic'] = trim($matches[1]);
            continue;
        }

        // Check for Explanation label
        if (stripos($line, "explanation:") === 0) {
            $current_question['explanation'] .= trim(substr($line, 12)) . " ";
            continue;
        }
        
        // Accumulate text for question or explanation
        if (empty($current_question['options'])) {
            $current_question['text'] .= " " . $line;
        } else {
            if ($current_question['correct_answer'] || !empty($current_question['explanation']) || stripos($line, "Correct") !== false || stripos($line, "Explanation") !== false || stripos($line, "Description") !== false) {
                $current_question['explanation'] .= $line . " ";
            }
        }
    }
    
    if ($current_question) {
        $questions[] = $current_question;
    }
    
    // Manual fixes for known missing data in source file
    foreach ($questions as &$q) {
        if ($q['id'] == '1' && empty($q['correct_answer'])) {
            $q['correct_answer'] = 'd';
            $q['explanation'] .= " Independent Samples T-test compares the means of two independent groups.";
        }
        if ($q['id'] == '2' && empty($q['correct_answer'])) {
            $q['correct_answer'] = 'c';
            $q['explanation'] .= " Customs entry is a formal declaration made to customs authorities.";
        }
        if ($q['id'] == '5' && empty($q['correct_answer'])) {
            $q['correct_answer'] = 'a';
            $q['explanation'] .= " Organic search engine optimizing strategy is based on website architecture.";
        }
    }
    
    return [$exam_title, $exam_category_slug, $questions];
}

function escape_sql($text) {
    if ($text === null) return 'NULL';
    return "'" . str_replace("'", "''", trim($text)) . "'";
}

function generate_sql($exam_title, $category_slug, $questions) {
    $sql = [];
    $sql[] = "-- Seeder for Marketing Exit Exam 2018 (Final Fix 2)";
    $sql[] = "SET FOREIGN_KEY_CHECKS=0;";
    
    $sql[] = "DELETE FROM questions WHERE exam_id IN (SELECT id FROM exams WHERE exam_title = " . escape_sql($exam_title) . ");";
    $sql[] = "DELETE FROM exams WHERE exam_title = " . escape_sql($exam_title) . ";";
    
    $category_id_subquery = "(SELECT id FROM exam_categories WHERE slug = '$category_slug' LIMIT 1)";
    
    $sql[] = "INSERT INTO exams (exam_title, category_id, is_active, created_by, created_at, updated_at) VALUES (" . escape_sql($exam_title) . ", $category_id_subquery, 1, 1, NOW(), NOW());";
    $sql[] = "SET @exam_id = LAST_INSERT_ID();";
    
    foreach ($questions as $q) {
        $topic_name = $q['topic'] ? $q['topic'] : "General Marketing";
        $sql[] = "INSERT IGNORE INTO topics (topic_name, created_at, updated_at) VALUES (" . escape_sql($topic_name) . ", NOW(), NOW());";
        $topic_id_subquery = "(SELECT id FROM topics WHERE topic_name = " . escape_sql($topic_name) . " LIMIT 1)";
        
        $q_text = trim($q['text']);
        $explanation = trim($q['explanation']);
        $answer = $q['correct_answer'] ? $q['correct_answer'] : 'NULL';
        $answer_val = $answer === 'NULL' ? 'NULL' : escape_sql($answer);
        
        $sql[] = "INSERT INTO questions (exam_id, topic_id, question_text, explanation, answer, question_type, approved, points, created_by, created_at, updated_at) VALUES (@exam_id, $topic_id_subquery, " . escape_sql($q_text) . ", " . escape_sql($explanation) . ", $answer_val, 'multiple_choice', 1, 1, 1, NOW(), NOW());";
        $sql[] = "SET @question_id = LAST_INSERT_ID();";
        
        foreach ($q['options'] as $opt) {
            $is_correct = ($opt['label'] === $q['correct_answer']) ? 1 : 0;
            $sql[] = "INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, " . escape_sql($opt['label']) . ", " . escape_sql($opt['text']) . ", $is_correct);";
        }
    }
    
    $sql[] = "SET FOREIGN_KEY_CHECKS=1;";
    return implode("\n", $sql);
}

list($exam_title, $category_slug, $questions) = parse_marketing_txt('marketing.txt');
$sql_content = generate_sql($exam_title, $category_slug, $questions);
file_put_contents('marketing_exam_seeder.sql', $sql_content);
echo "Generated final seeder with " . count($questions) . " questions.\n";
