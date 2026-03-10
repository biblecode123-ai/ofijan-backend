# Simple API Test Script
$baseUrl = "http://127.0.0.1:8000/api"
$token = "12|2pxFTKNMYLDkMj9bySlNgAISUJPjE9gzFTjCXnMA4cfec1ee"

Write-Host "Testing Topics API..." -ForegroundColor Yellow

# Test GET /topics
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/topics" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /topics - Success" -ForegroundColor Green
    Write-Host "Response: $($response.Content)"
} catch {
    Write-Host "✗ GET /topics - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Testing Student Activity Logs API..." -ForegroundColor Yellow

# Test GET /student-activity-logs
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-activity-logs" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /student-activity-logs - Success" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-activity-logs - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Testing Student Answers API..." -ForegroundColor Yellow

# Test GET /student-answers
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-answers" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /student-answers - Success" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-answers - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Testing Student Exam Preferences API..." -ForegroundColor Yellow

# Test GET /student-exam-preferences
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-exam-preferences" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /student-exam-preferences - Success" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-exam-preferences - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Testing Student Scholarship Preferences API..." -ForegroundColor Yellow

# Test GET /student-scholarship-preferences
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/student-scholarship-preferences" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /student-scholarship-preferences - Success" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /student-scholarship-preferences - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Testing Telegram Campaign API..." -ForegroundColor Yellow

# Test GET /telegram-campaigns
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/telegram-campaigns" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /telegram-campaigns - Success" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /telegram-campaigns - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Testing Telegram Scholarship Notifications API..." -ForegroundColor Yellow

# Test GET /telegram-scholarship-notifications
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/telegram-scholarship-notifications" -Method GET -Headers @{"Authorization"="Bearer $token"; "Accept"="application/json"}
    Write-Host "✓ GET /telegram-scholarship-notifications - Success" -ForegroundColor Green
} catch {
    Write-Host "✗ GET /telegram-scholarship-notifications - Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "Basic API Testing Complete!" -ForegroundColor Green
