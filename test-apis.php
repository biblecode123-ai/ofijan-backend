<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Http;

$baseUrl = 'http://127.0.0.1:8000/api';
$token = '12|2pxFTKNMYLDkMj9bySlNgAISUJPjE9gzFTjCXnMA4cfec1ee';

echo "=== API Testing Script ===\n\n";

function testEndpoint($method, $endpoint, $data = null, $description = '') {
    global $baseUrl, $token;
    
    echo "Testing: $description\n";
    echo "Method: $method $endpoint\n";
    
    try {
        $client = Http::withToken($token);
        
        if ($method === 'GET') {
            $response = $client->get($baseUrl . $endpoint);
        } elseif ($method === 'POST') {
            $response = $client->post($baseUrl . $endpoint, $data);
        } elseif ($method === 'PUT') {
            $response = $client->put($baseUrl . $endpoint, $data);
        } elseif ($method === 'DELETE') {
            $response = $client->delete($baseUrl . $endpoint);
        }
        
        $status = $response->status();
        $success = $response->successful();
        
        echo "Status: $status - " . ($success ? 'SUCCESS' : 'FAILED') . "\n";
        
        if ($success) {
            echo "Response: " . substr($response->body(), 0, 200) . "...\n";
        } else {
            echo "Error: " . $response->body() . "\n";
        }
        
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "\n";
    }
    
    echo str_repeat("-", 50) . "\n\n";
}

// 1. Test Topics API
echo "1. TESTING TOPICS API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/topics', null, 'Get all topics');

$topicData = [
    'subject' => 'Mathematics',
    'topic_name' => 'Test Algebra',
    'category_id' => 1,
    'description' => 'Test topic for algebra',
    'difficulty_level' => 'beginner',
    'estimated_hours' => 10,
    'tags' => ['algebra', 'math'],
    'is_active' => true
];

testEndpoint('POST', '/topics', $topicData, 'Create new topic');

// Update the topic (assuming ID 1 exists)
$updateData = [
    'description' => 'Updated description for test topic',
    'estimated_hours' => 15
];

testEndpoint('PUT', '/topics/1', $updateData, 'Update topic');

// 2. Test Student Activity Logs API
echo "2. TESTING STUDENT ACTIVITY LOGS API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/student-activity-logs', null, 'Get all activity logs');

$activityData = [
    'student_id' => 1,
    'activity_type' => 'login',
    'activity_description' => 'Student logged in for testing',
    'ip_address' => '127.0.0.1',
    'user_agent' => 'Test Agent',
    'session_id' => 'test_session_' . time()
];

testEndpoint('POST', '/student-activity-logs', $activityData, 'Create activity log');

// 3. Test Student Answers API
echo "3. TESTING STUDENT ANSWERS API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/student-answers', null, 'Get all student answers');

$answerData = [
    'student_id' => 1,
    'question_id' => 1,
    'selected_option_id' => 1,
    'is_correct' => true,
    'confidence_level' => 4,
    'time_taken_seconds' => 120
];

testEndpoint('POST', '/student-answers', $answerData, 'Create student answer');

// 4. Test Student Exam Preferences API
echo "4. TESTING STUDENT EXAM PREFERENCES API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/student-exam-preferences', null, 'Get all exam preferences');

$preferenceData = [
    'student_id' => 1,
    'exam_category_id' => 1,
    'preferred_difficulty' => 'medium',
    'preferred_time_limit' => 60,
    'preferred_question_count' => 20,
    'auto_submit_enabled' => true,
    'show_hints_enabled' => false,
    'allow_review_enabled' => true
];

testEndpoint('POST', '/student-exam-preferences', $preferenceData, 'Create exam preference');

// 5. Test Student Scholarship Preferences API
echo "5. TESTING STUDENT SCHOLARSHIP PREFERENCES API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/student-scholarship-preferences', null, 'Get all scholarship preferences');

$scholarshipData = [
    'student_id' => 1,
    'preferred_amount_min' => 1000,
    'preferred_amount_max' => 10000,
    'preferred_currency' => 'USD',
    'preferred_deadline_range' => '6_months',
    'application_reminder_enabled' => true,
    'deadline_alert_enabled' => true,
    'new_scholarship_alert_enabled' => true
];

testEndpoint('POST', '/student-scholarship-preferences', $scholarshipData, 'Create scholarship preference');

// 6. Test Telegram Campaign API
echo "6. TESTING TELEGRAM CAMPAIGN API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/telegram-campaigns', null, 'Get all campaigns');

$campaignData = [
    'campaign_name' => 'Test Campaign',
    'campaign_type' => 'announcement',
    'target_audience' => 'all',
    'message_content' => 'This is a test campaign message',
    'is_active' => true,
    'send_immediately' => false
];

testEndpoint('POST', '/telegram-campaigns', $campaignData, 'Create campaign');

// 7. Test Telegram Scholarship Notifications API
echo "7. TESTING TELEGRAM SCHOLARSHIP NOTIFICATIONS API\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/telegram-scholarship-notifications', null, 'Get all notifications');

$notificationData = [
    'scholarship_id' => 1,
    'notification_type' => 'new_scholarship',
    'message_template' => 'New scholarship available: {title}',
    'target_audience' => 'all',
    'priority' => 'normal',
    'include_scholarship_details' => true,
    'include_deadline_info' => true
];

testEndpoint('POST', '/telegram-scholarship-notifications', $notificationData, 'Create notification');

// 8. Test Advanced Endpoints
echo "8. TESTING ADVANCED ENDPOINTS\n";
echo str_repeat("=", 50) . "\n";

testEndpoint('GET', '/topics/statistics', null, 'Get topics statistics');
testEndpoint('GET', '/topics/dashboard', null, 'Get topics dashboard');
testEndpoint('GET', '/student-activity-logs/statistics', null, 'Get activity logs statistics');
testEndpoint('GET', '/student-answers/statistics', null, 'Get student answers statistics');
testEndpoint('GET', '/student-exam-preferences/statistics', null, 'Get exam preferences statistics');
testEndpoint('GET', '/student-scholarship-preferences/statistics', null, 'Get scholarship preferences statistics');
testEndpoint('GET', '/telegram-campaigns/statistics', null, 'Get campaigns statistics');
testEndpoint('GET', '/telegram-scholarship-notifications/statistics', null, 'Get notifications statistics');

echo "=== API Testing Complete ===\n";
