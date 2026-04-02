# Exam Results

---

## Get Exam Results

Returns ranked results for all students who completed an exam, with aggregate statistics.

```
GET /api/teacher/exams/{examId}/results
```

**Response `200 OK`:**
```json
{
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026",
    "total_time": 45,
    "total_questions": 20
  },
  "summary": {
    "total_students_assigned": 40,
    "total_completed": 35,
    "total_pending": 5,
    "average_score": 67.85,
    "highest_score": 98.00,
    "lowest_score": 22.00,
    "average_time_seconds": 2340,
    "pass_rate": 71.43
  },
  "results": [
    {
      "rank": 1,
      "student_id": 20,
      "student_name": "John Doe",
      "student_email": "john@example.com",
      "avatar": null,
      "score": 98.00,
      "correct_answers": 19,
      "wrong_answers": 1,
      "skipped_answers": 0,
      "total_questions": 20,
      "time_taken": 1800,
      "completed_at": "2026-04-01T14:45:00.000000Z"
    },
    {
      "rank": 2,
      "student_id": 21,
      "student_name": "Jane Smith",
      "student_email": "jane@example.com",
      "score": 92.00,
      "correct_answers": 18,
      "wrong_answers": 2,
      "skipped_answers": 0,
      "total_questions": 20,
      "time_taken": 2000,
      "completed_at": "2026-04-01T14:50:00.000000Z"
    }
  ]
}
```

| Summary Field | Description |
|---------------|-------------|
| `total_students_assigned` | Number of students assigned to this exam |
| `total_completed` | Number who finished the exam |
| `total_pending` | Number who haven't started or finished |
| `average_score` | Mean score across completed attempts (percentage) |
| `highest_score` | Best score achieved |
| `lowest_score` | Lowest score achieved |
| `average_time_seconds` | Average time spent |
| `pass_rate` | Percentage scoring >= 50% |

---

## Get Student Exam Result

Returns detailed result for a specific student's exam attempt, including answer-by-answer breakdown.

```
GET /api/teacher/exams/{examId}/students/{studentId}/result
```

**Response `200 OK`:**
```json
{
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026",
    "total_time": 45
  },
  "student": {
    "id": 20,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "attempt": {
    "id": 100,
    "score": 85.00,
    "correct_answers": 17,
    "wrong_answers": 2,
    "skipped_answers": 1,
    "total_questions": 20,
    "time_taken": 2100,
    "start_time": "2026-04-01T14:00:00.000000Z",
    "end_time": "2026-04-01T14:35:00.000000Z"
  },
  "answers": [
    {
      "question_id": 10,
      "question_text": "What is 2 + 2?",
      "question_type": "multiple_choice",
      "selected_option": "4",
      "is_correct": true,
      "points": 1,
      "time_taken_seconds": 15
    },
    {
      "question_id": 11,
      "question_text": "What is the derivative of x^2?",
      "question_type": "multiple_choice",
      "selected_option": "x",
      "is_correct": false,
      "points": 0,
      "time_taken_seconds": 45
    }
  ]
}
```

**Errors:**
| Status | Description |
|--------|-------------|
| `404` | No completed attempt found for this student |

---

## Get Student's All Results

Returns all exam results for a specific student across the teacher's exams.

```
GET /api/teacher/students/{studentId}/results
```

**Response `200 OK`:**
```json
{
  "student_id": 20,
  "total_exams_assigned": 5,
  "total_completed": 4,
  "average_score": 72.5,
  "results": [
    {
      "exam_id": 5,
      "exam_title": "Mathematics Mid-Term",
      "score": 85.00,
      "correct_answers": 17,
      "wrong_answers": 2,
      "total_questions": 20,
      "time_taken": 2100,
      "completed_at": "2026-04-01T14:35:00.000000Z"
    },
    {
      "exam_id": 8,
      "exam_title": "Science Quiz",
      "score": 60.00,
      "correct_answers": 12,
      "wrong_answers": 6,
      "total_questions": 20,
      "time_taken": 1800,
      "completed_at": "2026-04-02T10:15:00.000000Z"
    }
  ]
}
```

---

## Get Pending Students

Returns students assigned to an exam who have not yet completed it.

```
GET /api/teacher/exams/{examId}/pending-students
```

**Response `200 OK`:**
```json
{
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026"
  },
  "total_assigned": 40,
  "total_completed": 35,
  "total_pending": 5,
  "pending_students": [
    { "id": 25, "name": "Bob Wilson", "email": "bob@example.com", "avatar": null },
    { "id": 26, "name": "Alice Brown", "email": "alice@example.com", "avatar": null }
  ]
}
```
