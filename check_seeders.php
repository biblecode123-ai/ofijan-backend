<?php
/**
 * Diagnostic script to check for foreign key issues in QuestionsSeeder and QuestionsOptionsSeeder
 */

$questionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsSeeder.php';
$optionsFile = __DIR__ . '/database/seeders/Refactored/QuestionsOptionsSeeder.php';

echo "=== CHECKING QUESTIONS SEEDER ===\n\n";

// Extract all data arrays from QuestionsSeeder
$content = file_get_contents($questionsFile);

// Find all seedPart methods
preg_match_all('/private function seedPart(\d+)\(\): void\n\s*{([^}]+)}\n/', $content, $matches, PREG_SET_ORDER);

$allQuestions = [];
foreach ($matches as $match) {
    $partNum = $match[1];
    $code = $match[2];
    // Extract $data array
    if (preg_match_all('/\'id\' => (\d+),.*?\'exam_id\' => (\d+),.*?\'created_by\' => (\d+),.*?\'topic_id\' => (\d+)/s', $code, $qMatches, PREG_SET_ORDER)) {
        foreach ($qMatches as $q) {
            $allQuestions[] = [
                'id' => (int)$q[1],
                'exam_id' => (int)$q[2],
                'created_by' => (int)$q[3],
                'topic_id' => (int)$q[4],
            ];
        }
    }
}

echo "Total questions: " . count($allQuestions) . "\n";

// Check for invalid references
$invalidTopic = [];
$invalidCreatedBy = [];
$examIds = [];

foreach ($allQuestions as $q) {
    $examIds[$q['exam_id']] = true;
    if ($q['topic_id'] == 0) {
        $invalidTopic[] = $q['id'];
    }
    if ($q['created_by'] == 0) {
        $invalidCreatedBy[] = $q['id'];
    }
}

echo "\n--- Exam IDs referenced ---\n";
sort($examIds);
echo "Used: " . implode(', ', array_keys($examIds)) . "\n";

echo "\n--- Questions with topic_id = 0 (INVALID) ---\n";
if ($invalidTopic) {
    echo "Count: " . count($invalidTopic) . "\n";
    echo "Sample IDs: " . implode(', ', array_slice($invalidTopic, 0, 20)) . "\n";
} else {
    echo "None found ✓\n";
}

echo "\n--- Questions with created_by = 0 (INVALID) ---\n";
if ($invalidCreatedBy) {
    echo "Count: " . count($invalidCreatedBy) . "\n";
    echo "Sample IDs: " . implode(', ', array_slice($invalidCreatedBy, 0, 20)) . "\n";
} else {
    echo "None found ✓\n";
}

echo "\n\n=== CHECKING OPTIONS SEEDER ===\n\n";

$content2 = file_get_contents($optionsFile);
preg_match_all('/private function seedPart(\d+)\(\): void\n\s*{([^}]+)}\n/', $content2, $matches2, PREG_SET_ORDER);

$allOptions = [];
foreach ($matches2 as $match) {
    $partNum = $match[1];
    $code = $match[2];
    if (preg_match_all('/\'id\' => (\d+),.*?\'question_id\' => (\d+),/s', $code, $oMatches, PREG_SET_ORDER)) {
        foreach ($oMatches as $o) {
            $allOptions[] = [
                'id' => (int)$o[1],
                'question_id' => (int)$o[2],
            ];
        }
    }
}

echo "Total options: " . count($allOptions) . "\n";

// Check for options referencing non-existent questions
$questionIdsInSeeder = array_column($allQuestions, 'id');
$questionIdsSet = array_flip($questionIdsInSeeder);

$orphanedOptions = [];
foreach ($allOptions as $opt) {
    if (!isset($questionIdsSet[$opt['question_id']])) {
        $orphanedOptions[] = $opt['id'];
    }
}

echo "\n--- Options with missing question references ---\n";
if ($orphanedOptions) {
    echo "Count: " . count($orphanedOptions) . "\n";
    echo "Sample option IDs: " . implode(', ', array_slice($orphanedOptions, 0, 20)) . "\n";
} else {
    echo "None found ✓\n";
}

echo "\n\n=== SUMMARY ===\n";
echo "Issues to fix:\n";
echo "1. Replace topic_id=0 with a valid topic ID (e.g., 1 for General Knowledge)\n";
echo "2. Replace created_by=0 with a valid user ID (e.g., from Refactored\UsersSeeder)\n";
echo "3. Ensure all exam_id values exist in Refactored\ExamsSeeder\n";
