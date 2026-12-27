# Student Insights — Capture and Security API Notes

Status: Phase 1 capture changes and Phase 2 insights API implemented on feature branch; verification pending  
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


## Phase 2 learning insights

### Read endpoint

`GET /api/v1/student/learning-insights`

- Student-only: `auth:sanctum` plus `role:student`.
- The service derives the student ID from the authenticated user; the request accepts no student ID.
- Read-only; no new tables or write-side side effects.
- Uses graded `student_answers` history and `study_quiz_answers` linked to canonical `questions`.
- Standalone quiz answers are excluded because standalone question IDs do not yet have a verified canonical curriculum mapping.
- The available question denominator is scoped to the student's department when a department profile exists; otherwise it is explicitly marked as all-departments.
- Mastery uses the latest graded answer per distinct question. Topic/subtopic classifications require at least 10 distinct questions.
- Coverage returns attempted and available counts; a zero denominator returns a null percentage.
- Date calculations use `Africa/Addis_Ababa`.
- Peer comparisons and blueprint-weighted readiness are explicitly suppressed until cohort and blueprint validation requirements are met.
- The endpoint returns mastery, coverage, Bloom, difficulty, mistake lifecycle, progress trends, study-plan progress, habits, timing, and unweighted next-action candidates.

### Verification status

A focused feature test file covers unauthenticated access, student-role access, non-student rejection, and the empty-data/no-division-by-zero case. The Phase 1 workflow was expanded to run these checks and syntax validation for the Phase 2 service/controller/route. No test result should be described as passing until GitHub Actions assigns a runner and completes the job. Frontend preview build is pending for the Phase 2 commit.


## Phase 2 calculation notes (2026-12-27)

- Active blueprint readiness uses the existing `blueprints` → `blueprint_themes` → `blueprint_courses` relationships. Theme shares and each theme's course weights must each total 100% (±0.1); otherwise readiness is unavailable. No weight redistribution is performed.
- Study-plan prioritization receives readiness only after blueprint validation has completed.
- Empirical question difficulty uses the first graded exam answer per student/question. A question is classified only after at least 30 distinct students have answered it; student-level or identifiable cohort rows are never returned.
- The latest graded event is ordered deterministically across exam and study-quiz sources, including ties.
- Current response is consolidated at `GET /api/v1/student/learning-insights`; proposed sub-endpoints in the design document are not implemented.
- Known exclusions/gaps: standalone quiz answer rows without verified canonical mappings, hard-for-everyone cohort list, peer plan-pace comparison, mock-exam breakdown, and paginated drill-down APIs.
- Backend CI currently fails before a job exposes any steps/logs; runtime tests remain unverified. Frontend Vercel preview for the current Learning Insights UI is READY, but frontend lint/unit tests remain unverified.


### Cohort thresholds added

- `comparisons.hard_for_everyone`: aggregate count of questions with a first graded exam correct rate below 40%, requiring at least 20 distinct student respondents per question. It returns no question text, student IDs, or answer rows.
- `study_plan.peer_plan_pace`: compares the authenticated student's active-plan completion with the same-department average across latest active plans, only when at least 20 students have non-empty plans. Below the threshold, the metric is suppressed without exposing the cohort size.
- Department-scoped published question IDs are represented as SQL subqueries for cohort calculations to avoid materializing very large question-ID lists.


### Timezone handling

Laravel stores database timestamps in UTC (`config/app.php`). Timestamp-derived activity dates, revision dates, and completion dates are converted from UTC to `Africa/Addis_Ababa` before local calendar calculations. Date-only fields such as scheduled dates and exam dates are interpreted directly in the local timezone. A regression test covers a UTC timestamp that falls on the next calendar day in Addis Ababa.


### Mock-test breakdown

`mock_exams` includes at most the five latest completed attempts where `exam_modes.name = 'test'` and `exam_categories.is_real_exam = false`. Real-exam attempts are excluded. Course and Bloom accuracy are calculated from graded, approved canonical questions in the student's current question-bank scope. This classification follows the existing exam-mode/category model; there is no separate persisted `mock` enum.
