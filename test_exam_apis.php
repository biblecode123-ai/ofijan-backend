<?php

/**
 * Local Exam API Tester
 */
const BASE_URL = 'http://127.0.0.1:8000/api';

class LocalExamTester
{
    private $token = null;

    private function request($path, $method = 'GET', $data = null)
    {
        $ch = curl_init(BASE_URL.$path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $headers = ['Content-Type: application/json', 'Accept: application/json'];
        if ($this->token) {
            $headers[] = 'Authorization: Bearer '.$this->token;
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => $error, 'code' => 0];
        }

        return ['code' => $httpCode, 'data' => json_decode($response, true)];
    }

    public function testExamEndpoints()
    {
        echo '=== Testing Exam API Endpoints ==='.PHP_EOL.PHP_EOL;

        // Test 1: Get all exams
        echo '1. GET /exams - List all exams'.PHP_EOL;
        $res = $this->request('/exams');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 2: Get exam by ID
        echo '2. GET /exams/1 - Get exam by ID'.PHP_EOL;
        $res = $this->request('/exams/1');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode($res['data'], JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 3: Get exam categories
        echo '3. GET /exam-categories - List categories'.PHP_EOL;
        $res = $this->request('/exam-categories');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 4: Get exam questions
        echo '4. GET /exams/1/questions - Get exam questions'.PHP_EOL;
        $res = $this->request('/exams/1/questions');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 5: Get exam attempts
        echo '5. GET /exam-attempts - List exam attempts'.PHP_EOL;
        $res = $this->request('/exam-attempts');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 6: Get exam by category
        echo '6. GET /exams/category/1 - Get exams by category'.PHP_EOL;
        $res = $this->request('/exams/category/1');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 7: Get exam by type
        echo '7. GET /exams/type/practice - Get exams by type'.PHP_EOL;
        $res = $this->request('/exams/type/practice');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 8: Get available exams
        echo '8. GET /exams/available - Get available exams'.PHP_EOL;
        $res = $this->request('/exams/available');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 9: Get exam statistics
        echo '9. GET /exams/1/statistics - Get exam statistics'.PHP_EOL;
        $res = $this->request('/exams/1/statistics');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode($res['data'], JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        // Test 10: Get ongoing attempts
        echo '10. GET /exam-attempts/ongoing - Get ongoing attempts'.PHP_EOL;
        $res = $this->request('/exam-attempts/ongoing');
        echo '   HTTP: '.$res['code'].PHP_EOL;
        if (isset($res['data'])) {
            echo '   Data: '.json_encode(array_slice($res['data'], 0, 2), JSON_PRETTY_PRINT).PHP_EOL;
        }
        echo PHP_EOL;

        echo '=== Test Complete ==='.PHP_EOL;
    }
}

$tester = new LocalExamTester();
$tester->testExamEndpoints();
