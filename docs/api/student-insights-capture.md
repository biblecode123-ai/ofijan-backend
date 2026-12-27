# Student Insights — Capture and Security API Notes

Status: Phase 1 implementation in progress  
Updated: 2026-12-27  
Branch: `feature/student-insights`

## Security contract

Student-facing question delivery is keyless until the student submits the relevant answer. Before submission, do not return:

- The correct answer or correct-answer text.
- Option-level `is_correct` flags.
- Answer explanations.
- Answer-derived multiple-correct metadata.

After submission, existing authenticated submission/result endpoints may return correctness and explanation, subject to attempt ownership and quiz settings. Staff authoring/review endpoints remain separately role-gated. The standard student `/exams/{id}/questions` route stays keyless even when an admin/teacher calls it; only the staff-role-protected `/content/exams/{id}/questions` CMS route can return authoring answer fields.

Keyless student delivery includes the public study-mode question endpoint, the legacy by-exam question endpoint, student full-exam payloads, public exam/department samples, standalone quiz start/resume, and Study Quiz generation. Public sample pages and their JSON-LD show question text and choices only.

## Standalone quiz answer capture

### Save one answer

`POST /api/v1/standalone-quizzes/attempts/{attemptId}/answers`

Existing answer fields remain supported. Optional timing field:

| Field | Type | Validation | Meaning |
|---|---|---|---|
| `time_taken_seconds` | integer or null | 0–86,400 | Elapsed time for this question in the current attempt |

The save operation is keyed by `attempt_id + question_id` and updates the existing answer row. Retrying the same payload does not create another row.

### Submit the attempt

`POST /api/v1/standalone-quizzes/attempts/{attemptId}/submit`

Each item in `answers[]` may include `time_taken_seconds` with the same validation. Submission grades on the server. The result endpoint remains the post-submission feedback source.

### Resume

The start/resume response's `saved_answers[]` may include:

- `time_taken_seconds`
- `first_answered_at`
- `answer_change_count`

The latter fields are available after migration `2026_12_27_000001_add_capture_metadata_to_standalone_quiz_answers` is applied. Reads/writes check for the optional columns so a staged rollout before the migration does not break existing quiz delivery; capture becomes active after migration.

## Standard exam study answer capture

`POST /api/v1/student/answers/submit`

Optional `time_taken_seconds` accepts an integer from 0 to 86,400. The authenticated attempt/question row is updated in place. The server preserves the initial selected option and first-answer timestamp, increments `answer_change_count` only when the submitted answer changes, and stores the latest elapsed time.

The endpoint returns feedback after the answer is submitted. It must not be used to prefetch answer keys.

Standard exam attempt submission continues to accept per-question timing in the answer objects where the existing submission contract supports it. Timed-test clients retain local autosave and an explicit retry path when the final submit request fails.

## Question-quality CMS data

The existing question-quality summary now includes:

- `completeness.missing_difficulty`
- `completeness.missing_bloom_level`
- `completeness.underfilled_subtopic` — number of questions assigned to subtopics with fewer than 10 questions in the selected scope
- `underfilled_subtopics[]` — exact `id`, `name`, and `question_count` for each underfilled subtopic

The question drilldown supports `missing_difficulty`, `missing_bloom_level`, and `underfilled_subtopic` metrics. Rows include Bloom level and subtopic ID where available. Counts combine direct question subtopic tags and approved curriculum mappings without double-counting the same question/subtopic pair.

## Rollout notes

- No new generic `quiz_sessions`, `question_attempts`, `blueprint_weights`, or duplicate note tables were introduced in this capture work.
- Existing exam/standalone attempt and answer tables remain the source of truth.
- Apply migrations in the normal controlled release sequence; do not deploy application code to production as part of this branch work.
- Run backend feature tests, CMS tests/lint/build, and frontend tests/lint/build before merge. A Vercel preview deployment at frontend commit `067c17d` completed successfully, including TypeScript and static generation. Backend and CMS regression workflows were added, but both jobs failed before runner assignment (`runner_id=0`, no steps or test logs), so no tests actually executed. Frontend unit tests/lint remain unrun.
