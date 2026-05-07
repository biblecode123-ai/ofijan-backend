<?php
/**
 * Targeted seeder regeneration for missing/corrupt files
 * Reads from already-generated seeders to count rows or skip
 */

$base = __DIR__;
$sqlDir = "{$base}/database/sql_splits/clean";
$seedersDir = "{$base}/database/seeders";

// Check each SQL file and see if corresponding seeder exists and is non-empty
$files = glob("{$sqlDir}/*.sql");
$missing = [];
foreach ($files as $sqlFile) {
    $table = basename($sqlFile, '.sql');
    if ($table === 'migrations') continue;
    
    // Determine class name
    $class = ucfirst(str_replace(['_', '-'], '', $table));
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

    // Determine namespace (simple mapping)
    $ns = 'Content';
    if (in_array($table, ['roles','permissions','permission_role','users'])) $ns = 'Auth';
    if (in_array($table, ['colleges','departments','topics','exam_categories','exam_modes','exams','questions','question_options','question_images','question_shuffle_rules','question_stats','essay_answers','blank_answers','matching_pairs','daily_quiz_questions','exam_shuffle_settings'])) $ns = 'Academic';
    if (in_array($table, ['plans','subscriptions','subscription_payments'])) $ns = 'Finance';
    if (in_array($table, ['system_settings','template_categories','templates','feature_settings'])) $ns = 'System';
    if (in_array($table, ['exam_attempts','leaderboards','notifications','option_statistics','student_answers','student_exam_preferences','student_scholarship_preferences','tutor_profiles','tutor_grades','tutor_messages','user_activity_logs'])) $ns = 'Activity';
    
    $seederFile = "{$seedersDir}/{$ns}/{$class}.php";
    
    if (!file_exists($seederFile) || filesize($seederFile) < 100) {
        $missing[] = ['table' => $table, 'ns' => $ns, 'class' => $class, 'sql' => $sqlFile];
        echo "MISSING: {$ns}\\{$class}\n";
    }
}

echo "\nNeed to generate " . count($missing) . " seeders.\n";

// For now, list them. We can regenerate these individually using the efficient line-by-line parser.
foreach ($missing as $m) {
    echo "  - {$m['ns']}\\{$m['class']} from {$m['table']}.sql\n";
}
