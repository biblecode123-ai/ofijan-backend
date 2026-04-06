# Exam Categories & Mock Exam Categories API Documentation

## Overview
This documentation covers all APIs for managing exam categories and mock exam categories in the Grade 12 exam system, including CRUD operations, filtering, and analytics.

## Base URL
```
Development: http://localhost:8000/api
Production: https://ofijan-cms.vercel.app/api
```

---

## 1. EXAM CATEGORIES APIS

### 1.1 Get All Exam Categories
```http
GET /api/exam-categories
```

**Access Control:**
- ✅ **Guest**: Can view categories (read-only)
- ✅ **Free User**: Can view categories (read-only)
- ✅ **Premium User**: Can view categories (read-only)

**Query Parameters:**
- `sort` (optional): Sort by field (name, created_at, exams_count)
- `order` (optional): Sort order (asc, desc)
- `per_page` (optional): Items per page (default: 15)
- `page` (optional): Page number
- `search` (optional): Search term for category names

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "slug": "grade-12-mathematics",
      "description": "Mathematics exam category for Grade 12 students covering algebra, calculus, and statistics",
      "exams_count": 15,
      "total_questions": 750,
      "average_score": 78.5,
      "difficulty_level": "medium",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Grade 12 Physics",
      "slug": "grade-12-physics",
      "description": "Physics exam category covering mechanics, thermodynamics, and modern physics",
      "exams_count": 12,
      "total_questions": 600,
      "average_score": 75.2,
      "difficulty_level": "hard",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 3,
    "per_page": 15,
    "total": 35,
    "from": 1,
    "to": 15
  }
}
```

### 1.2 Get Exam Category by ID
```http
GET /api/exam-categories/{id}
```

**Access Control:**
- ✅ **Guest**: Basic category info
- ✅ **Free User**: Basic category info
- ✅ **Premium User**: Full category info with analytics

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics",
    "slug": "grade-12-mathematics",
    "description": "Mathematics exam category for Grade 12 students",
    "exams_count": 15,
    "total_questions": 750,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "access_info": {
      "user_tier": "guest",
      "analytics_available": false,
      "upgrade_required_for_analytics": true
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
    "name": "Grade 12 Mathematics",
    "slug": "grade-12-mathematics",
    "description": "Mathematics exam category for Grade 12 students covering algebra, calculus, and statistics",
    "exams_count": 15,
    "total_questions": 750,
    "average_score": 78.5,
    "pass_rate": 85.3,
    "difficulty_level": "medium",
    "average_completion_time": 7200,
    "topics_covered": [
      "Algebra",
      "Calculus",
      "Statistics",
      "Geometry",
      "Trigonometry"
    ],
    "recent_exams": [
      {
        "id": 101,
        "exam_title": "Grade 12 Math Final Exam - 2024",
        "created_at": "2024-01-15T00:00:00.000000Z"
      }
    ],
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z",
    "access_info": {
      "user_tier": "premium",
      "analytics_available": true,
      "upgrade_required_for_analytics": false
    }
  }
}
```

### 1.3 Get Exam Category by Slug
```http
GET /api/exam-categories/slug/{slug}
```

**Access Control:** Same as category by ID

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics",
    "slug": "grade-12-mathematics",
    "description": "Mathematics exam category for Grade 12 students",
    "exams_count": 15,
    "total_questions": 750
  }
}
```

### 1.4 Get Category Statistics
```http
GET /api/exam-categories/statistics
```

**Access Control:**
- ✅ **Guest**: Basic statistics (exam count, question count)
- ✅ **Free User**: Basic statistics (exam count, question count)
- ✅ **Premium User**: Full statistics (scores, pass rates, analytics)

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "slug": "grade-12-mathematics",
      "exams_count": 15,
      "total_questions": 750,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Grade 12 Physics",
      "slug": "grade-12-physics",
      "exams_count": 12,
      "total_questions": 600,
      "created_at": "2024-01-01T00:00:00.000000Z"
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
      "slug": "grade-12-mathematics",
      "exams_count": 15,
      "total_questions": 750,
      "average_score": 78.5,
      "pass_rate": 85.3,
      "difficulty_level": "medium",
      "average_completion_time": 7200,
      "student_participation": 1250,
      "success_rate_trend": "+5.2%",
      "difficulty_distribution": {
        "easy": 30,
        "medium": 50,
        "hard": 20
      },
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

### 1.5 Get Category Distribution
```http
GET /api/exam-categories/distribution
```

**Access Control:**
- ✅ **Guest**: Basic distribution data
- ✅ **Free User**: Basic distribution data
- ✅ **Premium User**: Detailed distribution with analytics

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_categories": 8,
    "total_exams": 95,
    "total_questions": 4750,
    "categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics",
        "exams_percentage": 15.8,
        "questions_percentage": 15.8,
        "average_score": 78.5
      },
      {
        "id": 2,
        "name": "Grade 12 Physics",
        "exams_percentage": 12.6,
        "questions_percentage": 12.6,
        "average_score": 75.2
      }
    ]
  }
}
```

### 1.6 Search Exam Categories
```http
GET /api/exam-categories/search
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Query Parameters:**
- `q` (required): Search query
- `limit` (optional): Max results (default: 10)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "slug": "grade-12-mathematics",
      "description": "Mathematics exam category for Grade 12 students",
      "relevance_score": 0.95
    }
  ]
}
```

### 1.7 Get Category by Name
```http
GET /api/exam-categories/name/{name}
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics",
    "slug": "grade-12-mathematics",
    "description": "Mathematics exam category for Grade 12 students",
    "exams_count": 15
  }
}
```

### 1.8 Get Category with Topics and Questions
```http
GET /api/exam-categories/topics-questions
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics",
      "slug": "grade-12-mathematics",
      "topics_count": 25,
      "questions_count": 750,
      "topics": [
        {
          "id": 101,
          "topic_name": "Algebra",
          "questions_count": 150
        },
        {
          "id": 102,
          "topic_name": "Calculus",
          "questions_count": 200
        }
      ]
    }
  ]
}
```

---

## 2. MOCK EXAM CATEGORIES APIS

### 2.1 Get All Mock Exam Categories
```http
GET /api/mock-exam-categories
```

**Access Control:**
- ✅ **Guest**: Can view mock categories (read-only)
- ✅ **Free User**: Can view mock categories (read-only)
- ✅ **Premium User**: Can view mock categories (read-only)

**Query Parameters:**
- `grade_level` (optional): Filter by grade (e.g., 12)
- `subject` (optional): Filter by subject
- `difficulty` (optional): Filter by difficulty (easy, medium, hard)
- `per_page` (optional): Items per page (default: 15)
- `page` (optional): Page number

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics Mock Exam",
      "slug": "grade-12-mathematics-mock",
      "description": "Comprehensive mock exam for Grade 12 Mathematics final preparation",
      "grade_level": 12,
      "subject": "Mathematics",
      "difficulty": "medium",
      "duration_minutes": 180,
      "total_questions": 100,
      "passing_score": 70,
      "mock_exams_count": 8,
      "average_completion_rate": 85.2,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Grade 12 Physics Mock Exam",
      "slug": "grade-12-physics-mock",
      "description": "Physics mock exam covering all Grade 12 physics topics",
      "grade_level": 12,
      "subject": "Physics",
      "difficulty": "hard",
      "duration_minutes": 150,
      "total_questions": 80,
      "passing_score": 65,
      "mock_exams_count": 6,
      "average_completion_rate": 78.5,
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 20,
    "from": 1,
    "to": 15
  }
}
```

### 2.2 Get Mock Exam Category by ID
```http
GET /api/mock-exam-categories/{id}
```

**Access Control:**
- ✅ **Guest**: Basic mock category info
- ✅ **Free User**: Basic mock category info
- ✅ **Premium User**: Full mock category info with analytics

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics Mock Exam",
    "slug": "grade-12-mathematics-mock",
    "description": "Comprehensive mock exam for Grade 12 Mathematics final preparation",
    "grade_level": 12,
    "subject": "Mathematics",
    "difficulty": "medium",
    "duration_minutes": 180,
    "total_questions": 100,
    "passing_score": 70,
    "mock_exams_count": 8,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "access_info": {
      "user_tier": "guest",
      "analytics_available": false,
      "upgrade_required_for_analytics": true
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
    "name": "Grade 12 Mathematics Mock Exam",
    "slug": "grade-12-mathematics-mock",
    "description": "Comprehensive mock exam for Grade 12 Mathematics final preparation",
    "grade_level": 12,
    "subject": "Mathematics",
    "difficulty": "medium",
    "duration_minutes": 180,
    "total_questions": 100,
    "passing_score": 70,
    "mock_exams_count": 8,
    "average_score": 76.8,
    "pass_rate": 82.3,
    "average_completion_time": 10800,
    "topics_covered": [
      "Algebra (30%)",
      "Calculus (35%)",
      "Statistics (20%)",
      "Geometry (15%)"
    ],
    "recent_mock_exams": [
      {
        "id": 201,
        "exam_title": "Grade 12 Math Mock - March 2024",
        "created_at": "2024-03-15T00:00:00.000000Z",
        "participants": 450,
        "average_score": 76.8
      }
    ],
    "performance_trends": {
      "last_6_months": {
        "average_score_trend": "+3.2%",
        "participation_trend": "+12.5%"
      }
    },
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z",
    "access_info": {
      "user_tier": "premium",
      "analytics_available": true,
      "upgrade_required_for_analytics": false
    }
  }
}
```

### 2.3 Get Mock Exam Category by Slug
```http
GET /api/mock-exam-categories/slug/{slug}
```

**Access Control:** Same as mock category by ID

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics Mock Exam",
    "slug": "grade-12-mathematics-mock",
    "description": "Comprehensive mock exam for Grade 12 Mathematics final preparation",
    "grade_level": 12,
    "subject": "Mathematics",
    "difficulty": "medium",
    "duration_minutes": 180,
    "total_questions": 100,
    "passing_score": 70,
    "mock_exams_count": 8
  }
}
```

### 2.4 Get Mock Exam Categories by Grade Level
```http
GET /api/mock-exam-categories/grade/{grade}
```

**Access Control:**
- ✅ **Guest**: Basic grade-level categories
- ✅ **Free User**: Basic grade-level categories
- ✅ **Premium User**: Full grade-level categories with analytics

**Query Parameters:**
- `subject` (optional): Filter by subject
- `difficulty` (optional): Filter by difficulty

**Response (200):**
```json
{
  "success": true,
  "data": {
    "grade_level": 12,
    "categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics Mock Exam",
        "slug": "grade-12-mathematics-mock",
        "subject": "Mathematics",
        "difficulty": "medium",
        "mock_exams_count": 8,
        "total_questions": 800
      },
      {
        "id": 2,
        "name": "Grade 12 Physics Mock Exam",
        "slug": "grade-12-physics-mock",
        "subject": "Physics",
        "difficulty": "hard",
        "mock_exams_count": 6,
        "total_questions": 480
      }
    ],
    "summary": {
      "total_categories": 8,
      "total_mock_exams": 45,
      "total_questions": 3600,
      "average_difficulty": "medium"
    }
  }
}
```

### 2.5 Get Mock Exam Categories by Subject
```http
GET /api/mock-exam-categories/subject/{subject}
```

**Access Control:** Same as grade-level categories

**Query Parameters:**
- `grade_level` (optional): Filter by grade
- `difficulty` (optional): Filter by difficulty

**Response (200):**
```json
{
  "success": true,
  "data": {
    "subject": "Mathematics",
    "categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics Mock Exam",
        "slug": "grade-12-mathematics-mock",
        "grade_level": 12,
        "difficulty": "medium",
        "mock_exams_count": 8
      },
      {
        "id": 3,
        "name": "Grade 11 Mathematics Mock Exam",
        "slug": "grade-11-mathematics-mock",
        "grade_level": 11,
        "difficulty": "easy",
        "mock_exams_count": 6
      }
    ],
    "summary": {
      "total_categories": 4,
      "total_mock_exams": 28,
      "grade_levels": [11, 12]
    }
  }
}
```

### 2.6 Get Mock Exam Category Statistics
```http
GET /api/mock-exam-categories/statistics
```

**Access Control:**
- ✅ **Guest**: Basic statistics
- ✅ **Free User**: Basic statistics
- ✅ **Premium User**: Full statistics with trends

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics Mock Exam",
      "slug": "grade-12-mathematics-mock",
      "grade_level": 12,
      "subject": "Mathematics",
      "mock_exams_count": 8,
      "total_questions": 800,
      "average_score": 76.8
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
      "name": "Grade 12 Mathematics Mock Exam",
      "slug": "grade-12-mathematics-mock",
      "grade_level": 12,
      "subject": "Mathematics",
      "mock_exams_count": 8,
      "total_questions": 800,
      "average_score": 76.8,
      "pass_rate": 82.3,
      "average_completion_time": 10800,
      "participation_rate": 85.2,
      "difficulty_rating": 7.5,
      "performance_trends": {
        "score_trend_3_months": "+2.1%",
        "participation_trend_3_months": "+8.7%",
        "completion_rate_trend_3_months": "+1.2%"
      },
      "student_demographics": {
        "grade_12_students": 1250,
        "grade_11_students": 320,
        "other_grades": 45
      }
    }
  ]
}
```

### 2.7 Get Mock Exam Category Performance Trends
```http
GET /api/mock-exam-categories/{id}/trends
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Query Parameters:**
- `period` (optional): Time period (7days, 30days, 90days, 1year)
- `metric` (optional): Metric type (score, participation, completion_rate)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "category": {
      "id": 1,
      "name": "Grade 12 Mathematics Mock Exam",
      "slug": "grade-12-mathematics-mock"
    },
    "trends": {
      "period": "30days",
      "score_trend": {
        "current_average": 76.8,
        "previous_average": 74.2,
        "change_percentage": "+3.5%",
        "trend_direction": "up"
      },
      "participation_trend": {
        "current_participants": 450,
        "previous_participants": 380,
        "change_percentage": "+18.4%",
        "trend_direction": "up"
      },
      "completion_rate_trend": {
        "current_rate": 85.2,
        "previous_rate": 83.1,
        "change_percentage": "+2.5%",
        "trend_direction": "up"
      }
    },
    "daily_data": [
      {
        "date": "2024-03-01",
        "average_score": 75.5,
        "participants": 42,
        "completion_rate": 84.2
      },
      {
        "date": "2024-03-02",
        "average_score": 77.2,
        "participants": 38,
        "completion_rate": 86.1
      }
    ]
  }
}
```

---

## 3. ADMIN APIS (Category Management)

### 3.1 Create Exam Category
```http
POST /api/exam-categories
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Request Body:**
```json
{
  "name": "Grade 12 Computer Science",
  "slug": "grade-12-computer-science",
  "description": "Computer Science exam category for Grade 12 students",
  "metadata": {
    "difficulty_level": "medium",
    "recommended_study_hours": 120,
    "prerequisites": ["Basic programming", "Mathematics"]
  }
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Exam category created successfully",
  "data": {
    "id": 9,
    "name": "Grade 12 Computer Science",
    "slug": "grade-12-computer-science",
    "description": "Computer Science exam category for Grade 12 students",
    "exams_count": 0,
    "total_questions": 0,
    "created_at": "2024-03-20T10:30:00.000000Z"
  }
}
```

### 3.2 Update Exam Category
```http
PUT /api/exam-categories/{id}
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Request Body:**
```json
{
  "name": "Grade 12 Computer Science (Updated)",
  "description": "Updated description for Computer Science exam category",
  "metadata": {
    "difficulty_level": "hard",
    "recommended_study_hours": 150
  }
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Exam category updated successfully",
  "data": {
    "id": 9,
    "name": "Grade 12 Computer Science (Updated)",
    "slug": "grade-12-computer-science",
    "description": "Updated description for Computer Science exam category",
    "exams_count": 0,
    "updated_at": "2024-03-20T11:00:00.000000Z"
  }
}
```

### 3.3 Delete Exam Category
```http
DELETE /api/exam-categories/{id}
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Response (200):**
```json
{
  "success": true,
  "message": "Exam category deleted successfully"
}
```

### 3.4 Create Mock Exam Category
```http
POST /api/mock-exam-categories
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Request Body:**
```json
{
  "name": "Grade 12 Chemistry Mock Exam",
  "slug": "grade-12-chemistry-mock",
  "description": "Comprehensive mock exam for Grade 12 Chemistry final preparation",
  "grade_level": 12,
  "subject": "Chemistry",
  "difficulty": "medium",
  "duration_minutes": 120,
  "total_questions": 75,
  "passing_score": 65,
  "metadata": {
    "lab_component": true,
    "calculator_allowed": true,
    "topics_weightage": {
      "Organic Chemistry": 35,
      "Inorganic Chemistry": 30,
      "Physical Chemistry": 35
    }
  }
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Mock exam category created successfully",
  "data": {
    "id": 10,
    "name": "Grade 12 Chemistry Mock Exam",
    "slug": "grade-12-chemistry-mock",
    "grade_level": 12,
    "subject": "Chemistry",
    "difficulty": "medium",
    "duration_minutes": 120,
    "total_questions": 75,
    "passing_score": 65,
    "mock_exams_count": 0,
    "created_at": "2024-03-20T10:45:00.000000Z"
  }
}
```

---

## 4. UTILITY APIS

### 4.1 Get Category Overview
```http
GET /api/exam-categories/overview
```

**Access Control:**
- ✅ **Guest**: Basic overview
- ✅ **Free User**: Basic overview
- ✅ **Premium User**: Detailed overview

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_categories": 8,
    "total_exams": 95,
    "total_questions": 4750,
    "categories_by_grade": {
      "grade_12": 6,
      "grade_11": 4,
      "grade_10": 3
    },
    "categories_by_subject": {
      "Mathematics": 2,
      "Physics": 2,
      "Chemistry": 2,
      "Biology": 1,
      "English": 1
    },
    "categories_by_difficulty": {
      "easy": 2,
      "medium": 4,
      "hard": 2
    },
    "most_popular": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics",
        "exams_count": 15,
        "participation_rate": 85.2
      }
    ],
    "recently_added": [
      {
        "id": 9,
        "name": "Grade 12 Computer Science",
        "created_at": "2024-03-20T10:30:00.000000Z"
      }
    ]
  }
}
```

### 4.2 Get Mock Exam Category Overview
```http
GET /api/mock-exam-categories/overview
```

**Access Control:** Same as exam categories overview

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_mock_categories": 20,
    "total_mock_exams": 156,
    "total_questions": 12480,
    "categories_by_grade": {
      "grade_12": 8,
      "grade_11": 7,
      "grade_10": 5
    },
    "categories_by_subject": {
      "Mathematics": 4,
      "Physics": 3,
      "Chemistry": 3,
      "Biology": 2,
      "English": 2,
      "Computer Science": 2
    },
    "categories_by_difficulty": {
      "easy": 6,
      "medium": 10,
      "hard": 4
    },
    "average_performance": {
      "overall_score": 74.5,
      "overall_pass_rate": 78.3,
      "overall_completion_rate": 82.1
    },
    "trending_categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics Mock Exam",
        "participation_trend": "+15.2%"
      }
    ]
  }
}
```

---

## 5. ERROR RESPONSES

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

### Category-Specific Errors
```json
{
  "success": false,
  "message": "Category not found",
  "error_code": "CATEGORY_NOT_FOUND",
  "data": {
    "category_id": 999,
    "suggested_categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics",
        "similarity": 0.85
      }
    ]
  }
}
```

---

## 6. FRONTEND INTEGRATION EXAMPLES

### 6.1 JavaScript Service Class
```javascript
class ExamCategoryAPI {
  constructor(baseURL, token = null) {
    this.baseURL = baseURL;
    this.token = token;
  }

  async getExamCategories(params = {}) {
    const queryString = new URLSearchParams(params).toString();
    const url = `${this.baseURL}/exam-categories${queryString ? `?${queryString}` : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getMockExamCategories(params = {}) {
    const queryString = new URLSearchParams(params).toString();
    const url = `${this.baseURL}/mock-exam-categories${queryString ? `?${queryString}` : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getCategoryById(id, includeAnalytics = false) {
    const url = `${this.baseURL}/exam-categories/${id}${includeAnalytics ? '?include_analytics=true' : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getMockCategoryById(id, includeAnalytics = false) {
    const url = `${this.baseURL}/mock-exam-categories/${id}${includeAnalytics ? '?include_analytics=true' : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getCategoriesByGrade(grade, subject = null) {
    const params = subject ? { subject } : {};
    const queryString = new URLSearchParams(params).toString();
    const url = `${this.baseURL}/mock-exam-categories/grade/${grade}${queryString ? `?${queryString}` : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }
}

// Usage
const api = new ExamCategoryAPI('http://localhost:8000/api', 'user_token');

// Get Grade 12 mock exam categories
const grade12MockCategories = await api.getMockExamCategories({ grade_level: 12 });

// Get category with analytics (premium users only)
const categoryWithAnalytics = await api.getCategoryById(1, true);
```

### 6.2 React Hook Example
```javascript
import { useState, useEffect } from 'react';

export function useExamCategories(filters = {}) {
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchCategories = async (filters) => {
    setLoading(true);
    try {
      const token = localStorage.getItem('token');
      const queryString = new URLSearchParams(filters).toString();
      const response = await fetch(
        `http://localhost:8000/api/exam-categories${queryString ? `?${queryString}` : ''}`,
        { headers: token ? { 'Authorization': `Bearer ${token}` } : {} }
      );
      const data = await response.json();
      if (data.success) {
        setCategories(data.data);
      }
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchCategories(filters);
  }, [JSON.stringify(filters)]);

  return { categories, loading, error, fetchCategories };
}

export function useMockExamCategories(filters = {}) {
  const [mockCategories, setMockCategories] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchMockCategories = async (filters) => {
    setLoading(true);
    try {
      const token = localStorage.getItem('token');
      const queryString = new URLSearchParams(filters).toString();
      const response = await fetch(
        `http://localhost:8000/api/mock-exam-categories${queryString ? `?${queryString}` : ''}`,
        { headers: token ? { 'Authorization': `Bearer ${token}` } : {} }
      );
      const data = await response.json();
      if (data.success) {
        setMockCategories(data.data);
      }
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchMockCategories(filters);
  }, [JSON.stringify(filters)]);

  return { mockCategories, loading, error, fetchMockCategories };
}
```

---

## 7. TESTING EXAMPLES

### 7.1 Test Exam Categories
```bash
# Get all exam categories
curl -X GET "http://localhost:8000/api/exam-categories"

# Get category by ID
curl -X GET "http://localhost:8000/api/exam-categories/1"

# Get category statistics
curl -X GET "http://localhost:8000/api/exam-categories/statistics"

# Search categories (authenticated)
curl -X GET "http://localhost:8000/api/exam-categories/search?q=mathematics" \
  -H "Authorization: Bearer {token}"
```

### 7.2 Test Mock Exam Categories
```bash
# Get all mock exam categories
curl -X GET "http://localhost:8000/api/mock-exam-categories"

# Get Grade 12 mock categories
curl -X GET "http://localhost:8000/api/mock-exam-categories/grade/12"

# Get mock category by subject
curl -X GET "http://localhost:8000/api/mock-exam-categories/subject/Mathematics"

# Get mock category statistics
curl -X GET "http://localhost:8000/api/mock-exam-categories/statistics"
```

### 7.3 Test Admin Operations
```bash
# Create exam category
curl -X POST "http://localhost:8000/api/exam-categories" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Grade 12 Computer Science",
    "description": "Computer Science exam category",
    "slug": "grade-12-computer-science"
  }'

# Create mock exam category
curl -X POST "http://localhost:8000/api/mock-exam-categories" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Grade 12 Chemistry Mock Exam",
    "grade_level": 12,
    "subject": "Chemistry",
    "difficulty": "medium",
    "duration_minutes": 120,
    "total_questions": 75,
    "passing_score": 65
  }'
```

---

## 8. CONCLUSION

This comprehensive API documentation provides:

### **✅ Complete Category Management:**
- **Exam Categories**: Full CRUD with analytics
- **Mock Exam Categories**: Specialized mock exam management
- **Grade-based Filtering**: Easy navigation by educational level
- **Subject-based Organization**: Clear subject categorization

### **✅ Tier-Based Access Control:**
- **Guest Users**: Basic category browsing
- **Free Users**: Enhanced category information
- **Premium Users**: Full analytics and insights

### **✅ Advanced Features:**
- **Search & Filtering**: Powerful search capabilities
- **Statistics & Analytics**: Detailed performance metrics
- **Trend Analysis**: Performance tracking over time
- **Admin Management**: Complete category administration

### **✅ Grade 12 Specific Implementation:**
- **Grade 12 Focus**: Specialized for high school seniors
- **Mock Exam Preparation**: Comprehensive mock exam system
- **Subject Coverage**: All major Grade 12 subjects
- **Performance Tracking**: Detailed analytics for improvement

The API is production-ready and includes proper error handling, authentication, and all features needed for a modern Grade 12 exam category management system.
