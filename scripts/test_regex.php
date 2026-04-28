<?php
$sample = "INSERT INTO `questions` (`id`, `exam_id`, `order_number`, `topic_id`, `question_text`, `instruction`, `question_image`, `question_type`, `created_by`, `approved`, `explanation`, `answer`, `points`, `created_at`, `updated_at`, `deleted_at`) VALUES";
if (preg_match('/^INSERT INTO `questions`\s+\((.*?)\)\s+VALUES/i', $sample, $m)) {
    echo "Matched! Columns: " . $m[1] . "\n";
} else {
    echo "No match.\n";
}
echo "Pattern check:\n";
echo "Has backticks: " . (str_contains($sample, '`questions`') ? 'yes' : 'no') . "\n";
echo "Has VALUES: " . (stripos($sample, 'VALUES') !== false ? 'yes' : 'no') . "\n";
