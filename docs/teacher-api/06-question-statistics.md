# Question Statistics

---

## Get Question Statistics

Returns detailed statistics for a specific question across all exams it appears in, including difficulty classification.

```
GET /api/teacher/questions/{questionId}/statistics
```

**Response `200 OK`:**
```json
{
  "question": {
    "id": 10,
    "question_text": "What is 2 + 2?",
    "question_type": "multiple_choice",
    "topic": "Arithmetic",
    "options": [
      { "id": 1, "option_text": "3", "is_correct": false },
      { "id": 2, "option_text": "4", "is_correct": true },
      { "id": 3, "option_text": "5", "is_correct": false },
      { "id": 4, "option_text": "6", "is_correct": false }
    ]
  },
  "statistics": {
    "total_attempts": 85,
    "correct_answers": 72,
    "wrong_answers": 10,
    "skipped_answers": 3,
    "unique_users": 85,
    "difficulty_index": 0.8471,
    "difficulty_label": "very easy",
    "correct_percentage": 84.71
  },
  "per_exam": [
    {
      "exam_id": 5,
      "exam_title": "Math Mid-Term",
      "total_attempts": 40,
      "correct_answers": 35,
      "wrong_answers": 4,
      "skipped_answers": 1,
      "difficulty_index": 0.875,
      "difficulty_label": "very easy"
    },
    {
      "exam_id": 8,
      "exam_title": "Math Final",
      "total_attempts": 45,
      "correct_answers": 37,
      "wrong_answers": 6,
      "skipped_answers": 2,
      "difficulty_index": 0.8222,
      "difficulty_label": "very easy"
    }
  ],
  "option_breakdown": [
    { "option_id": 1, "option_text": "3", "is_correct": false, "selected_count": 5 },
    { "option_id": 2, "option_text": "4", "is_correct": true, "selected_count": 72 },
    { "option_id": 3, "option_text": "5", "is_correct": false, "selected_count": 3 },
    { "option_id": 4, "option_text": "6", "is_correct": false, "selected_count": 2 }
  ]
}
```

### Difficulty Classification

| Difficulty Index | Label | Meaning |
|-----------------|-------|---------|
| >= 0.80 | `very easy` | Most students answered correctly |
| >= 0.60 | `easy` | Majority answered correctly |
| >= 0.40 | `medium` | Roughly half answered correctly |
| >= 0.20 | `difficult` | Few students answered correctly |
| < 0.20 | `very difficult` | Very few answered correctly |

> `difficulty_index` = `correct_answers / total_attempts` (ratio of correct answers)

---

## Get Exam Question Statistics

Returns statistics for all questions in an exam with a difficulty summary.

```
GET /api/teacher/exams/{examId}/question-statistics
```

**Response `200 OK`:**
```json
{
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026",
    "total_time": 45
  },
  "summary": {
    "total_questions": 20,
    "easy": 8,
    "medium": 5,
    "difficult": 4,
    "very_difficult": 2,
    "no_data": 1
  },
  "questions": [
    {
      "question_id": 10,
      "question_text": "What is 2 + 2?",
      "question_type": "multiple_choice",
      "topic": "Arithmetic",
      "total_attempts": 40,
      "correct_answers": 35,
      "wrong_answers": 4,
      "skipped_answers": 1,
      "difficulty_index": 0.875,
      "difficulty_label": "very easy",
      "correct_percentage": 87.5
    }
  ]
}
```

| Summary Field | Description |
|---------------|-------------|
| `easy` | Count of questions with difficulty_index >= 0.60 |
| `medium` | Count with 0.40 <= index < 0.60 |
| `difficult` | Count with 0.20 <= index < 0.40 |
| `very_difficult` | Count with index < 0.20 (and attempts > 0) |
| `no_data` | Count of questions with zero attempts |

---

## Get Difficulty Overview

Returns difficulty distribution across all exams created by the teacher.

```
GET /api/teacher/statistics/difficulty-overview
```

**Response `200 OK`:**
```json
{
  "total_questions": 150,
  "easy": [
    {
      "question_id": 10,
      "question_text": "What is 2 + 2?",
      "total_attempts": 85,
      "correct_answers": 72,
      "difficulty_index": 0.8471,
      "difficulty_label": "very easy"
    }
  ],
  "medium": [ "..." ],
  "difficult": [ "..." ],
  "very_difficult": [ "..." ]
}
```

---

## Get Student Answers for a Question

Shows which students answered a specific question correctly and which answered incorrectly.

```
GET /api/teacher/exams/{examId}/questions/{questionId}/student-answers
```

**Response `200 OK`:**
```json
{
  "question_id": 10,
  "exam_id": 5,
  "total_answers": 40,
  "correct_count": 35,
  "wrong_count": 5,
  "correct_students": [
    {
      "student_id": 20,
      "student_name": "John Doe",
      "student_email": "john@example.com",
      "selected_option": "4",
      "answered_at": "2026-04-01T14:30:00.000000Z"
    }
  ],
  "wrong_students": [
    {
      "student_id": 21,
      "student_name": "Jane Smith",
      "student_email": "jane@example.com",
      "selected_option": "3",
      "answered_at": "2026-04-01T14:32:00.000000Z"
    }
  ]
}
```
