<?php

/**
 * OFIJAN API MASTER TESTER - v3.0 (Brute Force Mode)
 */

const BASE_URL = "https://ofijan.barakaagroplc.com/api";
const ADMIN_CREDENTIALS = [
    "email" => "admin@ofijan.com", 
    "password" => "password123"
];
const REPORT_FILE = "ofijan_integrity_report.txt";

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
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $headers = ['Content-Type: application/json', 'Accept: application/json'];
        if ($this->token) { $headers[] = "Authorization: Bearer " . $this->token; }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($data) { curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ['code' => $httpCode, 'data' => json_decode($response, true)];
    }

    public function run() {
        echo "--- Authentication ---" . PHP_EOL;
        $login = $this->request("/login", "POST", ADMIN_CREDENTIALS);
        if ($login['code'] !== 200) {
            echo "❌ Admin Login failed. Check your credentials." . PHP_EOL;
            return;
        }
        $this->token = $login['data']['token'];
        $this->logEvent("AUTH", "Login", "/login", "SUCCESS");

        echo "\n--- System Health Scan ---" . PHP_EOL;
        $statics = ["/admin/dashboard", "/admin/stats", "/features/active", "/payments/public-key"];
        foreach ($statics as $s) {
            $res = $this->request($s);
            $this->logEvent($res['code'] === 200 ? "PASS" : "FAIL", "System Route", $s, "HTTP: " . $res['code']);
        }

        echo "\n--- Brute Force ID Testing (1-5) ---" . PHP_EOL;
        $types = ["exams", "posts", "topics", "questions"];
        foreach ($types as $type) {
            for ($i = 1; $i <= 5; $i++) {
                $path = "/$type/$i";
                $res = $this->request($path);
                if ($res['code'] === 200) {
                    $this->logEvent("PASS", ucfirst($type) . " #$i", $path, "Data Accessible");
                } elseif ($res['code'] === 503) {
                    $this->logEvent("BLOCK", ucfirst($type) . " #$i", $path, "Site Maintenance Filter Active");
                } else {
                    $this->logEvent("MISS", ucfirst($type) . " #$i", $path, "HTTP: " . $res['code']);
                }
            }
        }
    }
}

$tester = new OfijanTester();
$tester->run();