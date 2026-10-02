<?php
// TEMP: flag seeders whose topics-table queries/inserts use columns that do not exist
// on the topics table (name, department_id, created_by).

$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../database/seeders'));
$bad = [];
foreach ($rii as $file) {
    if ($file->isDir() || substr($file->getFilename(), -4) !== '.php') {
        continue;
    }
    $src = file_get_contents($file->getPathname());
    $needle = "DB::table('topics')";
    $offset = 0;
    while (($p = strpos($src, $needle, $offset)) !== false) {
        $offset = $p + 1;
        $chunk = substr($src, $p, 700);
        $flags = [];
        foreach (["->where('name'", "->where('department_id'", "'name' =>", "'department_id' =>", "'created_by' =>"] as $badCol) {
            if (strpos($chunk, $badCol) !== false) {
                $flags[] = $badCol;
            }
        }
        if ($flags) {
            $rel = substr($file->getPathname(), strpos($file->getPathname(), 'database/seeders'));
            $line = substr_count(substr($src, 0, $p), "\n") + 1;
            $bad[$rel][] = "L$line: " . implode(', ', $flags);
        }
    }
}

foreach ($bad as $f => $hits) {
    echo $f . "\n";
    foreach (array_unique($hits) as $h) {
        echo "    $h\n";
    }
}
echo "\nFiles with broken topics usage: " . count($bad) . "\n";
