<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('role', 'admin')->first() ?? App\Models\User::first();

if (!$user) {
    die("No users found in database to test with.\n");
}

echo "Testing Telegram APIs\n";
echo "=====================\n\n";

// 1. Dashboard
echo "1. Testing GET /api/telegram-campaigns/dashboard\n";
echo "------------------------------------------------\n";
$request = new \Illuminate\Http\Request();
$request->setUserResolver(function () use ($user) { return $user; });
$controller = new App\Http\Controllers\TelegramCampaignController();
$result = $controller->getDashboardOverview();
if ($result instanceof \Illuminate\Http\JsonResponse) {
    echo 'Status Code: '.$result->getStatusCode()."\n";
    echo 'Response: '.substr($result->getContent(), 0, 300)."\n\n";
}

// 2. Create Campaign
echo "2. Testing POST /api/telegram-campaigns\n";
echo "--------------------------------------\n";
$request = new \Illuminate\Http\Request();
$request->setUserResolver(function () use ($user) { return $user; });
$request->merge([
    'campaign_name' => 'Test Campaign',
    'campaign_type' => 'announcement',
    'target_audience' => 'all',
    'message_content' => 'This is a test message.',
    'is_active' => true,
    'created_by' => $user->id
]);
$result = $controller->store($request);
if ($result instanceof \Illuminate\Http\Resources\Json\JsonResource) {
    $response = $result->toResponse($request);
    echo 'Status Code: '.$response->getStatusCode()."\n";
    echo 'Response: '.substr($response->getContent(), 0, 300)."\n\n";
} elseif ($result instanceof \Illuminate\Http\JsonResponse) {
    echo 'Status Code: '.$result->getStatusCode()."\n";
    echo 'Response: '.substr($result->getContent(), 0, 300)."\n\n";
}

// 3. Webhook (simulating a /start message)
echo "3. Testing POST /api/telegram/webhook\n";
echo "-------------------------------------\n";
// Set up a mock telegram username
$user->telegram_username = 'testuser99';
$user->save();

$request = new \Illuminate\Http\Request();
$request->merge([
    'message' => [
        'chat' => ['id' => '123456789'],
        'text' => '/start',
        'from' => ['username' => 'testuser99']
    ]
]);

try {
    $webhookController = $app->make(App\Http\Controllers\TelegramWebhookController::class);
    $result = $webhookController->handleWebhook($request);
    if ($result instanceof \Illuminate\Http\JsonResponse) {
        echo 'Status Code: '.$result->getStatusCode()."\n";
        echo 'Response: '.substr($result->getContent(), 0, 300)."\n\n";
    }
} catch (\Exception $e) {
    echo "Error testing webhook: " . $e->getMessage() . "\n";
}
