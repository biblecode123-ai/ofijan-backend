<?php

/**
 * OFIJAN API MASTER TESTER - v3.1 (Debug Mode)
 * 
 * Enhancements:
 * - Added SSL verification toggle
 * - Added debug logging for token verification
 * - Added response body logging for debugging
 */

const BASE_URL = "http://127.0.0.1:8000/api";
const ADMIN_CREDENTIALS = [
    "email" => "admin@ofijan.com", 
    "password" => "password123"
];
const REPORT_FILE = "ofijan_integrity_report.txt";

// Configuration
const SSL_VERIFY = false;  // Set to false for self-signed certificates
const DEBUG_MODE = true;   // Set to true to see detailed request/response logs
const MAX_ID_RANGE = 10;   // Number of IDs to test for brute force

class OfijanTester {
    private $token = null;

    private function logEvent($status, $name, $url, $message = "") {
        $entry = sprintf("[%s] | %-25s | %-40s | %s", str_pad($status, 10), $name, $url, $message);
        echo $entry . PHP_EOL;
        file_put_contents(REPORT_FILE, $entry . PHP_EOL, FILE_APPEND);
    }

    private function request($path, $method = 'GET', $data = null) {
        $ch = curl_init(BASE_URL . $path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        // SSL Verification Toggle
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, SSL_VERIFY);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, SSL_VERIFY ? 2 : 0);

        $headers = ['Content-Type: application/json', 'Accept: application/json'];
        if ($this->token) { 
            $headers[] = "Authorization: Bearer " . $this->token; 
            
            // Debug: Log that token is being sent
            if (DEBUG_MODE) {
                echo "    [DEBUG] Token sent: " . substr($this->token, 0, 20) . "..." . PHP_EOL;
            }
        } else {
            if (DEBUG_MODE) {
                echo "    [DEBUG] WARNING: No token available for request to {$path}" . PHP_EOL;
            }
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($data) { curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        // Debug: Log response details
        if (DEBUG_MODE) {
            $responseData = json_decode($response, true);
            echo "    [DEBUG] Response HTTP: {$httpCode}" . PHP_EOL;
            if ($error) {
                echo "    [DEBUG] Curl Error: {$error}" . PHP_EOL;
            }
            if (isset($responseData['message'])) {
                echo "    [DEBUG] Message: " . $responseData['message'] . PHP_EOL;
            }
        }

        return ['code' => $httpCode, 'data' => json_decode($response, true)];
    }

    public function run() {
        // Clear previous report
        file_put_contents(REPORT_FILE, "=== OFIJAN API BULK TEST REPORT === " . date('Y-m-d H:i:s') . PHP_EOL);
        
        echo "--- Authentication ---" . PHP_EOL;
        $login = $this->request("/login", "POST", ADMIN_CREDENTIALS);
        if ($login['code'] !== 200) {
            echo "❌ Admin Login failed. Check your credentials." . PHP_EOL;
            if (DEBUG_MODE && isset($login['data']['message'])) {
                echo "   Error: " . $login['data']['message'] . PHP_EOL;
            }
        } else {
            $this->token = $login['data']['token'];
            $this->logEvent("AUTH", "Login", "/login", "SUCCESS");
        }
        
        if (DEBUG_MODE) {
            echo "[DEBUG] Token received: " . substr($this->token, 0, 30) . "..." . PHP_EOL;
        }

        // Test PUBLIC ENDPOINTS (no authentication required)
        echo "\n=== TESTING PUBLIC ENDPOINTS (No Auth Required) ===" . PHP_EOL;
        $this->testPublicEndpoints();
        
        // Test AUTHENTICATED ENDPOINTS (requires valid token)
        if ($this->token) {
            echo "\n=== TESTING AUTHENTICATED ENDPOINTS ===" . PHP_EOL;
            $this->testAuthenticatedEndpoints();
        }

        // Test SYSTEM HEALTH
        echo "\n=== SYSTEM HEALTH SCAN ===" . PHP_EOL;
        $this->testSystemHealth();

        // Test BRUTE FORCE PROTECTION
        echo "\n=== BRUTE FORCE ID TESTING (1-" . MAX_ID_RANGE . ") ===" . PHP_EOL;
        $this->testBruteForceProtection();
        
        if (DEBUG_MODE) {
            echo "\n[DEBUG] Test complete. Check " . REPORT_FILE . " for full results." . PHP_EOL;
        }
    }
    
    private function testPublicEndpoints() {
        // Public authentication endpoints
        $publicAuth = [
            ["POST", "/register", ["name" => "Test User", "email" => "test@example.com", "password" => "password123"]],
            ["POST", "/login", ADMIN_CREDENTIALS],
            ["POST", "/forgot-password", ["email" => "test@example.com"]],
        ];
        
        // Public exam endpoints
        $publicExams = [
            ["GET", "/exams/public"],
            ["GET", "/exams/public/categories"],
            ["GET", "/exams/public/category/1"],
            ["GET", "/exams/public/1"],
            ["GET", "/exams/public/1/questions"],
        ];
        
        // Public blog/post endpoints
        $publicBlog = [
            ["GET", "/posts"],
            ["GET", "/posts/test-post"],
            ["GET", "/posts/featured"],
            ["GET", "/posts/test-post/related"],
        ];
        
        // Public category and tag endpoints
        $publicTaxonomy = [
            ["GET", "/categories"],
            ["GET", "/categories/test-category"],
            ["GET", "/tags"],
            ["GET", "/tags/test-tag"],
        ];
        
        // Public scholarship endpoints
        $publicScholarships = [
            ["GET", "/scholarships"],
            ["GET", "/scholarships/1"],
        ];
        
        // Public tutor marketplace
        $publicTutors = [
            ["GET", "/tutors/marketplace"],
            ["GET", "/tutors"],
        ];
        
        // Public payment and feature endpoints
        $publicPayments = [
            ["GET", "/payments/public-key"],
            ["GET", "/payments/verify/test123"],
            ["GET", "/features/active"],
            ["GET", "/features/test_feature"],
        ];
        
        $allPublic = array_merge($publicAuth, $publicExams, $publicBlog, $publicTaxonomy, $publicScholarships, $publicTutors, $publicPayments);
        
        foreach ($allPublic as $endpoint) {
            $method = $endpoint[0];
            $path = $endpoint[1];
            $data = $endpoint[2] ?? null;
            
            // Temporarily remove token for public endpoint testing
            $originalToken = $this->token;
            $this->token = null;
            
            $res = $this->request($path, $method, $data);
            $status = $this->evaluatePublicEndpointResponse($res['code'], $path);
            $message = "HTTP: " . $res['code'];
            
            if (isset($res['data']['message'])) {
                $message .= " | " . $res['data']['message'];
            }
            
            $this->logEvent($status, "Public API", $method . " " . $path, $message);
            
            // Restore token
            $this->token = $originalToken;
        }
    }
    
    private function testAuthenticatedEndpoints() {
        // Profile endpoints
        $profileEndpoints = [
            ["GET", "/profile"],
            ["PUT", "/profile", ["name" => "Updated Name"]],
            ["POST", "/change-password", ["current_password" => "password123", "password" => "newpassword123"]],
            ["POST", "/logout"],
        ];
        
        // Admin endpoints
        $adminEndpoints = [
            ["GET", "/admin/dashboard"],
            ["GET", "/admin/stats"],
            ["GET", "/users"],
            ["GET", "/exam-categories"],
            ["GET", "/topics"],
            ["POST", "/exam-categories", ["name" => "Test Category", "description" => "Test"]],
            ["POST", "/topics", ["topic_name" => "Test Topic", "category_id" => 1]],
            ["GET", "/questions"],
            ["GET", "/exams"],
            ["GET", "/scholarship-types"],
            ["GET", "/daily-quizzes"],
        ];
        
        // Encoder endpoints
        $encoderEndpoints = [
            ["GET", "/content/questions"],
            ["GET", "/content/exams"],
            ["GET", "/scholarship-types/active"],
            ["GET", "/questions/approved"],
            ["GET", "/exams/statistics"],
        ];
        
        // Student endpoints
        $studentEndpoints = [
            ["GET", "/student/dashboard"],
            ["GET", "/student/exam-attempts"],
            ["POST", "/student/answers/submit", ["exam_attempt_id" => 1, "question_id" => 1, "answer" => "test"]],
        ];
        
        // Multi-role endpoints (admin+encoder)
        $multiRoleEndpoints = [
            ["GET", "/content/questions"],
            ["GET", "/content/exams"],
            ["GET", "/scholarship-types/with-scholarships"],
            ["GET", "/questions/topic/1"],
            ["GET", "/exams/category/1"],
        ];
        
        // Multi-role endpoints (admin+student)
        $adminStudentEndpoints = [
            ["GET", "/reports/performance"],
            ["GET", "/exam-attempts"],
            ["GET", "/student-answers"],
        ];
        
        $allAuthenticated = array_merge(
            $profileEndpoints, 
            $adminEndpoints, 
            $encoderEndpoints, 
            $studentEndpoints,
            $multiRoleEndpoints,
            $adminStudentEndpoints
        );
        
        foreach ($allAuthenticated as $endpoint) {
            $method = $endpoint[0];
            $path = $endpoint[1];
            $data = $endpoint[2] ?? null;
            
            $res = $this->request($path, $method, $data);
            $status = $this->evaluateAuthenticatedResponse($res['code'], $path);
            $message = "HTTP: " . $res['code'];
            
            if (isset($res['data']['message'])) {
                $message .= " | " . $res['data']['message'];
            }
            
            // Add role-specific info
            $endpointType = "Auth API";
            if (strpos($path, '/admin') !== false) $endpointType = "Admin API";
            elseif (strpos($path, '/student') !== false) $endpointType = "Student API";
            elseif (strpos($path, '/content') !== false) $endpointType = "Encoder API";
            
            $this->logEvent($status, $endpointType, $method . " " . $path, $message);
        }
    }
    
    private function testSystemHealth() {
        $healthEndpoints = [
            "/admin/dashboard",
            "/admin/stats", 
            "/features/active",
            "/payments/public-key",
        ];
        
        foreach ($healthEndpoints as $endpoint) {
            $res = $this->request($endpoint);
            $status = $res['code'] === 200 ? "PASS" : "FAIL";
            $this->logEvent($status, "System Route", $endpoint, "HTTP: " . $res['code']);
        }
    }
    
    private function testBruteForceProtection() {
        $types = ["exams", "posts", "topics", "questions"];
        foreach ($types as $type) {
            for ($i = 1; $i <= MAX_ID_RANGE; $i++) {
                $path = "/$type/$i";
                $res = $this->request($path);
                if ($res['code'] === 200) {
                    $this->logEvent("PASS", ucfirst($type) . " #$i", $path, "Data Accessible");
                } elseif ($res['code'] === 503) {
                    $this->logEvent("BLOCK", ucfirst($type) . " #$i", $path, "Site Maintenance Filter Active");
                } elseif ($res['code'] === 401 || $res['code'] === 403) {
                    $this->logEvent("AUTH_ERR", ucfirst($type) . " #$i", $path, "HTTP: " . $res['code'] . " - Auth Failed");
                } else {
                    $this->logEvent("MISS", ucfirst($type) . " #$i", $path, "HTTP: " . $res['code']);
                }
            }
        }
    }
    
    private function evaluatePublicEndpointResponse($httpCode, $path) {
        // Public endpoints should return 200, 404 (not found), or 422 (validation errors)
        // They should NOT return 401/403 (auth errors) or 503 (server errors)
        if ($httpCode === 200) {
            return "PASS";
        } elseif (in_array($httpCode, [404, 422])) {
            return "EXPECTED"; // Expected for missing data or validation
        } elseif (in_array($httpCode, [401, 403])) {
            return "FAIL"; // Public endpoint requiring auth is a bug
        } elseif ($httpCode === 503) {
            return "CRITICAL"; // 503 on public endpoint indicates middleware issue
        } else {
            return "WARN";
        }
    }
    
    private function evaluateAuthenticatedResponse($httpCode, $path) {
        // Authenticated endpoints should return 200, 404, 422, or 401/403 if token is invalid
        if ($httpCode === 200) {
            return "PASS";
        } elseif (in_array($httpCode, [404, 422])) {
            return "EXPECTED";
        } elseif (in_array($httpCode, [401, 403])) {
            return "AUTH_FAIL";
        } elseif ($httpCode === 503) {
            return "CRITICAL";
        } else {
            return "WARN";
        }
    }
}

$tester = new OfijanTester();
$tester->run();