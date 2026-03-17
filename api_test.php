<?php

/**
 * OFIJAN API MASTER TESTER - v3.1 (Debug Mode)
 * 
 * Enhancements:
 * - Added SSL verification toggle
 * - Added debug logging for token verification
 * - Added response body logging for debugging
 */

const BASE_URL = "https://ofijan.barakaagroplc.com/api";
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
        echo "--- Authentication ---" . PHP_EOL;
        $login = $this->request("/login", "POST", ADMIN_CREDENTIALS);
        if ($login['code'] !== 200) {
            echo "❌ Admin Login failed. Check your credentials." . PHP_EOL;
            if (DEBUG_MODE && isset($login['data']['message'])) {
                echo "   Error: " . $login['data']['message'] . PHP_EOL;
            }
            return;
        }
        $this->token = $login['data']['token'];
        $this->logEvent("AUTH", "Login", "/login", "SUCCESS");
        
        if (DEBUG_MODE) {
            echo "[DEBUG] Token received: " . substr($this->token, 0, 30) . "..." . PHP_EOL;
        }

        echo "\n--- System Health Scan ---" . PHP_EOL;
        $statics = ["/admin/dashboard", "/admin/stats", "/features/active", "/payments/public-key"];
        foreach ($statics as $s) {
            $res = $this->request($s);
            $status = $res['code'] === 200 ? "PASS" : "FAIL";
            $this->logEvent($status, "System Route", $s, "HTTP: " . $res['code']);
        }

        echo "\n--- Brute Force ID Testing (1-" . MAX_ID_RANGE . ") ---" . PHP_EOL;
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
        
        if (DEBUG_MODE) {
            echo "\n[DEBUG] Test complete. Check " . REPORT_FILE . " for full results." . PHP_EOL;
        }
    }
}

$tester = new OfijanTester();
$tester->run();