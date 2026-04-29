<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Crypt;

$encrypted = 'eyJpdiI6ImFFSU1xWkxQUmV3SVNkWVBONFBDcVE9PSIsInZhbHVlIjoiTUR1RzZIcEdBQU9KVkRPV0swOE1Wc1BBMkgzTzgycGVNMFVRYlRtYmFob3VoZExqbU9uUUVCNzJ2MjQ4RmpMYyIsIm1hYyI6IjQ3OTc4NWZmNGNhODZkZWFjOTFhNGUwYmZmNjhkNTZkOGI2MDcxNmQ2NWJkYTMzYTc4MzhkNWIzOGUyMmIyNWMiLCJ0YWciOiIifQ==';

try {
    $decrypted = Crypt::decryptString($encrypted);
    echo "Decrypted: " . $decrypted . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
