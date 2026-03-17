<?php

/**
 * Bulk API Test Script
 * 
 * This script tests all API endpoints in the Ofijan Backend application.
 * Run with: php bulk_api_test.php
 * 
 * Prerequisites:
 * - Laravel application must be running (php artisan serve)
 * - Default base URL: http://localhost:8000
 * 
 * Configuration:
 * - Update BASE_URL if your app runs on different port
 * - Update TEST_USER credentials for authentication tests
 */

// ============================================================
// CONFIGURATION - UPDATE THESE VALUES FOR YOUR ENVIRONMENT
// ============================================================

// Base URL - Your production domain
$baseUrl = getenv('API_BASE_URL') ?: 'https://ofijan.barakaagroplc.com/api';

/**
 * Test Configuration
 */
$config = [
    'base_url' => $baseUrl,
    'timeout' => 30,
    'verbose' => true,
    'ssl_verify' => false,  // Set to false for self-signed certificates
    'debug' => true,        // Enable debug output
];

/**
 * Test Users (update with real credentials)
 */
$testUsers = [
    'admin' => [
        'email' => 'admin@ofijan.com',
        'password' => getenv('TEST_ADMIN_PASSWORD') ?: 'password123',
        'role' => 'admin',
    ],
    'encoder' => [
        'email' => 'encoder@ofijan.com',
        'password' => getenv('TEST_ENCODER_PASSWORD') ?: 'password123',
        'role' => 'encoder',
    ],
    'student' => [
        'email' => 'student@ofijan.com',
        'password' => getenv('TEST_STUDENT_PASSWORD') ?: 'password123',
        'role' => 'student',
    ],
];

/**
 * Helper Functions
 */
function makeRequest($method, $endpoint, $data = null, $headers = [], $baseUrl = null) {
    global $config;
    
    $url = ($baseUrl ?? $config['base_url']) . $endpoint;
    $ch = curl_init();
    
    $defaultHeaders = [
        'Content-Type: application/json',
        'Accept: application/json',
    ];
    
    $headers = array_merge($defaultHeaders, $headers);
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $config['timeout'],
        CURLOPT_HTTPHEADER => $headers,
        // SSL Verification (disabled for self-signed certs)
        CURLOPT_SSL_VERIFYPEER => $config['ssl_verify'] ?? false,
        CURLOPT_SSL_VERIFYHOST => ($config['ssl_verify'] ?? false) ? 2 : 0,
    ]);
    
    switch (strtoupper($method)) {
        case 'POST':
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case 'PUT':
        case 'PATCH':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case 'DELETE':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            break;
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'status' => $httpCode,
        'response' => json_decode($response, true),
        'raw' => $response,
        'error' => $error,
    ];
}

function printResult($name, $result, $verbose = true) {
    $status = $result['status'];
    $success = $status >= 200 && $status < 300;
    
    $symbol = $success ? '✅' : '❌';
    $color = $success ? "\033[32m" : "\033[31m";
    $reset = "\033[0m";
    
    echo "{$symbol} {$name} [HTTP {$status}]\n";
    
    if ($verbose && !$success) {
        echo "   Error: {$result['error']}\n";
        if (isset($result['response']['message'])) {
            echo "   Message: {$result['response']['message']}\n";
        }
    }
    
    return $success;
}

/**
 * Authentication Tests
 */
function testAuth($baseUrl) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "AUTHENTICATION TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $results = [];
    
    // Test Register
    echo "\n--- Registration ---\n";
    $result = makeRequest('POST', '/register', [
        'name' => 'Test User',
        'email' => 'test' . time() . '@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ], [], $baseUrl);
    $results[] = printResult('POST /register', $result);
    
    // Test Login
    echo "\n--- Login ---\n";
    $result = makeRequest('POST', '/login', [
        'email' => 'admin@ofijan.com',
        'password' => 'password',
    ], [], $baseUrl);
    $results[] = printResult('POST /login', $result);
    
    // Store token for subsequent tests
    if (isset($result['response']['token'])) {
        return $result['response']['token'];
    }
    
    return null;
}

/**
 * Public API Tests (No Authentication)
 */
function testPublicEndpoints($baseUrl) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "PUBLIC ENDPOINTS TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $results = [];
    
    // Public Exams
    echo "\n--- Public Exams ---\n";
    $result = makeRequest('GET', '/exams/public', null, [], $baseUrl);
    $results[] = printResult('GET /exams/public', $result);
    
    $result = makeRequest('GET', '/exams/public/categories', null, [], $baseUrl);
    $results[] = printResult('GET /exams/public/categories', $result);
    
    // Public Posts
    echo "\n--- Public Posts ---\n";
    $result = makeRequest('GET', '/posts', null, [], $baseUrl);
    $results[] = printResult('GET /posts', $result);
    
    $result = makeRequest('GET', '/posts/featured', null, [], $baseUrl);
    $results[] = printResult('GET /posts/featured', $result);
    
    // Categories & Tags
    echo "\n--- Categories & Tags ---\n";
    $result = makeRequest('GET', '/categories', null, [], $baseUrl);
    $results[] = printResult('GET /categories', $result);
    
    $result = makeRequest('GET', '/tags', null, [], $baseUrl);
    $results[] = printResult('GET /tags', $result);
    
    // Payment (Public)
    echo "\n--- Payment (Public) ---\n";
    $result = makeRequest('GET', '/payments/public-key', null, [], $baseUrl);
    $results[] = printResult('GET /payments/public-key', $result);
    
    // Feature Settings
    echo "\n--- Feature Settings ---\n";
    $result = makeRequest('GET', '/features/active', null, [], $baseUrl);
    $results[] = printResult('GET /features/active', $result);
    
    // Tutors (Public)
    echo "\n--- Tutors (Public) ---\n";
    $result = makeRequest('GET', '/tutors/marketplace', null, [], $baseUrl);
    $results[] = printResult('GET /tutors/marketplace', $result);
    
    return $results;
}

/**
 * Authenticated API Tests
 */
function testAuthenticatedEndpoints($baseUrl, $token) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "AUTHENTICATED ENDPOINTS TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $headers = ['Authorization: Bearer ' . $token];
    $results = [];
    
    // Profile
    echo "\n--- Profile ---\n";
    $result = makeRequest('GET', '/profile', null, $headers, $baseUrl);
    $results[] = printResult('GET /profile', $result);
    
    // Exam Categories
    echo "\n--- Exam Categories ---\n";
    $result = makeRequest('GET', '/exam-categories', null, $headers, $baseUrl);
    $results[] = printResult('GET /exam-categories', $result);
    
    // Topics
    echo "\n--- Topics ---\n";
    $result = makeRequest('GET', '/topics', null, $headers, $baseUrl);
    $results[] = printResult('GET /topics', $result);
    
    // Questions
    echo "\n--- Questions ---\n";
    $result = makeRequest('GET', '/questions', null, $headers, $baseUrl);
    $results[] = printResult('GET /questions', $result);
    
    $result = makeRequest('GET', '/questions/statistics', null, $headers, $baseUrl);
    $results[] = printResult('GET /questions/statistics', $result);
    
    // Question Options
    echo "\n--- Question Options ---\n";
    $result = makeRequest('GET', '/question-options', null, $headers, $baseUrl);
    $results[] = printResult('GET /question-options', $result);
    
    // Exams
    echo "\n--- Exams ---\n";
    $result = makeRequest('GET', '/exams', null, $headers, $baseUrl);
    $results[] = printResult('GET /exams', $result);
    
    $result = makeRequest('GET', '/exams/available', null, $headers, $baseUrl);
    $results[] = printResult('GET /exams/available', $result);
    
    // Scholarship Types
    echo "\n--- Scholarship Types ---\n";
    $result = makeRequest('GET', '/scholarship-types', null, $headers, $baseUrl);
    $results[] = printResult('GET /scholarship-types', $result);
    
    $result = makeRequest('GET', '/scholarship-types/active', null, $headers, $baseUrl);
    $results[] = printResult('GET /scholarship-types/active', $result);
    
    // Scholarships
    echo "\n--- Scholarships ---\n";
    $result = makeRequest('GET', '/scholarships', null, $headers, $baseUrl);
    $results[] = printResult('GET /scholarships', $result);
    
    // Daily Quizzes
    echo "\n--- Daily Quizzes ---\n";
    $result = makeRequest('GET', '/daily-quizzes', null, $headers, $baseUrl);
    $results[] = printResult('GET /daily-quizzes', $result);
    
    // Exam Attempts
    echo "\n--- Exam Attempts ---\n";
    $result = makeRequest('GET', '/exam-attempts', null, $headers, $baseUrl);
    $results[] = printResult('GET /exam-attempts', $result);
    
    // Student Answers
    echo "\n--- Student Answers ---\n";
    $result = makeRequest('GET', '/student-answers', null, $headers, $baseUrl);
    $results[] = printResult('GET /student-answers', $result);
    
    // Leaderboard
    echo "\n--- Leaderboard ---\n";
    $result = makeRequest('GET', '/leaderboard', null, $headers, $baseUrl);
    $results[] = printResult('GET /leaderboard', $result);
    
    $result = makeRequest('GET', '/leaderboard/daily', null, $headers, $baseUrl);
    $results[] = printResult('GET /leaderboard/daily', $result);
    
    $result = makeRequest('GET', '/leaderboard/weekly', null, $headers, $baseUrl);
    $results[] = printResult('GET /leaderboard/weekly', $result);
    
    $result = makeRequest('GET', '/leaderboard/top', null, $headers, $baseUrl);
    $results[] = printResult('GET /leaderboard/top', $result);
    
    // Feedback
    echo "\n--- Feedback ---\n";
    $result = makeRequest('GET', '/feedback', null, $headers, $baseUrl);
    $results[] = printResult('GET /feedback', $result);
    
    // Student Activity Logs
    echo "\n--- Student Activity Logs ---\n";
    $result = makeRequest('GET', '/activities/recent', null, $headers, $baseUrl);
    $results[] = printResult('GET /activities/recent', $result);
    
    // General Info
    echo "\n--- General ---\n";
    $result = makeRequest('GET', '/general/info', null, $headers, $baseUrl);
    $results[] = printResult('GET /general/info', $result);
    
    return $results;
}

/**
 * Admin API Tests
 */
function testAdminEndpoints($baseUrl, $token) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "ADMIN ENDPOINTS TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $headers = ['Authorization: Bearer ' . $token];
    $results = [];
    
    // Admin Dashboard
    echo "\n--- Admin Dashboard ---\n";
    $result = makeRequest('GET', '/admin/dashboard', null, $headers, $baseUrl);
    $results[] = printResult('GET /admin/dashboard', $result);
    
    $result = makeRequest('GET', '/admin/stats', null, $headers, $baseUrl);
    $results[] = printResult('GET /admin/stats', $result);
    
    // Users Management
    echo "\n--- Users Management ---\n";
    $result = makeRequest('GET', '/users', null, $headers, $baseUrl);
    $results[] = printResult('GET /users', $result);
    
    // Exam Categories (Full CRUD)
    echo "\n--- Exam Categories (Admin) ---\n";
    $result = makeRequest('POST', '/exam-categories', [
        'name' => 'Test Category',
        'description' => 'Test Description',
    ], $headers, $baseUrl);
    $results[] = printResult('POST /exam-categories', $result);
    
    $catId = $result['response']['id'] ?? 1;
    
    $result = makeRequest('GET', '/exam-categories/' . $catId, null, $headers, $baseUrl);
    $results[] = printResult('GET /exam-categories/{id}', $result);
    
    $result = makeRequest('PUT', '/exam-categories/' . $catId, [
        'name' => 'Updated Category',
        'description' => 'Updated Description',
    ], $headers, $baseUrl);
    $results[] = printResult('PUT /exam-categories/{id}', $result);
    
    // Topics (Admin)
    echo "\n--- Topics (Admin) ---\n";
    $result = makeRequest('POST', '/topics', [
        'name' => 'Test Topic',
        'category_id' => $catId,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /topics', $result);
    
    $topicId = $result['response']['id'] ?? 1;
    
    $result = makeRequest('GET', '/topics/' . $topicId, null, $headers, $baseUrl);
    $results[] = printResult('GET /topics/{id}', $result);
    
    // Questions (Admin)
    echo "\n--- Questions (Admin) ---\n";
    $result = makeRequest('POST', '/questions', [
        'question_text' => 'What is 2+2?',
        'question_type' => 'multiple_choice',
        'topic_id' => $topicId,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /questions', $result);
    
    $questionId = $result['response']['id'] ?? 1;
    
    $result = makeRequest('GET', '/questions/' . $questionId, null, $headers, $baseUrl);
    $results[] = printResult('GET /questions/{id}', $result);
    
    $result = makeRequest('PUT', '/questions/' . $questionId, [
        'question_text' => 'What is 2+2? (Updated)',
    ], $headers, $baseUrl);
    $results[] = printResult('PUT /questions/{id}', $result);
    
    // Question Options (Admin)
    echo "\n--- Question Options (Admin) ---\n";
    $result = makeRequest('POST', '/question-options', [
        'question_id' => $questionId,
        'option_text' => '4',
        'is_correct' => true,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /question-options', $result);
    
    $result = makeRequest('POST', '/question-options', [
        'question_id' => $questionId,
        'option_text' => '5',
        'is_correct' => false,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /question-options (wrong)', $result);
    
    // Exams (Admin)
    echo "\n--- Exams (Admin) ---\n";
    $result = makeRequest('POST', '/exams', [
        'exam_title' => 'Test Exam',
        'category_id' => $catId,
        'exam_type' => 'normal',
        'total_time' => 600,
        'points_per_question' => 10,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /exams', $result);
    
    $examId = $result['response']['id'] ?? 1;
    
    $result = makeRequest('GET', '/exams/' . $examId, null, $headers, $baseUrl);
    $results[] = printResult('GET /exams/{id}', $result);
    
    $result = makeRequest('PUT', '/exams/' . $examId, [
        'exam_title' => 'Updated Test Exam',
    ], $headers, $baseUrl);
    $results[] = printResult('PUT /exams/{id}', $result);
    
    // Exam Questions (Admin)
    echo "\n--- Exam Questions (Admin) ---\n";
    $result = makeRequest('POST', '/exam-questions', [
        'exam_id' => $examId,
        'question_id' => $questionId,
        'order_number' => 1,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /exam-questions', $result);
    
    // Exam Attempts
    echo "\n--- Exam Attempts ---\n";
    $result = makeRequest('GET', '/exam-attempts/statistics/' . $examId, null, $headers, $baseUrl);
    $results[] = printResult('GET /exam-attempts/statistics/{examId}', $result);
    
    // Daily Quizzes (Admin)
    echo "\n--- Daily Quizzes (Admin) ---\n";
    $result = makeRequest('POST', '/daily-quizzes', [
        'title' => 'Test Daily Quiz',
        'scheduled_date' => date('Y-m-d'),
    ], $headers, $baseUrl);
    $results[] = printResult('POST /daily-quizzes', $result);
    
    $quizId = $result['response']['id'] ?? 1;
    
    // Scholarship Types (Admin)
    echo "\n--- Scholarship Types (Admin) ---\n";
    $result = makeRequest('POST', '/scholarship-types', [
        'name' => 'Test Scholarship Type',
        'description' => 'Test Description',
    ], $headers, $baseUrl);
    $results[] = printResult('POST /scholarship-types', $result);
    
    $scholarshipTypeId = $result['response']['id'] ?? 1;
    
    // Scholarships (Admin)
    echo "\n--- Scholarships (Admin) ---\n";
    $result = makeRequest('POST', '/scholarships', [
        'title' => 'Test Scholarship',
        'type_id' => $scholarshipTypeId,
        'description' => 'Test Scholarship Description',
        'amount' => 5000,
    ], $headers, $baseUrl);
    $results[] = printResult('POST /scholarships', $result);
    
    // Ads (Admin)
    echo "\n--- Ads (Admin) ---\n";
    $result = makeRequest('GET', '/ads', null, $headers, $baseUrl);
    $results[] = printResult('GET /ads', $result);
    
    // Student Activity Logs (Admin)
    echo "\n--- Student Activity Logs (Admin) ---\n";
    $result = makeRequest('GET', '/student-activity-logs', null, $headers, $baseUrl);
    $results[] = printResult('GET /student-activity-logs', $result);
    
    $result = makeRequest('GET', '/student-activity-logs/statistics', null, $headers, $baseUrl);
    $results[] = printResult('GET /student-activity-logs/statistics', $result);
    
    $result = makeRequest('GET', '/student-activity-logs/dashboard', null, $headers, $baseUrl);
    $results[] = printResult('GET /student-activity-logs/dashboard', $result);
    
    // Telegram Campaigns (Admin)
    echo "\n--- Telegram Campaigns (Admin) ---\n";
    $result = makeRequest('GET', '/telegram-campaigns', null, $headers, $baseUrl);
    $results[] = printResult('GET /telegram-campaigns', $result);
    
    $result = makeRequest('GET', '/telegram-campaigns/statistics', null, $headers, $baseUrl);
    $results[] = printResult('GET /telegram-campaigns/statistics', $result);
    
    // Blog Categories & Tags (Admin)
    echo "\n--- Blog Management (Admin) ---\n";
    $result = makeRequest('POST', '/categories', [
        'name' => 'Test Blog Category',
        'slug' => 'test-blog-category',
    ], $headers, $baseUrl);
    $results[] = printResult('POST /categories', $result);
    
    $result = makeRequest('POST', '/tags', [
        'name' => 'Test Tag',
        'slug' => 'test-tag',
    ], $headers, $baseUrl);
    $results[] = printResult('POST /tags', $result);
    
    // Posts (Admin)
    echo "\n--- Posts (Admin) ---\n";
    $result = makeRequest('POST', '/posts', [
        'title' => 'Test Post',
        'slug' => 'test-post-' . time(),
        'content' => 'Test content',
        'status' => 'published',
    ], $headers, $baseUrl);
    $results[] = printResult('POST /posts', $result);
    
    // Payment Settings (Admin)
    echo "\n--- Payment Settings (Admin) ---\n";
    $result = makeRequest('GET', '/admin/payment-settings', null, $headers, $baseUrl);
    $results[] = printResult('GET /admin/payment-settings', $result);
    
    // Feature Settings (Admin)
    echo "\n--- Feature Settings (Admin) ---\n";
    $result = makeRequest('GET', '/admin/feature-settings', null, $headers, $baseUrl);
    $results[] = printResult('GET /admin/feature-settings', $result);
    
    return $results;
}

/**
 * Encoder API Tests
 */
function testEncoderEndpoints($baseUrl, $token) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "ENCODER ENDPOINTS TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $headers = ['Authorization: Bearer ' . $token];
    $results = [];
    
    // Encoder Dashboard
    echo "\n--- Encoder Dashboard ---\n";
    $result = makeRequest('GET', '/encoder/dashboard', null, $headers, $baseUrl);
    $results[] = printResult('GET /encoder/dashboard', $result);
    
    // Content Routes (Encoder)
    echo "\n--- Content Routes (Encoder) ---\n";
    $result = makeRequest('GET', '/content/questions', null, $headers, $baseUrl);
    $results[] = printResult('GET /content/questions', $result);
    
    $result = makeRequest('GET', '/content/exams', null, $headers, $baseUrl);
    $results[] = printResult('GET /content/exams', $result);
    
    $result = makeRequest('GET', '/content/daily-quizzes', null, $headers, $baseUrl);
    $results[] = printResult('GET /content/daily-quizzes', $result);
    
    return $results;
}

/**
 * Student API Tests
 */
function testStudentEndpoints($baseUrl, $token) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "STUDENT ENDPOINTS TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $headers = ['Authorization: Bearer ' . $token];
    $results = [];
    
    // Student Dashboard
    echo "\n--- Student Dashboard ---\n";
    $result = makeRequest('GET', '/student/dashboard', null, $headers, $baseUrl);
    $results[] = printResult('GET /student/dashboard', $result);
    
    // Student Exam Attempts
    echo "\n--- Student Exam Attempts ---\n";
    $result = makeRequest('GET', '/student/exam-attempts', null, $headers, $baseUrl);
    $results[] = printResult('GET /student/exam-attempts', $result);
    
    // Student Answers
    echo "\n--- Student Answers ---\n";
    $result = makeRequest('GET', '/student/answers', null, $headers, $baseUrl);
    $results[] = printResult('GET /student/answers', $result);
    
    return $results;
}

/**
 * Blog API Tests
 */
function testBlogEndpoints($baseUrl, $token) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "BLOG ENDPOINTS TESTS\n";
    echo str_repeat("=", 60) . "\n";
    
    $headers = ['Authorization: Bearer ' . $token];
    $results = [];
    
    // Get Posts
    echo "\n--- Posts ---\n";
    $result = makeRequest('GET', '/posts', null, $headers, $baseUrl);
    $results[] = printResult('GET /posts', $result);
    
    // Get Comments
    echo "\n--- Comments ---\n";
    $result = makeRequest('GET', '/posts/1/comments', null, $headers, $baseUrl);
    $results[] = printResult('GET /posts/{id}/comments', $result);
    
    return $results;
}

/**
 * Logout Test
 */
function testLogout($baseUrl, $token) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "LOGOUT TEST\n";
    echo str_repeat("=", 60) . "\n";
    
    $headers = ['Authorization: Bearer ' . $token];
    $results = [];
    
    $result = makeRequest('POST', '/logout', null, $headers, $baseUrl);
    $results[] = printResult('POST /logout', $result);
    
    return $results;
}

/**
 * Print Summary
 */
function printSummary($allResults) {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "TEST SUMMARY\n";
    echo str_repeat("=", 60) . "\n";
    
    $total = 0;
    $passed = 0;
    $failed = 0;
    
    foreach ($allResults as $category => $results) {
        $categoryTotal = count($results);
        $categoryPassed = array_sum($results);
        $categoryFailed = $categoryTotal - $categoryPassed;
        
        echo "\n{$category}:\n";
        echo "  Total: {$categoryTotal}\n";
        echo "  Passed: \033[32m{$categoryPassed}\033[0m\n";
        echo "  Failed: \033[31m{$categoryFailed}\033[0m\n";
        
        $total += $categoryTotal;
        $passed += $categoryPassed;
        $failed += $categoryFailed;
    }
    
    echo "\n" . str_repeat("-", 40) . "\n";
    echo "OVERALL:\n";
    echo "  Total Tests: {$total}\n";
    echo "  Passed: \033[32m{$passed}\033[0m\n";
    echo "  Failed: \033[31m{$failed}\033[0m\n";
    echo "  Success Rate: " . round(($passed / $total) * 100, 2) . "%\n";
}

/**
 * Main Execution
 */
function main() {
    global $config, $testUsers;
    
    echo "\n";
    echo "╔════════════════════════════════════════════════════════════╗\n";
    echo "║         OFIJAN BACKEND - BULK API TEST SUITE             ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n";
    echo "\nBase URL: {$config['base_url']}\n";
    echo "Timeout: {$config['timeout']} seconds\n";
    
    $baseUrl = $config['base_url'];
    $allResults = [];
    
    // 1. Test Public Endpoints
    $allResults['Public Endpoints'] = testPublicEndpoints($baseUrl);
    
    // 2. Get Authentication Token
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "AUTHENTICATING...\n";
    echo str_repeat("=", 60) . "\n";
    
    $token = testAuth($baseUrl);
    
    if (!$token) {
        echo "\n\033[31mWARNING: Could not authenticate. Some tests may fail.\033[0m\n";
        echo "Please check your test user credentials in the script.\n";
    } else {
        echo "\n\033[32mAuthentication successful!\033[0m Token received.\n";
        
        // 3. Test Authenticated Endpoints
        $allResults['Authenticated Endpoints'] = testAuthenticatedEndpoints($baseUrl, $token);
        
        // 4. Test Admin Endpoints
        $allResults['Admin Endpoints'] = testAdminEndpoints($baseUrl, $token);
        
        // 5. Test Encoder Endpoints
        $allResults['Encoder Endpoints'] = testEncoderEndpoints($baseUrl, $token);
        
        // 6. Test Student Endpoints
        $allResults['Student Endpoints'] = testStudentEndpoints($baseUrl, $token);
        
        // 7. Test Blog Endpoints
        $allResults['Blog Endpoints'] = testBlogEndpoints($baseUrl, $token);
        
        // 8. Test Logout
        $allResults['Logout'] = testLogout($baseUrl, $token);
    }
    
    // 9. Print Summary
    printSummary($allResults);
    
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "TEST COMPLETE\n";
    echo str_repeat("=", 60) . "\n\n";
}

// Run the tests
main();
