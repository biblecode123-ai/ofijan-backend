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
Write-Host "Basic API Testing Complete" -ForegroundColor Green
