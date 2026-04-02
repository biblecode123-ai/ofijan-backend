# Exam-Student Assignment

---

## Assign Students to Exam

Assigns specific students to an exam. Students must already be in the teacher's student list.

```
POST /api/teacher/exams/{examId}/assign-students
```

**Request Body:**
```json
{
  "student_ids": [20, 21, 22, 23]
}
```

**Response `200 OK`:**
```json
{
  "message": "Assignment completed",
  "assigned_count": 3,
  "skipped_count": 1,
  "assigned": [20, 21, 22],
  "skipped": [
    { "student_id": 23, "reason": "Student not in your student list" }
  ]
}
```

**Skip Reasons:**
| Reason | Meaning |
|--------|---------|
| `Student not in your student list` | Student is not registered by this teacher |
| `Already assigned` | Student already assigned and active |

---

## Assign All Students to Exam

Assigns every student in the teacher's list to a specific exam.

```
POST /api/teacher/exams/{examId}/assign-all
```

**Response `200 OK`:**
```json
{
  "message": "All students assigned to exam",
  "total_students": 45,
  "newly_assigned": 40
}
```

> Students already assigned are not duplicated. Previously deactivated assignments are re-activated.

---

## List Assigned Students

Returns all students currently assigned to an exam.

```
GET /api/teacher/exams/{examId}/assigned-students
```

**Response `200 OK`:**
```json
{
  "exam": {
    "id": 5,
    "exam_title": "Mathematics Mid-Term 2026",
    "total_time": 45
  },
  "assigned_students": [
    {
      "id": 1,
      "exam_id": 5,
      "student_id": 20,
      "assigned_by": 5,
      "is_active": true,
      "student": {
        "id": 20,
        "name": "John Doe",
        "email": "john@example.com",
        "phone_number": "+251911111111",
        "avatar": null,
        "is_active": true
      }
    }
  ],
  "total_assigned": 40
}
```

---

## Unassign Student from Exam

Removes a student from an exam (sets assignment to inactive).

```
DELETE /api/teacher/exams/{examId}/students/{studentId}
```

**Response `200 OK`:**
```json
{
  "message": "Student unassigned from exam"
}
```

**Errors:**
| Status | Description |
|--------|-------------|
| `404` | Student is not assigned to this exam |

---

## Get Student's Assigned Exams

Returns all exams assigned to a specific student.

```
GET /api/teacher/students/{studentId}/exams
```

**Response `200 OK`:**
```json
{
  "student_id": 20,
  "assigned_exams": [
    {
      "id": 1,
      "exam_id": 5,
      "student_id": 20,
      "is_active": true,
      "exam": {
        "id": 5,
        "exam_title": "Mathematics Mid-Term 2026",
        "total_time": 45,
        "is_active": true,
        "category": { "id": 1, "name": "Mathematics" }
      }
    }
  ]
}
```
