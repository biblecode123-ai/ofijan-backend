<?php

/**
 * COMPREHENSIVE API BULK TESTER - Testing All 395+ Endpoints
 * Tests every single API endpoint systematically
 */

const BASE_URL = "http://127.0.0.1:8000/api";
const ADMIN_CREDENTIALS = [
    "email" => "admin@ofijan.com", 
    "password" => "password123"
];
const REPORT_FILE = "comprehensive_api_test_report.txt";

// Configuration
const DEBUG_MODE = true;
const MAX_ID_RANGE = 5; // Reduced for faster testing

class ComprehensiveApiTester {
    private $token = null;
    private $testResults = [
        'total' => 0,
        'passed' => 0,
        'failed' => 0,
        'expected_errors' => 0,
        'auth_failures' => 0,
        'server_errors' => 0
    ];

    private function logEvent($status, $method, $uri, $httpCode, $message = "") {
        $this->testResults['total']++;
        
        switch($status) {
            case 'PASS': $this->testResults['passed']++; break;
            case 'FAIL': $this->testResults['failed']++; break;
            case 'EXPECTED': $this->testResults['expected_errors']++; break;
            case 'AUTH_FAIL': $this->testResults['auth_failures']++; break;
            case 'SERVER_ERROR': $this->testResults['server_errors']++; break;
        }
        
        $entry = sprintf("[%s] | %-6s | %-45s | HTTP:%-4s | %s", 
            str_pad($status, 12), 
            $method, 
            $uri, 
            $httpCode, 
            $message
        );
        echo $entry . PHP_EOL;
        file_put_contents(REPORT_FILE, $entry . PHP_EOL, FILE_APPEND);
    }

    private function request($path, $method = 'GET', $data = null) {
        $ch = curl_init(BASE_URL . $path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $headers = ['Content-Type: application/json', 'Accept: application/json'];
        if ($this->token) { 
            $headers[] = "Authorization: Bearer " . $this->token; 
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($data) { curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if (DEBUG_MODE && $error) {
            echo "    [DEBUG] Curl Error: {$error}" . PHP_EOL;
        }

        return ['code' => $httpCode, 'data' => json_decode($response, true), 'error' => $error];
    }

    public function run() {
        file_put_contents(REPORT_FILE, "=== COMPREHENSIVE API TEST REPORT === " . date('Y-m-d H:i:s') . PHP_EOL);
        
        echo "=== AUTHENTICATION ===" . PHP_EOL;
        $login = $this->request("/login", "POST", ADMIN_CREDENTIALS);
        if ($login['code'] === 200) {
            $this->token = $login['data']['token'];
            $this->logEvent("PASS", "POST", "/login", 200, "Login successful");
        } else {
            $this->logEvent("FAIL", "POST", "/login", $login['code'], "Login failed");
            return;
        }

        echo "\n=== TESTING ALL API ENDPOINTS ===" . PHP_EOL;
        
        // Test endpoints by category
        $this->testAuthenticationEndpoints();
        $this->testUserManagementEndpoints();
        $this->testExamEndpoints();
        $this->testQuestionEndpoints();
        $this->testScholarshipEndpoints();
        $this->testBlogEndpoints();
        $this->testPaymentEndpoints();
        $this->testAdminEndpoints();
        $this->testTelegramEndpoints();
        $this->testTutorEndpoints();
        $this->testFeatureEndpoints();
        $this->testSystemEndpoints();

        $this->printSummary();
    }

    private function testAuthenticationEndpoints() {
        echo "\n--- Authentication Endpoints ---" . PHP_EOL;
        
        $endpoints = [
            ["POST", "/register", ["name" => "Test User", "email" => "test@example.com", "password" => "password123"]],
            ["POST", "/login", ADMIN_CREDENTIALS],
            ["POST", "/forgot-password", ["email" => "test@example.com"]],
            ["POST", "/reset-password", ["email" => "test@example.com", "token" => "test", "password" => "newpassword"]],
            ["GET", "/auth/google"],
            ["GET", "/auth/google/callback"],
        ];

        foreach ($endpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testUserManagementEndpoints() {
        echo "\n--- User Management Endpoints ---" . PHP_EOL;
        
        $endpoints = [
            ["GET", "/profile"],
            ["PUT", "/profile", ["name" => "Updated Name"]],
            ["POST", "/change-password", ["current_password" => "password123", "password" => "newpassword123"]],
            ["POST", "/logout"],
            ["POST", "/logout-all"],
            ["GET", "/users"],
            ["POST", "/users", ["name" => "Test User", "email" => "test2@example.com", "password" => "password123", "role" => "student"]],
            ["GET", "/users/1"],
            ["PUT", "/users/1", ["name" => "Updated User"]],
            ["DELETE", "/users/1"],
            ["GET", "/auth/google/link"],
            ["GET", "/auth/google/link/callback"],
            ["POST", "/auth/google/unlink"],
            ["POST", "/auth/google/check"],
        ];

        foreach ($endpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testExamEndpoints() {
        echo "\n--- Exam Endpoints ---" . PHP_EOL;
        
        // Public exam endpoints
        $publicEndpoints = [
            ["GET", "/exams/public"],
            ["GET", "/exams/public/categories"],
            ["GET", "/exams/public/category/1"],
            ["GET", "/exams/public/1"],
            ["GET", "/exams/public/1/questions"],
            ["POST", "/exams/public/1/start"],
            ["POST", "/exams/public/attempt/1/submit"],
        ];

        foreach ($publicEndpoints as $endpoint) {
            // Test without token first
            $originalToken = $this->token;
            $this->token = null;
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code'], "Public");
            $this->token = $originalToken;
        }

        // Protected exam endpoints
        $protectedEndpoints = [
            ["GET", "/exams"],
            ["POST", "/exams", ["title" => "Test Exam", "category_id" => 1, "type" => "practice"]],
            ["GET", "/exams/1"],
            ["PUT", "/exams/1", ["title" => "Updated Exam"]],
            ["DELETE", "/exams/1"],
            ["GET", "/exams/statistics"],
            ["GET", "/exams/search"],
            ["GET", "/exams/category/1"],
            ["GET", "/exams/type/practice"],
            ["GET", "/exams/available"],
            ["GET", "/exams/dashboard"],
            ["GET", "/exams/creator/1"],
            ["GET", "/exams/by-questions"],
            ["GET", "/exams/1/questions"],
            ["GET", "/exams/1/statistics"],
            ["GET", "/exams/1/question-analytics"],
        ];

        foreach ($protectedEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Exam Questions endpoints
        $examQuestionEndpoints = [
            ["GET", "/exam-questions"],
            ["POST", "/exam-questions", ["exam_id" => 1, "question_id" => 1, "points" => 10]],
            ["GET", "/exam-questions/1"],
            ["PUT", "/exam-questions/1", ["points" => 15]],
            ["DELETE", "/exam-questions/1"],
        ];

        foreach ($examQuestionEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Exam Attempts endpoints
        $examAttemptEndpoints = [
            ["GET", "/exam-attempts"],
            ["POST", "/exam-attempts/start", ["exam_id" => 1]],
            ["GET", "/exam-attempts/1"],
            ["POST", "/exam-attempts/1/submit"],
            ["POST", "/exam-attempts/1/abandon"],
            ["GET", "/exam-attempts/1/result"],
            ["GET", "/exam-attempts/student/1"],
            ["GET", "/exam-attempts/exam/1"],
            ["GET", "/exam-attempts/ongoing"],
            ["GET", "/exam-attempts/statistics/1"],
            ["GET", "/exam-attempts/performance/1"],
            ["GET", "/exam-attempts/question-analytics/1"],
        ];

        foreach ($examAttemptEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testQuestionEndpoints() {
        echo "\n--- Question Endpoints ---" . PHP_EOL;
        
        $endpoints = [
            ["GET", "/questions"],
            ["POST", "/questions", ["question_text" => "Test Question", "topic_id" => 1, "type" => "multiple_choice"]],
            ["GET", "/questions/1"],
            ["PUT", "/questions/1", ["question_text" => "Updated Question"]],
            ["DELETE", "/questions/1"],
            ["GET", "/questions/topic/1"],
            ["GET", "/questions/type/multiple_choice"],
            ["GET", "/questions/approved"],
            ["GET", "/questions/pending"],
            ["GET", "/questions/creator/1"],
            ["GET", "/questions/search"],
            ["GET", "/questions/with-options"],
            ["GET", "/questions/without-options"],
            ["GET", "/questions/statistics"],
            ["GET", "/questions/random"],
            ["GET", "/questions/exam-prep"],
            ["POST", "/questions/bulk-approve", ["question_ids" => [1, 2]]],
            ["POST", "/questions/bulk-reject", ["question_ids" => [1, 2]]],
            ["POST", "/questions/1/approve"],
            ["POST", "/questions/1/reject"],
        ];

        foreach ($endpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Question Options endpoints
        $optionEndpoints = [
            ["GET", "/question-options"],
            ["POST", "/question-options", ["question_id" => 1, "option_text" => "Test Option", "is_correct" => true]],
            ["GET", "/question-options/1"],
            ["PUT", "/question-options/1", ["option_text" => "Updated Option"]],
            ["DELETE", "/question-options/1"],
            ["GET", "/question-options/question/1"],
            ["GET", "/question-options/correct/1"],
            ["GET", "/question-options/incorrect/1"],
            ["GET", "/question-options/exam/1"],
            ["GET", "/question-options/search"],
            ["GET", "/question-options/statistics"],
            ["GET", "/question-options/validate/1"],
            ["GET", "/question-options/with-images"],
            ["POST", "/question-options/bulk-create", ["options" => [["question_id" => 1, "option_text" => "Option 1"]]]],
            ["POST", "/question-options/bulk-delete", ["option_ids" => [1, 2]]],
            ["POST", "/question-options/set-correct", ["question_id" => 1, "option_id" => 1]],
        ];

        foreach ($optionEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testScholarshipEndpoints() {
        echo "\n--- Scholarship Endpoints ---" . PHP_EOL;
        
        // Public scholarship endpoints
        $publicEndpoints = [
            ["GET", "/scholarships"],
            ["GET", "/scholarships/1"],
        ];

        foreach ($publicEndpoints as $endpoint) {
            $originalToken = $this->token;
            $this->token = null;
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code'], "Public");
            $this->token = $originalToken;
        }

        // Protected scholarship endpoints
        $protectedEndpoints = [
            ["GET", "/scholarship-types"],
            ["POST", "/scholarship-types", ["name" => "Test Type", "description" => "Test"]],
            ["GET", "/scholarship-types/1"],
            ["PUT", "/scholarship-types/1", ["name" => "Updated Type"]],
            ["DELETE", "/scholarship-types/1"],
            ["GET", "/scholarship-types/active"],
            ["GET", "/scholarship-types/with-scholarships"],
            ["GET", "/scholarship-types/search"],
            ["GET", "/scholarship-types/statistics"],
            ["GET", "/scholarship-types/dashboard"],
            ["POST", "/scholarship-types/1/activate"],
            ["POST", "/scholarship-types/1/deactivate"],
            ["POST", "/scholarships", ["title" => "Test Scholarship", "type_id" => 1]],
            ["GET", "/scholarships/1"],
            ["PUT", "/scholarships/1", ["title" => "Updated Scholarship"]],
            ["DELETE", "/scholarships/1"],
            ["POST", "/scholarships/1/activate"],
            ["POST", "/scholarships/1/deactivate"],
        ];

        foreach ($protectedEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testBlogEndpoints() {
        echo "\n--- Blog/Post Endpoints ---" . PHP_EOL;
        
        // Public blog endpoints
        $publicEndpoints = [
            ["GET", "/posts"],
            ["GET", "/posts/test-post"],
            ["GET", "/posts/featured"],
            ["GET", "/posts/test-post/related"],
            ["GET", "/categories"],
            ["GET", "/categories/test-category"],
            ["GET", "/tags"],
            ["GET", "/tags/test-tag"],
            ["GET", "/posts/1/media"],
            ["GET", "/posts/1/comments"],
        ];

        foreach ($publicEndpoints as $endpoint) {
            $originalToken = $this->token;
            $this->token = null;
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code'], "Public");
            $this->token = $originalToken;
        }

        // Protected blog endpoints
        $protectedEndpoints = [
            ["POST", "/posts", ["title" => "Test Post", "content" => "Test content", "status" => "published"]],
            ["GET", "/posts/1"],
            ["PUT", "/posts/1", ["title" => "Updated Post"]],
            ["DELETE", "/posts/1"],
            ["POST", "/categories", ["name" => "Test Category", "description" => "Test"]],
            ["GET", "/categories/1"],
            ["PUT", "/categories/1", ["name" => "Updated Category"]],
            ["DELETE", "/categories/1"],
            ["POST", "/tags", ["name" => "Test Tag"]],
            ["GET", "/tags/1"],
            ["PUT", "/tags/1", ["name" => "Updated Tag"]],
            ["DELETE", "/tags/1"],
            ["POST", "/posts/1/media", ["media_url" => "http://example.com/image.jpg"]],
            ["GET", "/post-media/1"],
            ["PUT", "/post-media/1", ["media_url" => "http://example.com/updated.jpg"]],
            ["DELETE", "/post-media/1"],
            ["POST", "/posts/1/comments", ["comment" => "Test comment"]],
            ["GET", "/comments/1"],
            ["PUT", "/comments/1", ["comment" => "Updated comment"]],
            ["DELETE", "/comments/1"],
        ];

        foreach ($protectedEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Like endpoints
        $likeEndpoints = [
            ["POST", "/posts/1/like"],
            ["GET", "/posts/1/like/check"],
            ["GET", "/posts/1/likes"],
        ];

        foreach ($likeEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testPaymentEndpoints() {
        echo "\n--- Payment Endpoints ---" . PHP_EOL;
        
        // Public payment endpoints
        $publicEndpoints = [
            ["GET", "/payments/public-key"],
            ["GET", "/payments/verify/test123"],
        ];

        foreach ($publicEndpoints as $endpoint) {
            $originalToken = $this->token;
            $this->token = null;
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code'], "Public");
            $this->token = $originalToken;
        }

        // Protected payment endpoints
        $protectedEndpoints = [
            ["POST", "/payments/initialize", ["amount" => 100, "payment_method" => "card"]],
            ["GET", "/payments/user"],
        ];

        foreach ($protectedEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testAdminEndpoints() {
        echo "\n--- Admin Endpoints ---" . PHP_EOL;
        
        $endpoints = [
            ["GET", "/admin/dashboard"],
            ["GET", "/admin/stats"],
            ["GET", "/admin/showcased-students"],
            ["POST", "/admin/showcased-students", ["student_id" => 1, "description" => "Test showcase"]],
            ["GET", "/admin/showcased-students/1"],
            ["PUT", "/admin/showcased-students/1", ["description" => "Updated showcase"]],
            ["DELETE", "/admin/showcased-students/1"],
            ["PUT", "/feedback/1", ["status" => "resolved"]],
            ["DELETE", "/feedback/1"],
            ["POST", "/leaderboard", ["user_id" => 1, "score" => 100]],
            ["GET", "/leaderboard/1"],
            ["PUT", "/leaderboard/1", ["score" => 150]],
            ["DELETE", "/leaderboard/1"],
            ["GET", "/leaderboard/date-range"],
            ["GET", "/admin/payment-settings"],
            ["POST", "/admin/payment-settings", ["key" => "test_key", "value" => "test_value"]],
            ["GET", "/admin/feature-settings"],
            ["POST", "/admin/feature-settings", ["feature_name" => "test_feature", "is_active" => true]],
            ["GET", "/admin/feature-settings/1"],
            ["PUT", "/admin/feature-settings/1", ["is_active" => false]],
            ["DELETE", "/admin/feature-settings/1"],
            ["POST", "/admin/feature-settings/1/toggle"],
            ["POST", "/admin/feature-settings/1/set-premium"],
            ["POST", "/admin/feature-settings/1/set-free"],
            ["POST", "/admin/feature-settings/seed-defaults"],
        ];

        foreach ($endpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testTelegramEndpoints() {
        echo "\n--- Telegram Endpoints ---" . PHP_EOL;
        
        $campaignEndpoints = [
            ["GET", "/telegram-campaigns"],
            ["POST", "/telegram-campaigns", ["title" => "Test Campaign", "message" => "Test message"]],
            ["GET", "/telegram-campaigns/1"],
            ["PUT", "/telegram-campaigns/1", ["title" => "Updated Campaign"]],
            ["DELETE", "/telegram-campaigns/1"],
            ["GET", "/telegram-campaigns/type/news"],
            ["GET", "/telegram-campaigns/audience/students"],
            ["GET", "/telegram-campaigns/active"],
            ["GET", "/telegram-campaigns/scheduled"],
            ["GET", "/telegram-campaigns/sent"],
            ["GET", "/telegram-campaigns/creator/1"],
            ["GET", "/telegram-campaigns/search"],
            ["GET", "/telegram-campaigns/statistics"],
            ["GET", "/telegram-campaigns/dashboard"],
            ["POST", "/telegram-campaigns/1/send"],
            ["POST", "/telegram-campaigns/1/schedule"],
            ["POST", "/telegram-campaigns/1/cancel"],
            ["POST", "/telegram-campaigns/1/duplicate"],
        ];

        foreach ($campaignEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        $notificationEndpoints = [
            ["GET", "/telegram-scholarship-notifications"],
            ["POST", "/telegram-scholarship-notifications", ["scholarship_id" => 1, "message" => "Test notification"]],
            ["GET", "/telegram-scholarship-notifications/1"],
            ["PUT", "/telegram-scholarship-notifications/1", ["message" => "Updated notification"]],
            ["DELETE", "/telegram-scholarship-notifications/1"],
            ["GET", "/telegram-scholarship-notifications/scholarship/1"],
            ["GET", "/telegram-scholarship-notifications/type/1"],
            ["GET", "/telegram-scholarship-notifications/notification-type/announcement"],
            ["GET", "/telegram-scholarship-notifications/priority/high"],
            ["GET", "/telegram-scholarship-notifications/scheduled"],
            ["GET", "/telegram-scholarship-notifications/sent"],
            ["GET", "/telegram-scholarship-notifications/failed"],
            ["GET", "/telegram-scholarship-notifications/sender/1"],
            ["GET", "/telegram-scholarship-notifications/search"],
            ["GET", "/telegram-scholarship-notifications/statistics"],
            ["GET", "/telegram-scholarship-notifications/dashboard"],
            ["POST", "/telegram-scholarship-notifications/1/send"],
            ["POST", "/telegram-scholarship-notifications/1/schedule"],
            ["POST", "/telegram-scholarship-notifications/1/cancel"],
            ["POST", "/telegram-scholarship-notifications/1/resend"],
            ["POST", "/telegram-scholarship-notifications/1/duplicate"],
        ];

        foreach ($notificationEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testTutorEndpoints() {
        echo "\n--- Tutor Endpoints ---" . PHP_EOL;
        
        // Public tutor endpoints
        $publicEndpoints = [
            ["GET", "/tutors/marketplace"],
            ["GET", "/tutors"],
        ];

        foreach ($publicEndpoints as $endpoint) {
            $originalToken = $this->token;
            $this->token = null;
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code'], "Public");
            $this->token = $originalToken;
        }

        // Protected tutor endpoints
        $protectedEndpoints = [
            ["POST", "/tutors/profile", ["bio" => "Test bio", "subjects" => ["Math", "Science"]]],
            ["GET", "/tutors/profile/1"],
            ["GET", "/messages/1"],
            ["POST", "/messages/send", ["recipient_id" => 1, "message" => "Test message"]],
            ["PUT", "/messages/1/read"],
        ];

        foreach ($protectedEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function testFeatureEndpoints() {
        echo "\n--- Feature Endpoints ---" . PHP_EOL;
        
        // Public feature endpoints
        $publicEndpoints = [
            ["GET", "/features/active"],
            ["GET", "/features/test_feature"],
        ];

        foreach ($publicEndpoints as $endpoint) {
            $originalToken = $this->token;
            $this->token = null;
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], false);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code'], "Public");
            $this->token = $originalToken;
        }
    }

    private function testSystemEndpoints() {
        echo "\n--- System & Content Endpoints ---" . PHP_EOL;
        
        // Exam Categories
        $endpoints = [
            ["GET", "/exam-categories"],
            ["POST", "/exam-categories", ["name" => "Test Category", "description" => "Test"]],
            ["GET", "/exam-categories/1"],
            ["PUT", "/exam-categories/1", ["name" => "Updated Category"]],
            ["DELETE", "/exam-categories/1"],
            ["GET", "/exam-categories/statistics"],
            ["GET", "/exam-categories/search"],
        ];

        foreach ($endpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Topics
        $topicEndpoints = [
            ["GET", "/topics"],
            ["POST", "/topics", ["topic_name" => "Test Topic", "category_id" => 1]],
            ["GET", "/topics/1"],
            ["PUT", "/topics/1", ["topic_name" => "Updated Topic"]],
            ["DELETE", "/topics/1"],
            ["GET", "/topics/active"],
            ["POST", "/topics/by-tags", ["tags" => ["math", "science"]]],
            ["GET", "/topics/category/1"],
            ["GET", "/topics/difficulty/easy"],
            ["GET", "/topics/search"],
            ["GET", "/topics/statistics"],
            ["GET", "/topics/dashboard"],
            ["GET", "/topics/with-questions-count"],
            ["POST", "/topics/1/activate"],
            ["POST", "/topics/1/deactivate"],
            ["GET", "/topics/1/analytics"],
            ["GET", "/topics/1/questions"],
            ["GET", "/topics/1/questions/approved"],
            ["GET", "/topics/1/questions/difficulty/easy"],
        ];

        foreach ($topicEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Daily Quizzes
        $quizEndpoints = [
            ["GET", "/daily-quizzes"],
            ["POST", "/daily-quizzes", ["title" => "Test Quiz", "date" => "2026-03-17"]],
            ["GET", "/daily-quizzes/1"],
            ["PUT", "/daily-quizzes/1", ["title" => "Updated Quiz"]],
            ["DELETE", "/daily-quizzes/1"],
            ["GET", "/daily-quizzes/today"],
            ["GET", "/daily-quizzes/by-date-range"],
            ["GET", "/daily-quizzes/category/1"],
            ["GET", "/daily-quizzes/topic/1"],
            ["GET", "/daily-quizzes/statistics"],
            ["POST", "/daily-quizzes/from-exam", ["exam_id" => 1]],
            ["POST", "/daily-quizzes/from-topic", ["topic_id" => 1]],
            ["POST", "/daily-quizzes/1/publish"],
            ["POST", "/daily-quizzes/1/send-telegram"],
            ["GET", "/daily-quizzes/available-questions"],
            ["POST", "/daily-quizzes/create-questions", ["quiz_id" => 1, "questions" => [1, 2]]],
            ["POST", "/daily-quizzes/add-questions", ["quiz_id" => 1, "question_ids" => [1, 2]]],
            ["POST", "/daily-quizzes/1/submit"],
            ["GET", "/daily-quizzes/1/leaderboard"],
        ];

        foreach ($quizEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Daily Quiz Questions
        $quizQuestionEndpoints = [
            ["GET", "/daily-quiz-questions"],
            ["POST", "/daily-quiz-questions", ["quiz_id" => 1, "question_id" => 1]],
            ["GET", "/daily-quiz-questions/1"],
            ["PUT", "/daily-quiz-questions/1", ["points" => 10]],
            ["DELETE", "/daily-quiz-questions/1"],
        ];

        foreach ($quizQuestionEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Daily Quiz Answers
        $quizAnswerEndpoints = [
            ["GET", "/daily-quiz-answers"],
            ["POST", "/daily-quiz-answers", ["quiz_id" => 1, "question_id" => 1, "answer" => "test"]],
            ["GET", "/daily-quiz-answers/1"],
            ["PUT", "/daily-quiz-answers/1", ["answer" => "updated test"]],
            ["DELETE", "/daily-quiz-answers/1"],
        ];

        foreach ($quizAnswerEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Student specific endpoints
        $studentEndpoints = [
            ["GET", "/student/dashboard"],
            ["GET", "/student/exam-attempts"],
            ["POST", "/student/answers/submit", ["exam_attempt_id" => 1, "question_id" => 1, "answer" => "test"]],
            ["GET", "/student-answers"],
            ["POST", "/student-scholarship-preferences", ["scholarship_type_id" => 1]],
            ["GET", "/student-scholarship-preferences/student/1"],
            ["GET", "/student-scholarship-preferences/type/1"],
            ["GET", "/student-scholarship-preferences/education-level/bachelor"],
            ["GET", "/student-scholarship-preferences/deadline-range/30"],
            ["GET", "/student-scholarship-preferences/amount/1000"],
            ["GET", "/student-scholarship-preferences/search"],
            ["GET", "/student-scholarship-preferences/statistics"],
            ["GET", "/student-scholarship-preferences/student/1/summary"],
            ["GET", "/student-scholarship-preferences/dashboard"],
            ["GET", "/student-scholarship-preferences/1/matching-scholarships"],
            ["POST", "/student-exam-preferences", ["category_id" => 1]],
            ["GET", "/student-exam-preferences/student/1"],
            ["GET", "/student-exam-preferences/category/1"],
            ["GET", "/student-exam-preferences/topic/1"],
            ["GET", "/student-exam-preferences/difficulty/easy"],
            ["GET", "/student-exam-preferences/exam-type/practice"],
            ["GET", "/student-exam-preferences/amount/100"],
            ["GET", "/student-exam-preferences/search"],
            ["GET", "/student-exam-preferences/statistics"],
            ["GET", "/student-exam-preferences/student/1/summary"],
            ["GET", "/student-exam-preferences/dashboard"],
        ];

        foreach ($studentEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Activity Logs and Analytics
        $analyticsEndpoints = [
            ["GET", "/student-activity-logs"],
            ["POST", "/student-activity-logs", ["student_id" => 1, "activity_type" => "login", "details" => "test"]],
            ["GET", "/student-activity-logs/1"],
            ["PUT", "/student-activity-logs/1", ["details" => "updated"]],
            ["DELETE", "/student-activity-logs/1"],
            ["GET", "/student-activity-logs/student/1"],
            ["GET", "/student-activity-logs/type/login"],
            ["GET", "/student-activity-logs/date-range"],
            ["GET", "/student-activity-logs/recent"],
            ["GET", "/student-activity-logs/session/1"],
            ["GET", "/student-activity-logs/search"],
            ["GET", "/student-activity-logs/statistics"],
            ["GET", "/student-activity-logs/student/1/summary"],
            ["GET", "/student-activity-logs/dashboard"],
            ["GET", "/reports/performance"],
            ["GET", "/content/questions"],
            ["GET", "/content/question-options"],
            ["GET", "/content/exams"],
            ["GET", "/content/exam-questions"],
            ["GET", "/content/daily-quizzes"],
            ["GET", "/content/daily-quiz-questions"],
        ];

        foreach ($analyticsEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }

        // Additional endpoints
        $additionalEndpoints = [
            ["GET", "/exam-attempts"],
            ["GET", "/student-answers"],
            ["GET", "/exam-attempts/1"],
            ["GET", "/student-answers/1"],
            ["GET", "/student-answers/student/1"],
            ["GET", "/student-answers/question/1"],
            ["GET", "/student-answers/exam-attempt/1"],
            ["GET", "/student-answers/correct"],
            ["GET", "/student-answers/incorrect"],
            ["GET", "/student-answers/confidence/high"],
            ["GET", "/student-answers/date-range"],
            ["GET", "/student-answers/search"],
            ["GET", "/student-answers/statistics"],
            ["GET", "/student-answers/student/1/performance"],
            ["GET", "/student-answers/dashboard"],
            ["POST", "/payments/webhook", ["reference" => "test123", "status" => "success"]],
            ["GET", "/ads"],
            ["POST", "/ads", ["title" => "Test Ad", "content" => "Test content"]],
            ["GET", "/ads/1"],
            ["PUT", "/ads/1", ["title" => "Updated Ad"]],
            ["DELETE", "/ads/1"],
            ["GET", "/feedback"],
            ["POST", "/feedback", ["message" => "Test feedback", "rating" => 5]],
            ["GET", "/feedback/1"],
        ];

        foreach ($additionalEndpoints as $endpoint) {
            $res = $this->request($endpoint[1], $endpoint[0], $endpoint[2] ?? null);
            $status = $this->evaluateResponse($res['code'], $endpoint[1], true);
            $this->logEvent($status, $endpoint[0], $endpoint[1], $res['code']);
        }
    }

    private function evaluateResponse($httpCode, $path, $requiresAuth) {
        if ($httpCode === 200) {
            return "PASS";
        } elseif (in_array($httpCode, [404, 422])) {
            return "EXPECTED";
        } elseif (in_array($httpCode, [401, 403])) {
            return $requiresAuth ? "AUTH_FAIL" : "FAIL";
        } elseif ($httpCode === 500) {
            return "SERVER_ERROR";
        } elseif ($httpCode === 503) {
            return "SERVER_ERROR";
        } elseif ($httpCode === 0) {
            return "SERVER_ERROR";
        } else {
            return "WARN";
        }
    }

    private function printSummary() {
        echo "\n=== COMPREHENSIVE TEST SUMMARY ===" . PHP_EOL;
        echo "Total Endpoints Tested: " . $this->testResults['total'] . PHP_EOL;
        echo "Passed: " . $this->testResults['passed'] . PHP_EOL;
        echo "Failed: " . $this->testResults['failed'] . PHP_EOL;
        echo "Expected Errors: " . $this->testResults['expected_errors'] . PHP_EOL;
        echo "Authentication Failures: " . $this->testResults['auth_failures'] . PHP_EOL;
        echo "Server Errors: " . $this->testResults['server_errors'] . PHP_EOL;
        
        $successRate = $this->testResults['total'] > 0 
            ? round(($this->testResults['passed'] / $this->testResults['total']) * 100, 2) 
            : 0;
        echo "Success Rate: {$successRate}%" . PHP_EOL;

        $summary = "\n=== FINAL SUMMARY ===" . PHP_EOL;
        $summary .= "Total: {$this->testResults['total']}, Passed: {$this->testResults['passed']}, Failed: {$this->testResults['failed']}" . PHP_EOL;
        $summary .= "Expected Errors: {$this->testResults['expected_errors']}, Auth Issues: {$this->testResults['auth_failures']}" . PHP_EOL;
        $summary .= "Server Errors: {$this->testResults['server_errors']}, Success Rate: {$successRate}%" . PHP_EOL;
        
        file_put_contents(REPORT_FILE, $summary, FILE_APPEND);
        echo $summary;
    }
}

$tester = new ComprehensiveApiTester();
$tester->run();
