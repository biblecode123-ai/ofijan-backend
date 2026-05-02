<?php
$content = file_get_contents('database/seeders/Refactored/QuestionsSeeder.php');
preg_match_all('/[\'"]id[\'"] => (\d+)/', $content, $matches);
$ids = $matches[1];
$counts = array_count_values($ids);
foreach ($counts as $id => $count) {
    if ($count > 1) {
        echo "ID $id appears $count times\n";
    }
}