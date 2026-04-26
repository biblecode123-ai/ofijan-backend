<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$counts = \Illuminate\Support\Facades\DB::table('question_options')
    ->selectRaw('question_id, count(*) as c')
    ->groupBy('question_id')
    ->pluck('c');

$dist = [];
foreach($counts as $c) {
    $dist[$c] = ($dist[$c] ?? 0) + 1;
}
ksort($dist);

echo "Distribution of options per question:\n";
foreach($dist as $numOptions => $numQuestions) {
    echo "Questions with {$numOptions} options: {$numQuestions}\n";
}
