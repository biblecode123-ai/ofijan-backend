<?php
$root = __DIR__;
$candidates = [
    'pharmacy_exam_2017.json',
    'pharmacy_exam_2016_seeder.json',
    'pharmacy_exit_exam_2017_seeder.json',
    'database/seeders/data/pharmacy_model_exam_combined.json',
    'database/seeders/data/pharmacy_exit_exam_2016_january_seeder.json',
    'database/seeders/data/pharmacy_exit_exam_2016_june_seeder.json',
    'pharmacy_coc_exam_seeder.json',
];
foreach ($candidates as $f) {
    $p = $root . '/' . $f;
    if (!file_exists($p)) { echo "MISSING: $f\n"; continue; }
    $data = json_decode(file_get_contents($p), true);
    echo "FILE: $f\n";
    if (!is_array($data)) { echo "  NOT ARRAY\n"; continue; }
    echo "  count=" . count($data) . " isIndexed=" . (array_is_list($data) ? 'yes' : 'no') . "\n";
    // Find first array element
    $first = reset($data);
    if (is_array($first)) {
        echo "  first elem keys: " . implode(',', array_keys($first)) . "\n";
        echo "  first elem sample: " . json_encode($first) . "\n";
    } else {
        echo "  value type: " . gettype($first) . " sample: " . substr((string)$first,0,150) . "\n";
    }
}
