<?php
$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

echo "=== QUESTIONS SEEDER ANALYSIS ===\n\n";

$content = file_get_contents($questionsFile);

// Count topic_id => 0
$topic0Count = preg_match_all('/\'topic_id\'\s*=>\s*0\b/', $content);
echo "Questions with topic_id = 0: $topic0Count\n";

// Count created_by => 0
$created0Count = preg_match_all('/\'created_by\'\s*=>\s*0\b/', $content);
echo "Questions with created_by = 0: $created0Count\n";

// Extract unique exam_ids
preg_match_all('/\'exam_id\'\s*=>\s*(\d+)/', $content, $examMatches);
$examIds = array_unique($examMatches[1]);
sort($examIds);
echo "\nExam IDs referenced: " . implode(', ', $examIds) . "\n";

// Extract unique topic_ids
preg_match_all('/\'topic_id\'\s*=>\s*(\d+)/', $content, $topicMatches);
$topicIds = array_unique($topicMatches[1]);
sort($topicIds);
echo "Topic IDs used: " . implode(', ', $topicIds) . "\n";

// Extract unique created_by
preg_match_all('/\'created_by\'\s*=>\s*(\d+)/', $content, $creatorMatches);
$creatorIds = array_unique($creatorMatches[1]);
sort($creatorIds);
echo "Created by user IDs: " . implode(', ', $creatorIds) . "\n";

echo "\n=== OPTIONS SEEDER ANALYSIS ===\n\n";
$content2 = file_get_contents($optionsFile);

// Count question options
$optionCount = preg_match_all('/\'question_id\'\s*=>\s*\d+/', $content2);
echo "Total option entries (approximate): $optionCount\n";

// Extract unique question_ids referenced
preg_match_all('/\'question_id\'\s*=>\s*(\d+)/', $content2, $qMatches);
$refQuestionIds = array_unique($qMatches[1]);
sort($refQuestionIds);
echo "Question IDs referenced in options: " . implode(', ', array_slice($refQuestionIds, 0, 20)) . (count($refQuestionIds) > 20 ? " ... ($totalCount total)" : "") . "\n";
echo "Total unique questions referenced: " . count($refQuestionIds) . "\n";

echo "\n=== DIAGNOSTIC ===\n";
$missingTopics = array_diff($topicIds, [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66,67,68,69,70,71,72,73,74,75,76,77,78,79,80,81,82]);
echo "Topic IDs not in seeded range (likely invalid): " . implode(', ', $missingTopics) . "\n";

$missingUsers = array_diff($creatorIds, range(1, 2500)); //  users are up to ~2500 in Refactored\UsersSeeder
echo "Creator IDs possibly not seeded: " . implode(', ', $missingUsers) . "\n";

echo "\n";
