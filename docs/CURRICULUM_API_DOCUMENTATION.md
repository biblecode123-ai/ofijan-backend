# Curriculum API Documentation

This document provides a guide for developers integrating with the academic content subsystem of the **Ofijan Backend**. The system organizes academic entities such as colleges, departments, courses, chapters, topics, and subtopics.

---

## 1. System Hierarchy Overview

The academic system follows a one-to-many hierarchy:

```mermaid
graph TD
    College["1. College (e.g., Engineering)"] --> Department["2. Department (e.g., Computer Science)"]
    Department --> Course["3. Course (e.g., Database Systems)"]
    Course --> Chapter["4. Chapter (e.g., Relational Algebra)"]
    Chapter --> Topic["5. Topic (e.g., Join Operations)"]
    Topic --> SubTopic["6. SubTopic (e.g., Natural Join)"]
```

- **Colleges & Departments:** Top-level academic containers.
- **Courses:** Individual course modules within a department.
- **Chapters:** Modular segments within a course.
- **Topics & SubTopics:** Fine‑grained concept nodes. Questions are linked directly to `SubTopic`.

---

## 2. Authentication & Authorization

Endpoints are organized into two access tiers:
1. **Public/Read Access:** Available to authenticated users (Bearer Tokens via Laravel Sanctum) with roles `admin`, `student`, or `teacher`. Some basic directory routes (e.g., listing all departments or colleges) are completely public.
2. **Admin/Write Access:** Requires the `admin` role (enforced via `auth:sanctum` and `role:admin` middleware).

Include the authorization header in all requests requiring authentication:
```http
Authorization: Bearer {your_access_token}
Accept: application/json
```

---

## 3. API Endpoints Summary

### Public / Read Endpoints (Admin, Student, Teacher)
| Method | Endpoint | Description | Auth Required |
|:---|:---|:---|:---|
| **GET** | `/api/colleges` | List colleges (paginated) | No |
| **GET** | `/api/colleges/list-all` | List all colleges for dropdowns | No |
| **GET** | `/api/colleges/{id}` | Get college details with its departments | No |
| **GET** | `/api/colleges/{id}/departments` | Get departments by college | No |
| **GET** | `/api/departments` | List departments (paginated) | No |
| **GET** | `/api/departments/list-all` | List all departments for dropdowns | No |
| **GET** | `/api/departments/{id}` | Get department details | No |
| **GET** | `/api/courses/{id}` | Get details of a course (with chapters) | Yes (`admin,student,teacher`) |
| **GET** | `/api/courses/department/{departmentId}` | List all courses under a department | Yes (`admin,student,teacher`) |
| **GET** | `/api/chapters/{id}` | Get details of a chapter (with topics) | Yes (`admin,student,teacher`) |
| **GET** | `/api/chapters/course/{courseId}` | List all chapters under a course | Yes (`admin,student,teacher`) |
| **GET** | `/api/topics` | List topics with question count (paginated) | No |
| **GET** | `/api/topics/{id}` | Get topic details with approved questions | No |
| **GET** | `/api/topics/grouped` | Get topics grouped by difficulty | No |
| **GET** | `/api/subtopics` | List subtopics (paginated) | No |
| **GET** | `/api/subtopics/{id}` | Get subtopic details | No |

### Admin Write Endpoints (Admin CRUD)
| Method | Endpoint | Description | Auth Required |
|:---|:---|:---|:---|
| **POST** | `/api/colleges` | Create a new college | Yes (`admin`) |
| **PUT** | `/api/colleges/{id}` | Update an existing college | Yes (`admin`) |
| **DELETE** | `/api/colleges/{id}` | Delete a college | Yes (`admin`) |
| **POST** | `/api/departments` | Create a new department | Yes (`admin`) |
| **PUT** | `/api/departments/{id}` | Update an existing department | Yes (`admin`) |
| **DELETE** | `/api/departments/{id}` | Delete a department | Yes (`admin`) |
| **POST** | `/api/courses` | Create a new course | Yes (`admin`) |
| **PUT** | `/api/courses/{id}` | Update an existing course | Yes (`admin`) |
| **DELETE** | `/api/courses/{id}` | Delete a course | Yes (`admin`) |
| **POST** | `/api/chapters` | Create a new chapter | Yes (`admin`) |
| **PUT** | `/api/chapters/{id}` | Update an existing chapter | Yes (`admin`) |
| **DELETE** | `/api/chapters/{id}` | Delete a chapter | Yes (`admin`) |
| **POST** | `/api/topics` | Create a new topic | Yes (`admin`) |
| **PUT** | `/api/admin/topics/{id}` | Update an existing topic | Yes (`admin`) |
| **DELETE** | `/api/admin/topics/{id}` | Delete a topic | Yes (`admin`) |
| **POST** | `/api/subtopics` | Create a new subtopic | Yes (`admin`) |
| **PUT** | `/api/subtopics/{id}` | Update an existing subtopic | Yes (`admin`) |
| **DELETE** | `/api/subtopics/{id}` | Delete a subtopic | Yes (`admin`) |

---

## 4. Endpoint Specifications

### 4.1 Colleges & Departments APIs

#### List All Colleges
- **Route:** `GET /api/colleges/list-all`
- **Auth:** Public
- **Response (200 OK):**
```json
[
  {
    "id": 1,
    "name": "College of Engineering and Technology",
    "abbreviation": "COET",
    "created_at": "2026-06-19T06:00:00.000000Z",
    "updated_at": "2026-06-19T06:00:00.000000Z",
    "deleted_at": null
  }
]
```

#### List All Departments
- **Route:** `GET /api/departments/list-all`
- **Auth:** Public
- **Response (200 OK):**
```json
[
  {
    "id": 1,
    "name": "Computer Science & Engineering",
    "college_id": 1,
    "created_at": "2026-06-19T06:00:00.000000Z",
    "updated_at": "2026-06-19T06:00:00.000000Z",
    "deleted_at": null
  }
]
```

#### Store Department
- **Route:** `POST /api/departments`
- **Auth:** Required (`admin` role)
- **Request Body:**
```json
{
  "college_id": 1,
  "name": "Electrical & Computer Engineering"
}
```
- **Response (201 Created):**
```json
{
  "success": true,
  "message": "Department created successfully",
  "data": {
    "id": 2,
    "college_id": 1,
    "name": "Electrical & Computer Engineering",
    "created_at": "2026-06-19T07:12:00.000000Z",
    "updated_at": "2026-06-19T07:12:00.000000Z"
  }
}
```

---

### 4.2 Course APIs

#### Get Course Details
- **Route:** `GET /api/courses/{id}`
- **Auth:** Required (`admin`, `student`, or `teacher` role)
- **Response (200 OK):**
```json
{
  "data": {
    "id": 5,
    "department_id": 1,
    "code": "CS-311",
    "name": "Database Systems",
    "is_active": true,
    "created_at": "2026-06-03T00:00:00.000000Z",
    "updated_at": "2026-06-03T00:00:00.000000Z",
    "chapters": [
      {
        "id": 10,
        "course_id": 5,
        "name": "Relational Model & Relational Algebra",
        "order_index": 1,
        "description": "Fundamental mathematics of databases.",
        "is_active": true,
        "topics_count": 4,
        "questions_count": 28
      }
    ]
  }
}
```

#### Store Course
- **Route:** `POST /api/courses`
- **Auth:** Required (`admin` role)
- **Request Body:**
```json
{
  "department_id": 1,
  "code": "CS-312",
  "name": "Software Engineering",
  "is_active": true
}
```
- **Response (201 Created):**
```json
{
  "data": {
    "id": 6,
    "department_id": 1,
    "code": "CS-312",
    "name": "Software Engineering",
    "is_active": true,
    "created_at": "2026-06-19T07:22:15.000000Z",
    "updated_at": "2026-06-19T07:22:15.000000Z"
  }
}
```

---

### 4.3 Chapter APIs

#### Get Chapter Details
- **Route:** `GET /api/chapters/{id}`
- **Auth:** Required (`admin`, `student`, or `teacher` role)
- **Response (200 OK):**
```json
{
  "data": {
    "id": 10,
    "course_id": 5,
    "name": "Relational Model & Relational Algebra",
    "order_index": 1,
    "description": "Fundamental mathematics of databases.",
    "learning_objectives": ["Apply selection and projection operators", "Calculate cartesian products"],
    "is_active": true,
    "created_at": "2026-06-03T00:00:00.000000Z",
    "updated_at": "2026-06-03T00:00:00.000000Z",
    "topics": [
      {
        "id": 45,
        "chapter_id": 10,
        "topic_name": "Join Operations",
        "description": "Combining tables using inner, outer, and cross joins.",
        "learning_objectives": ["Identify natural joins", "Write outer join syntax"],
        "is_active": true,
        "questions_count": 14
      }
    ]
  }
}
```

#### Store Chapter
- **Route:** `POST /api/chapters`
- **Auth:** Required (`admin` role)
- **Request Body:**
```json
{
  "course_id": 5,
  "name": "SQL Query Language",
  "order_index": 2,
  "description": "DDL, DML, DCL commands, and subqueries.",
  "learning_objectives": ["Write nested subqueries", "Use aggregate functions"],
  "is_active": true
}
```
- **Response (201 Created):**
```json
{
  "data": {
    "id": 11,
    "course_id": 5,
    "name": "SQL Query Language",
    "order_index": 2,
    "description": "DDL, DML, DCL commands, and subqueries.",
    "learning_objectives": ["Write nested subqueries", "Use aggregate functions"],
    "is_active": true,
    "created_at": "2026-06-19T07:28:40.000000Z",
    "updated_at": "2026-06-19T07:28:40.000000Z"
  }
}
```

---

### 4.4 Topic APIs

#### Get Topics List (Paginated)
- **Route:** `GET /api/topics`
- **Auth:** Public
- **Query Parameters:**
  - `search` / `query` (string, optional) – Filters by name or description.
  - `has_questions` (boolean, optional) – If `true`, only returns topics with questions.
  - `per_page` (integer, optional) – Items per page (default: 15).
- **Response (200 OK):**
```json
{
  "data": [
    {
      "id": 45,
      "topic_name": "Join Operations",
      "chapter_id": 10,
      "course_id": 5,
      "description": "Combining tables using inner, outer, and cross joins.",
      "difficulty_level": "intermediate",
      "estimated_hours": 3,

      "learning_objectives": ["Identify natural joins", "Write outer join syntax"],
      "tags": ["SQL", "Databases", "Relational Algebra"],
      "is_active": true,
      "questions_count": 14,
      "created_at": "2026-06-03T00:00:00.000000Z",
      "updated_at": "2026-06-03T00:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost/api/topics?page=1",
    "last": "http://localhost/api/topics?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

#### Store Topic
- **Route:** `POST /api/topics`
- **Auth:** Required (`admin` role)
- **Request Body:**
```json
{
  "topic_name": "Normalization",
  "chapter_id": 12,
  "course_id": 5,
  "description": "Database design normalization forms: 1NF, 2NF, 3NF, and BCNF.",
  "difficulty_level": "advanced",
  "estimated_hours": 5,
  "prerequisites": ["Functional Dependencies"],
  "learning_objectives": ["Identify partial dependencies", "Decompose to 3NF/BCNF"],
  "tags": ["Database Design", "Normalization"],
  "is_active": true
}
```
- **Response (201 Created):**
```json
{
  "data": {
    "id": 46,
    "topic_name": "Normalization",
    "chapter_id": 12,
    "course_id": 5,
    "description": "Database design normalization forms: 1NF, 2NF, 3NF, and BCNF.",
    "difficulty_level": "advanced",
    "estimated_hours": 5,
 
    "learning_objectives": ["Identify partial dependencies", "Decompose to 3NF/BCNF"],
    "tags": ["Database Design", "Normalization"],
    "is_active": true,
    "created_at": "2026-06-19T07:35:10.000000Z",
    "updated_at": "2026-06-19T07:35:10.000000Z"
  }
}
```

---

### 4.5 SubTopic APIs

#### List SubTopics (Paginated)
- **Route:** `GET /api/subtopics`
- **Auth:** Public
- **Query Parameters:** `topic_id` (optional) to filter by parent topic, `per_page` (default 15).
- **Response (200 OK):** Similar to topics list, returning subtopic fields.

#### Store SubTopic
- **Route:** `POST /api/subtopics`
- **Auth:** Required (`admin` role)
- **Request Body:**
```json
{
  "topic_id": 45,
  "name": "Natural Join",
  "description": "Join where columns share the same name.",

  "is_active": true
}
```
- **Response (201 Created):** Returns created subtopic data.

---

## 5. Questions Schema Changes (per Migrations)

### 5.1 Question Type Enum
Updated from legacy values to modern equivalents:

| Legacy | Current |
|:---|:---|
| `multiple_choice` | `mcq` |
| `true_false` | `true_false` |
| `matching` | *(removed)* |
| `essay` | `essay` |
| `blank` | *(removed, replaced by `short_answer`)* |
| *(new)* | `short_answer` |

### 5.2 New Curriculum Anchor Fields
| Column | Type | Purpose |
|:---|:---|:---|
| `sub_topic_id` | FK → `sub_topics` | **Primary curriculum anchor** |
| `domain` | enum (`cognitive`, `affective`, `psychomotor`) | Learning domain classification |
| `difficulty` | enum (`easy`, `medium`, `hard`) | **Admin-controlled** difficulty |
| `difficulty_level` | enum (`easy`, `medium`, `hard`, `very_hard`) | **Legacy** (kept for analytics) |
| `year_relevance` | string(20) | Academic year reference |

### 5.3 Notes
- The curriculum hierarchy (`Curriculum` entity) has been deprecated and its related endpoints removed.
- Course payloads no longer include `credit_hours`, `year_level`, `semester`, `description`, or `learning_objectives` fields (not present in the `courses` table migration).
- All references to the removed columns have been cleaned from examples and specifications.

---

*End of Documentation*
