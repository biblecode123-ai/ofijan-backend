#!/usr/bin/env pwsh
# Comprehensive API Bulk Test Script for Ofijan Backend
# Tests all critical endpoints and reports results

param(
    [string]$BaseUrl = "http://localhost:8000",
    [int]$TimeoutSeconds = 30,
    [switch]$Verbose
)

$ErrorActionPreference = "Stop"

# Test results storage
$script:Results = @{
    Passed = 0
    Failed = 0
    Total = 0
    Details = @()
}

# Colors
$Green = "`e[32m"
$Red = "`e[31m"
$Yellow = "`e[33m"
$Cyan = "`e[36m"
$Reset = "`e[0m"

function Write-Result {
    param(
        [string]$Test,
        [string]$Endpoint,
        [int]$Expected,
        [int]$Actual,
        [long]$DurationMs,
        [string]$Error = $null
    )
    
    $script:Results.Total++
    $passed = $Expected -eq $Actual
    
    $result = [PSCustomObject]@{
        Test = $Test
        Endpoint = $Endpoint
        Expected = $Expected
        Actual = $Actual
        DurationMs = $DurationMs
        Passed = $passed
        Error = $Error
    }
    
    $script:Results.Details += $result
    
    if ($passed) {
        $script:Results.Passed++
        Write-Host "${Green}[PASS]${Reset} $Test (${DurationMs}ms) - Status: $Actual" -NoNewline
        Write-Host " - $Endpoint" -ForegroundColor Gray
    } else {
        $script:Results.Failed++
        Write-Host "${Red}[FAIL]${Reset} $Test - Expected: $Expected, Got: $Actual" -NoNewline
        Write-Host " - $Endpoint" -ForegroundColor Gray
        if ($Error -and $Verbose) {
            Write-Host "  Error: $Error" -ForegroundColor Red
        }
    }
}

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
        
        Write-Result -Test $Name -Endpoint $Path -Expected $ExpectedStatus `
                      -Actual $response.StatusCode -DurationMs $stopwatch.ElapsedMilliseconds
        
        if ($Verbose -and $response.Content) {
            try {
                $content = $response.Content | ConvertFrom-Json
                Write-Host "  Response: $($content | ConvertTo-Json -Depth 2 -Compress)" -ForegroundColor DarkGray
            } catch {}
        }
        
        return $response.StatusCode -eq $ExpectedStatus
    }
    catch {
        $stopwatch.Stop()
        $statusCode = if ($_.Exception.Response) { [int]$_.Exception.Response.StatusCode } else { 0 }
        
        Write-Result -Test $Name -Endpoint $Path -Expected $ExpectedStatus `
                      -Actual $statusCode -DurationMs $stopwatch.ElapsedMilliseconds -Error $_.Exception.Message
        
        return $statusCode -eq $ExpectedStatus
    }
}

function Test-ServerRunning {
    Write-Host "`n${Cyan}=== Checking if server is running ===${Reset}" -ForegroundColor Cyan
    
    try {
        $response = Invoke-WebRequest -Uri "$BaseUrl/api/health" -Method GET -TimeoutSec 5 -ErrorAction Stop
        if ($response.StatusCode -eq 200) {
            Write-Host "${Green}Server is running${Reset} at $BaseUrl" -ForegroundColor Green
            try {
                $data = $response.Content | ConvertFrom-Json
                Write-Host "  Status: $($data.status)" -ForegroundColor Gray
                Write-Host "  Database: $($data.database.connection)" -ForegroundColor Gray
                Write-Host "  Response Time: $($data.response_time_ms)ms" -ForegroundColor Gray
            } catch {}
            return $true
        }
    }
    catch {
        Write-Host "${Red}Server is NOT running${Reset} at $BaseUrl" -ForegroundColor Red
        Write-Host "  Error: $($_.Exception.Message)" -ForegroundColor Red
        Write-Host "`n${Yellow}Please start the server first:${Reset}" -ForegroundColor Yellow
        Write-Host "  php artisan serve --host=0.0.0.0 --port=8000" -ForegroundColor Cyan
        return $false
    }
    return $false
}

# Main test execution
Clear-Host
Write-Host "${Cyan}============================================${Reset}"
Write-Host "${Cyan}  Ofijan API Bulk Test${Reset}"
Write-Host "${Cyan}============================================${Reset}"
Write-Host "Base URL: $BaseUrl"
Write-Host "Timeout: $TimeoutSeconds seconds"
Write-Host "Verbose: $Verbose"
Write-Host ""

# Check server first
if (-not (Test-ServerRunning)) {
    Write-Host "`n${Red}Cannot proceed with tests - server is not running${Reset}" -ForegroundColor Red
    exit 1
}

# === PUBLIC ENDPOINTS ===
Write-Host "`n${Cyan}=== Testing Public Endpoints (No Auth Required) ===${Reset}" -ForegroundColor Cyan

Test-Endpoint -Name "Health Check" -Path "/health" -ExpectedStatus 200
Test-Endpoint -Name "Exam Categories List" -Path "/exam-categories" -ExpectedStatus 200
Test-Endpoint -Name "Exam Categories Summary" -Path "/exam-categories/summary" -ExpectedStatus 200
Test-Endpoint -Name "Exam Categories Distribution" -Path "/exam-categories/distribution" -ExpectedStatus 200
Test-Endpoint -Name "Exams List" -Path "/exams" -ExpectedStatus 200
Test-Endpoint -Name "Topics List" -Path "/topics" -ExpectedStatus 200
Test-Endpoint -Name "Plans List" -Path "/plans" -ExpectedStatus 200
Test-Endpoint -Name "General Info" -Path "/general/info" -ExpectedStatus 200

# === AUTHENTICATION ENDPOINTS ===
Write-Host "`n${Cyan}=== Testing Authentication Endpoints ===${Reset}" -ForegroundColor Cyan

Test-Endpoint -Name "Login (no credentials)" -Path "/login" -Method POST -ExpectedStatus 422
Test-Endpoint -Name "Register (no data)" -Path "/register" -Method POST -ExpectedStatus 422
Test-Endpoint -Name "Forgot Password (no email)" -Path "/forgot-password" -Method POST -ExpectedStatus 422

# === PROTECTED ENDPOINTS (Expecting 401 without auth) ===
Write-Host "`n${Cyan}=== Testing Protected Endpoints (Expecting 401) ===${Reset}" -ForegroundColor Cyan

$protectedEndpoints = @(
    @("/admin/dashboard", "Admin Dashboard"),
    @("/admin/stats", "Admin Stats"),
    @("/admin/analytics", "Admin Analytics"),
    @("/admin/premium-users", "Premium Users"),
    @("/admin/payments", "Admin Payments"),
    @("/admin/subscriptions", "Admin Subscriptions"),
    @("/admin/revenue", "Revenue Stats"),
    @("/admin/plans", "Admin Plans"),
    @("/users", "Users List"),
    @("/user/profile", "User Profile"),
    @("/student/dashboard", "Student Dashboard"),
    @("/notifications", "Notifications"),
    @("/student-activity-logs", "Activity Logs"),
    @("/student-activity-logs/recent", "Recent Activity"),
    @("/payment/methods", "Payment Methods"),
    @("/subscription", "Subscription"),
    @("/subscription/history", "Subscription History")
)

foreach ($endpoint in $protectedEndpoints) {
    Test-Endpoint -Name $endpoint[1] -Path $endpoint[0] -ExpectedStatus 401
}

# === NON-EXISTENT ENDPOINTS (Expecting 404) ===
Write-Host "`n${Cyan}=== Testing Non-Existent Endpoints (Expecting 404) ===${Reset}" -ForegroundColor Cyan

Test-Endpoint -Name "Non-existent endpoint" -Path "/nonexistent" -ExpectedStatus 404
Test-Endpoint -Name "Invalid path" -Path "/admin/invalid" -ExpectedStatus 404

# === RESULTS SUMMARY ===
Write-Host "`n${Cyan}============================================${Reset}"
Write-Host "${Cyan}  Test Results Summary${Reset}"
Write-Host "${Cyan}============================================${Reset}"

$passRate = if ($script:Results.Total -gt 0) { ($script:Results.Passed / $script:Results.Total) * 100 } else { 0 }

Write-Host "Total Tests: $($script:Results.Total)" -ForegroundColor White
Write-Host "Passed: " -NoNewline
Write-Host "$($script:Results.Passed)" -ForegroundColor Green -NoNewline
Write-Host " (${passRate:N1}%)" -ForegroundColor Gray
Write-Host "Failed: $($script:Results.Failed)" -ForegroundColor Red

# Show failed tests details
if ($script:Results.Failed -gt 0) {
    Write-Host "`n${Red}Failed Tests Details:${Reset}" -ForegroundColor Red
    $failedTests = $script:Results.Details | Where-Object { -not $_.Passed }
    foreach ($test in $failedTests) {
        Write-Host "  - $($test.Test): Expected $($test.Expected), Got $($test.Actual)" -ForegroundColor Red
    }
}

Write-Host "`n${Cyan}============================================${Reset}"

if ($script:Results.Failed -eq 0) {
    Write-Host "${Green}All tests passed!${Reset}" -ForegroundColor Green
    exit 0
} else {
    Write-Host "${Yellow}Some tests failed. Review the results above.${Reset}" -ForegroundColor Yellow
    exit 1
}
