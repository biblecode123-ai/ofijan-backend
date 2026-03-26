# Leaderboard API Documentation

This document provides detailed API documentation for the Leaderboard endpoints.

## Base URL
```
https://ofijan.barakaagroplc.com/api
```

## Authentication
All endpoints require Bearer token authentication.
- Header: `Authorization: Bearer {token}`
- Role: Some endpoints require admin role

---

## Endpoints

### 1. Generate Period Leaderboard
Generate or update leaderboard for a specific period by aggregating exam attempts.

**Endpoint:** `POST /leaderboards/generate-period`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| leaderboard_type | string | Yes | daily, weekly, monthly, yearly, or lifetime |
| period_date | date | No | Reference date (defaults to current date) |

**Example Request:**
```json
POST /leaderboards/generate-period
{
    "leaderboard_type": "weekly",
    "period_date": "2024-01-15"
}
```

**Response:**
```json
{
    "message": "Leaderboard generated successfully",
    "leaderboard_type": "weekly",
    "period_start": "2024-01-08",
    "period_end": "2024-01-14",
    "total_participants": 25
}
```

---

### 2. Get User Statistics
Get detailed statistics for a specific user in a leaderboard type.

**Endpoint:** `GET /leaderboards/user/{userId}/statistics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |
| leaderboard_type | string | No | daily, weekly, monthly, yearly, lifetime (default: lifetime) |

**Example Request:**
```
GET /leaderboards/user/5/statistics?leaderboard_type=weekly
```

**Response:**
```json
{
    "user_id": 5,
    "leaderboard_type": "weekly",
    "rank": 3,
    "total_score": 450,
    "statistics": {
        "participation_count": 12,
        "total_correct_answers": 85,
        "total_wrong_answers": 23,
        "total_skipped_answers": 7,
        "total_questions_answered": 115,
        "average_score": 37.5,
        "average_correct_answers": 7.08,
        "average_time_taken": 245,
        "accuracy_rate": 73.91,
        "best_score": 50,
        "worst_score": 25
    },
    "period": {
        "start": "2024-01-08",
        "end": "2024-01-14"
    }
}
```

**Response Fields:**
| Field | Description |
|-------|-------------|
| rank | User's position in leaderboard (1 = top) |
| total_score | Sum of all scores in the period |
| participation_count | Number of quizzes/tests user participated in |
| total_correct_answers | Total correct answers |
| total_wrong_answers | Total wrong answers |
| total_skipped_answers | Total skipped answers |
| total_questions_answered | Total questions attempted |
| average_score | Mean score per quiz |
| average_correct_answers | Mean correct per quiz |
| average_time_taken | Mean time in seconds |
| accuracy_rate | Percentage (0-100) |
| best_score | Highest score |
| worst_score | Lowest score |

---

### 3. Get All Leaderboards Summary
Get aggregated statistics for all leaderboard types at once.

**Endpoint:** `GET /leaderboards/summary`

**Example Request:**
```
GET /leaderboards/summary
```

**Response:**
```json
{
    "summaries": {
        "daily": {
            "period_start": "2024-01-14",
            "period_end": "2024-01-14",
            "total_quizzes_participated": 45,
            "total_participants": 18,
            "total_correct_answers": 320,
            "total_wrong_answers": 95,
            "total_questions_answered": 415,
            "accuracy_rate": 77.11
        },
        "weekly": {
            "period_start": "2024-01-08",
            "period_end": "2024-01-14",
            "total_quizzes_participated": 280,
            "total_participants": 25,
            "total_correct_answers": 2100,
            "total_wrong_answers": 650,
            "total_questions_answered": 2750,
            "accuracy_rate": 76.36
        },
        "monthly": {
            "period_start": "2024-01-01",
            "period_end": "2024-01-31",
            "total_quizzes_participated": 1200,
            "total_participants": 42,
            "total_correct_answers": 8500,
            "total_wrong_answers": 2800,
            "total_questions_answered": 11300,
            "accuracy_rate": 75.22
        },
        "yearly": {
            "period_start": "2024-01-01",
            "period_end": "2024-12-31",
            "total_quizzes_participated": 15000,
            "total_participants": 85,
            "total_correct_answers": 105000,
            "total_wrong_answers": 35000,
            "total_questions_answered": 140000,
            "accuracy_rate": 75.0
        },
        "lifetime": {
            "period_start": null,
            "period_end": null,
            "total_quizzes_participated": 25000,
            "total_participants": 120,
            "total_correct_answers": 175000,
            "total_wrong_answers": 58000,
            "total_questions_answered": 233000,
            "accuracy_rate": 75.11
        }
    }
}
```

---

### 4. Get Ranked Leaderboard
Get paginated leaderboard with tie handling.

**Endpoint:** `GET /leaderboards/ranked`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| leaderboard_type | string | Yes | daily, weekly, monthly, yearly, lifetime, exam_specific |
| exam_id | integer | No | Required if leaderboard_type is exam_specific |
| page | integer | No | Page number (default: 1) |
| per_page | integer | No | Results per page (default: 20, max: 100) |
| include_user_rank | boolean | No | Include user's rank in response |
| user_id | integer | No | User ID for rank inclusion |

**Example Request:**
```
GET /leaderboards/ranked?leaderboard_type=weekly&page=1&per_page=20
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 15,
            "student_id": 5,
            "score": 450,
            "rank": 1,
            "time_taken": 1200,
            "leaderboard_type": "weekly",
            "accuracy_rate": 85.5,
            "correct_answers": 45,
            "wrong_answers": 5,
            "total_questions": 50,
            "participation_count": 10,
            "average_score": 45,
            "student": {
                "id": 5,
                "name": "John Doe",
                "email": "john@example.com"
            }
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 20,
        "total": 25,
        "total_pages": 2,
        "leaderboard_type": "weekly",
        "exam_id": null
    },
    "user_rank": {
        "rank": 3,
        "score": 380
    }
}
```

---

### 5. Get Daily Leaderboard
Get daily leaderboard entries.

**Endpoint:** `GET /leaderboards/period/daily`

**Response:** Array of leaderboard entries sorted by score descending

---

### 6. Get Weekly Leaderboard
Get weekly leaderboard entries.

**Endpoint:** `GET /leaderboards/period/weekly`

**Response:** Array of leaderboard entries sorted by score descending

---

### 7. Get Monthly Leaderboard
Get monthly leaderboard entries.

**Endpoint:** `GET /leaderboards/period/monthly`

**Response:** Array of leaderboard entries sorted by score descending

---

### 8. Get All-Time Leaderboard
Get all-time (lifetime) leaderboard entries.

**Endpoint:** `GET /leaderboards/period/all-time`

**Response:** Array of leaderboard entries sorted by score descending

---

### 9. Get Exam Leaderboard
Get leaderboard for a specific exam.

**Endpoint:** `GET /leaderboards/exam/{examId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | Exam ID |

---

### 10. Get User Positions
Get user's positions across all leaderboard types.

**Endpoint:** `GET /leaderboards/user/{userId}/positions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| userId | integer | Yes | User ID |

---

## Leaderboard Entry Fields

| Field | Type | Description |
|-------|------|-------------|
| id | integer | Leaderboard entry ID |
| student_id | integer | User ID |
| exam_id | integer | Exam ID (nullable) |
| quiz_id | integer | Quiz ID (nullable) |
| score | decimal | Total/aggregate score |
| rank | integer | Position in leaderboard |
| time_taken | integer | Time in seconds |
| leaderboard_type | string | daily, weekly, monthly, yearly, lifetime |
| accuracy_rate | decimal | Percentage of correct answers |
| correct_answers | integer | Total correct answers |
| wrong_answers | integer | Total wrong answers |
| skipped_answers | integer | Total skipped answers |
| total_questions | integer | Total questions |
| participation_count | integer | Number of quizzes participated |
| average_score | decimal | Average score per quiz |
| period_start | date | Period start date |
| period_end | date | Period end date |

---

## Workflow Summary

1. **Admin creates Daily Quiz** → Users participate → Scores recorded in ExamAttempt

2. **Generate Leaderboard** (Admin calls `/leaderboards/generate-period`):
   - System aggregates all exam attempts for the period
   - Calculates totals: score, correct/wrong/skipped answers
   - Calculates averages: score, correct answers, time taken
   - Calculates accuracy rate
   - Creates/updates leaderboard entries with ranks

3. **View Leaderboards**:
   - Daily: Today's quiz scores
   - Weekly: Sum of daily scores for current week
   - Monthly: Sum of weekly scores for current month
   - Yearly: Sum of monthly scores for current year
   - Lifetime: All-time aggregate scores

4. **User Statistics**: Detailed breakdown per user showing participation, accuracy, and performance trends
