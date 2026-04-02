# Data Models Reference

---

## Difficulty Classification

Applied automatically based on the ratio of correct answers to total attempts:

```
difficulty_index = correct_answers / total_attempts
```

| Range | Label | Meaning |
|-------|-------|---------|
| 0.80 - 1.00 | `very easy` | Most students answered correctly |
| 0.60 - 0.79 | `easy` | Majority answered correctly |
| 0.40 - 0.59 | `medium` | Roughly half answered correctly |
| 0.20 - 0.39 | `difficult` | Few students answered correctly |
| 0.00 - 0.19 | `very difficult` | Very few answered correctly |

---

## Question Types

| Type | Options Required | Answer Field | Description |
|------|-----------------|--------------|-------------|
| `multiple_choice` | Yes (2+) | N/A | Student selects one correct option |
| `true_false` | Yes (exactly 2) | N/A | Student selects True or False |
| `blank` | No | `answer` field required | Student fills in the blank |
| `essay` | No | Free text | Student writes a long answer |
| `matching` | Yes | Matching pairs | Student matches items |

---

## Database Tables

### teacher_students

Links teachers to their registered students.

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint (PK) | Auto-increment |
| `teacher_id` | bigint (FK) | References `users.id` (role: teacher) |
| `student_id` | bigint (FK) | References `users.id` (role: student) |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |

Unique constraint: `(teacher_id, student_id)`

### exam_students

Assigns students to specific exams.

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint (PK) | Auto-increment |
| `exam_id` | bigint (FK) | References `exams.id` |
| `student_id` | bigint (FK) | References `users.id` |
| `assigned_by` | bigint (FK) | References `users.id` (the teacher) |
| `is_active` | boolean | Default: true |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |

Unique constraint: `(exam_id, student_id)`

---

## Workflow

```
1. Teacher registers students
   POST /teacher/students
   POST /teacher/students/import (CSV or JSON)

2. Teacher creates exam with questions
   POST /teacher/exams

3. Teacher assigns students to exam
   POST /teacher/exams/{id}/assign-students
   POST /teacher/exams/{id}/assign-all

4. Students take exam (via public exam endpoints)

5. Teacher views results and statistics
   GET /teacher/exams/{id}/results
   GET /teacher/exams/{id}/question-statistics
   GET /teacher/questions/{id}/statistics
```
