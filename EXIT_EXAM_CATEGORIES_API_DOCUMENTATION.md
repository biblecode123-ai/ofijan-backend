# Exit Exam Categories API Documentation

## Overview
This documentation covers all APIs for managing exit exam categories specifically designed for Grade 12 students completing their high school education. Exit exams are comprehensive assessments that evaluate students' readiness for graduation and higher education.

## Base URL
```
Development: http://localhost:8000/api
Production: https://ofijan-cms.vercel.app/api
```

---

## 1. EXIT EXAM CATEGORIES APIS

### 1.1 Get All Exit Exam Categories
```http
GET /api/exit-exam-categories
```

**Access Control:**
- ✅ **Guest**: Can view exit exam categories (read-only)
- ✅ **Free User**: Can view exit exam categories (read-only)
- ✅ **Premium User**: Can view exit exam categories (read-only)

**Query Parameters:**
- `grade_level` (optional): Filter by grade (default: 12)
- `subject` (optional): Filter by subject
- `exam_type` (optional): Filter by exam type (final, comprehensive, diagnostic)
- `status` (optional): Filter by status (active, upcoming, completed)
- `per_page` (optional): Items per page (default: 20)
- `page` (optional): Page number

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics Exit Exam",
      "slug": "grade-12-mathematics-exit-exam",
      "description": "Comprehensive mathematics exit exam covering all Grade 12 topics for graduation assessment",
      "grade_level": 12,
      "subject": "Mathematics",
      "exam_type": "comprehensive",
      "status": "active",
      "total_questions": 100,
      "duration_minutes": 180,
      "passing_score": 70,
      "difficulty_level": "medium",
      "exams_available": 5,
      "average_score": 76.5,
      "pass_rate": 82.3,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Grade 12 Physics Exit Exam",
      "slug": "grade-12-physics-exit-exam",
      "description": "Physics exit exam evaluating comprehensive understanding of Grade 12 physics concepts",
      "grade_level": 12,
      "subject": "Physics",
      "exam_type": "comprehensive",
      "status": "active",
      "total_questions": 80,
      "duration_minutes": 150,
      "passing_score": 65,
      "difficulty_level": "hard",
      "exams_available": 3,
      "average_score": 71.2,
      "pass_rate": 78.5,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 3,
      "name": "Grade 12 English Exit Exam",
      "slug": "grade-12-english-exit-exam",
      "description": "English language exit exam assessing reading, writing, and comprehension skills",
      "grade_level": 12,
      "subject": "English",
      "exam_type": "comprehensive",
      "status": "active",
      "total_questions": 75,
      "duration_minutes": 120,
      "passing_score": 60,
      "difficulty_level": "medium",
      "exams_available": 4,
      "average_score": 81.3,
      "pass_rate": 89.2,
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 20,
    "total": 8,
    "from": 1,
    "to": 8
  }
}
```

### 1.2 Get Exit Exam Category by ID
```http
GET /api/exit-exam-categories/{id}
```

**Access Control:**
- ✅ **Guest**: Basic exit exam category info
- ✅ **Free User**: Basic exit exam category info
- ✅ **Premium User**: Full exit exam category info with analytics

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics Exit Exam",
    "slug": "grade-12-mathematics-exit-exam",
    "description": "Comprehensive mathematics exit exam covering all Grade 12 topics for graduation assessment",
    "grade_level": 12,
    "subject": "Mathematics",
    "exam_type": "comprehensive",
    "status": "active",
    "total_questions": 100,
    "duration_minutes": 180,
    "passing_score": 70,
    "difficulty_level": "medium",
    "exams_available": 5,
    "average_score": 76.5,
    "pass_rate": 82.3,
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
    "name": "Grade 12 Mathematics Exit Exam",
    "slug": "grade-12-mathematics-exit-exam",
    "description": "Comprehensive mathematics exit exam covering all Grade 12 topics for graduation assessment",
    "grade_level": 12,
    "subject": "Mathematics",
    "exam_type": "comprehensive",
    "status": "active",
    "total_questions": 100,
    "duration_minutes": 180,
    "passing_score": 70,
    "difficulty_level": "medium",
    "exams_available": 5,
    "average_score": 76.5,
    "pass_rate": 82.3,
    "topics_covered": [
      {
        "topic": "Algebra",
        "questions_count": 25,
        "weight_percentage": 25,
        "average_performance": 78.2
      },
      {
        "topic": "Calculus",
        "questions_count": 30,
        "weight_percentage": 30,
        "average_performance": 74.5
      },
      {
        "topic": "Statistics",
        "questions_count": 20,
        "weight_percentage": 20,
        "average_performance": 79.8
      },
      {
        "topic": "Geometry",
        "questions_count": 15,
        "weight_percentage": 15,
        "average_performance": 76.1
      },
      {
        "topic": "Trigonometry",
        "questions_count": 10,
        "weight_percentage": 10,
        "average_performance": 75.3
      }
    ],
    "recent_exams": [
      {
        "id": 101,
        "exam_title": "Grade 12 Math Exit Exam - March 2024",
        "created_at": "2024-03-15T00:00:00.000000Z",
        "participants": 450,
        "average_score": 77.2,
        "pass_rate": 83.5
      },
      {
        "id": 102,
        "exam_title": "Grade 12 Math Exit Exam - February 2024",
        "created_at": "2024-02-15T00:00:00.000000Z",
        "participants": 425,
        "average_score": 75.8,
        "pass_rate": 81.1
      }
    ],
    "performance_trends": {
      "last_6_months": {
        "average_score_trend": "+2.3%",
        "participation_trend": "+8.7%",
        "pass_rate_trend": "+1.5%"
      }
    },
    "graduation_requirements": {
      "minimum_score": 70,
      "required_topics": ["Algebra", "Calculus", "Statistics"],
      "minimum_topic_scores": {
        "Algebra": 65,
        "Calculus": 60,
        "Statistics": 65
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

### 1.3 Get Exit Exam Category by Slug
```http
GET /api/exit-exam-categories/slug/{slug}
```

**Access Control:** Same as category by ID

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Grade 12 Mathematics Exit Exam",
    "slug": "grade-12-mathematics-exit-exam",
    "description": "Comprehensive mathematics exit exam covering all Grade 12 topics",
    "grade_level": 12,
    "subject": "Mathematics",
    "exam_type": "comprehensive",
    "status": "active",
    "total_questions": 100,
    "duration_minutes": 180,
    "passing_score": 70,
    "exams_available": 5
  }
}
```

### 1.4 Get Exit Exam Categories by Subject
```http
GET /api/exit-exam-categories/subject/{subject}
```

**Access Control:**
- ✅ **Guest**: Basic subject categories
- ✅ **Free User**: Basic subject categories
- ✅ **Premium User**: Full subject categories with analytics

**Query Parameters:**
- `grade_level` (optional): Filter by grade (default: 12)
- `exam_type` (optional): Filter by exam type
- `status` (optional): Filter by status

**Response (200):**
```json
{
  "success": true,
  "data": {
    "subject": "Mathematics",
    "categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics Exit Exam",
        "slug": "grade-12-mathematics-exit-exam",
        "exam_type": "comprehensive",
        "status": "active",
        "total_questions": 100,
        "duration_minutes": 180,
        "passing_score": 70,
        "exams_available": 5,
        "average_score": 76.5,
        "pass_rate": 82.3
      },
      {
        "id": 4,
        "name": "Grade 12 Mathematics Diagnostic Exit Exam",
        "slug": "grade-12-mathematics-diagnostic-exit-exam",
        "exam_type": "diagnostic",
        "status": "active",
        "total_questions": 50,
        "duration_minutes": 90,
        "passing_score": 60,
        "exams_available": 3,
        "average_score": 74.2,
        "pass_rate": 79.8
      }
    ],
    "summary": {
      "total_categories": 2,
      "total_exams_available": 8,
      "average_score": 75.4,
      "average_pass_rate": 81.1,
      "difficulty_distribution": {
        "easy": 0,
        "medium": 1,
        "hard": 1
      }
    }
  }
}
```

### 1.5 Get Exit Exam Categories by Grade Level
```http
GET /api/exit-exam-categories/grade/{grade}
```

**Access Control:** Same as subject-based categories

**Query Parameters:**
- `subject` (optional): Filter by subject
- `exam_type` (optional): Filter by exam type
- `status` (optional): Filter by status

**Response (200):**
```json
{
  "success": true,
  "data": {
    "grade_level": 12,
    "categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics Exit Exam",
        "slug": "grade-12-mathematics-exit-exam",
        "subject": "Mathematics",
        "exam_type": "comprehensive",
        "status": "active",
        "exams_available": 5,
        "average_score": 76.5
      },
      {
        "id": 2,
        "name": "Grade 12 Physics Exit Exam",
        "slug": "grade-12-physics-exit-exam",
        "subject": "Physics",
        "exam_type": "comprehensive",
        "status": "active",
        "exams_available": 3,
        "average_score": 71.2
      },
      {
        "id": 3,
        "name": "Grade 12 English Exit Exam",
        "slug": "grade-12-english-exit-exam",
        "subject": "English",
        "exam_type": "comprehensive",
        "status": "active",
        "exams_available": 4,
        "average_score": 81.3
      }
    ],
    "summary": {
      "total_categories": 8,
      "total_exams_available": 25,
      "average_score": 76.3,
      "subjects_offered": ["Mathematics", "Physics", "Chemistry", "Biology", "English", "Computer Science"],
      "exam_types_offered": ["comprehensive", "diagnostic", "practice"]
    }
  }
}
```

### 1.6 Get Exit Exam Category Statistics
```http
GET /api/exit-exam-categories/statistics
```

**Access Control:**
- ✅ **Guest**: Basic statistics (exam count, average score)
- ✅ **Free User**: Basic statistics (exam count, average score)
- ✅ **Premium User**: Full statistics with trends and analytics

**Guest/Free User Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Grade 12 Mathematics Exit Exam",
      "slug": "grade-12-mathematics-exit-exam",
      "subject": "Mathematics",
      "exams_available": 5,
      "total_questions": 500,
      "average_score": 76.5,
      "pass_rate": 82.3,
      "created_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Grade 12 Physics Exit Exam",
      "slug": "grade-12-physics-exit-exam",
      "subject": "Physics",
      "exams_available": 3,
      "total_questions": 240,
      "average_score": 71.2,
      "pass_rate": 78.5,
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
      "name": "Grade 12 Mathematics Exit Exam",
      "slug": "grade-12-mathematics-exit-exam",
      "subject": "Mathematics",
      "exams_available": 5,
      "total_questions": 500,
      "average_score": 76.5,
      "pass_rate": 82.3,
      "difficulty_level": "medium",
      "average_completion_time": 10800,
      "student_participation": 1250,
      "success_rate_trend": "+3.2%",
      "topic_performance": {
        "Algebra": {
          "average_score": 78.2,
          "pass_rate": 85.1,
          "difficulty_rating": 6.5
        },
        "Calculus": {
          "average_score": 74.5,
          "pass_rate": 79.8,
          "difficulty_rating": 8.2
        },
        "Statistics": {
          "average_score": 79.8,
          "pass_rate": 87.2,
          "difficulty_rating": 7.1
        },
        "Geometry": {
          "average_score": 76.1,
          "pass_rate": 83.4,
          "difficulty_rating": 6.8
        },
        "Trigonometry": {
          "average_score": 75.3,
          "pass_rate": 81.9,
          "difficulty_rating": 7.5
        }
      },
      "graduation_readiness": {
        "students_ready_for_graduation": 82.3,
        "students_need_improvement": 15.2,
        "students_significant_improvement_needed": 2.5
      },
      "college_readiness": {
        "stem_program_ready": 78.5,
        "liberal_arts_ready": 85.2,
        "technical_program_ready": 81.3
      },
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

### 1.7 Get Exit Exam Category Performance Trends
```http
GET /api/exit-exam-categories/{id}/trends
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Query Parameters:**
- `period` (optional): Time period (7days, 30days, 90days, 6months, 1year)
- `metric` (optional): Metric type (score, pass_rate, participation, completion_time)
- `topic` (optional): Specific topic analysis

**Response (200):**
```json
{
  "success": true,
  "data": {
    "category": {
      "id": 1,
      "name": "Grade 12 Mathematics Exit Exam",
      "slug": "grade-12-mathematics-exit-exam"
    },
    "trends": {
      "period": "6months",
      "score_trend": {
        "current_average": 76.5,
        "previous_average": 74.2,
        "change_percentage": "+3.1%",
        "trend_direction": "up",
        "data_points": [
          {
            "date": "2023-10-01",
            "average_score": 73.8,
            "participants": 380
          },
          {
            "date": "2023-11-01",
            "average_score": 74.5,
            "participants": 410
          },
          {
            "date": "2023-12-01",
            "average_score": 75.2,
            "participants": 445
          },
          {
            "date": "2024-01-01",
            "average_score": 76.5,
            "participants": 450
          }
        ]
      },
      "pass_rate_trend": {
        "current_rate": 82.3,
        "previous_rate": 80.8,
        "change_percentage": "+1.9%",
        "trend_direction": "up"
      },
      "participation_trend": {
        "current_participants": 450,
        "previous_participants": 380,
        "change_percentage": "+18.4%",
        "trend_direction": "up"
      },
      "graduation_readiness_trend": {
        "current_ready_percentage": 82.3,
        "previous_ready_percentage": 79.8,
        "change_percentage": "+3.1%",
        "trend_direction": "up"
      }
    },
    "topic_trends": {
      "Algebra": {
        "score_trend": "+2.8%",
        "difficulty_trend": "stable"
      },
      "Calculus": {
        "score_trend": "+4.2%",
        "difficulty_trend": "decreasing"
      },
      "Statistics": {
        "score_trend": "+1.5%",
        "difficulty_trend": "stable"
      }
    }
  }
}
```

### 1.8 Get Exit Exam Category Graduation Requirements
```http
GET /api/exit-exam-categories/{id}/graduation-requirements
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Response (200):**
```json
{
  "success": true,
  "data": {
    "category": {
      "id": 1,
      "name": "Grade 12 Mathematics Exit Exam",
      "slug": "grade-12-mathematics-exit-exam"
    },
    "graduation_requirements": {
      "minimum_overall_score": 70,
      "minimum_topic_scores": {
        "Algebra": 65,
        "Calculus": 60,
        "Statistics": 65,
        "Geometry": 60,
        "Trigonometry": 55
      },
      "required_topics": ["Algebra", "Calculus", "Statistics"],
      "optional_topics": ["Geometry", "Trigonometry"],
      "minimum_attempts": 1,
      "retake_policy": {
        "max_attempts": 3,
        "waiting_period_days": 7,
        "score_improvement_required": 5
      },
      "special_accommodations": {
        "extended_time_available": true,
        "calculator_policy": "scientific_calculator_allowed",
        "formula_sheet_provided": false
      }
    },
    "college_readiness_benchmarks": {
      "stem_programs": {
        "recommended_score": 80,
        "minimum_score": 75,
        "strong_topics": ["Calculus", "Algebra"]
      },
      "liberal_arts": {
        "recommended_score": 70,
        "minimum_score": 65,
        "strong_topics": ["Statistics", "Algebra"]
      },
      "technical_programs": {
        "recommended_score": 75,
        "minimum_score": 70,
        "strong_topics": ["Algebra", "Geometry"]
      }
    },
    "student_readiness_assessment": {
      "ready_for_graduation": {
        "criteria": "score >= 70 AND all required_topics >= minimum",
        "percentage_ready": 82.3
      },
      "needs_improvement": {
        "criteria": "score >= 60 AND score < 70",
        "percentage_needs_improvement": 15.2
      },
      "significant_improvement_needed": {
        "criteria": "score < 60",
        "percentage_significant_improvement": 2.5
      }
    }
  }
}
```

---

## 2. EXIT EXAM APIS (Related to Categories)

### 2.1 Get Exit Exams by Category
```http
GET /api/exit-exam-categories/{categoryId}/exams
```

**Access Control:**
- ✅ **Guest**: Basic exam list
- ✅ **Free User**: Basic exam list
- ✅ **Premium User**: Full exam list with analytics

**Query Parameters:**
- `status` (optional): Filter by exam status
- `limit` (optional): Number of results
- `page` (optional): Page number

**Response (200):**
```json
{
  "success": true,
  "data": {
    "category": {
      "id": 1,
      "name": "Grade 12 Mathematics Exit Exam",
      "slug": "grade-12-mathematics-exit-exam"
    },
    "exams": [
      {
        "id": 101,
        "exam_title": "Grade 12 Math Exit Exam - March 2024",
        "category_id": 1,
        "status": "active",
        "total_questions": 100,
        "duration_minutes": 180,
        "passing_score": 70,
        "start_date": "2024-03-15T09:00:00.000000Z",
        "end_date": "2024-03-15T12:00:00.000000Z",
        "participants": 450,
        "average_score": 77.2,
        "pass_rate": 83.5,
        "is_graduation_exam": true
      },
      {
        "id": 102,
        "exam_title": "Grade 12 Math Exit Exam - February 2024",
        "category_id": 1,
        "status": "completed",
        "total_questions": 100,
        "duration_minutes": 180,
        "passing_score": 70,
        "start_date": "2024-02-15T09:00:00.000000Z",
        "end_date": "2024-02-15T12:00:00.000000Z",
        "participants": 425,
        "average_score": 75.8,
        "pass_rate": 81.1,
        "is_graduation_exam": true
      }
    ],
    "summary": {
      "total_exams": 5,
      "active_exams": 2,
      "completed_exams": 3,
      "total_participants": 2150,
      "overall_average_score": 76.3,
      "overall_pass_rate": 81.9
    }
  }
}
```

### 2.2 Start Exit Exam Attempt
```http
POST /api/exit-exam-categories/{categoryId}/start-exam
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Request Body:**
```json
{
  "exam_id": 101,
  "graduation_mode": true,
  "accommodations": {
    "extended_time": false,
    "calculator_type": "scientific"
  }
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Exit exam attempt started",
  "data": {
    "attempt_id": 12345,
    "exam_id": 101,
    "category_id": 1,
    "student_id": 1,
    "start_time": "2024-03-20T10:00:00.000000Z",
    "end_time": "2024-03-20T13:00:00.000000Z",
    "duration_minutes": 180,
    "graduation_mode": true,
    "questions_accessible": 100,
    "graduation_requirements": {
      "minimum_score": 70,
      "required_topics": ["Algebra", "Calculus", "Statistics"],
      "minimum_topic_scores": {
        "Algebra": 65,
        "Calculus": 60,
        "Statistics": 65
      }
    },
    "access_info": {
      "user_tier": "premium",
      "questions_accessible": 100,
      "graduation_mode": true,
      "upgrade_required": false
    }
  }
}
```

---

## 3. ADMIN APIS (Exit Exam Category Management)

### 3.1 Create Exit Exam Category
```http
POST /api/exit-exam-categories
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Request Body:**
```json
{
  "name": "Grade 12 Computer Science Exit Exam",
  "slug": "grade-12-computer-science-exit-exam",
  "description": "Comprehensive computer science exit exam for Grade 12 students",
  "grade_level": 12,
  "subject": "Computer Science",
  "exam_type": "comprehensive",
  "total_questions": 80,
  "duration_minutes": 150,
  "passing_score": 65,
  "difficulty_level": "medium",
  "graduation_requirements": {
    "minimum_overall_score": 65,
    "required_topics": ["Programming", "Algorithms", "Data Structures"],
    "minimum_topic_scores": {
      "Programming": 60,
      "Algorithms": 55,
      "Data Structures": 55
    }
  },
  "metadata": {
    "calculator_allowed": true,
    "programming_language": "python",
    "ide_available": false,
    "internet_access": false
  }
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Exit exam category created successfully",
  "data": {
    "id": 9,
    "name": "Grade 12 Computer Science Exit Exam",
    "slug": "grade-12-computer-science-exit-exam",
    "description": "Comprehensive computer science exit exam for Grade 12 students",
    "grade_level": 12,
    "subject": "Computer Science",
    "exam_type": "comprehensive",
    "status": "active",
    "total_questions": 80,
    "duration_minutes": 150,
    "passing_score": 65,
    "difficulty_level": "medium",
    "exams_available": 0,
    "created_at": "2024-03-20T11:30:00.000000Z"
  }
}
```

### 3.2 Update Exit Exam Category
```http
PUT /api/exit-exam-categories/{id}
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Request Body:**
```json
{
  "name": "Grade 12 Computer Science Exit Exam (Updated)",
  "description": "Updated description for computer science exit exam",
  "passing_score": 70,
  "graduation_requirements": {
    "minimum_overall_score": 70,
    "required_topics": ["Programming", "Algorithms", "Data Structures", "Database"],
    "minimum_topic_scores": {
      "Programming": 65,
      "Algorithms": 60,
      "Data Structures": 60,
      "Database": 55
    }
  }
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Exit exam category updated successfully",
  "data": {
    "id": 9,
    "name": "Grade 12 Computer Science Exit Exam (Updated)",
    "slug": "grade-12-computer-science-exit-exam",
    "passing_score": 70,
    "updated_at": "2024-03-20T12:00:00.000000Z"
  }
}
```

### 3.3 Delete Exit Exam Category
```http
DELETE /api/exit-exam-categories/{id}
Authorization: Bearer {token}
```

**Access Control:** Admin only

**Response (200):**
```json
{
  "success": true,
  "message": "Exit exam category deleted successfully"
}
```

---

## 4. UTILITY APIS

### 4.1 Get Exit Exam Category Overview
```http
GET /api/exit-exam-categories/overview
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
    "total_exams_available": 25,
    "total_questions": 2000,
    "categories_by_subject": {
      "Mathematics": 2,
      "Physics": 1,
      "Chemistry": 1,
      "Biology": 1,
      "English": 1,
      "Computer Science": 1,
      "History": 1
    },
    "categories_by_exam_type": {
      "comprehensive": 6,
      "diagnostic": 1,
      "practice": 1
    },
    "categories_by_difficulty": {
      "easy": 1,
      "medium": 5,
      "hard": 2
    },
    "overall_performance": {
      "average_score": 76.3,
      "average_pass_rate": 81.9,
      "average_completion_time": 9600,
      "graduation_readiness_rate": 82.3
    },
    "most_popular_categories": [
      {
        "id": 1,
        "name": "Grade 12 Mathematics Exit Exam",
        "participation_rate": 85.2,
        "exams_available": 5
      },
      {
        "id": 3,
        "name": "Grade 12 English Exit Exam",
        "participation_rate": 78.5,
        "exams_available": 4
      }
    ],
    "recently_added": [
      {
        "id": 9,
        "name": "Grade 12 Computer Science Exit Exam",
        "created_at": "2024-03-20T11:30:00.000000Z"
      }
    ]
  }
}
```

### 4.2 Get Graduation Readiness Statistics
```http
GET /api/exit-exam-categories/graduation-readiness
Authorization: Bearer {token}
```

**Access Control:** Requires authentication

**Query Parameters:**
- `grade_level` (optional): Filter by grade (default: 12)
- `subject` (optional): Filter by subject
- `time_period` (optional): Time period for analysis

**Response (200):**
```json
{
  "success": true,
  "data": {
    "overall_readiness": {
      "students_ready_for_graduation": 82.3,
      "students_need_improvement": 15.2,
      "students_significant_improvement_needed": 2.5,
      "total_students_assessed": 1250
    },
    "readiness_by_subject": {
      "Mathematics": {
        "ready_percentage": 82.3,
        "needs_improvement_percentage": 14.8,
        "significant_improvement_percentage": 2.9,
        "average_score": 76.5
      },
      "Physics": {
        "ready_percentage": 78.5,
        "needs_improvement_percentage": 17.2,
        "significant_improvement_percentage": 4.3,
        "average_score": 71.2
      },
      "English": {
        "ready_percentage": 89.2,
        "needs_improvement_percentage": 9.8,
        "significant_improvement_percentage": 1.0,
        "average_score": 81.3
      }
    },
    "college_readiness": {
      "stem_programs_ready": 78.5,
      "liberal_arts_ready": 85.2,
      "technical_programs_ready": 81.3,
      "overall_college_ready": 81.7
    },
    "trends": {
      "readiness_trend_6_months": "+3.2%",
      "score_trend_6_months": "+2.8%",
      "participation_trend_6_months": "+12.5%"
    },
    "recommendations": {
      "focus_areas": [
        "Calculus in Mathematics",
        "Thermodynamics in Physics",
        "Essay writing in English"
      ],
      "improvement_strategies": [
        "Additional practice tests",
        "Topic-specific tutorials",
        "Study group formation"
      ]
    }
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

### Exit Exam Specific Errors
```json
{
  "success": false,
  "message": "Graduation requirements not met",
  "error_code": "GRADUATION_REQUIREMENTS_NOT_MET",
  "data": {
    "attempt_id": 12345,
    "score": 65,
    "minimum_required": 70,
    "topic_scores": {
      "Algebra": 68,
      "Calculus": 55,
      "Statistics": 72
    },
    "minimum_topic_scores": {
      "Algebra": 65,
      "Calculus": 60,
      "Statistics": 65
    },
    "failed_topics": ["Calculus"],
    "recommendations": [
      "Focus on Calculus fundamentals",
      "Additional practice problems",
      "Consider retaking in 7 days"
    ]
  }
}
```

---

## 6. FRONTEND INTEGRATION EXAMPLES

### 6.1 JavaScript Service Class
```javascript
class ExitExamCategoryAPI {
  constructor(baseURL, token = null) {
    this.baseURL = baseURL;
    this.token = token;
  }

  async getExitExamCategories(params = {}) {
    const queryString = new URLSearchParams(params).toString();
    const url = `${this.baseURL}/exit-exam-categories${queryString ? `?${queryString}` : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getExitCategoryById(id, includeAnalytics = false) {
    const url = `${this.baseURL}/exit-exam-categories/${id}${includeAnalytics ? '?include_analytics=true' : ''}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getCategoriesBySubject(subject, gradeLevel = 12) {
    const url = `${this.baseURL}/exit-exam-categories/subject/${subject}?grade_level=${gradeLevel}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async getGraduationReadiness(categoryId) {
    const url = `${this.baseURL}/exit-exam-categories/${categoryId}/graduation-requirements`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }

  async startExitExam(categoryId, examOptions = {}) {
    const url = `${this.baseURL}/exit-exam-categories/${categoryId}/start-exam`;
    
    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${this.token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(examOptions)
    });
    return response.json();
  }

  async getPerformanceTrends(categoryId, period = '6months') {
    const url = `${this.baseURL}/exit-exam-categories/${categoryId}/trends?period=${period}`;
    
    const response = await fetch(url, {
      headers: this.token ? { 'Authorization': `Bearer ${this.token}` } : {}
    });
    return response.json();
  }
}

// Usage
const api = new ExitExamCategoryAPI('http://localhost:8000/api', 'user_token');

// Get Grade 12 exit exam categories
const exitCategories = await api.getExitExamCategories({ grade_level: 12 });

// Get Mathematics exit exam category
const mathExitCategory = await api.getCategoriesBySubject('Mathematics');

// Check graduation requirements
const graduationRequirements = await api.getGraduationReadiness(1);

// Start exit exam
const examAttempt = await api.startExitExam(1, {
  exam_id: 101,
  graduation_mode: true,
  accommodations: { extended_time: false }
});
```

### 6.2 React Hook Example
```javascript
import { useState, useEffect } from 'react';

export function useExitExamCategories(filters = {}) {
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchCategories = async (filters) => {
    setLoading(true);
    try {
      const token = localStorage.getItem('token');
      const queryString = new URLSearchParams(filters).toString();
      const response = await fetch(
        `http://localhost:8000/api/exit-exam-categories${queryString ? `?${queryString}` : ''}`,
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

export function useGraduationReadiness(categoryId) {
  const [readiness, setReadiness] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchReadiness = async (categoryId) => {
    setLoading(true);
    try {
      const token = localStorage.getItem('token');
      const response = await fetch(
        `http://localhost:8000/api/exit-exam-categories/${categoryId}/graduation-requirements`,
        { headers: token ? { 'Authorization': `Bearer ${token}` } : {} }
      );
      const data = await response.json();
      if (data.success) {
        setReadiness(data.data);
      }
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (categoryId) {
      fetchReadiness(categoryId);
    }
  }, [categoryId]);

  return { readiness, loading, error, fetchReadiness };
}
```

---

## 7. TESTING EXAMPLES

### 7.1 Test Exit Exam Categories
```bash
# Get all exit exam categories
curl -X GET "http://localhost:8000/api/exit-exam-categories"

# Get Grade 12 exit exam categories
curl -X GET "http://localhost:8000/api/exit-exam-categories/grade/12"

# Get Mathematics exit exam categories
curl -X GET "http://localhost:8000/api/exit-exam-categories/subject/Mathematics"

# Get category with graduation requirements (authenticated)
curl -X GET "http://localhost:8000/api/exit-exam-categories/1/graduation-requirements" \
  -H "Authorization: Bearer {token}"

# Get performance trends (authenticated)
curl -X GET "http://localhost:8000/api/exit-exam-categories/1/trends?period=6months" \
  -H "Authorization: Bearer {token}"
```

### 7.2 Test Exit Exam Operations
```bash
# Start exit exam attempt
curl -X POST "http://localhost:8000/api/exit-exam-categories/1/start-exam" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "exam_id": 101,
    "graduation_mode": true,
    "accommodations": {
      "extended_time": false,
      "calculator_type": "scientific"
    }
  }'

# Get graduation readiness statistics
curl -X GET "http://localhost:8000/api/exit-exam-categories/graduation-readiness" \
  -H "Authorization: Bearer {token}"
```

### 7.3 Test Admin Operations
```bash
# Create exit exam category
curl -X POST "http://localhost:8000/api/exit-exam-categories" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Grade 12 Computer Science Exit Exam",
    "grade_level": 12,
    "subject": "Computer Science",
    "exam_type": "comprehensive",
    "total_questions": 80,
    "duration_minutes": 150,
    "passing_score": 65,
    "graduation_requirements": {
      "minimum_overall_score": 65,
      "required_topics": ["Programming", "Algorithms"],
      "minimum_topic_scores": {
        "Programming": 60,
        "Algorithms": 55
      }
    }
  }'

# Update exit exam category
curl -X PUT "http://localhost:8000/api/exit-exam-categories/9" \
  -H "Authorization: Bearer {admin_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "passing_score": 70,
    "graduation_requirements": {
      "minimum_overall_score": 70
    }
  }'
```

---

## 8. CONCLUSION

This comprehensive Exit Exam Categories API documentation provides:

### **✅ Complete Exit Exam Management:**
- **Category Management**: Full CRUD operations for exit exam categories
- **Grade 12 Focus**: Specialized for high school graduation requirements
- **Subject Coverage**: All major Grade 12 subjects
- **Graduation Requirements**: Comprehensive graduation readiness assessment

### **✅ Advanced Features:**
- **Graduation Readiness**: Detailed assessment of student readiness
- **Performance Trends**: Time-based analytics and improvement tracking
- **College Readiness**: Benchmarks for different college programs
- **Topic Analysis**: Detailed performance by subject topics

### **✅ Tier-Based Access Control:**
- **Guest Users**: Basic category browsing
- **Free Users**: Enhanced category information
- **Premium Users**: Full analytics and graduation insights

### **✅ Specialized Exit Exam Features:**
- **Graduation Mode**: Special exam mode for graduation assessment
- **Topic Requirements**: Minimum scores for specific topics
- **College Readiness**: Benchmarks for different college programs
- **Performance Tracking**: Detailed analytics for improvement

### **✅ Admin Management:**
- **Category Creation**: Create exit exam categories with requirements
- **Requirement Management**: Set graduation and college readiness criteria
- **Analytics Configuration**: Configure performance tracking
- **Trend Analysis**: Monitor student progress over time

The API is production-ready and includes proper error handling, authentication, and all features needed for a comprehensive Grade 12 exit exam management system focused on graduation readiness and college preparation.
