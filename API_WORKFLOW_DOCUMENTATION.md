# API Workflow Documentation - Complete Exam & Topic Management

## 📋 Overview

This document provides a complete workflow for managing topics, questions, and exams through RESTful APIs. The system allows users to:

1. **Fetch topics with many questions**
2. **Select specific topics and view their questions**
3. **Create exams from selected topics**

---

## 🚀 API Endpoints

### 1. Topics Management

#### Get Topics with Many Questions
```http
GET /api/topics/with-many-questions?min_questions=5&category_id=1
```

**Description**: Fetch topics that have a minimum number of questions, optionally filtered by category.

**Parameters**:
- `min_questions` (optional, integer, min: 1): Minimum number of questions required
- `category_id` (optional, integer): Filter topics by category

**Response**:
```json
{
    "data": [
        {
            "id": 1,
            "topic_name": "Mathematics",
            "questions_count": 25,
            "category": {
                "id": 1,
                "category_name": "Mathematics"
            }
        }
    ],
    "pagination": {
        "current_page": 1,
        "total": 15,
        "per_page": 20
    }
}
```

#### Get Topic Details with Questions
```http
GET /api/topics/{id}/questions
```

**Description**: Get a specific topic with all its questions.

**Parameters**:
- `id` (required, integer): Topic ID

**Response**:
```json
{
    "status": "success",
    "data": {
        "topic": {
            "id": 1,
            "topic_name": "Mathematics",
            "category": {
                "id": 1,
                "category_name": "Mathematics"
            }
        },
        "questions": [
            {
                "id": 1,
                "question_text": "What is 2+2?",
                "question_type": "multiple_choice",
                "points": 5,
                "options": [...]
            }
        ],
        "total_questions": 25
    }
}
```

#### Search Topics
```http
GET /api/topics/search?q=mathematics&category_id=1
```

**Description**: Search topics by name or filter by category.

**Parameters**:
- `q` (optional, string, min: 2): Search term for topic name
- `category_id` (optional, integer): Filter by category

**Response**:
```json
{
    "data": [
        {
            "id": 1,
            "topic_name": "Mathematics",
            "questions_count": 25
        }
    ],
    "pagination": {
        "current_page": 1,
        "total": 1,
        "per_page": 20
    }
}
```

### 2. Questions Management

#### Get Top 5 Questions
```http
GET /api/questions/top-five
```

**Description**: Fetch the top 5 highest-rated questions.

**Response**:
```json
{
    "data": [
        {
            "id": 1,
            "question_text": "What is the derivative of x^2?",
            "points": 10,
            "topic": {
                "id": 1,
                "topic_name": "Mathematics"
            }
        }
    ]
}
```

#### Get Questions by Topic
```http
GET /api/questions/topic/{id}?limit=50&approved_only=true
```

**Description**: Get questions from a specific topic with optional filters.

**Parameters**:
- `id` (required, integer): Topic ID
- `limit` (optional, integer, default: 50): Maximum number of questions to return
- `approved_only` (optional, boolean): Filter for approved questions only

**Response**:
```json
{
    "data": [
        {
            "id": 1,
            "question_text": "What is 2+2?",
            "question_type": "multiple_choice",
            "approved": true
        }
    ]
}
```

### 3. Exam Management

#### Create Exam from Topic
```http
POST /api/exams/from-topic
```

**Description**: Create a new exam using all questions from a specific topic.

**Request Body**:
```json
{
    "topic_id": 123,
    "exam_title": "Mathematics Assessment",
    "total_time": 30,
    "description": "Optional custom description",
    "exam_type": "practice"
}
```

**Response**:
```json
{
    "status": "success",
    "message": "Exam created successfully from topic",
    "data": {
        "exam": {
            "id": 456,
            "exam_title": "Mathematics Assessment",
            "total_time": 30,
            "category": {
                "id": 1,
                "category_name": "Mathematics"
            }
        },
        "topic": {
            "id": 123,
            "topic_name": "Mathematics"
        },
        "questions_count": 25
    }
}
```

---

## 🔄 Complete Workflow Example

### Step 1: Find Topics with Many Questions
```bash
curl -X GET "http://localhost:8000/api/topics/with-many-questions?min_questions=5" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
```

### Step 2: Select Topic and View Questions
```bash
curl -X GET "http://localhost:8000/api/topics/123/questions" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json"
```

### Step 3: Create Exam from Topic
```bash
curl -X POST "http://localhost:8000/api/exams/from-topic" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "topic_id": 123,
    "exam_title": "Advanced Mathematics Test",
    "total_time": 60,
    "exam_type": "real"
  }'
```

---

## 🛡️ Security Features

- ✅ **Input Validation**: All endpoints validate input parameters
- ✅ **Error Handling**: Proper HTTP status codes and error messages
- ✅ **Authentication**: Protected endpoints require authentication
- ✅ **Rate Limiting**: Configured per endpoint requirements
- ✅ **SQL Injection Prevention**: Using Eloquent ORM with parameter binding

---

## 📱 Error Codes

| Code | Description |
|-------|-------------|
| 200 | Success |
| 201 | Created Successfully |
| 400 | Bad Request (Validation Error) |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Internal Server Error |

---

## 🔧 Configuration

### Environment Variables
```env
FRONTEND_URL=http://localhost:3000
API_RATE_LIMIT=1000
```

### Authentication Requirements
- **Public Endpoints**: No authentication required
- **Protected Endpoints**: `auth:sanctum` middleware required
- **Admin Endpoints**: `role:admin` middleware required

---

## 📚 Usage Guidelines

1. **Always validate input** before processing
2. **Check authentication** for protected endpoints
3. **Handle errors gracefully** with proper HTTP status codes
4. **Use pagination** for large datasets
5. **Filter results** using query parameters when possible
6. **Include relationships** to minimize additional API calls

---

## 🎯 Best Practices

- **RESTful Design**: Use proper HTTP methods (GET for retrieval, POST for creation)
- **Consistent Responses**: Standard JSON format with status, message, and data fields
- **Performance Optimization**: Use eager loading for relationships
- **Security First**: Validate all input and use parameter binding
- **Error Handling**: Provide meaningful error messages for debugging

This API workflow provides a complete solution for topic-based exam creation and management with proper security, validation, and error handling.
