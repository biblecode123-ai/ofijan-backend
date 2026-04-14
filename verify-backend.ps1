#!/usr/bin/env pwsh
# Backend Verification Script for Ofijan API
# This script verifies that the backend server is running and all critical endpoints are accessible

param(
    [string]$BaseUrl = "http://localhost:8000",
    [int]$TimeoutSeconds = 30
)

$ErrorActionPreference = "Stop"
$script:FailedTests = 0
$script:PassedTests = 0

function Write-Status {
    param(
        [string]$Message,
        [string]$Status
    )
    
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    switch ($Status) {
        "PASS" { 
            Write-Host "[$timestamp] [PASS] $Message" -ForegroundColor Green
            $script:PassedTests++
        }
        "FAIL" { 
            Write-Host "[$timestamp] [FAIL] $Message" -ForegroundColor Red
            $script:FailedTests++
        }
        "INFO" { 
            Write-Host "[$timestamp] [INFO] $Message" -ForegroundColor Cyan
        }
        "WARN" { 
            Write-Host "[$timestamp] [WARN] $Message" -ForegroundColor Yellow
        }
    }
}

function Test-Endpoint {
    param(
        [string]$Endpoint,
        [string]$Method = "GET",
        [int]$ExpectedStatus = 200,
        [hashtable]$Headers = @{},
        [string]$Body = $null
    )
    
    $url = "$BaseUrl/api$Endpoint"
    $startTime = Get-Date
    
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
        $duration = ((Get-Date) - $startTime).TotalMilliseconds
        
        if ($response.StatusCode -eq $ExpectedStatus) {
            Write-Status "Endpoint $Endpoint responded with $($response.StatusCode) in ${duration:N0}ms" "PASS"
            return $true
        } else {
            Write-Status "Endpoint $Endpoint returned status $($response.StatusCode), expected $ExpectedStatus" "FAIL"
            return $false
        }
    }
    catch {
        $duration = ((Get-Date) - $startTime).TotalMilliseconds
        Write-Status "Endpoint $Endpoint failed after ${duration:N0}ms: $($_.Exception.Message)" "FAIL"
        return $false
    }
}

function Test-HealthEndpoint {
    Write-Status "Testing health endpoint..." "INFO"
    
    try {
        $url = "$BaseUrl/api/health"
        $startTime = Get-Date
        $response = Invoke-WebRequest -Uri $url -Method GET -TimeoutSec 5
        $duration = ((Get-Date) - $startTime).TotalMilliseconds
        
        if ($response.StatusCode -eq 200) {
            $data = $response.Content | ConvertFrom-Json
            Write-Status "Health check passed: API is running (response time: ${duration:N0}ms)" "PASS"
            
            if ($data.database) {
                if ($data.database.connected) {
                    Write-Status "Database connection: Connected" "PASS"
                } else {
                    Write-Status "Database connection: Disconnected" "FAIL"
                }
            }
            return $true
        } else {
            Write-Status "Health check returned status $($response.StatusCode)" "FAIL"
            return $false
        }
    }
    catch {
        Write-Status "Health check failed: $($_.Exception.Message)" "FAIL"
        return $false
    }
}

# Main verification routine
Write-Status "Starting backend verification..." "INFO"
Write-Status "Base URL: $BaseUrl" "INFO"
Write-Status "Timeout: $TimeoutSeconds seconds" "INFO"
Write-Status "" "INFO"

# Test 1: Health Check
$healthOk = Test-HealthEndpoint
if (-not $healthOk) {
    Write-Status "CRITICAL: Health check failed. Server may not be running." "FAIL"
    exit 1
}

Write-Status "" "INFO"

# Test 2: Public Endpoints (No Auth Required)
Write-Status "Testing public endpoints..." "INFO"

$publicEndpoints = @(
    "/exam-categories",
    "/exams",
    "/topics"
)

foreach ($endpoint in $publicEndpoints) {
    Test-Endpoint -Endpoint $endpoint -ExpectedStatus 200
}

Write-Status "" "INFO"

# Test 3: Authentication Required Endpoints
Write-Status "Testing protected endpoints (expecting 401 for unauthenticated)..." "INFO"

$protectedEndpoints = @(
    @("/admin/dashboard", 401),
    @("/admin/stats", 401),
    @("/users", 401)
)

foreach ($endpointInfo in $protectedEndpoints) {
    Test-Endpoint -Endpoint $endpointInfo[0] -ExpectedStatus $endpointInfo[1]
}

Write-Status "" "INFO"

# Summary
Write-Status "======================================" "INFO"
Write-Status "Verification Summary" "INFO"
Write-Status "======================================" "INFO"
Write-Status "Passed: $script:PassedTests" "INFO"
Write-Status "Failed: $script:FailedTests" "INFO"

if ($script:FailedTests -eq 0) {
    Write-Status "All backend checks passed!" "PASS"
    exit 0
} else {
    Write-Status "Some backend checks failed. Please review the errors above." "FAIL"
    exit 1
}
