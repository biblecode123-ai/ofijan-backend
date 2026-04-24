<?php

function parse_cs_txt($file_path) {
    $content = file_get_contents($file_path);
    $content = str_replace("\r\n", "\n", $content);
    
    // Split by question number at the start of a line followed by a TAB
    $parts = preg_split('/\n(?=\d+\t)/', "\n" . $content);
    
    $exam_title = "Computer Science Exit Exam 2018";
    $exam_category_slug = "exit-exam";
    $department_id = 1;
    
    $questions = [];
    
    foreach ($parts as $part) {
        $part = trim($part);
        if (empty($part)) continue;
        
        if (!preg_match('/^(\d+)\t(.*)/s', $part, $matches)) {
            // Fallback for non-tabbed numbers if any
            if (!preg_match('/^(\d+)\s+(.*)/s', $part, $matches)) continue;
        }
        
        $q_id = $matches[1];
        $q_body = $matches[2];
        
        // Clean up "Question XAnswer"
        $q_body = preg_replace('/Question\s+\d+Answer/i', '', $q_body);
        
        // Extract Answer and Explanation
        $correct_answer = null;
        $explanation = "";
        
        // Look for "Ans." or "ans." followed by a label
        if (preg_match('/ans\.\s*([a-d])\.?\s*(.*)/is', $q_body, $ans_matches, PREG_OFFSET_CAPTURE)) {
            $correct_answer = strtolower($ans_matches[1][0]);
            $explanation = trim($ans_matches[2][0]);
            // Cut body before the answer part
            $q_body = substr($q_body, 0, $ans_matches[0][1]);
        }
        
        // Extract Options
        $options = [];
        $positions = [];
        foreach (['A', 'B', 'C', 'D'] as $char) {
            // Find marker like "A. a." or "A. a"
            // Using \s+ to match tabs or spaces
            if (preg_match('/' . $char . '\.\s+' . strtolower($char) . '\.\s*/i', $q_body, $m, PREG_OFFSET_CAPTURE)) {
                $positions[] = ['label' => strtolower($char), 'pos' => $m[0][1], 'len' => strlen($m[0][0])];
            }
        }
        
        // Sort positions by their occurrence in the text
        usort($positions, function($a, $b) { return $a['pos'] <=> $b['pos']; });
        
        if (count($positions) > 0) {
            $q_text = trim(substr($q_body, 0, $positions[0]['pos']));
            for ($i = 0; $i < count($positions); $i++) {
                $start = $positions[$i]['pos'] + $positions[$i]['len'];
                $end = isset($positions[$i+1]) ? $positions[$i+1]['pos'] : strlen($q_body);
                $opt_text = trim(substr($q_body, $start, $end - $start));
                $options[] = ['label' => $positions[$i]['label'], 'text' => $opt_text];
            }
        } else {
            $q_text = trim($q_body);
        }
        
        $questions[] = [
            'id' => $q_id,
            'text' => $q_text,
            'options' => $options,
            'correct_answer' => $correct_answer,
            'topic' => "Computer Science",
            'explanation' => $explanation
        ];
    }
    
    return [$exam_title, $exam_category_slug, $department_id, $questions];
}

function escape_sql($text) {
    if ($text === null) return 'NULL';
    return "'" . str_replace("'", "''", trim($text)) . "'";
}

function generate_sql($exam_title, $category_slug, $department_id, $questions) {
    $sql = [];
    $sql[] = "-- Seeder for $exam_title";
    $sql[] = "SET FOREIGN_KEY_CHECKS=0;";
    
    $sql[] = "DELETE FROM questions WHERE exam_id IN (SELECT id FROM exams WHERE exam_title = " . escape_sql($exam_title) . ");";
    $sql[] = "DELETE FROM exams WHERE exam_title = " . escape_sql($exam_title) . ";";
    
    $category_id_subquery = "(SELECT id FROM exam_categories WHERE slug = '$category_slug' LIMIT 1)";
    
    $sql[] = "INSERT INTO exams (exam_title, category_id, department_id, is_active, created_by, created_at, updated_at) VALUES (" . escape_sql($exam_title) . ", $category_id_subquery, $department_id, 1, 1, NOW(), NOW());";
    $sql[] = "SET @exam_id = LAST_INSERT_ID();";
    
    foreach ($questions as $q) {
        $topic_name = $q['topic'];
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

list($exam_title, $category_slug, $department_id, $questions) = parse_cs_txt('computer science_exitexam2018.txt');
$sql_content = generate_sql($exam_title, $category_slug, $department_id, $questions);
file_put_contents('cs_exam_seeder.sql', $sql_content);
echo "Generated CS seeder with " . count($questions) . " questions.\n";
