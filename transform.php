<?php
$json = file_get_contents('C:\Users\PC\Documents\ofijan-backend\seeds\questions.json');
$questions = json_decode($json, true);

$transformed = [
    'exam_title' => 'Economics Combined Questions',
    'description' => '100 Questions combined from all sections',
    'questions' => []
];

foreach ($questions as $q) {
    $options = [];
    foreach ($q['options'] as $key => $value) {
        $options[] = ['text' => $value];
    }
    
    $transformed['questions'][] = [
        'text' => $q['question'],
        'options' => $options,
        'answer' => $q['answer']
    ];
}

file_put_contents('C:\Users\PC\Documents\ofijan-backend\database\seeders\data\economics\combined_economics.json', json_encode($transformed, JSON_PRETTY_PRINT));
