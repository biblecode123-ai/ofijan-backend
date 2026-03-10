# Comprehensive API Testing Script
$baseUrl = "http://127.0.0.1:8000/api"
$token = $null

Write-Host "=== COMPREHENSIVE API TESTING ===" -ForegroundColor Green
Write-Host ""

# Function to test API endpoints
function Test-ApiEndpoint {
    param(
        [string]$Method,
        [string]$Endpoint,
        [hashtable]$Data = $null,
        [string]$Description = ""
    )
    
    try {
        $headers = @{"Authorization"="Bearer $token"; "Accept"="application/json"; "Content-Type"="application/json"}
        
        if ($Method -eq "GET") {
            $response = Invoke-WebRequest -Uri "$baseUrl$Endpoint" -Method GET -Headers $headers
        } elseif ($Method -eq "POST") {
            $body = $Data | ConvertTo-Json -Depth 10
            $response = Invoke-WebRequest -Uri "$baseUrl$Endpoint" -Method POST -Headers $headers -Body $body
        } elseif ($Method -eq "PUT") {
            $body = $Data | ConvertTo-Json -Depth 10
            $response = Invoke-WebRequest -Uri "$baseUrl$Endpoint" -Method PUT -Headers $headers -Body $body
        } elseif ($Method -eq "DELETE") {
            $response = Invoke-WebRequest -Uri "$baseUrl$Endpoint" -Method DELETE -Headers $headers
        }
        
        Write-Host "✓ $Description - Status: $($response.StatusCode)" -ForegroundColor Green
        if ($response.Content.Length -lt 500) {
            Write-Host "  Response: $($response.Content)" -ForegroundColor Gray
        } else {
            Write-Host "  Response: $(($response.Content).Substring(0, 200))..." -ForegroundColor Gray
        }
        return $true
    } catch {
        Write-Host "✗ $Description - FAILED: $($_.Exception.Message)" -ForegroundColor Red
        return $false
    }
}

# 1. Login and get token
Write-Host "1. AUTHENTICATION" -ForegroundColor Yellow
Write-Host "-" * 50

try {
    $loginData = @{
        email = "admin@test.com"
        password = "password123"
    }
    $response = Invoke-WebRequest -Uri "$baseUrl/login" -Method POST -Headers @{"Content-Type"="application/json"} -Body ($loginData | ConvertTo-Json)
    $token = ($response.Content | ConvertFrom-Json).token
    Write-Host "✓ Login successful - Token obtained" -ForegroundColor Green
} catch {
    Write-Host "✗ Login failed: $($_.Exception.Message)" -ForegroundColor Red
    exit
}

Write-Host ""

# 2. Test Topics API
Write-Host "2. TOPICS API" -ForegroundColor Yellow
Write-Host "-" * 50

$topicsTests = @(
    @{Method="GET"; Endpoint="/topics"; Description="GET /topics - Get all topics"},
    @{Method="POST"; Endpoint="/topics"; Data=@{subject="Mathematics"; topic_name="Test Algebra"; category_id=1; description="Test topic"; difficulty_level="beginner"; estimated_hours=10; tags=@("algebra","math"); is_active=$true}; Description="POST /topics - Create topic"},
    @{Method="GET"; Endpoint="/topics/statistics"; Description="GET /topics/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/topics/dashboard"; Description="GET /topics/dashboard - Get dashboard"},
    @{Method="GET"; Endpoint="/topics/active"; Description="GET /topics/active - Get active topics"},
    @{Method="GET"; Endpoint="/topics/search"; Description="GET /topics/search - Search topics"}
)

$topicsSuccess = 0
foreach ($test in $topicsTests) {
    if (Test-ApiEndpoint @test) { $topicsSuccess++ }
}
Write-Host "Topics API: $topicsSuccess/$($topicsTests.Count) tests passed" -ForegroundColor $(if ($topicsSuccess -eq $topicsTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# 3. Test Student Activity Logs API
Write-Host "3. STUDENT ACTIVITY LOGS API" -ForegroundColor Yellow
Write-Host "-" * 50

$activityTests = @(
    @{Method="GET"; Endpoint="/student-activity-logs"; Description="GET /student-activity-logs - Get all logs"},
    @{Method="POST"; Endpoint="/student-activity-logs"; Data=@{student_id=1; activity_type="login"; activity_description="Test login"; ip_address="127.0.0.1"}; Description="POST /student-activity-logs - Create log"},
    @{Method="GET"; Endpoint="/student-activity-logs/statistics"; Description="GET /student-activity-logs/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/student-activity-logs/dashboard"; Description="GET /student-activity-logs/dashboard - Get dashboard"},
    @{Method="GET"; Endpoint="/student-activity-logs/recent"; Description="GET /student-activity-logs/recent - Get recent activities"}
)

$activitySuccess = 0
foreach ($test in $activityTests) {
    if (Test-ApiEndpoint @test) { $activitySuccess++ }
}
Write-Host "Activity Logs API: $activitySuccess/$($activityTests.Count) tests passed" -ForegroundColor $(if ($activitySuccess -eq $activityTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# 4. Test Student Answers API
Write-Host "4. STUDENT ANSWERS API" -ForegroundColor Yellow
Write-Host "-" * 50

$answersTests = @(
    @{Method="GET"; Endpoint="/student-answers"; Description="GET /student-answers - Get all answers"},
    @{Method="POST"; Endpoint="/student-answers"; Data=@{student_id=1; question_id=1; selected_option_id=1; is_correct=$true; confidence_level=4; time_taken_seconds=120}; Description="POST /student-answers - Create answer"},
    @{Method="GET"; Endpoint="/student-answers/statistics"; Description="GET /student-answers/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/student-answers/dashboard"; Description="GET /student-answers/dashboard - Get dashboard"},
    @{Method="GET"; Endpoint="/student-answers/correct"; Description="GET /student-answers/correct - Get correct answers"}
)

$answersSuccess = 0
foreach ($test in $answersTests) {
    if (Test-ApiEndpoint @test) { $answersSuccess++ }
}
Write-Host "Student Answers API: $answersSuccess/$($answersTests.Count) tests passed" -ForegroundColor $(if ($answersSuccess -eq $answersTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# 5. Test Student Exam Preferences API
Write-Host "5. STUDENT EXAM PREFERENCES API" -ForegroundColor Yellow
Write-Host "-" * 50

$examPrefTests = @(
    @{Method="GET"; Endpoint="/student-exam-preferences"; Description="GET /student-exam-preferences - Get all preferences"},
    @{Method="POST"; Endpoint="/student-exam-preferences"; Data=@{student_id=1; exam_category_id=1; preferred_difficulty="medium"; preferred_time_limit=60; preferred_question_count=20}; Description="POST /student-exam-preferences - Create preference"},
    @{Method="GET"; Endpoint="/student-exam-preferences/statistics"; Description="GET /student-exam-preferences/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/student-exam-preferences/dashboard"; Description="GET /student-exam-preferences/dashboard - Get dashboard"}
)

$examPrefSuccess = 0
foreach ($test in $examPrefTests) {
    if (Test-ApiEndpoint @test) { $examPrefSuccess++ }
}
Write-Host "Exam Preferences API: $examPrefSuccess/$($examPrefTests.Count) tests passed" -ForegroundColor $(if ($examPrefSuccess -eq $examPrefTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# 6. Test Student Scholarship Preferences API
Write-Host "6. STUDENT SCHOLARSHIP PREFERENCES API" -ForegroundColor Yellow
Write-Host "-" * 50

$scholarshipPrefTests = @(
    @{Method="GET"; Endpoint="/student-scholarship-preferences"; Description="GET /student-scholarship-preferences - Get all preferences"},
    @{Method="POST"; Endpoint="/student-scholarship-preferences"; Data=@{student_id=1; preferred_amount_min=1000; preferred_amount_max=10000; preferred_currency="USD"; preferred_deadline_range="6_months"}; Description="POST /student-scholarship-preferences - Create preference"},
    @{Method="GET"; Endpoint="/student-scholarship-preferences/statistics"; Description="GET /student-scholarship-preferences/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/student-scholarship-preferences/dashboard"; Description="GET /student-scholarship-preferences/dashboard - Get dashboard"}
)

$scholarshipPrefSuccess = 0
foreach ($test in $scholarshipPrefTests) {
    if (Test-ApiEndpoint @test) { $scholarshipPrefSuccess++ }
}
Write-Host "Scholarship Preferences API: $scholarshipPrefSuccess/$($scholarshipPrefTests.Count) tests passed" -ForegroundColor $(if ($scholarshipPrefSuccess -eq $scholarshipPrefTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# 7. Test Telegram Campaign API
Write-Host "7. TELEGRAM CAMPAIGN API" -ForegroundColor Yellow
Write-Host "-" * 50

$campaignTests = @(
    @{Method="GET"; Endpoint="/telegram-campaigns"; Description="GET /telegram-campaigns - Get all campaigns"},
    @{Method="POST"; Endpoint="/telegram-campaigns"; Data=@{campaign_name="Test Campaign"; campaign_type="announcement"; target_audience="all"; message_content="Test message"; is_active=$true}; Description="POST /telegram-campaigns - Create campaign"},
    @{Method="GET"; Endpoint="/telegram-campaigns/statistics"; Description="GET /telegram-campaigns/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/telegram-campaigns/dashboard"; Description="GET /telegram-campaigns/dashboard - Get dashboard"},
    @{Method="GET"; Endpoint="/telegram-campaigns/active"; Description="GET /telegram-campaigns/active - Get active campaigns"}
)

$campaignSuccess = 0
foreach ($test in $campaignTests) {
    if (Test-ApiEndpoint @test) { $campaignSuccess++ }
}
Write-Host "Telegram Campaign API: $campaignSuccess/$($campaignTests.Count) tests passed" -ForegroundColor $(if ($campaignSuccess -eq $campaignTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# 8. Test Telegram Scholarship Notifications API
Write-Host "8. TELEGRAM SCHOLARSHIP NOTIFICATIONS API" -ForegroundColor Yellow
Write-Host "-" * 50

$notificationTests = @(
    @{Method="GET"; Endpoint="/telegram-scholarship-notifications"; Description="GET /telegram-scholarship-notifications - Get all notifications"},
    @{Method="POST"; Endpoint="/telegram-scholarship-notifications"; Data=@{scholarship_id=1; notification_type="new_scholarship"; message_template="New scholarship available"; target_audience="all"; priority="normal"}; Description="POST /telegram-scholarship-notifications - Create notification"},
    @{Method="GET"; Endpoint="/telegram-scholarship-notifications/statistics"; Description="GET /telegram-scholarship-notifications/statistics - Get statistics"},
    @{Method="GET"; Endpoint="/telegram-scholarship-notifications/dashboard"; Description="GET /telegram-scholarship-notifications/dashboard - Get dashboard"},
    @{Method="GET"; Endpoint="/telegram-scholarship-notifications/sent"; Description="GET /telegram-scholarship-notifications/sent - Get sent notifications"}
)

$notificationSuccess = 0
foreach ($test in $notificationTests) {
    if (Test-ApiEndpoint @test) { $notificationSuccess++ }
}
Write-Host "Telegram Notifications API: $notificationSuccess/$($notificationTests.Count) tests passed" -ForegroundColor $(if ($notificationSuccess -eq $notificationTests.Count) { 'Green' } else { 'Yellow' })

Write-Host ""

# Summary
$totalTests = $topicsTests.Count + $activityTests.Count + $answersTests.Count + $examPrefTests.Count + $scholarshipPrefTests.Count + $campaignTests.Count + $notificationTests.Count
$totalSuccess = $topicsSuccess + $activitySuccess + $answersSuccess + $examPrefSuccess + $scholarshipPrefSuccess + $campaignSuccess + $notificationSuccess

Write-Host "=== TESTING SUMMARY ===" -ForegroundColor Green
Write-Host "Total Tests: $totalTests" -ForegroundColor White
Write-Host "Successful: $totalSuccess" -ForegroundColor $(if ($totalSuccess -eq $totalTests) { 'Green' } else { 'Yellow' })
Write-Host "Failed: $($totalTests - $totalSuccess)" -ForegroundColor $(if ($totalSuccess -eq $totalTests) { 'Green' } else { 'Red' })
Write-Host "Success Rate: $([math]::Round(($totalSuccess / $totalTests) * 100, 2))%" -ForegroundColor $(if ($totalSuccess -eq $totalTests) { 'Green' } else { 'Yellow' })

if ($totalSuccess -eq $totalTests) {
    Write-Host "🎉 ALL TESTS PASSED! APIs are working correctly." -ForegroundColor Green
} else {
    Write-Host "⚠️  Some tests failed. Please check the errors above." -ForegroundColor Yellow
}
