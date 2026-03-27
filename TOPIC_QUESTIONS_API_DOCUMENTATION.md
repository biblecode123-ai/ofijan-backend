# Topic-Based Question Selection API Documentation

This document provides detailed API documentation for fetching questions grouped by topic, viewing topic questions, and creating exams from topics.

## Base URL
```
https://ofijan.barakaagroplc.com/api
```

## Authentication
All endpoints require Bearer token authentication with admin role.
- Header: `Authorization: Bearer {token}`
- Role: Admin only

---

## Endpoints

### 1. Get Questions Grouped by Topic Analytics
Fetch topics with question counts and popularity metrics. Returns top 5 most popular topics by default.

**Endpoint:** `GET /admin/questions/by-topic-analytics`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| limit | integer | No | Number of top topics to return (default: 5, max: 100) |
| include_inactive | boolean | No | Include inactive topics and unapproved questions (default: false) |

**Example Request:**
```
GET /admin/questions/by-topic-analytics?limit=5&include_inactive=false
```

**Response:**
```json
{
    "success": true,
    "data": {
        "popular_topics": [
            {
                "id": 5,
                "topic_name": "Mathematics",
                "question_count": 45,
                "popularity_score": 520,
                "category": {
                    "id": 1,
                    "category_name": "Science"
                },
                "tags": ["algebra", "geometry", "calculus"],
                "learning_objectives_count": 8,
                "recent_activity": 12,
                "exam_usage_count": 15,
                "created_at": "2024-01-10T08:00:00Z",
                "updated_at": "2024-03-15T14:30:00Z"
            },
            {
                "id": 3,
                "topic_name": "Physics",
                "question_count": 38,
                "popularity_score": 445,
                "category": {
                    "id": 1,
                    "category_name": "Science"
                },
                "tags": ["mechanics", "thermodynamics"],
                "learning_objectives_count": 6,
                "recent_activity": 8,
                "exam_usage_count": 12,
                "created_at": "2024-01-12T09:00:00Z",
                "updated_at": "2024-03-14T10:15:00Z"
            }
        ],
        "total_topics_analyzed": 25,
        "parameters": {
            "limit": 5,
            "include_inactive": false
        }
    }
}
```

**Popularity Score Calculation:**
- Base score: Question count × 10
- Exam usage bonus: Number of exam questions × 5
- Tags bonus: Number of tags × 2
- Learning objectives bonus: Number of objectives × 3
- Recent activity bonus: Questions created in last 30 days × 15

---

### 2. Get Questions for a Specific Topic
Fetch all questions belonging to a specific topic with pagination and sorting options.

**Endpoint:** `GET /admin/topics/{topicId}/questions`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | The topic ID (path parameter) |
| page | integer | No | Page number (default: 1) |
| per_page | integer | No | Items per page (default: 20, max: 100) |
| include_unapproved | boolean | No | Include unapproved questions (default: false) |
| sort_by | string | No | Sort field: created_at, updated_at, points, question_text (default: created_at) |
| sort_order | string | No | Sort order: asc, desc (default: desc) |

**Example Request:**
```
GET /admin/topics/5/questions?page=1&per_page=20&sort_by=created_at&sort_order=desc
```

**Response:**
```json
{
    "success": true,
    "data": {
        "topic": {
            "id": 5,
            "topic_name": "Mathematics",
            "category": {
                "id": 1,
                "category_name": "Science"
            },
            "is_active": true,
            "tags": ["algebra", "geometry", "calculus"],
            "learning_objectives": [
                "Understand basic algebraic equations",
                "Solve linear inequalities",
                "Apply geometric formulas"
            ]
        },
        "questions": [
            {
                "id": 101,
                "question_text": "What is the value of x in the equation 2x + 5 = 15?",
                "question_type": "multiple_choice",
                "question_image": null,
                "answer": "5",
                "explanation": "Subtract 5 from both sides: 2x = 10. Then divide by 2: x = 5",
                "points": 1,
                "approved": true,
                "created_by": {
                    "id": 1,
                    "name": "Admin User"
                },
                "topic": {
                    "id": 5,
                    "topic_name": "Mathematics"
                },
                "options": [
                    {
                        "id": 1,
                        "option_text": "3",
                        "is_correct": false
                    },
                    {
                        "id": 2,
                        "option_text": "5",
                        "is_correct": true
                    },
                    {
                        "id": 3,
                        "option_text": "7",
                        "is_correct": false
                    },
                    {
                        "id": 4,
                        "option_text": "10",
                        "is_correct": false
                    }
                ],
                "created_at": "2024-03-10T08:00:00Z",
                "updated_at": "2024-03-10T08:00:00Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 3,
            "per_page": 20,
            "total": 45,
            "from": 1,
            "to": 20
        }
    }
}
```

---

### 3. Create Exam from Topic
Create a new exam using questions from a specific topic. The exam title can be customized or defaults to the topic name.

**Endpoint:** `POST /admin/topics/{topicId}/create-exam`

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| topicId | integer | Yes | The topic ID (path parameter) |
| exam_title | string | Yes | Custom exam title |
| category_id | integer | Yes | The exam category ID |
| exam_type | string | Yes | Exam type: practice, test, gaming, study |
| total_time | integer | Yes | Time in minutes |
| points_per_question | integer | No | Points per question (default: 1) |
| use_all_questions | boolean | No | Use all approved questions from topic (default: true) |
| question_count | integer | No | Number of questions to use (if not using all) |
| randomize_questions | boolean | No | Randomize question order (default: false) |
| is_active | boolean | No | Whether exam is active (default: true) |

**Example Request:**
```json
POST /admin/topics/5/create-exam
{
    "exam_title": "Mathematics Fundamentals Exam",
    "category_id": 1,
    "exam_type": "practice",
    "total_time": 60,
    "points_per_question": 2,
    "use_all_questions": false,
    "question_count": 20,
    "randomize_questions": true,
    "is_active": true
}
```

**Response:**
```json
{
    "success": true,
    "message": "Exam created successfully from topic",
    "data": {
        "exam": {
            "id": 15,
            "exam_title": "Mathematics Fundamentals Exam",
            "category_id": 1,
            "exam_type": "practice",
            "total_time": 60,
            "points_per_question": 2,
            "is_active": true,
            "created_at": "2024-03-15T10:30:00Z"
        },
        "topic": {
            "id": 5,
            "topic_name": "Mathematics"
        },
        "questions_used": 20,
        "total_questions_available": 45,
        "exam_questions": [
            {
                "id": 101,
                "question_text": "What is the value of x in the equation 2x + 5 = 15?",
                "question_type": "multiple_choice",
                "points": 1
            },
            {
                "id": 102,
                "question_text": "What is the area of a circle with radius 5?",
                "question_type": "multiple_choice",
                "points": 1
            }
        ]
    }
}
```

---

## Workflow Summary

### 1. Browse Popular Topics
- Use `GET /admin/questions/by-topic-analytics` to see top 5 most popular topics
- Review question counts, popularity scores, and metadata
- Identify topics with sufficient questions for exam creation

### 2. View Topic Questions
- Use `GET /admin/topics/{topicId}/questions` to view all questions for a topic
- Review question content, types, and difficulty
- Use pagination to navigate through large question sets

### 3. Create Exam from Topic
- Use `POST /admin/topics/{topicId}/create-exam` to create an exam
- Specify exam title, category, type, and time limit
- Choose to use all questions or select a specific count
- Optionally randomize question order

---

## Response Field Reference

### Topic Analytics Object
| Field | Type | Description |
|-------|------|-------------|
| id | integer | Topic ID |
| topic_name | string | Name of the topic |
| question_count | integer | Number of questions in topic |
| popularity_score | integer | Calculated popularity score |
| category | object | Associated exam category |
| tags | array | Topic tags |
| learning_objectives_count | integer | Number of learning objectives |
| recent_activity | integer | Questions created in last 30 days |
| exam_usage_count | integer | Number of times questions used in exams |

### Question Object
| Field | Type | Description |
|-------|------|-------------|
| id | integer | Question ID |
| question_text | string | Question content |
| question_type | string | multiple_choice, true_false, essay, matching, blank |
| question_image | string | Question image URL (if any) |
| answer | string | Correct answer |
| explanation | string | Answer explanation |
| points | integer | Question points |
| approved | boolean | Approval status |
| created_by | object | User who created the question |
| topic | object | Associated topic |
| options | array | Question options (for multiple choice) |

### Exam Object
| Field | Type | Description |
|-------|------|-------------|
| id | integer | Exam ID |
| exam_title | string | Exam title |
| category_id | integer | Exam category ID |
| exam_type | string | practice, test, gaming, study |
| total_time | integer | Time in minutes |
| points_per_question | integer | Points per question |
| is_active | boolean | Active status |
| created_at | datetime | Creation timestamp |

---

## Use Cases

### 1. Admin Creates Topic-Based Exam
```
1. GET /admin/questions/by-topic-analytics?limit=10
   → Review top 10 popular topics with question counts

2. GET /admin/topics/5/questions
   → View all questions for "Mathematics" topic

3. POST /admin/topics/5/create-exam
   {
       "exam_title": "Mathematics Fundamentals",
       "category_id": 1,
       "exam_type": "practice",
       "total_time": 60,
       "question_count": 20,
       "randomize_questions": true
   }
   → Creates exam with 20 randomized questions from Mathematics topic
```

### 2. Admin Analyzes Question Distribution
```
1. GET /admin/questions/by-topic-analytics?limit=50
   → View all topics with their question counts and popularity

2. Identify topics with low question counts
   → Add more questions to underrepresented topics

3. Create exams for well-populated topics
   → Ensure balanced exam coverage across subjects
```

### 3. Admin Updates Existing Exam
```
1. GET /admin/topics/5/questions?per_page=50
   → Get all questions for a topic

2. POST /exam-questions/batch
   {
       "exam_id": 15,
       "question_ids": [101, 102, 103, 104, 105]
   }
   → Add selected questions to existing exam
```

---

## Error Responses

### 404 Not Found
```json
{
    "error": "Topic not found"
}
```

### 400 Bad Request
```json
{
    "error": "No approved questions found for this topic"
}
```

### 422 Validation Error
```json
{
    "errors": {
        "exam_title": ["The exam title field is required."],
        "category_id": ["The selected category id is invalid."]
    }
}
```

---

## Notes

- All endpoints require admin authentication
- Only approved questions are used by default
- Popularity scores are calculated dynamically based on multiple factors
- Question counts reflect only approved questions unless `include_inactive` is true
- Exam creation automatically associates questions with the new exam
- Question order can be randomized for varied exam experiences
