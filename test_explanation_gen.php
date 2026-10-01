<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$questions = DB::table('questions')
    ->whereNull('explanation')
    ->whereNotNull('visualization_data')
    ->limit(5)
    ->get(['id', 'visualization_data', 'question_text']);

foreach ($questions as $question) {
    $data = json_decode($question->visualization_data, true);
    if (isset($data['steps']) && is_array($data['steps'])) {
        $explanation = "Explanation:\n" . implode("\n", $data['steps']);
        echo "Updating question " . $question->id . ": " . $explanation . PHP_EOL . PHP_EOL;
        // DB::table('questions')->where('id', $question->id)->update(['explanation' => $explanation]);
    }
}
