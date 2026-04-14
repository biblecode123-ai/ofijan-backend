#!/usr/bin/env pwsh
# Test Script for Exams API

param(
    [string]$BaseUrl = "http://localhost:8000",
    [string]$Token = $null,
    [int]$TimeoutSeconds = 30
)

function Test-Endpoint {
    param(
        [string]$Name,
        [string]$Path,
        [string]$Method = "GET",
        [int]$ExpectedStatus = 200,
        [hashtable]$Headers = @{},
        [string]$Body = $null
    )
    
    $url = "$BaseUrl/api$Path"
    $stopwatch = [System.Diagnostics.Stopwatch]::StartNew()
    
    try {
        $params = @{
            Uri = $url
            Method = $Method
            TimeoutSec = $TimeoutSeconds
            ErrorAction = "Stop"
        }
        
        if ($Headers.Count -gt 0) {
            $params.Headers = $Headers
        }
        
        if ($Body) {
            $params.Body = $Body
            $params.ContentType = "application/json"
        }
        
        $response = Invoke-WebRequest @params
        $stopwatch.Stop()
        
        Write-Host "[PASS] $Name (${stopwatch.ElapsedMilliseconds}ms) - Status: $($response.StatusCode)" -ForegroundColor Green
        
        return @{
            Success = $true
            StatusCode = $response.StatusCode
            Content = $response.Content
            Duration = $stopwatch.ElapsedMilliseconds
        }
    }
    catch {
        $stopwatch.Stop()
        $statusCode = if ($_.Exception.Response) { [int]$_.Exception.Response.StatusCode } else { 0 }
        
        Write-Host "[FAIL] $Name - Expected: $ExpectedStatus, Got: $statusCode" -ForegroundColor Red
        Write-Host "  Error: $($_.Exception.Message)" -ForegroundColor Red
        
        return @{
            Success = $false
            StatusCode = $statusCode
            Error = $_.Exception.Message
            Duration = $stopwatch.ElapsedMilliseconds
        }
    }
}

function Show-ExamsSummary {
    param([string]$content, [int]$maxItems = 5)
    try {
        $data = $content | ConvertFrom-Json
        if ($data.data -and $data.data.Count -gt 0) {
            Write-Host "Found $($data.data.Count) exams" -ForegroundColor Gray
            Write-Host "`nTop $maxItems Exams:" -ForegroundColor Cyan
            Write-Host "ID | Title | Category | Status | Premium" -ForegroundColor Gray
            Write-Host "---|-------|----------|--------|--------" -ForegroundColor Gray
            
            foreach ($exam in $data.data | Select-Object -First $maxItems) {
                $id = $exam.id.ToString().PadLeft(3)
                $title = if ($exam.exam_title) { $exam.exam_title } else { $exam.title }
                $title = $title.Substring(0, [Math]::Min(25, $title.Length)).PadRight(25)
                $category = if ($exam.category) { $exam.category.name } else { "N/A" }
                $category = $category.Substring(0, [Math]::Min(15, $category.Length)).PadRight(15)
                $status = $exam.is_active.ToString().PadRight(8)
                $premium = $exam.is_premium.ToString().PadRight(8)
                
                Write-Host "$id | $title | $category | $status | $premium"
            }
        } else {
            Write-Host "No exams found" -ForegroundColor Yellow
        }
        
        if ($data.meta) {
            Write-Host "`nPagination: Page $($data.meta.current_page) of $($data.meta.last_page), Total: $($data.meta.total)" -ForegroundColor Gray
        }
    }
    catch {
        Write-Host "Could not parse exams data: $($_.Exception.Message)" -ForegroundColor Red
    }
}

Clear-Host
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  Exams API Test" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "Base URL: $BaseUrl" -ForegroundColor Gray
Write-Host ""

# Check if server is running
try {
    $null = Invoke-WebRequest -Uri "$BaseUrl/api/health" -Method GET -TimeoutSec 5 -ErrorAction Stop
    Write-Host "Server is running" -ForegroundColor Green
    Write-Host ""
}
catch {
    Write-Host "Server is NOT running at $BaseUrl" -ForegroundColor Red
    Write-Host "Please start the server first: php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Yellow
    exit 1
}

# Headers
$headers = @{}
if ($Token) {
    $headers['Authorization'] = "Bearer $Token"
    Write-Host "Using authentication token" -ForegroundColor Gray
}

# === TEST 1: Get All Exams ===
Write-Host "=== Test 1: Get All Exams (List) ===" -ForegroundColor Cyan

$result1 = Test-Endpoint -Name "List all exams" `
                         -Path "/exams" `
                         -ExpectedStatus 200 `
                         -Headers $headers

if ($result1.Success -and $result1.Content) {
    Show-ExamsSummary $result1.Content
}
Write-Host ""

# === TEST 2: Get Exams with Pagination ===
Write-Host "=== Test 2: Get Exams with Pagination ===" -ForegroundColor Cyan

$result2 = Test-Endpoint -Name "Exams page 1 (10 per page)" `
                         -Path "/exams?page=1&per_page=10" `
                         -ExpectedStatus 200 `
                         -Headers $headers
Write-Host ""

# === TEST 3: Get Exams with Includes ===
Write-Host "=== Test 3: Get Exams with Category & Creator ===" -ForegroundColor Cyan

$result3 = Test-Endpoint -Name "Exams with category and creator" `
                         -Path "/exams?include=category,creator" `
                         -ExpectedStatus 200 `
                         -Headers $headers
Write-Host ""

# === TEST 4: Get Single Exam by ID ===
Write-Host "=== Test 4: Get Single Exam by ID ===" -ForegroundColor Cyan

$result4 = Test-Endpoint -Name "Get exam ID 1" `
                         -Path "/exams/1" `
                         -ExpectedStatus 200 `
                         -Headers $headers

if ($result4.Success -and $result4.Content) {
    try {
        $data = $result4.Content | ConvertFrom-Json
        if ($data.data) {
            Write-Host "  Exam: $($data.data.exam_title)" -ForegroundColor Gray
            Write-Host "  Category: $(if ($data.data.category) { $data.data.category.name } else { 'N/A' })" -ForegroundColor Gray
            Write-Host "  Status: $(if ($data.data.is_active) { 'Active' } else { 'Inactive' })" -ForegroundColor Gray
            Write-Host "  Duration: $($data.data.duration) minutes" -ForegroundColor Gray
            Write-Host "  Total Questions: $($data.data.total_questions)" -ForegroundColor Gray
        }
    }
    catch {}
}
Write-Host ""

# === TEST 5: Get Exams by Category ===
Write-Host "=== Test 5: Get Exams by Category ID ===" -ForegroundColor Cyan

$result5 = Test-Endpoint -Name "Exams in category 1" `
                         -Path "/exam-categories/1/exams" `
                         -ExpectedStatus 200 `
                         -Headers $headers
Write-Host ""

# === TEST 6: Get Daily Quizzes (Protected - requires auth) ===
Write-Host "=== Test 6: Get Daily Quizzes (Protected) ===" -ForegroundColor Cyan

$result6 = Test-Endpoint -Name "Daily quizzes (no auth)" `
                         -Path "/exams/daily-quizzes" `
                         -ExpectedStatus 401 `
                         -Headers @{}

if ($result6.StatusCode -eq 401) {
    Write-Host "  Correctly requires authentication" -ForegroundColor Green
    $result6.Success = $true
}
Write-Host ""

# === TEST 7: Get Public Exams ===
Write-Host "=== Test 7: Get Public Exams ===" -ForegroundColor Cyan

$result7 = Test-Endpoint -Name "Public exams listing" `
                         -Path "/exams/public" `
                         -ExpectedStatus 200 `
                         -Headers $headers
Write-Host ""

# === TEST 8: Get Public Exam Categories ===
Write-Host "=== Test 8: Get Public Exam Categories ===" -ForegroundColor Cyan

$result8 = Test-Endpoint -Name "Public exam categories" `
                         -Path "/exams/public/categories" `
                         -ExpectedStatus 200 `
                         -Headers $headers
Write-Host ""

# === TEST 9: Get Public Exams by Category ===
Write-Host "=== Test 9: Get Public Exams by Category ===" -ForegroundColor Cyan

$result9 = Test-Endpoint -Name "Public exams in category 1" `
                         -Path "/exams/public/category/1" `
                         -ExpectedStatus 200 `
                         -Headers $headers
Write-Host ""

# === TEST 10: Get Non-Existent Exam (Expect 404) ===
Write-Host "=== Test 10: Get Non-Existent Exam (Expect 404) ===" -ForegroundColor Cyan

$result10 = Test-Endpoint -Name "Non-existent exam returns 404" `
                          -Path "/exams/99999" `
                          -ExpectedStatus 404 `
                          -Headers $headers

if ($result10.StatusCode -eq 404) {
    Write-Host "  Correctly returned 404" -ForegroundColor Green
    $result10.Success = $true
}
Write-Host ""

# === TEST 11: Get Exam with Invalid ID (Expect 404) ===
Write-Host "=== Test 11: Get Exam with Invalid ID (Expect 404) ===" -ForegroundColor Cyan

$result11 = Test-Endpoint -Name "Invalid ID returns 404" `
                          -Path "/exams/abc" `
                          -ExpectedStatus 404 `
                          -Headers $headers

if ($result11.StatusCode -eq 404) {
    Write-Host "  Correctly returned 404" -ForegroundColor Green
    $result11.Success = $true
}
Write-Host ""

# === TEST 12: Filter by Premium Status ===
Write-Host "=== Test 12: Filter by Premium Status ===" -ForegroundColor Cyan

$result12 = Test-Endpoint -Name "Premium exams only" `
                          -Path "/exams?is_premium=true" `
                          -ExpectedStatus 200 `
                          -Headers $headers
Write-Host ""

# === TEST 13: Get Protected Exam Questions (Expect 401) ===
Write-Host "=== Test 13: Protected Exam Questions (Expect 401) ===" -ForegroundColor Cyan

$result13 = Test-Endpoint -Name "Protected questions return 401" `
                          -Path "/exams/public/1/questions" `
                          -ExpectedStatus 401 `
                          -Headers @{}

if ($result13.StatusCode -eq 401) {
    Write-Host "  Correctly blocked unauthenticated access" -ForegroundColor Green
    $result13.Success = $true
}
Write-Host ""

# === TEST 14: Get Active Exams Only ===
Write-Host "=== Test 14: Active Exams Filter ===" -ForegroundColor Cyan

$result14 = Test-Endpoint -Name "Active exams only" `
                          -Path "/exams?is_active=true" `
                          -ExpectedStatus 200 `
                          -Headers $headers
Write-Host ""

# === SUMMARY ===
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  Test Summary" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan

$results = @($result1, $result2, $result3, $result4, $result5, $result6, $result7, $result8, $result9, $result10, $result11, $result12, $result13, $result14)
$passed = ($results | Where-Object { $_.Success }).Count
$total = $results.Count

Write-Host "Passed: $passed / $total" -ForegroundColor $(if ($passed -eq $total) { "Green" } else { "Yellow" })

if ($passed -eq $total) {
    Write-Host "All exams API tests passed!" -ForegroundColor Green
    exit 0
} else {
    Write-Host "Some tests failed. Check results above." -ForegroundColor Yellow
    exit 1
}
