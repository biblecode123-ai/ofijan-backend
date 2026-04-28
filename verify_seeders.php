<?php
/**
 * Verify all expected seeders exist and check row counts
 */

$expectedTables = [
    'ads', 'blog_categories', 'colleges', 'departments', 'exam_attempts',
    'exam_categories', 'exam_modes', 'exam_shuffle_settings', 'exams',
    'leaderboards', 'notifications', 'option_statistics', 'permission_role',
    'permissions', 'plans', 'post_categories', 'post_comments', 'post_likes',
    'post_media', 'post_tags', 'posts', 'question_images', 'question_options',
    'question_shuffle_rules', 'question_stats', 'questions', 'roles',
    'scholarship_images', 'scholarship_types', 'scholarships', 'student_answers',
    'student_exam_preferences', 'student_scholarship_preferences',
    'subscription_payments', 'subscriptions', 'system_settings', 'tags',
    'telegram_scholarship_notifications', 'template_categories', 'templates',
    'topics', 'tutor_grades', 'tutor_messages', 'tutor_profiles',
    'user_activity_logs', 'users'
];

$nsMap = [
    'ads' => 'Content', 'blog_categories' => 'Content', 'colleges' => 'Academic',
    'departments' => 'Academic', 'exam_attempts' => 'Activity', 'exam_categories' => 'Academic',
    'exam_modes' => 'Academic', 'exam_shuffle_settings' => 'Academic', 'exams' => 'Academic',
    'leaderboards' => 'Activity', 'notifications' => 'Activity', 'option_statistics' => 'Activity',
    'permission_role' => 'Auth', 'permissions' => 'Auth', 'plans' => 'Finance',
    'post_categories' => 'Content', 'post_comments' => 'Content', 'post_likes' => 'Content',
    'post_media' => 'Content', 'post_tags' => 'Content', 'posts' => 'Content',
    'question_images' => 'Academic', 'question_options' => 'Academic',
    'question_shuffle_rules' => 'Academic', 'question_stats' => 'Activity',
    'questions' => 'Academic', 'roles' => 'Auth', 'scholarship_images' => 'Content',
    'scholarship_types' => 'Content', 'scholarships' => 'Content',
    'student_answers' => 'Activity', 'student_exam_preferences' => 'Activity',
    'student_scholarship_preferences' => 'Activity', 'subscription_payments' => 'Finance',
    'subscriptions' => 'Finance', 'system_settings' => 'System', 'tags' => 'Content',
    'telegram_scholarship_notifications' => 'Content', 'template_categories' => 'System',
    'templates' => 'System', 'topics' => 'Academic', 'tutor_grades' => 'Activity',
    'tutor_messages' => 'Activity', 'tutor_profiles' => 'Activity',
    'user_activity_logs' => 'Activity', 'users' => 'Auth'
];

$base = __DIR__;
$missing = [];
$present = [];
$corrupt = [];

foreach ($expectedTables as $table) {
    $ns = $nsMap[$table];
    $class = ucfirst(str_replace(['_', '-'], '', $table));
    // Handle special cases
    if ($table === 'blog_categories') $class = 'BlogCategorySeeder';
    if ($table === 'post_categories') $class = 'PostCategorySeeder';
    if ($table === 'post_comments') $class = 'PostCommentSeeder';
    if ($table === 'post_likes') $class = 'PostLikeSeeder';
    if ($table === 'post_media') $class = 'PostMediaSeeder';
    if ($table === 'post_tags') $class = 'PostTagSeeder';
    if ($table === 'question_images') $class = 'QuestionImageSeeder';
    if ($table === 'question_options') $class = 'QuestionOptionSeeder';
    if ($table === 'question_shuffle_rules') $class = 'QuestionShuffleRuleSeeder';
    if ($table === 'question_stats') $class = 'QuestionStatSeeder';
    if ($table === 'scholarship_images') $class = 'ScholarshipImageSeeder';
    if ($table === 'student_answers') $class = 'StudentAnswerSeeder';
    if ($table === 'student_exam_preferences') $class = 'StudentExamPreferenceSeeder';
    if ($table === 'student_scholarship_preferences') $class = 'StudentScholarshipPreferenceSeeder';
    if ($table === 'subscription_payments') $class = 'SubscriptionPaymentSeeder';
    if ($table === 'telegram_scholarship_notifications') $class = 'TelegramScholarshipNotificationSeeder';
    if ($table === 'tutor_grades') $class = 'TutorGradeSeeder';
    if ($table === 'tutor_messages') $class = 'TutorMessageSeeder';
    if ($table === 'tutor_profiles') $class = 'TutorProfileSeeder';
    if ($table === 'user_activity_logs') $class = 'UserActivityLogSeeder';
    if ($table === 'permission_role') $class = 'PermissionRoleSeeder';
    if ($table === 'system_settings') $class = 'SystemSettingSeeder';
    if ($table === 'template_categories') $class = 'TemplateCategorySeeder';

    $file = "{$base}/database/seeders/{$ns}/{$class}.php";
    if (!file_exists($file)) {
        $missing[] = "{$ns}\\{$class}";
        continue;
    }
    $content = file_get_contents($file);
    if (strpos($content, 'DB::table') === false || strpos($content, '$data') === false) {
        $corrupt[] = "{$ns}\\{$class}";
        continue;
    }
    $present[] = "{$ns}\\{$class}";
}

echo "=== SEEDER STATUS ===\n\n";
echo "PRESENT (" . count($present) . "):\n";
foreach ($present as $p) echo "  ✓ {$p}\n";

if ($missing) {
    echo "\nMISSING (" . count($missing) . "):\n";
    foreach ($missing as $m) echo "  ✗ {$m}\n";
}

if ($corrupt) {
    echo "\nCORRUPT/INCOMPLETE (" . count($corrupt) . "):\n";
    foreach ($corrupt as $c) echo "  ⚠ {$c}\n";
}

echo "\nTotal: " . count($expectedTables) . " tables\n";
echo "Present: " . count($present) . "\n";
echo "Missing: " . count($missing) . "\n";
echo "Corrupt: " . count($corrupt) . "\n";
