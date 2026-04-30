<?php
require_once 'database/seeders/Legacy/generate_from_sql.php';

use Database\Seeders\Generated\SqlStreamParser;

$parser = new SqlStreamParser('ofijancom_meeas.sql', 500);
$count = 0;
foreach ($parser->streamChunks() as $chunk) {
    echo "Found table: " . $chunk[0] . "\n";
    $count++;
    if ($count > 5) break;
}

if ($count === 0) {
    echo "No tables found in debug script either.\n";
    // Check first 1000 characters of the file
    $content = file_get_contents('ofijancom_meeas.sql', false, null, 0, 1000);
    echo "First 1000 chars:\n" . $content . "\n";
}
