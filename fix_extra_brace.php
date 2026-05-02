<?php
$filePath = 'database/seeders/Refactored/QuestionsSeeder.php';
$content = file_get_contents($filePath);

// Remove the double { after $data = [
$old = "        \$data = [\n    {";
$new = "        \$data = [";

$content = str_replace($old, $new, $content, $count);
if ($count > 0) {
    file_put_contents($filePath, $content);
    echo "Fixed extra brace. Replaced $count occurrences.\n";
} else {
    echo "Could not find extra brace pattern.\n";
    // Let's check what's actually there
    echo "Context around data start:\n";
    $lines = explode("\n", $content);
    echo implode("\n", array_slice($lines, 44, 10));
}
?>
