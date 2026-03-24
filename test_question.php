<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\QuestionController;

$req = Request::create('/api/questions', 'POST', [
    'question_text' => 'test',
    'question_type' => 'multiple_choice',
    'topic' => 'Geography'
]);

$user = User::first();
if (!$user) {
    die("No user found\n");
}
$req->setUserResolver(function () use ($user) {
    return $user; 
});

// Use container to resolve dependencies like ImageService
$controller = $app->make(QuestionController::class);
$res = $controller->store($req);
echo "Status: " . $res->getStatusCode() . "\n";
echo "Content: " . $res->getContent() . "\n";
