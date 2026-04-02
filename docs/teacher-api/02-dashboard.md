# Dashboard

## Get Teacher Dashboard

Returns an overview of the teacher's activity: total exams, students, and performance summary.

```
GET /api/teacher/dashboard
```

**Response `200 OK`:**
```json
{
  "total_exams": 12,
  "active_exams": 8,
  "total_students": 45,
  "total_completed_attempts": 120,
  "average_score": 67.5
}
```

| Field | Type | Description |
|-------|------|-------------|
| `total_exams` | integer | Total exams created by this teacher |
| `active_exams` | integer | Currently active exams |
| `total_students` | integer | Total students registered by this teacher |
| `total_completed_attempts` | integer | Total completed exam attempts across all exams |
| `average_score` | float | Average score across all completed attempts (percentage) |
