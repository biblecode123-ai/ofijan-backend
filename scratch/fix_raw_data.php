<?php

$files = [
    'rawdat/infromation system 2018.txt',
    'rawdat/IT-EXIT EXAM-2018.txt'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    echo "Fixing $file...\n";
    $content = file_get_contents($file);
    
    // Replace straight apostrophes in words with doubled ones for SQL
    // Example: organization's -> organization''s
    // We target apostrophes surrounded by letters
    $newContent = preg_replace('/([a-z])\'([a-z])/i', '$1\'\'$2', $content);
    
    if ($newContent !== $content) {
        file_put_contents($file, $newContent);
        echo "  Fixed unescaped apostrophes.\n";
    } else {
        echo "  No changes needed.\n";
    }
}
