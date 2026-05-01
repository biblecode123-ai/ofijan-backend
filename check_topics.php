<?php
$topicFile = __DIR__ . '/database/seeders/Academic/TopicSeeder.php';
$content = file_get_contents($topicFile);

// Extract topic IDs
preg_match_all("/'id' => (\d+)/", $content, $matches);
$ids = array_unique($matches[1]);
sort($ids);
echo "Topics seeded: " . implode(', ', $ids) . "\n";
echo "Total topics: " . count($ids) . "\n";
echo "Max topic ID: " . max($ids) . "\n";
echo "Min topic ID: " . min($ids) . "\n";

// Check if 350 exists
if (in_array(350, $ids)) {
    echo "\nTopic 350 EXISTS!\n";
} else {
    echo "\nTopic 350 NOT FOUND in seeded topics.\n";
}
