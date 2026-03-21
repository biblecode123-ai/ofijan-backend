<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$login = Illuminate\Support\Facades\Http::post('http://localhost:8000/api/login', [
    'email' => 'admin@ofijan.com',
    'password' => 'password123'
]);
$token = $login->json('token');

$res = Illuminate\Support\Facades\Http::withToken($token)->post('http://localhost:8000/api/questions', [
    'question_text' => 'What is the capital of France?',
    'question_type' => 'multiple_choice',
    'topic' => 'Geography'
]);

echo "Status: " . $res->status() . "\n";
echo "Body: " . $res->body() . "\n";
