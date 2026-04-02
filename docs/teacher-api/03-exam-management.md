# Exam Management

---

## List Teacher's Exams

Returns paginated list of exams created by the authenticated teacher.

```
GET /api/teacher/exams
```

**Query Parameters:**
| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `per_page` | integer | 15 | Number of results per page |
| `page` | integer | 1 | Page number |

**Response `200 OK`:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "exam_title": "Mathematics Final Exam",
      "category_id": 1,
      "total_time": 60,
      "is_active": true,
      "created_by": 5,
      "created_at": "2026-04-01T10:00:00.000000Z",
      "category": {
        "id": 1,
        "name": "Mathematics",
        "slug": "mathematics"
      },
      "exam_questions_count": 20,
      "exam_attempts_count": 15
    }
  ],
  "per_page": 15,
  "total": 12
}
```

---

## Create Exam with Questions

Creates a new exam and its questions in a single request. Questions are created immediately and linked to the exam.

```
POST /api/teacher/exams
```

**Request Body:**
```json
{
  "exam_title": "Mathematics Mid-Term 2026",
  "category_id": 1,
  "total_time": 45,
  "password": "optional-exam-password",
  "is_active": true,
  "questions": [
    {
      "question_text": "What is 2 + 2?",
      "question_type": "multiple_choice",
      "topic_id": 1,
      "explanation": "Basic addition",
      "points": 1,
      "options": [
        { "option_text": "3", "is_correct": false },
        { "option_text": "4", "is_correct": true },
        { "option_text": "5", "is_correct": false },
        { "option_text": "6", "is_correct": false }
      ]
    },
    {
      "question_text": "The sky is blue.",
      "question_type": "true_false",
      "topic_id": 1,
      "points": 1,
      "options": [
        { "option_text": "True", "is_correct": true },
        { "option_text": "False", "is_correct": false }
      ]
    },
    {
      "question_text": "The capital of France is ____.",
      "question_type": "blank",
      "topic_id": 2,
      "answer": "Paris",
      "points": 2
    }
  ]
}
```

**Validation Rules:**
| Field | Rule |
|-------|------|
| `exam_title` | required, string, max:255 |
| `category_id` | required, must exist in `exam_categories` |
| `total_time` | required, integer, min: 1 (minutes) |
| `password` | optional, string, max:255 |
| `is_active` | optional, boolean, default: true |
| `questions` | required, array, min: 1 item |
| `questions.*.question_text` | required, string |
| `questions.*.question_type` | required, one of: `multiple_choice`, `true_false`, `matching`, `essay`, `blank` |
| `questions.*.topic_id` | optional, must exist in `topics` |
| `questions.*.options` | required for `multiple_choice` and `true_false` types |
| `questions.*.options.*.option_text` | required when options present |
| `questions.*.options.*.is_correct` | required when options present, boolean |
| `questions.*.answer` | required for `blank` type |

**Response `201 Created`:**
```json
{
  "message": "Exam created successfully",
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026",
    "category_id": 1,
    "total_time": 45,
    "is_active": true,
    "created_by": 5,
    "category": { "id": 1, "name": "Mathematics", "slug": "mathematics" },
    "exam_questions": [
      {
        "id": 1,
        "exam_id": 5,
        "question_id": 10,
        "order_number": 1,
        "points": 1,
        "question": {
          "id": 10,
          "question_text": "What is 2 + 2?",
          "question_type": "multiple_choice",
          "options": [
            { "id": 1, "option_text": "3", "is_correct": false },
            { "id": 2, "option_text": "4", "is_correct": true }
          ]
        }
      }
    ]
  }
}
```

---

## Get Exam Details

Returns full exam details including all questions with their options.

```
GET /api/teacher/exams/{id}
```

**Response `200 OK`:**
```json
{
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026",
    "total_time": 45,
    "password": "optional-exam-password",
    "is_active": true,
    "category": { "id": 1, "name": "Mathematics" },
    "exam_questions": [
      {
        "id": 1,
        "order_number": 1,
        "points": 1,
        "question": {
          "id": 10,
          "question_text": "What is 2 + 2?",
          "question_type": "multiple_choice",
          "topic": { "id": 1, "topic_name": "Arithmetic" },
          "options": [
            { "id": 1, "option_text": "3", "is_correct": false },
            { "id": 2, "option_text": "4", "is_correct": true }
          ]
        }
      }
    ]
  }
}
```

**Errors:**
| Status | Description |
|--------|-------------|
| `404` | Exam not found or not owned by this teacher |

---

## Update Exam

Update exam metadata (title, time, category, password, status). Does not modify questions.

```
PUT /api/teacher/exams/{id}
```

**Request Body (all fields optional):**
```json
{
  "exam_title": "Updated Exam Title",
  "total_time": 90,
  "category_id": 2,
  "password": "new-password",
  "is_active": false
}
```

**Response `200 OK`:**
```json
{
  "message": "Exam updated successfully",
  "exam": {
    "id": 5,
    "exam_title": "Updated Exam Title",
    "total_time": 90,
    "is_active": false
  }
}
```

---

## Delete Exam

Soft-deletes the exam and all associated exam-question links.

```
DELETE /api/teacher/exams/{id}
```

**Response `200 OK`:**
```json
{
  "message": "Exam deleted successfully"
}
```

---

## Add Questions to Exam

Adds new questions to an existing exam. Useful when building an exam incrementally.

```
POST /api/teacher/exams/{examId}/questions
```

**Request Body:**
```json
{
  "questions": [
    {
      "question_text": "What is the derivative of x^2?",
      "question_type": "multiple_choice",
      "topic_id": 3,
      "points": 2,
      "options": [
        { "option_text": "x", "is_correct": false },
        { "option_text": "2x", "is_correct": true },
        { "option_text": "x^2", "is_correct": false }
      ]
    }
  ]
}
```

**Response `201 Created`:**
```json
{
  "message": "Questions added successfully",
  "questions": [
    {
      "id": 25,
      "question_text": "What is the derivative of x^2?",
      "question_type": "multiple_choice",
      "options": [
        { "id": 80, "option_text": "x", "is_correct": false },
        { "id": 81, "option_text": "2x", "is_correct": true }
      ]
    }
  ]
}
```

---

## Remove Question from Exam

Removes a question link from an exam. The question record itself is preserved.

```
DELETE /api/teacher/exams/{examId}/questions/{questionId}
```

**Response `200 OK`:**
```json
{
  "message": "Question removed from exam"
}
```

---

## Update Exam Time

Updates the exam duration in real-time. Students who have already started the exam are not affected.

```
PUT /api/teacher/exams/{examId}/time
```

**Request Body:**
```json
{
  "total_time": 90
}
```

**Response `200 OK`:**
```json
{
  "message": "Exam time updated successfully",
  "exam_id": 5,
  "total_time": 90
}
```

---

## Get Available Topics

Returns all active topics for question creation.

```
GET /api/teacher/topics
```

**Response `200 OK`:**
```json
{
  "topics": [
    { "id": 1, "topic_name": "Arithmetic" },
    { "id": 2, "topic_name": "Algebra" },
    { "id": 3, "topic_name": "Calculus" }
  ]
}
```

---

## Get Available Categories

Returns all exam categories.

```
GET /api/teacher/categories
```

**Response `200 OK`:**
```json
{
  "categories": [
    { "id": 1, "name": "Mathematics", "slug": "mathematics" },
    { "id": 2, "name": "Science", "slug": "science" }
  ]
}
```
