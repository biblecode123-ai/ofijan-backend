<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get admin user
$user = App\Models\User::where('role', 'admin')->first();

echo "Testing Scholarship and Post Creation APIs\n";
echo "=========================================\n\n";

// Test 1: Create Scholarship (POST)
echo "1. Testing Create Scholarship (POST /api/scholarships)\n";
echo "----------------------------------------------------\n";

$request = new \Illuminate\Http\Request();
$request->merge([
    'title' => 'Test Scholarship',
    'description' => 'Test description',
    'application_link' => 'https://example.com/apply',
    'scholarship_type_id' => 1,
    'created_by' => $user->id,
    'country' => 'Ethiopia',
    'is_active' => true,
    'deadline' => '2026-12-31',
]);

$controller = $app->make(App\Http\Controllers\ScholarshipController::class);
$result = $controller->store($request);

if ($result instanceof \Illuminate\Http\Resources\Json\JsonResource) {
    $response = $result->toResponse($request);
    echo 'Status Code: '.$response->getStatusCode()."\n";
    echo 'Response: '.substr($response->getContent(), 0, 200)."\n";
} elseif ($result instanceof \Illuminate\Http\Response) {
    echo 'Status Code: '.$result->getStatusCode()."\n";
    echo 'Response: '.substr($result->getContent(), 0, 200)."\n";
} else {
    echo 'Result: '.print_r($result, true)."\n";
}

echo "\n";

// Test 2: Create Post (POST) - Now using user authentication simulation
echo "2. Testing Create Post (POST /api/posts)\n";
echo "----------------------------------------\n";

$request = new \Illuminate\Http\Request();
$request->setUserResolver(function () use ($user) {
    return $user;
});

$request->merge([
    'title' => 'Test Post',
    'content' => 'Test content for the post',
    'status' => 'published',
]);

$controller = new App\Http\Controllers\PostController();
$result = $controller->store($request);

if ($result instanceof \Illuminate\Http\Response) {
    echo 'Status Code: '.$result->getStatusCode()."\n";
    $content = json_decode($result->getContent(), true);
    if (isset($content['success'])) {
        echo 'Success: '.($content['success'] ? 'true' : 'false')."\n";
        echo 'Message: '.($content['message'] ?? '')."\n";
    } else {
        echo 'Response: '.substr($result->getContent(), 0, 200)."\n";
    }
} else {
    echo 'Result: '.print_r($result, true)."\n";
}
