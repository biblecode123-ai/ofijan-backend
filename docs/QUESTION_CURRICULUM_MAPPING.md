# Question → curriculum mapping

This feature puts every question in a department under the right **course,
chapter, topic and sub-topic**.

Only `questions.course_id`, `chapter_id`, `topic_id` and `sub_topic_id` are
ever changed. Question text, options, answers and explanations are never
touched, and every applied change can be undone.

## Steps

### 1. Export (curriculum + questions, one JSON file)

```bash
php artisan migrate   # first time only: creates the audit tables
php artisan curriculum:export-mapping 12
# → storage/app/curriculum-mapping/department-12-YYYYMMDD-HHMMSS.json
```

Or from the CMS: **Departments → (department) → Curriculum mapping → Export**.
Or use the API directly: `GET /api/v1/admin/question-mapping/departments/12/export`.

### 2. Map

Fill the `mapping` block of each question with IDs from this file's `curriculum`. You
can do it yourself or give the file to Claude. The lowest level is enough: a
`sub_topic_id` (or `topic_id`) fills in its parents automatically.

```json
{
  "question_id": 4512,
  "question_text": "Which inventory method …",
  "current": { "course_id": null, "chapter_id": null, "topic_id": null, "sub_topic_id": null },
  "mapping": { "course_id": 10, "chapter_id": 100, "topic_id": 1000, "sub_topic_id": 5001,
               "confidence": "high", "note": "Inventory valuation – FIFO" }
}
```

To skip a question, leave all IDs `null`.

### 3. Check (dry run; nothing is saved)

```bash
php artisan curriculum:import-mapping department-12-mapped.json
```

This prints how many rows will update, are unchanged, are skipped (no IDs) and
have errors, plus the reason for each error.

### 4. Apply

```bash
php artisan curriculum:import-mapping department-12-mapped.json --apply
```

Rows with errors are never applied. The command prints a batch number.

### 5. Undo (if needed)

```bash
php artisan curriculum:revert-mapping --list
php artisan curriculum:revert-mapping 7
```

The old IDs are restored. A question that someone changed again after the batch is
left as it is and reported.

## What is checked

| Check | Result if it fails |
| --- | --- |
| The question belongs to this department (in one of its exams, or already linked to one of its courses) | Error |
| Every ID exists in this department's curriculum | Error |
| The chain is consistent: sub-topic → topic → chapter → course → department | Error, with the exact mismatch |
| The same question appears twice | Error on the second row |
| The file's `department.id` matches | The whole file is refused |
| No IDs given | Skipped |
| Same as the current mapping | Unchanged |

## API (admin only: `auth:sanctum`, `role:admin`)

| Method | Path | Body |
| --- | --- | --- |
| GET | `/api/v1/admin/question-mapping/departments/{id}/export` | |
| POST | `/api/v1/admin/question-mapping/departments/{id}/validate` | `file` (upload) or the JSON body |
| POST | `/api/v1/admin/question-mapping/departments/{id}/apply` | same as validate |
| GET | `/api/v1/admin/question-mapping/batches?department_id=` | |
| POST | `/api/v1/admin/question-mapping/batches/{batch}/revert` | |

Audit tables: `question_curriculum_mapping_batches` and `question_curriculum_mapping_changes`.

The admin exam export (`/api/v1/admin/exams/export`) now also includes each
question's `course_id`, `chapter_id`, `topic_id` and `sub_topic_id`.
