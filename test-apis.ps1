# API Testing Script for Laravel Backend
# This script will test all the implemented APIs systematically

$baseUrl = "http://127.0.0.1:8000/api"
$token = $null

Write-Host "=== Laravel API Testing Script ===" -ForegroundColor Green
Write-Host ""

# Function to make API requests
function Invoke-ApiRequest {
    param(
        [string]$Method,
        [string]$Endpoint,
        [hashtable]$Headers = @{},
        [string]$Body = $null
    )
    
    $fullUrl = "$baseUrl$Endpoint"
    $defaultHeaders = @{"Content-Type"="application/json"; "Accept"="application/json"}
    
    if ($token) {
        $defaultHeaders["Authorization"] = "Bearer $token"
    }
    
    $allHeaders = $defaultHeaders + $Headers
    
    try {
        if ($Body) {
            $response = Invoke-WebRequest -Uri $fullUrl -Method $Method -Headers $allHeaders -Body $Body
        } else {
            $response = Invoke-WebRequest -Uri $fullUrl -Method $Method -Headers $allHeaders
        }
        return @{
            Success = $true
            Content = $response.Content
            StatusCode = $response.StatusCode
        }
    } catch {
        return @{
            Success = $false
            Error = $_.Exception.Message
            StatusCode = $_.Exception.Response.StatusCode.value__
        }
    }
}

# Function to pretty print JSON
function Format-JsonResponse {
    param([string]$Json)
    try {
        $parsed = $Json | ConvertFrom-Json
        return $parsed | ConvertTo-Json -Depth 10
    } catch {
        return $Json
    }
}

# 1. Register Admin User
Write-Host "1. Registering Admin User..." -ForegroundColor Yellow
$registerData = @{
    name = "Test Admin"
    email = "admin@test.com"
    password = "password123"
    password_confirmation = "password123"
    role = "admin"
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/register" -Body $registerData
if ($result.Success) {
    Write-Host "✓ Registration successful" -ForegroundColor Green
    $response = $result.Content | ConvertFrom-Json
    $token = $response.token
    Write-Host "Token: $token"
} else {
    Write-Host "✗ Registration failed: $($result.Error)" -ForegroundColor Red
    Write-Host "Trying to login instead..."
    
    # Try to login
    $loginData = @{
        email = "admin@test.com"
        password = "password123"
    } | ConvertTo-Json
    
    $result = Invoke-ApiRequest -Method "POST" -Endpoint "/login" -Body $loginData
    if ($result.Success) {
        Write-Host "✓ Login successful" -ForegroundColor Green
        $response = $result.Content | ConvertFrom-Json
        $token = $response.token
        Write-Host "Token: $token"
    } else {
        Write-Host "✗ Login failed: $($result.Error)" -ForegroundColor Red
        exit
    }
}

Write-Host ""

# 2. Test Topics API
Write-Host "2. Testing Topics API..." -ForegroundColor Yellow

# Get all topics
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/topics"
if ($result.Success) {
    Write-Host "✓ GET /topics - Success" -ForegroundColor Green
    Write-Host "Response: $(Format-JsonResponse -Json $result.Content)"
} else {
    Write-Host "✗ GET /topics - Failed: $($result.Error)" -ForegroundColor Red
}

# Create a topic
$topicData = @{
    subject = "Mathematics"
    topic_name = "Algebra Basics"
    category_id = 1
    description = "Introduction to algebraic concepts"
    difficulty_level = "beginner"
    estimated_hours = 10
    tags = @("algebra", "math", "basics")
    is_active = $true
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/topics" -Body $topicData
if ($result.Success) {
    Write-Host "✓ POST /topics - Success" -ForegroundColor Green
    $response = $result.Content | ConvertFrom-Json
    $topicId = $response.data.id
    Write-Host "Created Topic ID: $topicId"
} else {
    Write-Host "✗ POST /topics - Failed: $($result.Error)" -ForegroundColor Red
    $topicId = 1 # Use existing topic ID for other tests
}

# Get specific topic
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/topics/$topicId"
if ($result.Success) {
    Write-Host "✓ GET /topics/$topicId - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /topics/$topicId - Failed: $($result.Error)" -ForegroundColor Red
}

# Update topic
$updateTopicData = @{
    description = "Updated description for algebra basics"
    estimated_hours = 12
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "PUT" -Endpoint "/topics/$topicId" -Body $updateTopicData
if ($result.Success) {
    Write-Host "✓ PUT /topics/$topicId - Success" -ForegroundColor Green
} else {
    Write-Host "✗ PUT /topics/$topicId - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 3. Test Student Activity Logs API
Write-Host "3. Testing Student Activity Logs API..." -ForegroundColor Yellow

# Get all activity logs
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/student-activity-logs"
if ($result.Success) {
    Write-Host "✓ GET /student-activity-logs - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /student-activity-logs - Failed: $($result.Error)" -ForegroundColor Red
}

# Create activity log
$activityData = @{
    student_id = 1
    activity_type = "login"
    activity_description = "Student logged into the system"
    ip_address = "127.0.0.1"
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/student-activity-logs" -Body $activityData
if ($result.Success) {
    Write-Host "✓ POST /student-activity-logs - Success" -ForegroundColor Green
    $response = $result.Content | ConvertFrom-Json
    $activityId = $response.data.id
} else {
    Write-Host "✗ POST /student-activity-logs - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 4. Test Student Answers API
Write-Host "4. Testing Student Answers API..." -ForegroundColor Yellow

# Get all student answers
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/student-answers"
if ($result.Success) {
    Write-Host "✓ GET /student-answers - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /student-answers - Failed: $($result.Error)" -ForegroundColor Red
}

# Create student answer
$answerData = @{
    student_id = 1
    question_id = 1
    selected_option_id = 1
    is_correct = $true
    confidence_level = 4
    time_taken_seconds = 120
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/student-answers" -Body $answerData
if ($result.Success) {
    Write-Host "✓ POST /student-answers - Success" -ForegroundColor Green
} else {
    Write-Host "✗ POST /student-answers - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 5. Test Student Exam Preferences API
Write-Host "5. Testing Student Exam Preferences API..." -ForegroundColor Yellow

# Get all exam preferences
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/student-exam-preferences"
if ($result.Success) {
    Write-Host "✓ GET /student-exam-preferences - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /student-exam-preferences - Failed: $($result.Error)" -ForegroundColor Red
}

# Create exam preference
$preferenceData = @{
    student_id = 1
    exam_category_id = 1
    preferred_difficulty = "medium"
    preferred_time_limit = 60
    preferred_question_count = 20
    auto_submit_enabled = $true
    show_hints_enabled = $false
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/student-exam-preferences" -Body $preferenceData
if ($result.Success) {
    Write-Host "✓ POST /student-exam-preferences - Success" -ForegroundColor Green
} else {
    Write-Host "✗ POST /student-exam-preferences - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 6. Test Student Scholarship Preferences API
Write-Host "6. Testing Student Scholarship Preferences API..." -ForegroundColor Yellow

# Get all scholarship preferences
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/student-scholarship-preferences"
if ($result.Success) {
    Write-Host "✓ GET /student-scholarship-preferences - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /student-scholarship-preferences - Failed: $($result.Error)" -ForegroundColor Red
}

# Create scholarship preference
$scholarshipPreferenceData = @{
    student_id = 1
    preferred_amount_min = 1000
    preferred_amount_max = 10000
    preferred_currency = "USD"
    preferred_deadline_range = "6_months"
    application_reminder_enabled = $true
    deadline_alert_enabled = $true
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/student-scholarship-preferences" -Body $scholarshipPreferenceData
if ($result.Success) {
    Write-Host "✓ POST /student-scholarship-preferences - Success" -ForegroundColor Green
} else {
    Write-Host "✗ POST /student-scholarship-preferences - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 7. Test Telegram Campaign API
Write-Host "7. Testing Telegram Campaign API..." -ForegroundColor Yellow

# Get all campaigns
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/telegram-campaigns"
if ($result.Success) {
    Write-Host "✓ GET /telegram-campaigns - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /telegram-campaigns - Failed: $($result.Error)" -ForegroundColor Red
}

# Create campaign
$campaignData = @{
    campaign_name = "Test Campaign"
    campaign_type = "announcement"
    target_audience = "all"
    message_content = "This is a test campaign message"
    is_active = $true
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/telegram-campaigns" -Body $campaignData
if ($result.Success) {
    Write-Host "✓ POST /telegram-campaigns - Success" -ForegroundColor Green
} else {
    Write-Host "✗ POST /telegram-campaigns - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 8. Test Telegram Scholarship Notifications API
Write-Host "8. Testing Telegram Scholarship Notifications API..." -ForegroundColor Yellow

# Get all notifications
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/telegram-scholarship-notifications"
if ($result.Success) {
    Write-Host "✓ GET /telegram-scholarship-notifications - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /telegram-scholarship-notifications - Failed: $($result.Error)" -ForegroundColor Red
}

# Create notification
$notificationData = @{
    scholarship_id = 1
    notification_type = "new_scholarship"
    message_template = "New scholarship available!"
    target_audience = "all"
    priority = "normal"
    include_scholarship_details = $true
} | ConvertTo-Json

$result = Invoke-ApiRequest -Method "POST" -Endpoint "/telegram-scholarship-notifications" -Body $notificationData
if ($result.Success) {
    Write-Host "✓ POST /telegram-scholarship-notifications - Success" -ForegroundColor Green
} else {
    Write-Host "✗ POST /telegram-scholarship-notifications - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

# 9. Test Advanced Endpoints
Write-Host "9. Testing Advanced Endpoints..." -ForegroundColor Yellow

# Test topics statistics
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/topics/statistics"
if ($result.Success) {
    Write-Host "✓ GET /topics/statistics - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /topics/statistics - Failed: $($result.Error)" -ForegroundColor Red
}

# Test student activity logs statistics
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/student-activity-logs/statistics"
if ($result.Success) {
    Write-Host "✓ GET /student-activity-logs/statistics - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /student-activity-logs/statistics - Failed: $($result.Error)" -ForegroundColor Red
}

# Test student answers statistics
$result = Invoke-ApiRequest -Method "GET" -Endpoint "/student-answers/statistics"
if ($result.Success) {
    Write-Host "✓ GET /student-answers/statistics - Success" -ForegroundColor Green
} else {
    Write-Host "✗ GET /student-answers/statistics - Failed: $($result.Error)" -ForegroundColor Red
}

Write-Host ""

Write-Host "=== API Testing Complete ===" -ForegroundColor Green
Write-Host "All basic CRUD operations and advanced endpoints have been tested."
Write-Host "Check the results above for any failed endpoints."
