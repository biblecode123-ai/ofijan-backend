# API Updates Summary - Frontend Developer Guide

## Overview
This document summarizes all API updates made to the Ofijan Backend system for frontend integration.

---

## Table of Contents
1. [Admin Analytics APIs](#admin-analytics-apis)
2. [Student Performance APIs](#student-performance-apis)
3. [Data Fixes](#data-fixes)
4. [Subscription Plans](#subscription-plans)
5. [Exam Categories](#exam-categories)

---

## Admin Analytics APIs

All analytics endpoints require **admin** role.

| Endpoint | Description |
|----------|-------------|
| `GET /api/admin/analytics/dashboard` | Dashboard overview |
| `GET /api/admin/analytics/exams` | Exam & category analytics |
| `GET /api/admin/analytics/questions` | Question performance |
| `GET /api/admin/analytics/topics` | Topic analytics |
| `GET /api/admin/analytics/content` | Content stats |
| `GET /api/admin/analytics/users` | User/subscription stats |
| `GET /api/admin/analytics/revenue` | Revenue analytics |

### Sample Response: Dashboard
```json
{
  "success": true,
  "data": {
    "overview": {
      "total_exams": 9,
      "total_questions": 500,
      "total_attempts": 1250,
      "total_students": 100,
      "total_categories": 9
    }
  }
}
```

---

## Student Performance APIs

All student performance endpoints require authentication (student, teacher, or admin role).

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/performance/me` | GET | Get current student's performance |
| `/api/performance/student/{studentId}` | GET | Admin/teacher view student performance |
| `/api/performance/challenge` | GET | Get challenge questions |
| `/api/performance/topics/search` | GET | Search topic performance |
| `/api/performance/question-types` | GET | Question type analysis |

### 1. Get My Performance
```
GET /api/performance/me
```

Response:
```json
{
  "success": true,
  "data": {
    "overall_performance": {
      "total_questions_attempted": 150,
      "correct_answers": 100,
      "wrong_answers": 50,
      "accuracy_percentage": 66.7
    },
    "topic_analysis": [
      {
        "topic_id": 1,
        "topic_name": "Algebra Basics",
        "total_attempted": 50,
        "correct_answers": 40,
        "wrong_answers": 10,
        "accuracy_percentage": 80.0,
        "classification": "strong"
      }
    ],
    "weak_topics": [...],
    "strong_topics": [...],
    "question_type_analysis": {...},
    "recommendations": [...],
    "challenge_questions": [...]
  }
}
```

### 2. Get Challenge Questions
```
GET /api/performance/challenge?mode=weak_topics
```

Query Parameters:
- `mode`: `global` | `weak_topics` | `mixed` (default: `weak_topics`)

Response:
```json
{
  "success": true,
  "data": {
    "mode": "weak_topics",
    "challenge_questions": [
      {
        "question_id": 5,
        "question_text": "What is the derivative of...",
        "topic": "Calculus",
        "topic_id": 2,
        "question_type": "multiple_choice",
        "total_attempts": 50,
        "wrong_answers": 40,
        "failure_rate": 80.0
      }
    ],
    "total_questions": 10
  }
}
```

### 3. Search Topic Performance
```
GET /api/performance/topics/search?q=algebra
```

Response:
```json
{
  "success": true,
  "data": {
    "search_term": "algebra",
    "results": [
      {
        "topic_id": 1,
        "topic_name": "Algebra Basics",
        "total_attempted": 50,
        "accuracy_percentage": 80.0,
        "recommendation": "strong",
        "feedback": "You are doing well!"
      }
    ]
  }
}
```

---

## Data Fixes

### Migrations Added

1. **2026_04_16_000001_fix_exams_without_category.php**
   - Fixes exams without `category_id`
   - Assigns them to "quiz" category

2. **2026_04_16_000002_fix_questions_without_exam.php**
   - Fixes questions without `exam_id`
   - Assigns them to first active exam

---

## Subscription Plans

### Available Plans

| Plan | Price | Duration | Features |
|------|-------|----------|----------|
| Free | ETB 0 | 1 year | Limited: 2 exams/day, 10 questions/exam, 3 topics |
| Premium | ETB 200 | 1 year | Unlimited access |

---

## Exam Categories

### Seeded Categories

```php
[
  ['name' => 'Grade 6 Exam', 'slug' => 'grade-6-exam'],
  ['name' => 'Grade 8 Exam', 'slug' => 'grade-8-exam'],
  ['name' => 'Grade 12 Exam', 'slug' => 'grade-12-exam'],
  ['name' => 'Coc Exam', 'slug' => 'coc-exam'],
  ['name' => 'Exit Exam', 'slug' => 'exit-exam'],
  ['name' => 'GAT Exam', 'slug' => 'gat-exam'],
  ['name' => 'Job Exam', 'slug' => 'job-exam'],
  ['name' => 'Quiz', 'slug' => 'quiz'],
  ['name' => 'Real Exam', 'slug' => 'real-exam']
]
```

---

## Error Responses

### Standard Error Format
```json
{
  "success": false,
  "message": "Error description"
}
```

### HTTP Status Codes
- `200` - Success
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `500` - Server Error

---

## Quick Reference

| Feature | Endpoint | Role Required |
|---------|----------|---------------|
| Admin Dashboard | GET `/api/admin/analytics/dashboard` | admin |
| Exam Analytics | GET `/api/admin/analytics/exams` | admin |
| Question Analytics | GET `/api/admin/analytics/questions` | admin |
| Topic Analytics | GET `/api/admin/analytics/topics` | admin |
| Revenue Analytics | GET `/api/admin/analytics/revenue` | admin |
| My Performance | GET `/api/performance/me` | student+ |
| Challenge Questions | GET `/api/performance/challenge` | student+ |
| Topic Search | GET `/api/performance/topics/search` | student+ |

---

## Frontend Integration Tips

1. **Caching**: Cache analytics data for 5-10 minutes
2. **Lazy Loading**: Load challenge questions on demand
3. **Error Handling**: Always check `success` field
4. **Loading States**: Show loading indicators during fetch
