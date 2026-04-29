<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Crypt;

$question_id = 14577;
$encrypted_options = [
    'eyJpdiI6ImFFSU1xWkxQUmV3SVNkWVBONFBDcVE9PSIsInZhbHVlIjoiTUR1RzZIcEdBQU9KVkRPV0swOE1Wc1BBMkgzTzgycGVNMFVRYlRtYmFob3VoZExqbU9uUUVCNzJ2MjQ4RmpMYyIsIm1hYyI6IjQ3OTc4NWZmNGNhODZkZWFjOTFhNGUwYmZmNjhkNTZkOGI2MDcxNmQ2NWJkYTMzYTc4MzhkNWIzOGUyMmIyNWMiLCJ0YWciOiIifQ==',
    'eyJpdiI6InNMNHJNUTNOMU5EcnZVQUxHZ1RBQXc9PSIsInZhbHVlIjoiajMzdWZzUEVuc3JJYzlLMlpRVVEyK0pJRlR0NE42VHdrSjJKKzJqbGVxTUk5SUJXcHhPZmZhTXVRaU5WMFdLbiIsIm1hYyI6IjFkNGQ1MDRkZmQzN2JmNmZmZWJhN2E4YmM3NTllOGVmYjRiNmEwYzY1ZTA1M2NhYzE0ZmMyZWFiNzJlZjY4OTQiLCJ0YWciOiIifQ==',
    'eyJpdiI6IjF0bVk4a1pMVEpiWktHTElaRms0NWc9PSIsInZhbHVlIjoiZTIzTFRkNk1VY3RRODZwRHNkeUNqTEVGdzNkd1hUSnJpTEFQOWMzeGU5MEJkdDkxMmVwY25DMFpUTVdnZkFwViIsIm1hYyI6ImU5ZjE2NWViNjQzOGMwMTA5ZTQwOTU2YzE5ZDNmYzE3NTQxMzk4MGMwNmE4MzNhYmE5MGJkNWFiOGRmMzgzOTEiLCJ0YWciOiIifQ==',
    'eyJpdiI6IlFjUXNvcS9xQUlFdkJidG1paVh3QlE9PSIsInZhbHVlIjoialp3M1A5MDZPalRzVWhxZUNSbWU3QjZTbFU3R1VlMnpvYm1BcFUzcjZHT0ZnK1JBV1AzWCs5QnNmYzFJQ3R6SCIsIm1hYyI6IjA2NDAwNjAyODBiZGNiMzNmYmRmNzM2NzBmNDBhNTU1NzBlZWI1OWM3OTA2MGVhMDMyNGRlODI4NzdiODY3OWIiLCJ0YWciOiIifQ=='
];

foreach ($encrypted_options as $index => $encrypted) {
    try {
        $decrypted = Crypt::decryptString($encrypted);
        echo "Option " . chr(97 + $index) . ": " . $decrypted . "\n";
    } catch (\Exception $e) {
        echo "Error decrypting option " . ($index + 1) . ": " . $e->getMessage() . "\n";
    }
}
