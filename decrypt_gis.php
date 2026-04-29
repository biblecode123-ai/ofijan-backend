<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

$question_id = 14660; // GIS sample
$encrypted_options = [
    'eyJpdiI6IlJXblh5V0MxSUxpS3ZYQmRlVURXV3c9PSIsInZhbHVlIjoiczY1bmZzejg0M25TSE1CQVZDY2dqZ3VHQWRDZG1EMk5QTTFCZkR2eDhmU2crdzhRaExwYWhUQkhkTDRSZnJNTSIsIm1hYyI6IjA2NDZjYjBlZGZhOGI3MjM3MTg1YzcwM2QyMTE1MGJhMzZjYTBiOTE4MWIzOGExZjc1MzMxMjlkMTZlMDY4NWIiLCJ0YWciOiIifQ==',
    'eyJpdiI6IjRseGtEU2xoVVVwK3NNWE9xbVNTS0E9PSIsInZhbHVlIjoiMk1GOGRvQVExeHIvQmVDOVBtZDA5MElhdldLSzFqVWthY0pnVzZYUG9tVlZnVW1YSEY3L1M4Zzl6bjhSSUtUQyIsIm1hYyI6IjU4MGY1ZWVmZWNkYTk5NjRlNTk0ODZjMjUwOTQ3YzUxODk4YWI4NjdlZGNjNjkwZWNjNGJhYzdlZTQwYWE0ZWYiLCJ0YWciOiIifQ==',
    'eyJpdiI6IjlSWkJUSXRvSXQydVdtZElaL0l5MHc9PSIsInZhbHVlIjoiRlU4OElDampFMjFNcEJkcHM5Smk2Wk1SWEludjF4TXdOcHJybTRXckJrZGFXdWNiMURra1NZRE1LbVZIVTA0ViIsIm1hYyI6ImUzNjNkOGIyYWQ2NTViYjUyMWE5YTY4Yjc2NzA0Y2ZmNWQzZjcxMDU0NDVlMjNkODZjYjM4MGUxMGU0OTBlZGEiLCJ0YWciOiIifQ==',
    'eyJpdiI6ImhwY2Q1YXU3WUxOUkN3WHFwWXM2V2c9PSIsInZhbHVlIjoiUFVCKzFvclVydGxiTzN6aWJ6OFNKUk1zVVZjQXNVcmNwWTA0OE5zTkU5cDlVQmNMVjFjcG1USnl5SjNVZEttNiIsIm1hYyI6IjQyYzc0MTA1MTFmNTRiMmJmMTBlNzJkZjQxOTdhOGJmMWRjZmMwMjhhNTQ2NWNhZDI4NDI2ZTczNDYxZTVkYjQiLCJ0YWciOiIifQ=='
];

foreach ($encrypted_options as $index => $encrypted) {
    try {
        $decrypted = Crypt::decryptString($encrypted);
        echo "Option " . chr(97 + $index) . ": " . $decrypted . "\n";
    } catch (\Exception $e) {
        echo "Error decrypting option " . ($index + 1) . ": " . $e->getMessage() . "\n";
    }
}
