<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

// Test the yearly and lifetime leaderboard routes
$routes_to_test = [
    '/api/leaderboards/period/yearly' => 'Yearly Leaderboard (Admin)',
    '/api/leaderboards/period/all-time' => 'Lifetime Leaderboard (Admin)',
    '/api/leaderboard/yearly' => 'Yearly Leaderboard (Public)',
    '/api/leaderboard/all-time' => 'Lifetime Leaderboard (Public)'
];

foreach ($routes_to_test as $route => $description) {
    try {
        $request = Illuminate\Http\Request::create($route, 'GET');
        $matchedRoute = $app['router']->getRoutes()->match($request);
        
        if ($matchedRoute) {
            echo "✅ $description: Route found - " . $matchedRoute->getAction('uses') . "\n";
        } else {
            echo "❌ $description: Route not found\n";
        }
    } catch (Exception $e) {
        echo "❌ $description: Error - " . $e->getMessage() . "\n";
    }
}
