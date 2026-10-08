<?php
$json = file_get_contents('C:\Users\PC\Documents\ofijan-backend\seeds\agro_econ_questions.json');
$questions = json_decode($json, true);

$transformed = [
    'exam_title' => 'Agro-Economics Combined Questions',
    'description' => 'Questions for Agro-Economics and Model Economics 2018',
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

file_put_contents('C:\Users\PC\Documents\ofijan-backend\database\seeders\data\economics\agro_econ_combined.json', json_encode($transformed, JSON_PRETTY_PRINT));
