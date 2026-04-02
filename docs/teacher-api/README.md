# Teacher API Documentation

**Base URL:** `/api`
**Authentication:** All endpoints require `Authorization: Bearer {token}` header (Laravel Sanctum)
**Role Access:** `teacher` role only (middleware: `role:teacher`)

---

## Sections

| # | File | Description |
|---|------|-------------|
| 1 | [Authentication](./01-authentication.md) | Login, token management |
| 2 | [Dashboard](./02-dashboard.md) | Teacher overview statistics |
| 3 | [Exam Management](./03-exam-management.md) | Create, update, delete exams and questions |
| 4 | [Student Management](./04-student-management.md) | Register, import, search, remove students |
| 5 | [Exam-Student Assignment](./05-exam-student-assignment.md) | Assign students to specific exams |
| 6 | [Question Statistics](./06-question-statistics.md) | Question difficulty analysis and stats |
| 7 | [Exam Results](./07-exam-results.md) | Student results, rankings, pending reports |
| 8 | [Data Models](./08-data-models.md) | Reference for difficulty, question types, workflow |

---

## Quick Reference

### Total Endpoints: 24

**Exam Management (10):**
- `GET /teacher/exams` — List exams
- `POST /teacher/exams` — Create exam with questions
- `GET /teacher/exams/{id}` — Exam details
- `PUT /teacher/exams/{id}` — Update exam
- `DELETE /teacher/exams/{id}` — Delete exam
- `POST /teacher/exams/{examId}/questions` — Add questions
- `DELETE /teacher/exams/{examId}/questions/{questionId}` — Remove question
- `PUT /teacher/exams/{examId}/time` — Update exam time
- `GET /teacher/topics` — Available topics
- `GET /teacher/categories` — Available categories

**Student Management (5):**
- `GET /teacher/students` — List students
- `POST /teacher/students` — Register student
- `POST /teacher/students/import` — Bulk import (CSV/JSON)
- `DELETE /teacher/students/{studentId}` — Remove student
- `GET /teacher/students/search` — Search students

**Exam-Student Assignment (5):**
- `POST /teacher/exams/{examId}/assign-students` — Assign specific students
- `POST /teacher/exams/{examId}/assign-all` — Assign all students
- `GET /teacher/exams/{examId}/assigned-students` — List assigned
- `DELETE /teacher/exams/{examId}/students/{studentId}` — Unassign
- `GET /teacher/students/{studentId}/exams` — Student's exams

**Question Statistics (4):**
- `GET /teacher/questions/{questionId}/statistics` — Question stats
- `GET /teacher/exams/{examId}/question-statistics` — Exam question stats
- `GET /teacher/statistics/difficulty-overview` — Difficulty distribution
- `GET /teacher/exams/{examId}/questions/{questionId}/student-answers` — Who answered what

**Exam Results (4):**
- `GET /teacher/exams/{examId}/results` — Ranked results
- `GET /teacher/exams/{examId}/students/{studentId}/result` — Student detail
- `GET /teacher/students/{studentId}/results` — Student all results
- `GET /teacher/exams/{examId}/pending-students` — Pending students

**Dashboard (1):**
- `GET /teacher/dashboard` — Overview

---

## Common Errors

All endpoints may return:

| Status | Body | Description |
|--------|------|-------------|
| `401` | `{ "message": "Unauthenticated..." }` | Missing or invalid token |
| `403` | `{ "message": "Unauthorized..." }` | User does not have `teacher` role |
| `404` | `{ "message": "Not Found" }` | Resource not found or not owned by teacher |
| `422` | `{ "message": "Validation error", "errors": { "..." } }` | Invalid request data |
| `429` | `{ "message": "Too Many Attempts" }` | Rate limit exceeded |
| `500` | `{ "message": "Internal Server Error" }` | Unexpected server error |
