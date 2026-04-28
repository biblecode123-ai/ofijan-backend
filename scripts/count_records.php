<?php
$files = [
    'questions'        => 'database/sql_splits/questions.sql',
    'users'            => 'database/sql_splits/users.sql',
    'question_options' => 'database/sql_splits/question_options.sql',
    'topics'           => 'database/sql_splits/topics.sql',
    'exams'            => 'database/sql_splits/exams.sql',
    'exam_attempts'    => 'database/sql_splits/exam_attempts.sql',
];

foreach ($files as $name => $path) {
    if (!file_exists($path)) {
        echo "$name: FILE NOT FOUND\n";
        continue;
    }
    $content = file_get_contents($path);
    preg_match_all('/^\(/m', $content, $matches);
    echo "$name: " . count($matches[0]) . " records\n";
}
