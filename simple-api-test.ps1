# Simple API Testing Script
$baseUrl = "http://127.0.0.1:8000/api"

Write-Host "=== API TESTING ===" -ForegroundColor Green

# 1. Login
Write-Host "1. Testing Login..." -ForegroundColor Yellow
try {
    $loginData = @{email="admin@test.com"; password="password123"} | ConvertTo-Json
    $response = Invoke-WebRequest -Uri "$baseUrl/login" -Method POST -Headers @{"Content-Type"="application/json"} -Body $loginData
    $token = ($response.Content | ConvertFrom-Json).token
    Write-Host "✓ Login SUCCESS - Token obtained" -ForegroundColor Green
} catch {
    Write-Host "✗ Login FAILED: $($_.Exception.Message)" -ForegroundColor Red
    exit
}

$authHeaders = @{"Authorization"="Bearer $token"; "Accept"="application/json"}

# 2. Test Topics API
Write-Host "2. Testing Topics API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/topics" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /topics - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /topics - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# 3. Test Student Activity Logs API
Write-Host "3. Testing Student Activity Logs API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-activity-logs" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /student-activity-logs - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-activity-logs - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# 4. Test Student Answers API
Write-Host "4. Testing Student Answers API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-answers" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /student-answers - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-answers - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# 5. Test Student Exam Preferences API
Write-Host "5. Testing Student Exam Preferences API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-exam-preferences" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /student-exam-preferences - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-exam-preferences - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# 6. Test Student Scholarship Preferences API
Write-Host "6. Testing Student Scholarship Preferences API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-scholarship-preferences" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /student-scholarship-preferences - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-scholarship-preferences - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# 7. Test Telegram Campaign API
Write-Host "7. Testing Telegram Campaign API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/telegram-campaigns" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /telegram-campaigns - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /telegram-campaigns - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# 8. Test Telegram Scholarship Notifications API
Write-Host "8. Testing Telegram Scholarship Notifications API..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/telegram-scholarship-notifications" -Method GET -Headers $authHeaders
    Write-Host "✓ GET /telegram-scholarship-notifications - Status: $($response.StatusCode)" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /telegram-scholarship-notifications - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "=== BASIC API TESTING COMPLETE ===" -ForegroundColor Green
