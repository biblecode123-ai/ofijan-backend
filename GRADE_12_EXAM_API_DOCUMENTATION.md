# Grade 12 Exam App API Documentation

## Overview
This documentation covers all necessary APIs for developing a Grade 12 exam application, including authentication, exam management, question handling, and result tracking.

## Base URL
```
Development: http://localhost:8000/api
Production: https://ofijan-cms.vercel.app/api
```

## Authentication System

### Authentication Methods
The app supports two authentication methods:
1. **Email/Password** - Traditional login
2. **Google OAuth** - Single sign-on

### Rate Limiting
- **Login**: 5 attempts per minute
- **Register**: 3 attempts per minute  
- **Password Reset**: 3 attempts per hour

---

## 1. AUTHENTICATION APIS

### 1.1 User Registration
```http
POST /api/register
```

**Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "student"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "is_premium": false,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abc123token..."
  }
}
```

### 1.2 User Login
```http
POST /api/login
```

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "is_premium": false
    },
    "token": "1|abc123token..."
  }
}
```

### 1.3 Google OAuth Login
```http
GET /api/auth/google
```

Redirects to Google for authentication.

### 1.4 Google OAuth Callback
```http
GET /api/auth/google/callback?code=xyz&state=abc
```

**Response:** Redirects back with user data and token.

### 1.5 User Profile
```http
GET /api/profile
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "student",
    "is_premium": false,
    "premium_expires_at": null,
    "must_change_password": false,
    "created_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

### 1.6 Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## 2. EXAM CATEGORIES APIS

### 2.1 Get All Exam Categories
```http
GET /api/exam-categories
```

**Access Control:**
- ✅ **Guest**: Can view categories (read-only)
- ✅ **Free User**: Can view categories (read-only)
- ✅ **Premium User**: Can view categories (read-only)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "slug": "grade-12-mathematics",
      "description": "Mathematics exam for Grade 12 students",
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

### 2.2 Get Category by ID
```http
GET /api/exam-categories/{id}
```

**Access Control:**
- ✅ **Guest**: Can view category details (read-only)
- ✅ **Free User**: Can view category details (read-only)
- ✅ **Premium User**: Can view category details (read-only)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics",
    "slug": "grade-12-mathematics",
    "description": "Mathematics exam for Grade 12 students",
    "exams_count": 5
  }
}
```

### 2.3 Get Category Statistics
```http
GET /api/exam-categories/statistics
```

**Access Control:**
- ✅ **Guest**: Basic statistics (exam count only)
- ✅ **Free User**: Basic statistics (exam count only)
- ✅ **Premium User**: Full statistics (scores, averages)

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "exams_count": 5,
      "total_questions": 150
    }
  ]
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "exams_count": 5,
      "total_questions": 150,
      "average_score": 75.5,
      "pass_rate": 85.2,
      "difficulty_distribution": {
        "easy": 30,
        "medium": 50,
        "hard": 20
      }
    }
  ]
}
```

---

## 3. EXAM APIS

### 3.1 Get All Public Exams
```http
GET /api/exams/public
```

**Access Control:**
- ✅ **Guest**: Can view exam list (limited info)
- ✅ **Free User**: Can view exam list (limited info)
- ✅ **Premium User**: Can view exam list (full info)

**Query Parameters:**
- `category_id` (optional): Filter by category
- `limit` (optional): Number of results (default: 20)
- `page` (optional): Page number

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "exam_title": "Grade 12 Mathematics Final Exam",
      "category_id": 1,
      "exam_type": "final",
      "is_active": true,
      "questions_count": 50,
      "time_limit_minutes": 120,
      "category": {
        "id": 1,
        "name": "Grade 12 Mathematics"
      },
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "limits": {
    "daily_exams_remaining": 2,
    "questions_per_exam_limit": 10,
    "user_tier": "guest"
  }
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "exam_title": "Grade 12 Mathematics Final Exam",
      "category_id": 1,
      "total_time": 120,
      "exam_type": "final",
      "is_active": true,
      "questions_count": 50,
      "difficulty_level": "medium",
      "passing_score": 60,
      "average_completion_time": 7200,
      "success_rate": 85.5,
      "category": {
        "id": 1,
        "name": "Grade 12 Mathematics",
        "description": "Mathematics exam for Grade 12 students"
      },
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "limits": {
    "daily_exams_remaining": "unlimited",
    "questions_per_exam_limit": "unlimited",
    "user_tier": "premium"
  }
}
```

### 3.2 Get Exam by ID
```http
GET /api/exams/public/{id}
```

**Access Control:**
- ✅ **Guest**: Can view basic exam details
- ✅ **Free User**: Can view basic exam details
- ✅ **Premium User**: Can view full exam details

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "exam_title": "Grade 12 Mathematics Final Exam",
    "category_id": 1,
    "total_time": 120,
    "exam_type": "final",
    "is_active": true,
    "questions_count": 50,
    "category": {
      "id": 1,
      "name": "Grade 12 Mathematics"
    },
    "access_info": {
      "user_tier": "guest",
      "questions_accessible": 10,
      "can_start_exam": true,
      "daily_attempts_remaining": 2
    }
  }
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "exam_title": "Grade 12 Mathematics Final Exam",
    "category_id": 1,
    "total_time": 120,
    "exam_type": "final",
    "is_active": true,
    "questions_count": 50,
    "difficulty_level": "medium",
    "passing_score": 60,
    "average_score": 75.5,
    "completion_rate": 92.3,
    "category": {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "description": "Mathematics exam for Grade 12 students"
    },
    "access_info": {
      "user_tier": "premium",
      "questions_accessible": 50,
      "can_start_exam": true,
      "daily_attempts_remaining": "unlimited"
    }
  }
}
```

### 3.3 Get Exam Questions
```http
GET /api/exams/public/{id}/questions
```

**Access Control:**
- ⚠️ **Guest**: Limited to first 5-10 questions (admin configurable)
- ⚠️ **Free User**: Limited to first 10-20 questions (admin configurable)
- ✅ **Premium User**: Full access to all questions

**Query Parameters:**
- `limit` (optional): Override default limit (subject to tier limits)

**Guest User Response (200):**
```json
{
  "success": true,
  "data": {
    "exam": {
      "id": 1,
      "exam_title": "Grade 12 Mathematics Final Exam",
      "total_time": 120,
      "total_questions": 50
    },
    "questions": [
      {
        "id": 1,
        "question_text": "What is the derivative of x²?",
        "question_type": "multiple_choice",
        "points": 2,
        "options": [
          {
            "id": 1,
            "option_text": "2x",
            "is_correct": true
          },
          {
            "id": 2,
            "option_text": "x",
            "is_correct": false
          }
        ]
      }
    ],
    "access_info": {
      "user_tier": "guest",
      "questions_shown": 5,
      "questions_total": 50,
      "upgrade_required_for_full_access": true
    }
  }
}
```

**Free User Response (200):**
```json
{
  "success": true,
  "data": {
    "exam": {
      "id": 1,
      "exam_title": "Grade 12 Mathematics Final Exam",
      "total_time": 120,
      "total_questions": 50
    },
    "questions": [
      {
        "id": 1,
        "question_text": "What is the derivative of x²?",
        "question_type": "multiple_choice",
        "points": 2,
        "options": [
          {
            "id": 1,
            "option_text": "2x",
            "is_correct": true
          },
          {
            "id": 2,
            "option_text": "x",
            "is_correct": false
          }
        ]
      }
    ],
    "access_info": {
      "user_tier": "free",
      "questions_shown": 15,
      "questions_total": 50,
      "upgrade_required_for_full_access": true
    }
  }
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "data": {
    "exam": {
      "id": 1,
      "exam_title": "Grade 12 Mathematics Final Exam",
      "total_time": 120,
      "total_questions": 50
    },
    "questions": [
      {
        "id": 1,
        "question_text": "What is the derivative of x²?",
        "question_type": "multiple_choice",
        "points": 2,
        "options": [
          {
            "id": 1,
            "option_text": "2x",
            "is_correct": true
          },
          {
            "id": 2,
            "option_text": "x",
            "is_correct": false
          }
        ]
      }
    ],
    "access_info": {
      "user_tier": "premium",
      "questions_shown": 50,
      "questions_total": 50,
      "upgrade_required_for_full_access": false
    }
  }
}
```

### 3.4 Start Exam Attempt
```http
POST /api/exams/public/{id}/start
Authorization: Bearer {token}
```

**Access Control:**
- ⚠️ **Guest**: Limited attempts per day (admin configurable)
- ⚠️ **Free User**: Limited attempts per day (admin configurable)
- ✅ **Premium User**: Unlimited attempts

**Request Body:**
```json
{
  "password": "exam123" // Optional if exam has password
}
```

**Guest User Response (201):**
```json
{
  "success": true,
  "message": "Exam attempt started",
  "data": {
    "attempt_id": 123,
    "exam_id": 1,
    "start_time": "2024-01-01T10:00:00.000000Z",
    "end_time": "2024-01-01T12:00:00.000000Z",
    "questions_accessible": 5,
    "remaining_attempts": 2,
    "access_info": {
      "user_tier": "guest",
      "daily_limit": 3,
      "questions_limit": 5,
      "upgrade_required": false
    }
  }
}
```

**Free User Response (201):**
```json
{
  "success": true,
  "message": "Exam attempt started",
  "data": {
    "attempt_id": 123,
    "exam_id": 1,
    "start_time": "2024-01-01T10:00:00.000000Z",
    "end_time": "2024-01-01T12:00:00.000000Z",
    "questions_accessible": 15,
    "remaining_attempts": 4,
    "access_info": {
      "user_tier": "free",
      "daily_limit": 5,
      "questions_limit": 15,
      "upgrade_required": false
    }
  }
}
```

**Premium User Response (201):**
```json
{
  "success": true,
  "message": "Exam attempt started",
  "data": {
    "attempt_id": 123,
    "exam_id": 1,
    "start_time": "2024-01-01T10:00:00.000000Z",
    "end_time": "2024-01-01T12:00:00.000000Z",
    "questions_accessible": 50,
    "remaining_attempts": "unlimited",
    "access_info": {
      "user_tier": "premium",
      "daily_limit": "unlimited",
      "questions_limit": "unlimited",
      "upgrade_required": false
    }
  }
}
```

**Error Response (429) - Daily Limit Exceeded:**
```json
{
  "success": false,
  "message": "Daily exam attempt limit exceeded",
  "data": {
    "user_tier": "guest",
    "daily_limit": 3,
    "attempts_today": 3,
    "reset_time": "2024-01-02T00:00:00.000000Z",
    "upgrade_required": true
  }
}
```

### 3.5 Submit Exam Attempt
```http
POST /api/exams/public/attempt/{attempt_id}/submit
Authorization: Bearer {token}
```

**Access Control:**
- ✅ **Guest**: Can submit limited questions
- ✅ **Free User**: Can submit limited questions
- ✅ **Premium User**: Can submit all questions

**Request Body:**
```json
{
  "answers": [
    {
      "question_id": 1,
      "selected_option_id": 1,
      "answer_text": null
    },
    {
      "question_id": 2,
      "selected_option_id": null,
      "answer_text": "This is my essay answer"
    }
  ]
}
```

**Guest User Response (200):**
```json
{
  "success": true,
  "message": "Exam submitted successfully",
  "data": {
    "attempt_id": 123,
    "score": 85,
    "total_points": 10,
    "correct_answers": 4,
    "wrong_answers": 1,
    "unanswered_questions": 45,
    "time_taken": 7200,
    "completed_at": "2024-01-01T12:00:00.000000Z",
    "access_info": {
      "user_tier": "guest",
      "questions_answered": 5,
      "questions_total": 50,
      "score_percentage": 85.0,
      "upgrade_required_for_full_access": true
    }
  }
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "message": "Exam submitted successfully",
  "data": {
    "attempt_id": 123,
    "score": 85,
    "total_points": 100,
    "correct_answers": 42,
    "wrong_answers": 8,
    "unanswered_questions": 0,
    "time_taken": 7200,
    "completed_at": "2024-01-01T12:00:00.000000Z",
    "access_info": {
      "user_tier": "premium",
      "questions_answered": 50,
      "questions_total": 50,
      "score_percentage": 85.0,
      "upgrade_required_for_full_access": false
    }
  }
}
```

---

## 4. STUDENT EXAM ATTEMPTS APIS

### 4.1 Get My Exam Attempts
```http
GET /api/student/exam-attempts
Authorization: Bearer {token}
```

**Query Parameters:**
- `exam_id` (optional): Filter by exam
- `status` (optional): Filter by status (completed, in_progress)
- `limit` (optional): Number of results

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 123,
      "exam_id": 1,
      "student_id": 1,
      "score": 85,
      "total_points": 100,
      "start_time": "2024-01-01T10:00:00.000000Z",
      "end_time": "2024-01-01T12:00:00.000000Z",
      "status": "completed",
      "exam": {
        "id": 1,
        "exam_title": "Grade 12 Mathematics Final Exam"
      }
    }
  ]
}
```

### 4.2 Get My Answers
```http
GET /api/student/answers
Authorization: Bearer {token}
```

**Query Parameters:**
- `attempt_id` (optional): Filter by attempt

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "attempt_id": 123,
      "question_id": 1,
      "selected_option_id": 1,
      "answer_text": null,
      "is_correct": true,
      "points_earned": 2,
      "question": {
        "id": 1,
        "question_text": "What is the derivative of x²?",
        "question_type": "multiple_choice"
      }
    }
  ]
}
```

---

## 5. STUDENT DASHBOARD APIS

### 5.1 Get Student Dashboard
```http
GET /api/student/dashboard
Authorization: Bearer {token}
```

**Access Control:**
- ❌ **Guest**: Not available (requires authentication)
- ⚠️ **Free User**: Limited dashboard data
- ✅ **Premium User**: Full dashboard analytics

**Free User Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "is_premium": false
    },
    "stats": {
      "total_exams_taken": 15,
      "average_score": 78.5,
      "best_score": 95,
      "exams_this_week": 3,
      "daily_attempts_remaining": 2
    },
    "recent_attempts": [
      {
        "id": 123,
        "exam_title": "Grade 12 Mathematics Final Exam",
        "score": 85,
        "completed_at": "2024-01-01T12:00:00.000000Z"
      }
    ],
    "access_info": {
      "user_tier": "free",
      "daily_exam_limit": 5,
      "questions_per_exam_limit": 15,
      "upgrade_required_for_advanced_analytics": true
    }
  }
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "is_premium": true,
      "premium_expires_at": "2024-12-31T23:59:59.000000Z"
    },
    "stats": {
      "total_exams_taken": 15,
      "average_score": 78.5,
      "best_score": 95,
      "total_study_time": 3600,
      "exams_this_week": 3,
      "strengths": ["Mathematics", "Physics"],
      "weaknesses": ["Chemistry"],
      "improvement_rate": 12.5
    },
    "recent_attempts": [
      {
        "id": 123,
        "exam_title": "Grade 12 Mathematics Final Exam",
        "score": 85,
        "completed_at": "2024-01-01T12:00:00.000000Z",
        "detailed_feedback": "Strong performance in calculus"
      }
    ],
    "upcoming_exams": [
      {
        "id": 2,
        "exam_title": "Grade 12 Physics Final Exam",
        "scheduled_date": "2024-01-15T09:00:00.000000Z"
      }
    ],
    "access_info": {
      "user_tier": "premium",
      "daily_exam_limit": "unlimited",
      "questions_per_exam_limit": "unlimited",
      "upgrade_required_for_advanced_analytics": false
    }
  }
}
```

---

## 6. LEADERBOARD APIS

### 6.1 Get Leaderboard
```http
GET /api/leaderboard
```

**Access Control:**
- ✅ **Guest**: Can view top 10 only
- ✅ **Free User**: Can view top 20 only
- ✅ **Premium User**: Full leaderboard access

**Query Parameters:**
- `type` (optional): weekly, monthly, yearly, all-time
- `limit` (optional): Number of results (subject to tier limits)

**Guest User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "rank": 1,
      "student_id": 1,
      "student_name": "John Doe",
      "score": 95,
      "time_taken": 3600,
      "exam_title": "Grade 12 Mathematics Final Exam"
    }
  ],
  "access_info": {
    "user_tier": "guest",
    "max_rank_shown": 10,
    "total_participants": 150,
    "upgrade_required_for_full_leaderboard": true
  }
}
```

**Premium User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "rank": 1,
      "student_id": 1,
      "student_name": "John Doe",
      "score": 95,
      "time_taken": 3600,
      "exam_title": "Grade 12 Mathematics Final Exam",
      "detailed_stats": {
        "total_exams": 25,
        "average_score": 88.5,
        "study_streak": 7
      }
    }
  ],
  "access_info": {
    "user_tier": "premium",
    "max_rank_shown": "unlimited",
    "total_participants": 150,
    "upgrade_required_for_full_leaderboard": false
  }
}
```

---

## 7. MOBILE SYNC APIS

### 7.1 Sync Exams (Delta Sync)
```http
POST /api/exams/sync
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "last_sync": "2024-01-01T00:00:00.000000Z",
  "exam_ids": [1, 2, 3] // Already synced exam IDs
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "updated": [
      {
        "id": 4,
        "exam_title": "New Exam",
        "updated_at": "2024-01-02T00:00:00.000000Z"
      }
    ],
    "deleted": [5, 6],
    "last_sync": "2024-01-02T12:00:00.000000Z"
  }
}
```

---

## 8. ERROR RESPONSES

### Standard Error Format
```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field": ["Error message for field"]
  }
}
```

### Common HTTP Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `429` - Too Many Requests
- `500` - Internal Server Error

---

## 9. GRADE 12 SPECIFIC IMPLEMENTATION

### 9.1 Recommended Category Structure
For Grade 12 exams, create these categories:

```json
[
  {
    "name": "Grade 12 Mathematics",
    "slug": "grade-12-mathematics"
  },
  {
    "name": "Grade 12 Physics",
    "slug": "grade-12-physics"
  },
  {
    "name": "Grade 12 Chemistry",
    "slug": "grade-12-chemistry"
  },
  {
    "name": "Grade 12 Biology",
    "slug": "grade-12-biology"
  },
  {
    "name": "Grade 12 English",
    "slug": "grade-12-english"
  }
]
```

### 9.2 Exam Types for Grade 12
```json
{
  "exam_types": [
    "monthly_test",
    "midterm_exam",
    "final_exam",
    "practice_quiz",
    "mock_exam"
  ]
}
```

### 9.3 Question Types Supported
```json
{
  "question_types": [
    "multiple_choice",
    "true_false",
    "short_answer",
    "essay",
    "matching",
    "fill_blank"
  ]
}
```

---

## 10. AUTHENTICATION FLOW

### 10.1 Complete Login Flow
```mermaid
sequenceDiagram
    participant App as Mobile App
    participant API as Backend API
    participant DB as Database

    App->>API: POST /api/login
    API->>DB: Validate credentials
    DB-->>API: User data
    API-->>App: Token + User data
    App->>API: GET /api/profile (with token)
    API-->>App: User profile
```

### 10.2 Token Management
- **Token Type**: Laravel Sanctum API Token
- **Header Format**: `Authorization: Bearer {token}`
- **Token Expiry**: Configurable (default: 1 year)
- **Refresh**: Login again to get new token

---

## 11. RATE LIMITS & QUOTAS

### 11.1 User-Based Limits (Admin Configurable)
```json
{
  "guest_user": {
    "daily_exam_attempts": 3,
    "questions_per_exam": 5,
    "leaderboard_access": "top_10_only",
    "dashboard_analytics": "basic_only",
    "exam_details": "limited_info"
  },
  "free_user": {
    "daily_exam_attempts": 5,
    "questions_per_exam": 15,
    "leaderboard_access": "top_20_only",
    "dashboard_analytics": "standard",
    "exam_details": "limited_info"
  },
  "premium_user": {
    "daily_exam_attempts": "unlimited",
    "questions_per_exam": "unlimited",
    "leaderboard_access": "full",
    "dashboard_analytics": "advanced",
    "exam_details": "full_info"
  }
}
```

### 11.2 Admin Configuration Settings
These settings can be configured by admin in the system settings:

```php
// System Settings Keys
'guest_question_limit' => 5,           // Default: 5 questions per exam
'guest_exam_limit_per_day' => 3,        // Default: 3 exams per day
'non_premium_question_limit' => 15,     // Default: 15 questions per exam
'non_premium_exam_limit_per_day' => 5,  // Default: 5 exams per day
'guest_leaderboard_limit' => 10,        // Default: Top 10 positions
'free_leaderboard_limit' => 20,         // Default: Top 20 positions
'enable_guest_access' => true,          // Allow guest users
'require_auth_for_dashboard' => true    // Require login for dashboard
```

### 11.3 API Rate Limits
- **Authentication**: 5 requests/minute
- **Exam Start**: 10 requests/minute
- **Question Access**: 30 requests/minute
- **Dashboard**: 60 requests/minute
- **Leaderboard**: 60 requests/minute

### 11.4 Access Control Summary
| Feature | Guest | Free | Premium |
|---------|-------|------|---------|
| View Exam List | ✅ Limited | ✅ Limited | ✅ Full |
| View Exam Details | ✅ Basic | ✅ Basic | ✅ Full |
| Access Questions | ⚠️ 5-10 | ⚠️ 10-20 | ✅ All |
| Start Exam | ⚠️ 3/day | ⚠️ 5/day | ✅ Unlimited |
| Submit Answers | ✅ Limited | ✅ Limited | ✅ Full |
| View Dashboard | ❌ No | ⚠️ Basic | ✅ Advanced |
| View Leaderboard | ⚠️ Top 10 | ⚠️ Top 20 | ✅ Full |
| Mobile Sync | ❌ No | ✅ Basic | ✅ Full |

### 11.5 Upgrade Prompts
All API responses include upgrade information for free/guest users:

```json
{
  "upgrade_info": {
    "current_tier": "guest",
    "upgrade_benefits": [
      "Unlimited exam attempts",
      "Access to all questions",
      "Advanced analytics",
      "Full leaderboard access"
    ],
    "upgrade_url": "/api/subscription/plans",
    "upgrade_required": true
  }
}
```

---

## 12. TESTING EXAMPLES

### 12.1 Complete Exam Flow
```bash
# 1. Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"student@example.com","password":"password123"}'

# 2. Get Grade 12 exams
curl -X GET "http://localhost:8000/api/exams/public?category_id=1" \
  -H "Authorization: Bearer {token}"

# 3. Start exam
curl -X POST http://localhost:8000/api/exams/public/1/start \
  -H "Authorization: Bearer {token}"

# 4. Get questions
curl -X GET http://localhost:8000/api/exams/public/1/questions \
  -H "Authorization: Bearer {token}"

# 5. Submit exam
curl -X POST http://localhost:8000/api/exams/public/attempt/123/submit \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"answers":[{"question_id":1,"selected_option_id":1}]}'
```

---

## 13. FRONTEND INTEGRATION GUIDE

### 13.1 JavaScript/React Example
```javascript
// API Service Class
class Grade12ExamAPI {
  constructor(baseURL) {
    this.baseURL = baseURL;
    this.token = localStorage.getItem('token');
  }

  async login(email, password) {
    const response = await fetch(`${this.baseURL}/login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password })
    });
    const data = await response.json();
    if (data.success) {
      this.token = data.data.token;
      localStorage.setItem('token', this.token);
    }
    return data;
  }

  async getExams(categoryId = null) {
    const url = categoryId 
      ? `${this.baseURL}/exams/public?category_id=${categoryId}`
      : `${this.baseURL}/exams/public`;
    
    const response = await fetch(url, {
      headers: { 'Authorization': `Bearer ${this.token}` }
    });
    return response.json();
  }

  async startExam(examId) {
    const response = await fetch(`${this.baseURL}/exams/public/${examId}/start`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${this.token}` }
    });
    return response.json();
  }

  async submitExam(attemptId, answers) {
    const response = await fetch(`${this.baseURL}/exams/public/attempt/${attemptId}/submit`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${this.token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ answers })
    });
    return response.json();
  }
}

// Usage
const api = new Grade12ExamAPI('http://localhost:8000/api');

// Login
const loginResult = await api.login('student@example.com', 'password123');

// Get Grade 12 Math exams
const exams = await api.getExams(1); // Category ID for Grade 12 Math

// Start exam
const attempt = await api.startExam(1);

// Submit exam
const result = await api.submitExam(attempt.data.attempt_id, [
  { question_id: 1, selected_option_id: 1 }
]);
```

### 13.2 React Hook Example
```javascript
import { useState, useEffect } from 'react';

export function useGrade12Exams() {
  const [exams, setExams] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchExams = async (categoryId) => {
    setLoading(true);
    try {
      const token = localStorage.getItem('token');
      const response = await fetch(
        `http://localhost:8000/api/exams/public${categoryId ? `?category_id=${categoryId}` : ''}`,
        { headers: { 'Authorization': `Bearer ${token}` } }
      );
      const data = await response.json();
      if (data.success) {
        setExams(data.data);
      }
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return { exams, loading, error, fetchExams };
}
```

---

## 14. SECURITY CONSIDERATIONS

### 14.1 Token Security
- Store tokens securely (localStorage for web, Keychain/SharedPreferences for mobile)
- Implement token refresh mechanism
- Handle token expiration gracefully
- Use HTTPS in production

### 14.2 Input Validation
- All inputs are validated on the backend
- Implement client-side validation for better UX
- Sanitize user inputs before sending

### 14.3 Rate Limiting
- Implement exponential backoff for rate-limited requests
- Show user-friendly error messages
- Track remaining requests if possible

---

## 15. CONCLUSION

This API documentation provides all necessary endpoints for building a comprehensive Grade 12 exam application with:

- ✅ **Complete Authentication System**
- ✅ **Exam Management** (CRUD operations)
- ✅ **Question Handling** (Multiple question types)
- ✅ **Attempt Tracking** (Start, submit, results)
- ✅ **Student Dashboard** (Stats, progress)
- ✅ **Leaderboard System**
- ✅ **Mobile Optimization** (Delta sync)
- ✅ **Rate Limiting & Security**

The API is production-ready and includes proper error handling, authentication, and all features needed for a modern exam application.
