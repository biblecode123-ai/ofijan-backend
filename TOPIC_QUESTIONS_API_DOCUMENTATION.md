# Topic-Based Question Selection API Documentation

This document provides detailed API documentation for fetching questions by topic and creating exams from selected questions.

## Base URL
```
https://ofijan.barakaagroplc.com/api
```

## Authentication
All endpoints require Bearer token authentication.
- Header: `Authorization: Bearer {token}`
- Role: Some endpoints require encoder/admin role

---

## Endpoints

### 1. Get Questions with Same Topic Across All Exams
Fetch questions with the same topic across all exams, with question counts per exam.

**Endpoint:** `GET /exams/questions-by-topic`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topic_id | integer | No | Filter by specific topic ID |
| category_id | integer | No | Filter by specific category ID |

**Example Request:**
```
GET /exams/questions-by-topic?topic_id=5&category_id=1
```

**Response:**
```json
{
    "topics": [
        {
            "topic_id": 5,
            "topic_name": "Mathematics",
            "exams": [
                {
                    "exam_id": 1,
                    "exam_title": "Math Quiz 1",
                    "question_count": 10,
                    "questions": [
                        {
                            "question_id": 101,
                            "question_text": "What is 2+2?",
                            "question_type": "multiple_choice",
                            "difficulty_level": "easy",
                            "points": 1,
                            "order_number": 1
                        }
                    ]
                },
                {
                    "exam_id": 2,
                    "exam_title": "Math Exam",
                    "question_count": 5,
                    "questions": [...]
                }
            ]
        }
    ],
    "total_topics": 1
}
```

---

### 2. Get Topics with Exam Counts
Get all unique topics with their question counts across all exams.

**Endpoint:** `GET /exams/topics-with-counts`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| category_id | integer | No | Filter by specific category ID |

**Example Request:**
```
GET /exams/topics-with-counts?category_id=1
```

**Response:**
```json
{
    "topics": [
        {
            "topic_id": 5,
            "topic_name": "Mathematics",
            "exams": [
                {
                    "exam_id": 1,
                    "exam_title": "Math Quiz 1",
                    "question_count": 10
                },
                {
                    "exam_id": 2,
                    "exam_title": "Math Exam",
                    "question_count": 5
                }
            ]
        },
        {
            "topic_id": 3,
            "topic_name": "Science",
            "exams": [...]
        }
    ],
    "total_topics": 2
}
```

---

### 3. Get Questions By Topic For Specific Exam
Get total questions count grouped by topic for a specific exam.

**Endpoint:** `GET /exams/{examId}/questions/by-topic`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| examId | integer | Yes | The exam ID |

**Example Request:**
```
GET /exams/1/questions/by-topic
```

**Response:**
```json
{
    "exam": {
        "id": 1,
        "exam_title": "Math Quiz 1",
        "category": "Mathematics"
    },
    "total_questions": 15,
    "topics": [
        {
            "topic_id": 5,
            "topic_name": "Mathematics",
            "question_count": 10
        },
        {
            "topic_id": 3,
            "topic_name": "Science",
            "question_count": 5
        }
    ]
}
```

---

### 4. Get Questions By Topic and Category
Get questions with similar topic across exams in the same category.

**Endpoint:** `GET /exams/topic/{topicId}/category/{categoryId}/questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | The topic ID |
| categoryId | integer | Yes | The category ID |

**Example Request:**
```
GET /exams/topic/5/category/1/questions
```

**Response:**
```json
{
    "topic": {
        "id": 5,
        "topic_name": "Mathematics"
    },
    "category_id": 1,
    "exam_titles": ["Math Quiz 1", "Math Exam"],
    "total_questions": 15,
    "questions": [
        {
            "question_id": 101,
            "question_text": "What is 2+2?",
            "question_type": "multiple_choice",
            "difficulty_level": "easy",
            "exam_title": "Math Quiz 1",
            "exam_id": 1,
            "points": 1
        }
    ]
}
```

---

### 5. Create Exam from Selected Questions
Create an exam using selected questions. The exam title is automatically generated from the topic name of the first question.

**Endpoint:** `POST /exams/from-questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| question_ids | array | Yes | Array of question IDs to add to exam |
| category_id | integer | Yes | The exam category ID |
| exam_title | string | No | Custom exam title (defaults to "{Topic Name} Exam") |
| exam_type | string | No | normal, gaming, or daily_quiz (default: normal) |
| total_time | integer | No | Time in minutes (default: 30) |
| points_per_question | integer | No | Points per question (default: 1) |
| is_active | boolean | No | Whether exam is active (default: true) |

**Example Request:**
```json
POST /exams/from-questions
{
    "question_ids": [101, 102, 103],
    "category_id": 1,
    "exam_title": "Advanced Math Exam",
    "exam_type": "normal",
    "total_time": 45,
    "points_per_question": 2
}
```

**Response:**
```json
{
    "message": "Exam created successfully",
    "exam": {
        "id": 15,
        "exam_title": "Advanced Math Exam",
        "exam_type": "normal",
        "total_time": 45,
        "points_per_question": 2,
        "category_id": 1,
        "is_active": true,
        "created_at": "2024-01-15T10:30:00Z"
    },
    "questions_count": 3
}
```

---

### 6. Get Questions By Topic
Get all questions belonging to a specific topic.

**Endpoint:** `GET /questions/topic/{topicId}`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | The topic ID |

**Example Request:**
```
GET /questions/topic/5
```

**Response:**
```json
{
    "data": [
        {
            "id": 101,
            "question_text": "What is 2+2?",
            "question_type": "multiple_choice",
            "topic_id": 5,
            "topic": {
                "id": 5,
                "topic_name": "Mathematics"
            },
            "points": 1
        }
    ],
    "meta": {
        "current_page": 1,
        "total": 10,
        "per_page": 20
    }
}
```

---

### 7. Batch Add Questions to Exam
Add multiple questions to an existing exam.

**Endpoint:** `POST /exam-questions/batch`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| exam_id | integer | Yes | The exam ID |
| question_ids | array | Yes | Array of question IDs to add |

**Example Request:**
```json
POST /exam-questions/batch
{
    "exam_id": 15,
    "question_ids": [101, 102, 103, 104]
}
```

**Response:**
```json
{
    "message": "Questions added to exam successfully",
    "added_questions": [...],
    "total_added": 4
}
```

---

## Workflow Summary

### 1. Browse Questions by Topic
- Use `GET /exams/questions-by-topic` to see all topics and their questions across exams
- Use `GET /exams/topics-with-counts` for summary view with question counts
- Use `GET /questions/topic/{topicId}` to get all questions for a specific topic

### 2. Select Questions for Exam
- Review questions from the APIs above
- Collect question IDs you want to include

### 3. Create Exam from Selected Questions
- Call `POST /exams/from-questions` with the selected question IDs
- The exam title will automatically use the topic name (e.g., "Mathematics Exam")
- Or provide custom exam title

### 4. Alternative: Add to Existing Exam
- Use `POST /exam-questions/batch` to add questions to an existing exam
- Useful for updating exam question pools

---

## Response Field Reference

### Topic Object
| Field | Type | Description |
|-------|------|-------------|
| topic_id | integer | Topic ID |
| topic_name | string | Name of the topic |

### Exam Object
| Field | Type | Description |
|-------|------|-------------|
| exam_id | integer | Exam ID |
| exam_title | string | Exam title |
| question_count | integer | Number of questions |
| questions | array | Array of question objects |

### Question Object
| Field | Type | Description |
|-------|------|-------------|
| question_id | integer | Question ID |
| question_text | string | Question content |
| question_type | string | multiple_choice, true_false, essay, etc. |
| difficulty_level | string | easy, medium, hard |
| points | integer | Question points |
| order_number | integer | Order in exam |

---

## Use Cases

1. **Teacher creates topic-based exam:**
   - Browse questions with `GET /exams/topics-with-counts`
   - Select questions for a specific topic
   - Create exam with `POST /exams/from-questions`

2. **Admin analyzes question distribution:**
   - View all topics and their questions across exams
   - See which topics have more questions
   - Identify gaps in question coverage

3. **Update existing exam:**
   - Get questions by topic with `GET /questions/topic/{topicId}`
   - Add questions to exam with `POST /exam-questions/batch`
