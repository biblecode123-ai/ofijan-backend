<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$defaultTopic = DB::table('topics')->first();
echo "Sample topic:\n";
print_r($defaultTopic);

$mgmtTopics = DB::table('topics')->where('topic_name', 'like', '%Manage%')->get();
echo "\nManagement topics:\n";
foreach ($mgmtTopics as $t) {
    echo "ID: {$t->id}, Name: {$t->topic_name}\n";
}
