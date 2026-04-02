# Student Management

---

## List Teacher's Students

Returns paginated list of students registered by this teacher.

```
GET /api/teacher/students
```

**Query Parameters:**
| Param | Type | Default | Description |
|-------|------|---------|-------------|
| `per_page` | integer | 15 | Results per page |
| `page` | integer | 1 | Page number |

**Response `200 OK`:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 10,
      "teacher_id": 5,
      "student_id": 20,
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
  "total": 45
}
```

---

## Register Single Student

Creates a new student user account and links them to the teacher.

```
POST /api/teacher/students
```

**Request Body:**
```json
{
  "name": "Alice Johnson",
  "email": "alice@example.com",
  "password": "securepass123",
  "phone_number": "+251933333333"
}
```

**Validation Rules:**
| Field | Rule |
|-------|------|
| `name` | required, string, max:255 |
| `email` | required, valid email, unique in `users` table |
| `password` | optional, string, min:6 (default: `password123`) |
| `phone_number` | optional, string, max:20 |

**Response `201 Created`:**
```json
{
  "message": "Student registered successfully",
  "student": {
    "id": 55,
    "name": "Alice Johnson",
    "email": "alice@example.com",
    "phone_number": "+251933333333",
    "is_active": true
  }
}
```

**Errors:**
| Status | Description |
|--------|-------------|
| `422` | Validation error (duplicate email, invalid fields) |

---

## Import Students (Bulk)

Import multiple students at once. Supports **CSV file upload** or **JSON array**.

### Option 1: CSV File Upload

```
POST /api/teacher/students/import
Content-Type: multipart/form-data
```

**CSV Format:**
```csv
name,email,password,phone_number
John Doe,john@example.com,password123,+251911111111
Jane Smith,jane@example.com,securepass,+251922222222
Bob Wilson,bob@example.com,,
```

- First row is treated as header and skipped
- `password` is optional (defaults to `password123`)
- `phone_number` is optional

### Option 2: JSON Array

```
POST /api/teacher/students/import
Content-Type: application/json
```

**Request Body:**
```json
{
  "students": [
    {
      "name": "John Doe",
      "email": "john@example.com",
      "password": "password123",
      "phone_number": "+251911111111"
    },
    {
      "name": "Jane Smith",
      "email": "jane@example.com"
    }
  ]
}
```

**Validation Rules:**
| Field | Rule |
|-------|------|
| `students` | required, array, min:1, max:500 |
| `students.*.name` | required, string, max:255 |
| `students.*.email` | required, valid email |
| `students.*.password` | optional, string, min:6 |
| `students.*.phone_number` | optional, string, max:20 |

**Response `200 OK`:**
```json
{
  "message": "Import completed",
  "imported_count": 3,
  "skipped_count": 1,
  "imported": [
    { "id": 55, "name": "John Doe", "email": "john@example.com", "phone_number": "+251911111111", "is_active": true },
    { "id": 56, "name": "Jane Smith", "email": "jane@example.com", "phone_number": null, "is_active": true }
  ],
  "skipped": [
    { "row": 4, "email": "duplicate@example.com", "reason": "Student already registered by this teacher" }
  ]
}
```

**Skip Reasons:**
| Reason | Meaning |
|--------|---------|
| `Student already registered by this teacher` | Duplicate within teacher's list |
| `Invalid name or email` | Missing or malformed data |
| `Insufficient columns` | CSV row has fewer than 2 columns |

> **Note:** If a student email already exists in the system (registered by another teacher or self-registered), the existing user is linked to this teacher's list rather than creating a duplicate account.

---

## Remove Student

Removes a student from the teacher's list. Does not delete the student's user account.

```
DELETE /api/teacher/students/{studentId}
```

**Response `200 OK`:**
```json
{
  "message": "Student removed from your list"
}
```

**Errors:**
| Status | Description |
|--------|-------------|
| `404` | Student not found in your list |

---

## Search Students

Search students by name or email within the teacher's student list.

```
GET /api/teacher/students/search?q=john
```

**Query Parameters:**
| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `q` | string | yes | Search term (min 1 character) |

**Response `200 OK`:**
```json
{
  "students": [
    {
      "id": 10,
      "teacher_id": 5,
      "student_id": 20,
      "student": {
        "id": 20,
        "name": "John Doe",
        "email": "john@example.com",
        "phone_number": "+251911111111",
        "avatar": null,
        "is_active": true
      }
    }
  ]
}
```
