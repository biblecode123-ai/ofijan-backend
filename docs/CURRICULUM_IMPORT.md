# Curriculum JSON Import (V1)

## Endpoint

`POST /api/v1/curriculum/import`

- Authentication: Sanctum bearer token
- Authorization: admin role only
- Content type: `application/json`
- The endpoint imports the nested `department → course → chapter → topic → subtopic` hierarchy.

## Import behavior

- Runs inside a database transaction.
- Resolves the department by exact name. If it does not exist, the named college must already exist; the department's required exam category is assigned by the existing DepartmentObserver fallback.
- Resolves existing courses by normalized course code (spaces, hyphens and underscores ignored) to avoid creating duplicate course records for formatting-only code differences.
- Stores year, semester, ECTS, category, contact/lecture/tutorial hours, prerequisites and source provenance on the `course_department` pivot because course-to-department is many-to-many.
- Stores the original numbering for chapters, topics and subtopics in `source_number`; chapter headings also preserve `source_label`.
- Upserts matching records. It does not delete chapters, topics, subtopics, questions or study materials.
- Retains source outline text when a course outline cannot safely be converted to the four-level Ofijan hierarchy.
- Laboratory outlines are not expected in the import payload.

## Required migration

Run the normal migration command after deploying the branch:

```bash
php artisan migrate --force
```

The migration adds offering metadata to `course_department`, source numbering to hierarchy tables, and source outline/objective text fields to courses.

## Request body

Send the JSON document produced for the curriculum directly as the request body. Its key sections are:

- `document`: source title, edition and file provenance
- `department`: department name, abbreviation and college name
- `program.semester_distribution`: the official eight-semester distribution table
- `courses[]`: course metadata and nested `chapters[]`, `topics[]`, `subtopics[]`

## Example response

```json
{
  "data": {
    "department_id": 12,
    "department_name": "Computer Science",
    "counts": {
      "courses": 58,
      "chapters": 0,
      "topics": 0,
      "subtopics": 0
    },
    "import_strategy": "upsert_only",
    "existing_records_deleted": false
  },
  "message": "Curriculum imported successfully. Existing records were not deleted."
}
```

Counts above are placeholders illustrating the response shape; the endpoint returns the actual counts for the submitted payload.

## Important source caveats

- Table 9 (printed pages 20–23) and some individual course syllabus headers disagree on year/semester placement. The JSON retains the Table 9 placement and records the syllabus-header placement conflict where detected.
- Some course codes differ between Table 9 and the syllabus pages (for example Economics and Global Trends). These must be reconciled before production import; do not silently merge them by title.
- Courses without chapter outlines remain without fabricated chapters. Their source text is retained.
