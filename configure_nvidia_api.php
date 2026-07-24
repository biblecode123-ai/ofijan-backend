<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Configuring NVIDIA AI API settings...\n\n";

$nvidiaApiKey = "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";

$settings = [
    'ai_api_key' => $nvidiaApiKey,
    'ai_base_url' => 'https://integrate.api.nvidia.com/v1',
    'ai_model' => 'nvidia/nemotron-3-super-120b-a12b:free',
    'ai_timeout' => '60',
];

foreach ($settings as $key => $value) {
    \App\Models\SystemSetting::updateOrCreate(
        ['setting_key' => $key],
        ['setting_value' => $value]
    );
    echo "Set {$key}: {$value}\n";
}

echo "\nNVIDIA AI API configuration completed.\n";
